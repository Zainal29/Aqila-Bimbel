@"
# Bimbel Aqila — Sistem Manajemen Bimbingan Belajar & Home Visit

Aplikasi manajemen bimbingan belajar berbasis **Laravel 13**, **Livewire**, dan **Leaflet OpenStreetMap** untuk operasional Bimbel Aqila Semarang.

## Fitur Utama
- **Pendaftaran Siswa & Peta Interaktif:** Penentuan titik lokasi rumah via klik peta, geser pin, atau GPS otomatis dengan kalkulasi jarak & ongkos transport real-time.
- **Rekrutmen & Verifikasi Mitra Pengajar:** Pendaftaran mentor dengan visualisasi radius jangkauan (km), verifikasi dokumen privat, serta simulasi Live GPS & Geofence `< 200m`.
- **Pembayaran Hybrid & Escrow 24 Jam:** Mendukung pembayaran otomatis (Xendit) maupun verifikasi transfer manual oleh Admin, penjadwalan anti-bentrok, dan konfirmasi orang tua 24 jam.
- **Admin Control Center:** Pemetaan sebaran mentor & siswa, manajemen CRUD Paket Belajar, dan Rekap Keuangan dengan ekspor CSV aman.

## Instalasi & Menjalankan Demo
```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve


Implementasikan Fase 1 MVP Backend Bimbel Aqila pada proyek Laravel ini:
1. Buat migration `database/migrations/2026_12_12_000001_create_bimbel_aqila_core_tables.php` untuk tabel `mentor_profiles`, `packages`, `pendaftaran`, `pembayaran`, `jadwal`, `tracking_sesi`, `reschedule_logs`, `payout_mentors`, `escrow_ledgers`, `laporan_rapor`, serta penambahan kolom `role`, `whatsapp`, `is_active` pada `users`.
2. Buat enum `app/Enums/JadwalStatus.php` dengan method `canTransitionTo()`.
3. Buat `database/seeders/BimbelAqilaSeeder.php` berisi 1 akun admin (`admin@bimbelaqila.id`), 3 paket belajar (TK, SD, SMP), dan 3 mentor aktif di Semarang (Tlogosari, Tembalang, Ngaliyan).
4. Buat `app/Services/HaversineMatcherService.php` dan `app/Services/EnrollmentActivationService.php` lengkap dengan `DB::transaction` dan `lockForUpdate()`.
5. Buat `app/Http/Controllers/PublicEnrollmentController.php`, `app/Http/Controllers/Admin/PaymentVerificationController.php`, dan daftarkan route-nya di `routes/web.php`.
6. Jalankan `php artisan migrate` dan `php artisan db:seed --class=BimbelAqilaSeeder`, lalu verifikasi bahwa semua tabel dan data seeder berhasil masuk tanpa error.

Remove-Item -Force -ErrorAction SilentlyContinue public\hot; npm run build