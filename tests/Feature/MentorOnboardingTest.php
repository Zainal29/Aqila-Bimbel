<?php

use App\Actions\Mentor\ResubmitMentorDocumentsAction;
use App\Actions\Mentor\ReviewMentorAction;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Livewire\Mentor\RegisterMentor;
use App\Models\Mentor;
use App\Models\User;
use App\Rules\ValidTurnstileToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    foreach (UserRole::cases() as $role) {
        Role::firstOrCreate([
            'name' => $role->value,
            'guard_name' => 'web',
        ]);
    }
});

test('login redirects users based on their role and routes enforce spatie rbac', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    $mentor = User::factory()->create(['role' => UserRole::Mentor]);
    $mentor->assignRole(UserRole::Mentor->value);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $siswa->assignRole(UserRole::Siswa->value);

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));
    $this->get('/mentor/dashboard')->assertForbidden();
    $this->post('/logout');

    $this->post('/login', ['email' => $mentor->email, 'password' => 'password'])
        ->assertRedirect(route('mentor.dashboard'));
    $this->get('/admin/verifikasi-mitra')->assertForbidden();
    $this->post('/logout');

    $this->post('/login', ['email' => $siswa->email, 'password' => 'password'])
        ->assertRedirect(route('siswa.dashboard'));
    $this->get('/admin/dashboard')->assertForbidden();
});

test('mentor can self register via livewire with private documents and local turnstile bypass', function () {
    Storage::fake('private');

    $cv = UploadedFile::fake()->create('cv-rina.pdf', 200, 'application/pdf');
    $ijazah = UploadedFile::fake()->create('ijazah-rina.pdf', 200, 'application/pdf');

    Livewire::test(RegisterMentor::class)
        ->set('name', 'Rina Kartika')
        ->set('email', 'rina.mentor@example.com')
        ->set('password', 'Password123!')
        ->set('password_confirmation', 'Password123!')
        ->set('no_wa', '081234567890')
        ->set('keahlian_materi', ['Matematika', 'IPA'])
        ->set('jenjang_ajar', ['SD', 'SMP'])
        ->set('mode_layanan', ['HomeVisit', 'Online'])
        ->set('alamat_lengkap', 'Jl. Tlogosari Raya No. 12, Semarang')
        ->set('latitude', '-6.99320000')
        ->set('longitude', '110.42030000')
        ->set('radius_km', 12)
        ->set('cv_file', $cv)
        ->set('ijazah_file', $ijazah)
        ->call('submit')
        ->assertRedirect(route('mentor.verifikasi'));

    $mentor = Mentor::with(['user', 'lokasi'])->firstOrFail();

    expect($mentor->user->email)->toBe('rina.mentor@example.com')
        ->and($mentor->user->hasRole(UserRole::Mentor->value))->toBeTrue()
        ->and($mentor->verification_status)->toBe(VerificationStatus::Pending)
        ->and($mentor->revision_count)->toBe(0)
        ->and($mentor->lokasi?->radius_km)->toBe(12)
        ->and($mentor->dokumen_cv_path)->toStartWith("mentors/{$mentor->id}/")
        ->and($mentor->dokumen_ijazah_path)->toStartWith("mentors/{$mentor->id}/");

    Storage::disk('private')->assertExists($mentor->dokumen_cv_path);
    Storage::disk('private')->assertExists($mentor->dokumen_ijazah_path);
});

test('turnstile validation rule verifies token against cloudflare when secret key is configured', function () {
    config(['services.turnstile.secret_key' => 'test-secret-key']);

    Http::fake([
        'challenges.cloudflare.com/*' => Http::sequence()
            ->push(['success' => false], 200)
            ->push(['success' => true], 200),
    ]);

    $validator = Validator::make(
        ['turnstile_token' => 'invalid-token'],
        ['turnstile_token' => [new ValidTurnstileToken]]
    );

    expect($validator->fails())->toBeTrue();

    $validValidator = Validator::make(
        ['turnstile_token' => 'valid-token'],
        ['turnstile_token' => [new ValidTurnstileToken]]
    );

    expect($validValidator->passes())->toBeTrue();
});

