<?php

use App\Enums\UserRole;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\AuthPortalController;
use App\Http\Controllers\MentorSessionController;
use App\Http\Controllers\PrivateDocumentController;
use App\Http\Controllers\PublicEnrollmentController;
use App\Http\Controllers\StudentPortalController;
use App\Livewire\Admin\DashboardPage;
use App\Livewire\Admin\LaporanKeuanganPage;
use App\Livewire\Admin\MentorVerification;
use App\Livewire\Admin\PaketBelajarPage;
use App\Livewire\Mentor\RegisterMentor;
use App\Livewire\Mentor\VerificationStatusPage;
use App\Livewire\Public\DaftarPembayaranPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public Landing & Stitch Pages
Route::view('/', 'home')->name('home');
Route::view('/program', 'public.program')->name('program');
Route::get('/katalog', function () {
    $pakets = DB::table('paket_belajars')->where('is_active', true)->orderBy('jenjang')->get();

    return view('public.katalog', ['pakets' => $pakets]);
})->name('katalog');
Route::view('/live-gps', 'public.live-gps')->name('live-gps');
Route::view('/alur-sistem', 'public.alur-sistem')->name('alur-sistem');
Route::view('/konsultasi', 'public.konsultasi')->name('konsultasi');
Route::get('/testimoni', fn () => redirect('/#testimoni'))->name('testimoni');
Route::get('/daftar', DaftarPembayaranPage::class)->name('daftar');
Route::get('/daftar-mentor', RegisterMentor::class)->name('mentor.register');

// Public Enrollment & Haversine Matching API
Route::post('/daftar/match-mentors', [PublicEnrollmentController::class, 'matchMentors'])
    ->middleware('throttle:30,1')
    ->name('enrollment.match');

Route::post('/daftar/submit', [PublicEnrollmentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enrollment.store');

// Auth Portal (/login, /logout)
Route::get('/login', [AuthPortalController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthPortalController::class, 'login'])->middleware('guest')->name('login.attempt');
Route::post('/logout', [AuthPortalController::class, 'logout'])->middleware('auth')->name('logout');

// Portal Siswa (/app)
Route::middleware(['auth', 'role:siswa'])->prefix('app')->name('app.')->group(function (): void {
    Route::get('/', [StudentPortalController::class, 'index'])->name('dashboard');
    Route::post('/jadwal/{id}/schedule-change', [StudentPortalController::class, 'requestScheduleChange'])->name('jadwal.schedule-change');
    Route::post('/jadwal/{id}/dispute', [StudentPortalController::class, 'submitDispute'])->name('jadwal.dispute');
});

// Panel Staf Admin (/staf/admin)
Route::middleware(['auth', 'role:admin'])->prefix('staf')->name('staf.')->group(function (): void {
    Route::get('/admin', [PaymentVerificationController::class, 'index'])->name('admin');
    Route::post('/pembayaran/{id}/confirm-manual', [PaymentVerificationController::class, 'confirmManual'])->name('pembayaran.confirm');
});

// Panel Staf Mentor (/staf/mentor)
Route::middleware(['auth', 'role:mentor'])->prefix('staf/mentor')->name('staf.mentor.')->group(function (): void {
    Route::get('/', [MentorSessionController::class, 'index'])->name('index');
    Route::post('/jadwal/{id}/respond', [MentorSessionController::class, 'respondOrder'])->name('jadwal.respond');
    Route::post('/jadwal/{id}/milestone', [MentorSessionController::class, 'updateMilestone'])->name('jadwal.milestone');
});

// Existing Livewire Role Dashboards
Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return match (true) {
            $user?->hasRole(UserRole::Admin->value) || $user?->role === UserRole::Admin => redirect()->route('staf.admin'),
            $user?->hasRole(UserRole::Mentor->value) || $user?->role === UserRole::Mentor => redirect()->route('staf.mentor.index'),
            $user?->hasRole(UserRole::Siswa->value) || $user?->role === UserRole::Siswa => redirect()->route('app.dashboard'),
            default => view('dashboard'),
        };
    })->name('dashboard');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', fn () => redirect()->route('staf.admin'))->name('dashboard');
        Route::get('/verifikasi-mitra', MentorVerification::class)->name('verifikasi-mitra');
        Route::get('/paket-belajar', PaketBelajarPage::class)->name('paket-belajar');
        Route::get('/laporan-keuangan', LaporanKeuanganPage::class)->name('laporan-keuangan');
    });

    Route::middleware(['role:mentor'])->prefix('mentor')->name('mentor.')->group(function (): void {
        Route::get('/dashboard', fn () => redirect()->route('staf.mentor.index'))->name('dashboard');
        Route::get('/verifikasi', VerificationStatusPage::class)->name('verifikasi');
    });

    Route::middleware(['role:siswa'])->prefix('siswa')->name('siswa.')->group(function (): void {
        Route::get('/dashboard', fn () => redirect()->route('app.dashboard'))->name('dashboard');
    });
});

Route::get('/mentors/{mentor}/documents/{type}', PrivateDocumentController::class)
    ->middleware(['auth'])
    ->whereIn('type', ['cv', 'ijazah'])
    ->name('mentors.documents.show');

require __DIR__.'/settings.php';
