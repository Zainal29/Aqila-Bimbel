<div>
    <section class="aq-sec border-t-0 py-14 sm:py-16">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <span class="aq-eyebrow mb-3">Program Bimbel Aqila Semarang</span>
            <h1 class="m-0 max-w-[780px] text-[clamp(34px,4.2vw,60px)] font-medium leading-[1.03] tracking-[-0.04em] text-[var(--ink)]">
                Pilih jenjang &amp; metode belajar <em class="not-italic text-[var(--blue)]">sesuai kebutuhan anak.</em>
            </h1>
            <p class="mt-3.5 max-w-[560px] text-[15px] leading-[1.6] text-[var(--dim)]">
                Tersedia kelas Privat (1-on-1) dan Reguler (Kelompok Kecil) untuk jenjang TK, SD, dan SMP dengan layanan HomeVisit, Tempat Mentor, atau Online via Zoom.
            </p>
        </div>
    </section>

    <section id="katalog" class="aq-sec aq-sec-even py-14 sm:py-[72px]">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-9 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <span class="aq-eyebrow mb-2.5">Katalog Jenjang TK, SD &amp; SMP</span>
                    <h2 class="m-0 text-[clamp(26px,3.2vw,40px)] font-medium leading-[1.08] tracking-[-0.035em] text-[var(--ink)]">
                        Pilihan Paket Belajar Terstruktur
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex flex-wrap gap-1 rounded-full border border-[var(--line)] bg-[var(--surface)] p-[5px]">
                        @foreach (['SEMUA', 'TK', 'SD', 'SMP'] as $jenjang)
                            <button
                                type="button"
                                wire:click="setJenjang('{{ $jenjang }}')"
                                class="rounded-full px-4 py-1.5 text-xs font-medium transition {{ $jenjangFilter === $jenjang ? 'bg-[var(--blue)] text-zinc-950 font-semibold' : 'text-[var(--dim)] hover:text-[var(--ink)]' }}"
                            >
                                {{ $jenjang }}
                            </button>
                        @endforeach
                    </div>

                    <div class="inline-flex flex-wrap gap-1 rounded-full border border-[var(--line)] bg-[var(--surface)] p-[5px]">
                        @foreach (['SEMUA' => 'Semua Mode', 'HomeVisit' => 'Home Visit', 'TempatMentor' => 'Tempat Mentor', 'Online' => 'Online Zoom'] as $modeKey => $modeLabel)
                            <button
                                type="button"
                                wire:click="setMode('{{ $modeKey }}')"
                                class="rounded-full px-4 py-1.5 text-xs font-medium transition {{ $modeFilter === $modeKey ? 'bg-[var(--blue)] text-zinc-950 font-semibold' : 'text-[var(--dim)] hover:text-[var(--ink)]' }}"
                            >
                                {{ $modeLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div wire:loading.flex class="mb-6 items-center gap-2 text-xs text-[var(--blue)]">
                <span class="size-2 animate-ping rounded-full bg-current"></span>
                <span>Memuat katalog paket...</span>
            </div>

            <div class="grid gap-[18px] md:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-60 transition-opacity">
                @forelse ($pakets as $index => $paket)
                    @php $isFeatured = $index === 1; @endphp
                    <article class="relative flex flex-col justify-between rounded-[14px] border p-[26px] transition-colors {{ $isFeatured ? 'border-[var(--blue)] bg-[linear-gradient(180deg,rgba(56,189,248,0.09)_0%,var(--surface)_48%)]' : 'border-[var(--line)] bg-[var(--surface)] hover:border-[var(--blue-line)]' }}">
                        @if ($isFeatured)
                            <span class="absolute -top-[11px] right-[22px] rounded-full bg-[var(--blue)] px-3 py-1 text-[11px] font-semibold text-zinc-950">Paling Diminati</span>
                        @endif
                        <div>
                            <div class="flex items-center justify-between text-xs text-[var(--dim)]">
                                <span class="rounded-md border border-[var(--line)] bg-[var(--nav-pill-bg)] px-2.5 py-1 font-medium text-[var(--ink)]">
                                    {{ $paket->jenjang->value }} &bull; {{ $paket->metode_belajar->value }}
                                </span>
                                <span class="font-medium text-[var(--blue)]">{{ $paket->mode_layanan->label() }}</span>
                            </div>
                            <h3 class="mt-[18px] mb-2 text-xl font-medium tracking-[-0.02em] text-[var(--ink)]">{{ $paket->nama_paket }}</h3>
                            <ul class="mt-4 flex flex-col gap-2 text-[13px] text-[var(--dim)]">
                                <li class="flex items-center gap-2"><span class="font-semibold text-[var(--blue)]">&#10003;</span> {{ $paket->jumlah_pertemuan }}x Pertemuan Terjadwal</li>
                                <li class="flex items-center gap-2"><span class="font-semibold text-[var(--blue)]">&#10003;</span> Kapasitas maksimal {{ $paket->kapasitas_maksimal }} siswa</li>
                                <li class="flex items-center gap-2"><span class="font-semibold text-[var(--blue)]">&#10003;</span> Ongkos transport: Rp {{ number_format((float) $paket->tarif_transport_per_km, 0, ',', '.') }}/km (HomeVisit)</li>
                            </ul>
                        </div>

                        <div class="mt-[22px] flex items-center justify-between gap-3 border-t border-[var(--line)] pt-4 tabular-nums">
                            <div>
                                <span class="block text-[11px] text-[var(--dim)]">Biaya Paket</span>
                                <span class="text-[21px] font-semibold tracking-[-0.03em] {{ $isFeatured ? 'text-[var(--blue)]' : 'text-[var(--ink)]' }}">Rp {{ number_format((float) $paket->harga_paket, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('daftar', ['paket' => $paket->id]) }}" wire:navigate class="aq-btn-primary px-[18px] py-[11px] text-[13px]">
                                Daftar Paket
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-[14px] border border-dashed border-[var(--line)] bg-[var(--surface)] p-10 text-center text-sm text-[var(--dim)]">
                        Belum ada paket aktif yang sesuai filter saat ini. Silakan ubah filter jenjang atau mode layanan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="aq-sec py-14 sm:py-[72px]">
        <div class="relative z-[2] mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-[4vw]">
            <div class="mb-9">
                <span class="aq-eyebrow mb-2.5">Perbandingan Metode</span>
                <h2 class="m-0 text-[clamp(26px,3.2vw,40px)] font-medium leading-[1.08] tracking-[-0.035em] text-[var(--ink)]">
                    Privat (1-on-1) vs Reguler (Kelompok Kecil)
                </h2>
            </div>

            <div class="grid overflow-hidden rounded-[14px] border border-[var(--line)] bg-[var(--surface)] md:grid-cols-2">
                <div class="flex flex-col justify-between gap-[18px] border-b border-[var(--line)] p-7 md:border-b-0 md:border-r">
                    <span class="aq-num-badge tabular-nums">01</span>
                    <div>
                        <h3 class="m-0 text-[22px] font-medium tracking-[-0.02em] text-[var(--ink)]">Kelas Privat (1-on-1)</h3>
                        <p class="mt-2.5 text-sm leading-[1.6] text-[var(--dim)]">
                            Pendampingan penuh satu mentor untuk satu siswa. Bebas menentukan fokus materi, tersedia mode HomeVisit dengan Live GPS Tracking kedatangan mentor.
                        </p>
                    </div>
                </div>
                <div class="flex flex-col justify-between gap-[18px] p-7">
                    <span class="aq-num-badge tabular-nums">02</span>
                    <div>
                        <h3 class="m-0 text-[22px] font-medium tracking-[-0.02em] text-[var(--ink)]">Kelas Reguler (Kelompok Kecil)</h3>
                        <p class="mt-2.5 text-sm leading-[1.6] text-[var(--dim)]">
                            Belajar bersama maksimal 4–5 siswa sebaya di Tempat Mentor atau Online. Lebih hemat dengan tetap menjaga akses modul LMS dan rapor rutin.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
