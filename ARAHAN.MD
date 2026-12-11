# DESIGN SYSTEM MIGRATION & VISUAL PARITY DIRECTIVE

Gunakan seluruh file referensi di dalam folder `stitch_remix_of_static_visual_design` sebagai **Single Source of Truth** untuk membangun ulang tampilan frontend seluruh halaman publik agar memiliki tingkat kemiripan visual (pixel-level & token-level parity) yang presisi dengan desain statis tersebut.

## 1. Sumber Referensi & Mapping Target
Baca dan ekstrak struktur HTML, CSS custom properties, utility classes, aset, serta pola layout dari `stitch_remix_of_static_visual_design`, lalu terapkan ke arsitektur Blade + Livewire:
- **Layout Utama & Navigasi:** `resources/views/layouts/public.blade.php` (header/navigasi desktop, floating bottom bar mobile, footer, dan theme toggle).
- **Halaman Publik:**
  1. `resources/views/livewire/home-page.blade.php` (Beranda)
  2. `resources/views/livewire/program-page.blade.php` (Program & Paket Belajar)
  3. `resources/views/livewire/live-gps-page.blade.php` (Live GPS & Simulasi Ongkos)
  4. `resources/views/livewire/testimoni-page.blade.php` (Testimoni)
  5. `resources/views/livewire/daftar-pembayaran-page.blade.php` (Form Pendaftaran & Pembayaran)

## 2. Aturan Ekstraksi Visual (Strict Visual Parity)
1. **Color Tokens & Surface Hierarchy:**
   - Ekstrak seluruh variabel warna (`--bg`, `--surface`, `--line`, `--ink`, `--dim`, warna aksen utama, dan soft-tint) persis seperti di `stitch_remix_of_static_visual_design`.
   - Wajib gunakan CSS variables (`bg-[var(--surface)]`, `border-[var(--line)]`, `text-[var(--ink)]`) agar konsisten di mode terang maupun gelap.
2. **Typography & Scale:**
   - Muat pasangan font (display + body), font weights, letter-spacing (`tracking`), line-height, dan skala ukuran font yang identik dengan referensi di `public.blade.php`.
3. **Layout Archetype, Grid Math & Depth:**
   - Pertahankan struktur grid (kolom asimetris, bento grid, atau editorial rhythm), rasio spacing, border-radius, serta sistem kedalaman yang sama (hairline border / layered shadow / backdrop-blur—jangan dicampur semua).
4. **Micro-interactions & Motion:**
   - Terapkan state `:hover`, `:focus-visible`, transisi kurva (`cubic-bezier(0.2, 0, 0, 1)` atau `ease-out` 150–300ms), dan active state navigasi (`request()->routeIs(...)`) yang selaras dengan referensi.

## 3. Otonomi Desain & Penambahan Komponen yang Belum Ada (Controlled Extrapolation)
Kamu **diizinkan dan diharapkan menambahkan** bagian UI, sub-komponen, maupun state interaktif yang belum tersedia di `stitch_remix_of_static_visual_design` apabila dibutuhkan oleh alur bisnis atau halaman berikut:
- **Komponen Fungsional Wajib:** Panel hasil simulasi jarak & ongkos (`GeoMatchingService`), kartu rincian invoice & status pembayaran Xendit (`LockSlotAndCreateInvoiceAction`), indikator ketersediaan slot / fallback `waiting_list` H-12 jam, loading/skeleton state Livewire (`wire:loading`), pesan error validasi form, dan empty state.
- **Aturan Wajib Saat Menambahkan Bagian Baru (Anti-Slop):**
  1. **Turunkan 100% dari Token Referensi:** Setiap elemen baru wajib memakai variabel warna (`--bg`, `--surface`, `--line`, `--ink`, `--dim`, aksen), pasangan font, ketebalan border, dan radius sudut yang sudah diekstrak dari folder referensi.
  2. **Dilarang Memakai Pola Default Generik:** Jangan menyisipkan warna mentah Tailwind (`blue-500`, `gray-100`), gradien ungu-biru, kartu seragam `rounded-xl shadow-md`, atau emoji sebagai pengganti ikon.
  3. **Kontras & Aksesibilitas:** Pastikan teks body memiliki kontras minimal 7:1 (atau ≥4.5:1 untuk teks besar/aksen) serta setiap elemen interaktif memiliki `:hover` dan `:focus-visible`.

## 4. Guardrails Teknis & Verifikasi
- **JANGAN hapus atau ubah logic Livewire/Alpine/Flux:** Pertahankan seluruh directive `wire:navigate`, `wire:model`, `wire:submit`, `wire:click`, `@fluxScripts`, integrasi `GeoMatchingService`, `LockSlotAndCreateInvoiceAction`, dan webhook Xendit.
- **Zero Placeholder / Truncation:** Implementasikan kode tampilan secara utuh di setiap file Blade—dilarang meninggalkan komentar `<!-- TODO -->` atau memotong bagian UI.
- **Verifikasi Akhir:** Setelah selesai, jalankan `php artisan view:clear` dan `php artisan test --filter=BookingAndWebhookTest` untuk memastikan seluruh halaman ter-render tanpa error dan semua assertion tetap lulus.