test('mentor verification revision loop enforces max 3 revisions without resetting revision_count', function () {
    Storage::fake('private');

    $user = User::factory()->create(['role' => UserRole::Mentor]);
    $user->assignRole(UserRole::Mentor->value);

    $mentor = Mentor::create([
        'user_id' => $user->id,
        'keahlian_materi' => ['Matematika'],
        'jenjang_ajar' => ['SD'],
        'mode_layanan' => ['HomeVisit'],
        'dokumen_cv_path' => 'mentors/1/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/1/ijazah.pdf',
        'verification_status' => VerificationStatus::Pending,
        'revision_count' => 0,
    ]);

    $reviewAction = app(ReviewMentorAction::class);
    $resubmitAction = app(ResubmitMentorDocumentsAction::class);

    // Revisi 1
    $mentor = $reviewAction->execute($mentor, VerificationStatus::Revision, 'CV kurang jelas');
    expect($mentor->verification_status)->toBe(VerificationStatus::Revision)
        ->and($mentor->revision_count)->toBe(1);

    $mentor = $resubmitAction->execute($mentor, UploadedFile::fake()->create('cv2.pdf', 100, 'application/pdf'));
    expect($mentor->verification_status)->toBe(VerificationStatus::Pending)
        ->and($mentor->revision_count)->toBe(1);

    // Revisi 2
    $mentor = $reviewAction->execute($mentor, VerificationStatus::Revision, 'Ijazah terpotong');
    expect($mentor->verification_status)->toBe(VerificationStatus::Revision)
        ->and($mentor->revision_count)->toBe(2);

    $mentor = $resubmitAction->execute($mentor, null, UploadedFile::fake()->create('ijazah2.pdf', 100, 'application/pdf'));
    expect($mentor->verification_status)->toBe(VerificationStatus::Pending)
        ->and($mentor->revision_count)->toBe(2);

    // Revisi 3 -> Otomatis Rejected
    $mentor = $reviewAction->execute($mentor, VerificationStatus::Revision, 'Dokumen masih tidak sesuai');
    expect($mentor->verification_status)->toBe(VerificationStatus::Rejected)
        ->and($mentor->revision_count)->toBe(3);

    expect(fn () => $resubmitAction->execute($mentor, UploadedFile::fake()->create('cv3.pdf', 100, 'application/pdf')))
        ->toThrow(DomainException::class);
});

test('private mentor documents can only be accessed by admin or owning mentor', function () {
    Storage::fake('private');

    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    $owner = User::factory()->create(['role' => UserRole::Mentor]);
    $owner->assignRole(UserRole::Mentor->value);

    $otherMentor = User::factory()->create(['role' => UserRole::Mentor]);
    $otherMentor->assignRole(UserRole::Mentor->value);

    $cvPath = UploadedFile::fake()->create('cv.pdf', 50, 'application/pdf')->store('mentors/99', 'private');
    $ijazahPath = UploadedFile::fake()->create('ijazah.pdf', 50, 'application/pdf')->store('mentors/99', 'private');

    $mentor = Mentor::create([
        'user_id' => $owner->id,
        'keahlian_materi' => ['IPA'],
        'jenjang_ajar' => ['SMP'],
        'mode_layanan' => ['Online'],
        'dokumen_cv_path' => is_string($cvPath) ? $cvPath : '',
        'dokumen_ijazah_path' => is_string($ijazahPath) ? $ijazahPath : '',
        'verification_status' => VerificationStatus::Pending,
        'revision_count' => 0,
    ]);

    $url = route('mentors.documents.show', [$mentor, 'cv']);

    $this->get($url)->assertRedirect(route('login'));

    $this->actingAs($otherMentor)->get($url)->assertForbidden();
    $this->actingAs($owner)->get($url)->assertOk();
    $this->actingAs($admin)->get($url)->assertOk();
});
