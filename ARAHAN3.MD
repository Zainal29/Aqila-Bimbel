Ubah total tampilan situs **Bimbel Aqila Semarang** agar mengadopsi sistem desain dan mekanik interaktif dari referensi **Solène Look Ring** (`desain baru.html`), **TANPA animasi custom cursor**, dan pastikan seragam di seluruh halaman publik.

### 1. ATURAN UTAMA & TANPA ANIMASI KURSOR
- **DILARANG** menambahkan custom cursor follower, trail kursor, atau efek magnetik pada kursor. Gunakan interaksi natural: *drag/swipe* pada stage, tombol panah (`prev`/`next`), dan klik langsung pada figur.
- Pertahankan seluruh *routing* Laravel, komponen Livewire, `wire:navigate`, `wire:model`, `wire:submit`, serta variabel backend (`$pakets`, `$activeMentorsCount`, `$ratings`, dll.) tanpa merusak fungsionalitas atau test yang sudah ada.
- Pastikan layout *full-bleed* (`100svh` pada stage utama) tanpa overflow horizontal (`overflow-x: hidden`) dan tanpa konflik dengan Tailwind CSS.

### 2. DESIGN SYSTEM GLOBAL (SOLÈNE EDITORIAL PALETTE & TYPOGRAPHY)
Terapkan di `resources/views/partials/head.blade.php`, `resources/css/app.css`, dan `resources/views/layouts/public.blade.php`:
- **Google Fonts:** `'Instrument Serif'` (regular & italic) untuk Display/Heading, dan `'Inter'` (400, 500, 600) untuk body & UI (`tabular-nums` untuk harga & angka).
- **Palet Warna:**
  - Default Background: `#E9DFD0` (Warm Stone) & `#F5EFE6` (Soft Parchment untuk section sekunder)
  - Teks Utama (`--ink`): `#1D1A17` (Charcoal Espresso, kontras > 12:1)
  - Border Halus: `rgba(29, 26, 23, 0.16)`
  - Dynamic Stage Tones (berubah halus saat ring diputar): `#E9DFD0`, `#E6CDBD`, `#DED6C8`, `#D3DEE6`, `#ECE2BD`, `#EFE6D6`.
  - Tekstur halus `.rw-grain` (opacity `0.07`, `pointer-events: none`) untuk kesan kertas editorial.
- **Navbar & Footer (`public.blade.php`):**
  - Navbar minimalis transparan/menyatu dengan warna halaman, border bawah `1px solid rgba(29, 26, 23, 0.14)`, memuat logo Bimbel Aqila, menu navigasi (`Beranda`, `Program`, `Cek Ongkos & GPS`, `Testimoni`), dan tombol pill `Daftar Sekarang` (`background: #1D1A17; color: #FFFFFF; border-radius: 99px`).

### 3. IMPLEMENTASI HALAMAN BERANDA (`resources/views/livewire/public/home-page.blade.php`)
- **Section 1 — Interactive Stage Ring (`<aqila-look-ring>` berbasis `sl-look-ring`):**
  - Gunakan arsitektur Web Component (`connectedCallback` / `disconnectedCallback`) dari `desain baru.html` agar aman saat navigasi Livewire `wire:navigate`.
  - Isi lingkaran lantai dengan **6 Program & Mentor Unggulan Bimbel Aqila** (TK Calistung, SD Matematika & IPA, SMP AKM & Olimpiade, Privat HomeVisit, Kelas Reguler, dan Konsultasi Online).
  - Saat salah satu figur diklik / dibuka (`is-open`), figur tersebut maju ke depan dan menampilkan **3 titik hotspot interaktif (`.rw-spot`)** yang terhubung dengan panel detail di sisi kanan (`.rg-panel`):
    1. *Detail Kurikulum & Jenjang*
    2. *Profil Mentor Terkurasi & Area Semarang*
    3. *Estimasi Biaya Paket + Akses LMS & Rapor PDF*
  - Tombol aksi utama di dalam `.rg-panel` berupa tombol pill hitam (`background: #1D1A17; color: #FFFFFF`) yang mengarah langsung ke `route('daftar')` dengan paket terkait.
- **Section 2 — Ringkasan Keunggulan & Simulasi Pantauan HomeVisit:**
  - Gunakan gaya tipografi `Instrument Serif` + garis pembatas `1px solid rgba(29, 26, 23, 0.16)` (tanpa kartu kotak-kotak berat).
  - Sertakan simulasi pantauan perjalanan mentor 4 tahap (*1. Berangkat → 2. Dalam Perjalanan → 3. Tiba di Rumah → 4. Sesi Selesai*) dengan bahasa ramah orang tua (tanpa jargon backend seperti Redis/Reverb/Haversine).
- **Section 3 — Katalog Paket Belajar & Mini-Kalkulator Estimasi:**
  - Tampilkan data `$pakets` (dengan fallback `@empty`) dalam layout editorial bersih ber-border hairline, filter tab pill (`Semua`, `TK`, `SD`, `SMP`), serta kalkulator estimasi ongkos HomeVisit per kecamatan di Semarang.

### 4. PENYERAGAMAN HALAMAN PENDUKUNG
Sesuaikan seluruh halaman publik lainnya agar memakai palet warna `#E9DFD0` / `#F5EFE6`, ink `#1D1A17`, tombol pill `border-radius: 99px`, dan tipografi `Instrument Serif` + `Inter`:
- `resources/views/livewire/public/program-page.blade.php`
- `resources/views/livewire/public/live-gps-page.blade.php`
- `resources/views/livewire/public/testimoni-page.blade.php`
- `resources/views/livewire/public/daftar-pembayaran-page.blade.php`

### 5. OUTPUT
Tulis kode lengkap dan siap dijalankan untuk semua file yang diubah tanpa placeholder (`// ...` dilarang), lalu jalankan `npm run build` untuk memastikan tidak ada error kompilasi aset.