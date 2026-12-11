<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        @stack('head')
    </head>
    <body class="min-h-screen bg-[#FAF8F3] text-[#0F2922] font-sans antialiased selection:bg-[#1B6B54]/15 selection:text-[#1B6B54]">
        <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 border-b border-[#E5DFD3] bg-[#FAF8F3]/95 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                    <img
                        src="{{ asset('storage/aqila.jpeg') }}"
                        alt="Logo Bimbel Aqila"
                        class="size-10 rounded-xl border border-[#E5DFD3] object-cover shadow-xs"
                    />
                    <div class="leading-tight">
                        <span class="font-display block text-lg font-semibold tracking-tight text-[#0F2922]">
                            Bimbel <span class="text-[#1B6B54]">Aqila</span>
                        </span>
                        <span class="block text-[11px] font-medium text-[#3D524B]">TK, SD &amp; SMP Semarang</span>
                    </div>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden items-center gap-7 text-sm font-medium text-[#3D524B] lg:flex">
                    <a href="{{ route('home') }}" wire:navigate class="transition hover:text-[#1B6B54] {{ request()->routeIs('home') ? 'font-semibold text-[#1B6B54]' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('program') }}" wire:navigate class="transition hover:text-[#1B6B54] {{ request()->routeIs('program') ? 'font-semibold text-[#1B6B54]' : '' }}">
                        Program
                    </a>
                    <a href="{{ route('live-gps') }}" wire:navigate class="transition hover:text-[#1B6B54] {{ request()->routeIs('live-gps') ? 'font-semibold text-[#1B6B54]' : '' }}">
                        Cek Ongkos &amp; GPS
                    </a>
                    <a href="{{ route('testimoni') }}" wire:navigate class="transition hover:text-[#1B6B54] {{ request()->routeIs('testimoni') ? 'font-semibold text-[#1B6B54]' : '' }}">
                        Testimoni
                    </a>
                    <a href="{{ route('mentor.register') }}" wire:navigate class="transition hover:text-[#1B6B54] {{ request()->routeIs('mentor.register') ? 'font-semibold text-[#1B6B54]' : '' }}">
                        Mitra Mentor
                    </a>
                </nav>

                <div class="hidden items-center gap-3 lg:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full border border-[#E5DFD3] bg-white px-4 py-2 text-xs font-semibold text-[#0F2922] transition hover:border-[#1B6B54] hover:text-[#1B6B54]">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full border border-[#E5DFD3] bg-white px-4 py-2 text-xs font-semibold text-[#3D524B] transition hover:border-[#1B6B54] hover:text-[#0F2922]">
                            Masuk
                        </a>
                    @endauth
                    <a href="{{ route('daftar') }}" wire:navigate class="inline-flex items-center gap-2 rounded-full bg-[#1B6B54] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#145341]">
                        <span>Daftar Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="inline-flex size-10 items-center justify-center rounded-xl border border-[#E5DFD3] bg-white text-[#0F2922] transition hover:border-[#1B6B54] lg:hidden"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileMenuOpen" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div x-show="mobileMenuOpen" x-cloak x-transition.opacity.duration.150ms class="border-t border-[#E5DFD3] bg-white px-4 py-4 lg:hidden">
                <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1.5 text-sm font-medium text-[#3D524B]">
                    <a href="{{ route('home') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-xl px-3.5 py-2.5 {{ request()->routeIs('home') ? 'bg-[#1B6B54]/10 font-semibold text-[#1B6B54]' : 'hover:bg-[#FAF8F3]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('program') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-xl px-3.5 py-2.5 {{ request()->routeIs('program') ? 'bg-[#1B6B54]/10 font-semibold text-[#1B6B54]' : 'hover:bg-[#FAF8F3]' }}">
                        Program
                    </a>
                    <a href="{{ route('live-gps') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-xl px-3.5 py-2.5 {{ request()->routeIs('live-gps') ? 'bg-[#1B6B54]/10 font-semibold text-[#1B6B54]' : 'hover:bg-[#FAF8F3]' }}">
                        Cek Ongkos &amp; GPS
                    </a>
                    <a href="{{ route('testimoni') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-xl px-3.5 py-2.5 {{ request()->routeIs('testimoni') ? 'bg-[#1B6B54]/10 font-semibold text-[#1B6B54]' : 'hover:bg-[#FAF8F3]' }}">
                        Testimoni
                    </a>
                    <a href="{{ route('mentor.register') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-xl px-3.5 py-2.5 {{ request()->routeIs('mentor.register') ? 'bg-[#1B6B54]/10 font-semibold text-[#1B6B54]' : 'hover:bg-[#FAF8F3]' }}">
                        Mitra Mentor
                    </a>
                    <div class="mt-2 grid grid-cols-2 gap-2 border-t border-[#E5DFD3] pt-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="col-span-2 rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-4 py-2.5 text-center text-xs font-semibold text-[#0F2922]">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-4 py-2.5 text-center text-xs font-semibold text-[#0F2922]">
                                Masuk
                            </a>
                            <a href="{{ route('daftar') }}" wire:navigate @click="mobileMenuOpen = false" class="rounded-full bg-[#1B6B54] px-4 py-2.5 text-center text-xs font-semibold text-white">
                                Daftar Sekarang
                            </a>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        <main class="w-full">
            {{ $slot }}
        </main>

        <footer class="border-t border-[#E5DFD3] bg-white text-[#3D524B]">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="grid gap-10 lg:grid-cols-12">
                    <div class="space-y-4 lg:col-span-4">
                        <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-3">
                            <img
                                src="{{ asset('storage/logo_minimalis_prisma_a_bintang_akal_3e1769.jpg.jpeg') }}"
                                alt="Logo Bimbel Aqila"
                                class="size-10 rounded-xl border border-[#E5DFD3] object-cover"
                            />
                            <span class="font-display text-xl font-semibold text-[#0F2922]">
                                Bimbel <span class="text-[#1B6B54]">Aqila</span>
                            </span>
                        </a>
                        <p class="text-sm leading-relaxed text-[#3D524B]">
                            Bimbingan belajar privat (1-on-1) dan reguler untuk jenjang TK, SD, dan SMP di Kota Semarang dan Online. Mentor terkurasi, pantauan kedatangan langsung, dan rapor perkembangan PDF.
                        </p>
                    </div>

                    <div class="grid gap-8 sm:grid-cols-3 lg:col-span-8">
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0F2922]">Navigasi Cepat</h3>
                            <ul class="mt-4 space-y-2.5 text-sm">
                                <li><a href="{{ route('home') }}" wire:navigate class="transition hover:text-[#1B6B54]">Beranda</a></li>
                                <li><a href="{{ route('program') }}" wire:navigate class="transition hover:text-[#1B6B54]">Katalog Program</a></li>
                                <li><a href="{{ route('live-gps') }}" wire:navigate class="transition hover:text-[#1B6B54]">Cek Ongkos &amp; GPS</a></li>
                                <li><a href="{{ route('testimoni') }}" wire:navigate class="transition hover:text-[#1B6B54]">Testimoni Orang Tua</a></li>
                                <li><a href="{{ route('daftar') }}" wire:navigate class="transition hover:text-[#1B6B54]">Daftar Belajar</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0F2922]">Cakupan Semarang</h3>
                            <ul class="mt-4 space-y-2.5 text-sm">
                                <li>Tembalang &amp; Undip</li>
                                <li>Banyumanik &amp; Srondol</li>
                                <li>Pedurungan &amp; Tlogosari</li>
                                <li>Semarang Tengah &amp; Simpang Lima</li>
                                <li>Kelas Online Interaktif (Zoom)</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0F2922]">Kontak Admin</h3>
                            <ul class="mt-4 space-y-2.5 text-sm tabular-nums">
                                <li class="font-medium text-[#0F2922]">WA: 0895-0102-7334 (Bu Aisyah)</li>
                                <li>bimbinganbelajaraqila@gmail.com</li>
                                <li class="leading-relaxed">Jl. Taman Tlogomulyo No.2, Pedurungan Tengah, Semarang 50192</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-[#E5DFD3] pt-6 text-xs text-[#3D524B]">
                    <span>&copy; {{ date('Y') }} Bimbel Aqila Semarang. Seluruh hak cipta dilindungi.</span>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('mentor.register') }}" wire:navigate class="font-medium text-[#1B6B54] hover:underline">Daftar Jadi Mitra Mentor</a>
                        <a href="{{ route('login') }}" class="font-medium text-[#0F2922] hover:text-[#1B6B54]">Masuk Portal</a>
                        </div>
                </div>
            </div>
        </footer>

        @fluxScripts
    </body>
</html>
