<?php

use App\Enums\UserRole;
use App\Http\Controllers\PrivateDocumentController;
use App\Livewire\Admin\DashboardPage;
use App\Livewire\Admin\MentorVerification;
use App\Livewire\Mentor\RegisterMentor;
use App\Livewire\Mentor\VerificationStatusPage;
use App\Livewire\Public\DaftarPembayaranPage;
use App\Livewire\Public\HomePage;
use App\Livewire\Public\LiveGpsPage;
use App\Livewire\Public\ProgramPage;
use App\Livewire\Public\TestimoniPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\LaporanKeuanganPage;
use App\Livewire\Admin\PaketBelajarPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/program', ProgramPage::class)->name('program');
Route::get('/live-gps', LiveGpsPage::class)->name('live-gps');
Route::get('/testimoni', TestimoniPage::class)->name('testimoni');
Route::get('/daftar', DaftarPembayaranPage::class)->name('daftar');
Route::get('/daftar-mentor', RegisterMentor::class)->name('mentor.register');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return match (true) {
            $user?->hasRole(UserRole::Admin->value) || $user?->role === UserRole::Admin => redirect()->route('admin.dashboard'),
            $user?->hasRole(UserRole::Mentor->value) || $user?->role === UserRole::Mentor => redirect()->route('mentor.dashboard'),
            $user?->hasRole(UserRole::Siswa->value) || $user?->role === UserRole::Siswa => redirect()->route('siswa.dashboard'),
            default => view('dashboard'),
        };
    })->name('dashboard');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', DashboardPage::class)->name('dashboard');
        Route::get('/verifikasi-mitra', MentorVerification::class)->name('verifikasi-mitra');
        Route::get('/paket-belajar', PaketBelajarPage::class)->name('paket-belajar');
        Route::get('/laporan-keuangan', LaporanKeuanganPage::class)->name('laporan-keuangan');
    });

    Route::middleware(['role:mentor'])->prefix('mentor')->name('mentor.')->group(function (): void {
        Route::get('/dashboard', App\Livewire\Mentor\DashboardPage::class)->name('dashboard');
        Route::get('/verifikasi', VerificationStatusPage::class)->name('verifikasi');
    });

    Route::middleware(['role:siswa'])->prefix('siswa')->name('siswa.')->group(function (): void {
        Route::get('/dashboard', App\Livewire\Siswa\DashboardPage::class)->name('dashboard');
    });
});

Route::get('/mentors/{mentor}/documents/{type}', PrivateDocumentController::class)
    ->middleware(['auth'])
    ->whereIn('type', ['cv', 'ijazah'])
    ->name('mentors.documents.show');

require __DIR__.'/settings.php';
