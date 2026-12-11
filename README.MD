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