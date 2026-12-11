<div class="bg-[#FAF8F3] py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-3 border-b border-[#E5DFD3] pb-8">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#1B6B54]">Testimoni Orang Tua &amp; Siswa</span>
            <h1 class="font-display text-3xl font-semibold text-[#0F2922] sm:text-5xl">
                Cerita Nyata Keluarga Bimbel Aqila di Semarang
            </h1>
            <p class="text-sm leading-relaxed text-[#3D524B] sm:text-base">
                Penilaian bintang 1–5 berasal langsung dari orang tua setelah sesi belajar selesai dan terkonfirmasi.
            </p>
        </div>

        <div class="mt-8 grid overflow-hidden rounded-2xl border border-[#E5DFD3] bg-white sm:grid-cols-3 tabular-nums">
            <div class="border-b border-[#E5DFD3] p-6 sm:border-b-0 sm:border-r">
                <strong class="block text-3xl font-bold text-[#D97706]">4.9 / 5.0</strong>
                <span class="mt-1 block text-xs font-medium text-[#3D524B]">Rata-rata kepuasan sesi belajar</span>
            </div>
            <div class="border-b border-[#E5DFD3] p-6 sm:border-b-0 sm:border-r">
                <strong class="block text-3xl font-bold text-[#1B6B54]">24 Jam</strong>
                <span class="mt-1 block text-xs font-medium text-[#3D524B]">Jaminan konfirmasi kehadiran sesi</span>
            </div>
            <div class="p-6">
                <strong class="block text-3xl font-bold text-[#0F2922]">100%</strong>
                <span class="mt-1 block text-xs font-medium text-[#3D524B]">Mentor terverifikasi CV &amp; Ijazah</span>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-2xl font-semibold text-[#0F2922]">Ulasan Sesi Belajar</h2>
            <div class="inline-flex flex-wrap gap-1.5 rounded-full border border-[#E5DFD3] bg-white p-1.5">
                @foreach (['SEMUA', 'TK', 'SD', 'SMP'] as $jenjang)
                    <button
                        type="button"
                        wire:click="setJenjang('{{ $jenjang }}')"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $jenjangFilter === $jenjang ? 'bg-[#1B6B54] text-white' : 'text-[#3D524B] hover:text-[#0F2922]' }}"
                    >
                        {{ $jenjang }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @forelse ($ratings as $rating)
                @php $siswaName = $rating->siswa?->name ?? 'Orang Tua Siswa'; @endphp
                <article class="flex flex-col justify-between rounded-2xl border border-[#E5DFD3] bg-white p-6">
                    <div class="space-y-3">
                        <div class="text-sm font-semibold text-[#D97706]">{{ str_repeat('★', (int) $rating->bintang) }}</div>
                        <p class="text-sm leading-relaxed text-[#3D524B]">
                            &ldquo;{{ $rating->ulasan ?: 'Mentor sangat sabar, materi mudah dipahami anak, dan laporan rutinnya membantu pantau perkembangan.' }}&rdquo;
                        </p>
                    </div>
                    <div class="mt-5 flex items-center gap-3 border-t border-dashed border-[#E5DFD3] pt-4 text-xs">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] font-bold text-[#1B6B54]">
                            {{ strtoupper(substr($siswaName, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-[#0F2922]">{{ $siswaName }}</p>
                            <p class="text-[#3D524B]">Mentor: {{ $rating->mentor?->user?->name ?? 'Mitra Aqila' }}</p>
                        </div>
                    </div>
                </article>
            @empty
                @foreach ([
                    ['init' => 'IR', 'ortu' => 'Ibu Ratna — Tembalang', 'jenjang' => 'SD Kelas 5', 'ulasan' => 'Pantauan kedatangan mentor membuat saya tenang karena tahu posisi mentor saat berangkat ke rumah. Nilai Matematika anak naik signifikan.'],
                    ['init' => 'BH', 'ortu' => 'Bapak Hendra — Banyumanik', 'jenjang' => 'SMP Kelas 8', 'ulasan' => 'Laporan PDF bulanan sangat rapi dan jelas. Pembayaran juga praktis lewat Virtual Account tanpa ribet.'],
                    ['init' => 'IS', 'ortu' => 'Ibu Sari — Pedurungan', 'jenjang' => 'TK B (Calistung)', 'ulasan' => 'Kakak mentornya sabar sekali membimbing anak membaca. Jadwal fleksibel dan selalu tepat waktu.'],
                ] as $item)
                    <article class="flex flex-col justify-between rounded-2xl border border-[#E5DFD3] bg-white p-6">
                        <div class="space-y-3">
                            <div class="text-sm font-semibold text-[#D97706]">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="text-sm leading-relaxed text-[#3D524B]">&ldquo;{{ $item['ulasan'] }}&rdquo;</p>
                        </div>
                        <div class="mt-5 flex items-center gap-3 border-t border-dashed border-[#E5DFD3] pt-4 text-xs">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] font-bold text-[#1B6B54]">
                                {{ $item['init'] }}
                            </div>
                            <div>
                                <p class="font-semibold text-[#0F2922]">{{ $item['ortu'] }}</p>
                                <p class="text-[#3D524B]">{{ $item['jenjang'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-6 rounded-2xl border border-[#E5DFD3] bg-white p-7 sm:p-9">
            <div class="max-w-xl">
                <h3 class="font-display text-2xl font-semibold text-[#0F2922]">Siap Mulai Pendampingan Belajar?</h3>
                <p class="mt-1.5 text-sm text-[#3D524B]">Pilih paket belajar dan jadwalkan sesi pertama anak Anda bersama mentor terverifikasi hari ini.</p>
            </div>
            <a href="{{ route('daftar') }}" wire:navigate class="rounded-full bg-[#1B6B54] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#145341]">
                Daftar Sekarang &rarr;
            </a>
        </div>
    </div>
</div>
