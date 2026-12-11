@"
# Bimbel Aqila — Sistem Manajemen Bimbingan Belajar & Home Visit

Aplikasi manajemen bimbingan belajar berbasis **Laravel 13**, **Livewire**, dan **Leaflet OpenStreetMap** untuk operasional Bimbel Aqila Semarang.

## Fitur Utama
- **Pendaftaran Siswa & Peta Interaktif:** Penentuan titik lokasi rumah via klik peta, geser pin, atau GPS otomatis dengan kalkulasi jarak & ongkos transport real-time.
- **Rekrutmen & Verifikasi Mitra Pengajar:** Pendaftaran mentor dengan visualisasi radius jangkauan (km) serta unggah dokumen terenkripsi.
- **Pembayaran Hybrid & Penjadwalan:** Mendukung pembayaran otomatis (Xendit) maupun verifikasi transfer manual oleh Admin beserta penjadwalan awal.
- **Admin Control Center:** Pemetaan sebaran mentor & siswa, manajemen CRUD Paket Belajar, dan Rekap Keuangan dengan ekspor CSV.

## Pengujian & Kualitas Kode
```bash
composer ci:check