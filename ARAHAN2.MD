Lakukan perombakan UI/UX menyeluruh (Full-App Redesign) sekaligus perbaikan bug layout CSS pada proyek Laravel + Livewire **Bimbel Aqila Semarang**. Pastikan seluruh halaman menggunakan satu Design System yang seragam dan tidak ada lagi halaman yang belang.

### 1. PERBAIKAN BUG TEKNIS & ATURAN WAJIB
- Perbaiki konflik Tailwind CSS dan custom CSS di `resources/css/app.css` yang membuat hero section kosong hitam dan elemen gambar jatuh/overflow ke kanan.
- Tambahkan `html, body { margin: 0; padding: 0; overflow-x: hidden; }` dan `[x-cloak] { display: none !important; }`.
- Pastikan semua interaktivitas Alpine.js dan custom script tetap berjalan mulus saat navigasi SPA Livewire (`wire:navigate` / event `livewire:navigated`).
- **JANGAN ubah** nama route (`home`, `program`, `live-gps`, `daftar`), nama komponen Livewire, maupun variabel backend yang sudah ada (`$pakets`, `$activeMentorsCount`, dll.). Tetap sediakan fallback `@empty` jika data database belum terisi.

### 2. DESIGN SYSTEM GLOBAL (WARM ACADEMIC TRUST)
Terapkan token ini di seluruh halaman:
- **Palet Warna (No Generic Blue / No Dark Slop):**
  - Background utama: `#FAF8F3` (Warm Ivory)
  - Card / Surface: `#FFFFFF` dengan border halus `1px solid #E5DFD3`
  - Teks utama (Heading): `#0F2922` (Deep Forest Ink)
  - Teks sekunder (Body): `#3D524B`
  - Primary Action / Accent: `#1B6B54` (Emerald Green, hover `#145341`)
  - Secondary Highlight / Rating: `#D97706` (Warm Amber)
- **Tipografi (Google Fonts di `layouts/app.blade.php`):**
  - Display / Heading: `'Fraunces', serif` (weight 500 & 600, tracking `-0.02em`)
  - Body / UI / Angka: `'Plus Jakarta Sans', sans-serif` (weight 400, 500, 600; gunakan `tabular-nums` untuk nominal Rupiah & angka).
- **Copywriting:** Hapus seluruh istilah teknis backend (`Redis Stream`, `Reverb Broadcast`, `Haversine`, `Escrow`, `erd-chip`) dari tampilan publik. Gunakan bahasa yang ramah, jelas, dan menenangkan bagi orang tua siswa TK, SD, dan SMP.

### 3. DAFTAR FILE YANG HARUS DIROMBAK SERENTAK
Periksa struktur folder `resources/views/` dan rombak seluruh file berikut agar memakai desain baru ini:

1. **`resources/css/app.css` & `resources/views/layouts/app.blade.php`**
   - Muat Google Fonts `Fraunces` dan `Plus Jakarta Sans`.
   - Buat **Navbar** responsif (menu mobile Alpine.js) berisi logo Bimbel Aqila, link ke Beranda, Program (`route('program')`), Cek Ongkos & GPS (`route('live-gps')`), dan tombol CTA `Daftar Sekarang` (`route('daftar')`).
   - Buat **Footer** rapi berisi ringkasan layanan TK–SMP Semarang, cakupan kecamatan, kontak admin, dan navigasi cepat.
   - Pastikan `<main>` tidak memaksa container sempit pada section hero yang butuh *full-bleed*.

2. **`resources/views/livewire/home.blade.php` (Beranda)**
   - **Hero Section (Asymmetric Split 7/5):** Headline `Fraunces`, deskripsi singkat bimbingan privat & reguler Semarang, CTA utama `Daftar Sekarang`, link sekunder `Jelajahi Program`, dan visual kartu berlapis bertema terang (hapus gambar mockup HP gelap dan URL eksternal `smartduke.studio`).
   - **Keunggulan Utama:** 3 kolom matriks bersih (Kurasi Mentor Ketat, Pantauan Kedatangan Real-Time, Modul & Rapor Perkembangan PDF).
   - **Simulasi Pantauan Mentor (Alpine.js 4 Langkah):** Interaktif step 1–4 dengan bahasa ramah orang tua (*1. Mentor Berangkat → 2. Dalam Perjalanan → 3. Tiba di Rumah → 4. Sesi Selesai*).
   - **Mini-Kalkulator Estimasi Biaya Cepat:** Widget Alpine.js untuk menghitung simulasi biaya paket + ongkos transport berdasarkan Jenjang (`TK`/`SD`/`SMP`), Mode (`HomeVisit`/`Online`), dan Kecamatan di Semarang.
   - **Katalog Program Unggulan:** Menampilkan `$pakets` dengan filter tab jenjang (`Semua`, `TK`, `SD`, `SMP`).
   - **Direktori Mentor Pilihan:** Ganti *3D Ring* yang berat menjadi grid 3 kartu mentor terverifikasi (nama, lulusan kampus UNNES/UNDIP, spesialisasi mapel, area Semarang, dan tombol pilih mentor).
   - **Testimoni Orang Tua & Banner Rekrutmen Mentor.**

3. **`resources/views/livewire/program.blade.php` (Halaman Katalog Program)**
   - Header halaman editorial dengan judul `Fraunces`.
   - Filter interaktif (Jenjang: `Semua/TK/SD/SMP`, Metode: `Semua/Privat/Reguler`, Mode: `Semua/HomeVisit/Tempat Mentor/Online`).
   - Grid kartu paket lengkap menampilkan jumlah pertemuan, fasilitas LMS & rapor PDF, harga `tabular-nums`, dan tombol `Pilih Paket` yang mengarah ke `route('daftar', ['paket' => $paket->id])`.

4. **`resources/views/livewire/live-gps.blade.php` (Halaman Cek Ongkos & Simulasi GPS)**
   - Tampilan 2 kolom: Panel kontrol pemilihan lokasi kecamatan di Semarang & simulasi perjalanan di kiri, serta peta rute interaktif + rincian transparansi biaya transport & jaminan keamanan sesi di kanan.

5. **`resources/views/livewire/daftar.blade.php` (Halaman Pendaftaran Siswa & Mitra Mentor)**
   - Tab pemilih peran di bagian atas: **Pendaftaran Siswa Baru** dan **Pendaftaran Mitra Mentor**.
   - Layout 2 kolom: Form input yang rapi dan mudah diisi di mobile (kiri), serta kartu ringkasan paket terpilih, estimasi biaya, dan alur konfirmasi admin (kanan).
   - Pertahankan seluruh `wire:model` dan `wire:submit` yang sudah terhubung ke komponen Livewire-nya.

### 4. FORMAT OUTPUT
Tuliskan kode lengkap tanpa placeholder (`// ...` atau `<!-- sisa kode -->` dilarang) untuk setiap file yang diubah agar bisa langsung dijalankan tanpa error.