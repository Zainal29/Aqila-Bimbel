<div class="bg-[#E9DFD0] py-14 sm:py-20" x-data="{ simStep: 1 }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-3 border-b border-[rgba(29,26,23,0.16)] pb-8">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#5A5147]">Cek Ongkos &amp; Pantauan Lokasi</span>
            <h1 class="font-display text-4xl leading-[1.06] text-[#1D1A17] sm:text-5xl">
                Simulasi Jarak Mentor &amp; <em class="italic">Transparansi</em> Biaya Transport
            </h1>
            <p class="text-sm leading-relaxed text-[#5A5147] sm:text-base">
                Pilih wilayah kecamatan Anda di Semarang untuk melihat ketersediaan mentor terdekat serta perkiraan ongkos perjalanan HomeVisit sebelum mendaftar.
            </p>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Panel Kontrol Pemilihan Lokasi & Simulasi Perjalanan --}}
            <div class="space-y-6 rounded-2xl border border-[rgba(29,26,23,0.16)] bg-[#F5EFE6] p-6 sm:p-7 lg:col-span-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-2xl text-[#1D1A17]">1. Pilih Wilayah Semarang</h2>
                    <span class="text-xs font-medium tabular-nums text-[#5A5147]">Titik: {{ $latitude }}, {{ $longitude }}</span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($zones as $zoneKey => $zone)
                        <button
                            type="button"
                            wire:click="selectZone('{{ $zoneKey }}')"
                            class="rounded-xl border p-4 text-left transition {{ $selectedZone === $zoneKey ? 'border-[#1D1A17] bg-[#E9DFD0]' : 'border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/45 hover:border-[#1D1A17]' }}"
                        >
                            <strong class="block text-sm font-semibold text-[#1D1A17]">{{ $zone['label'] }}</strong>
                            <span class="mt-1 block text-xs tabular-nums text-[#5A5147]">Estimasi rata-rata {{ number_format($zone['sample_km'], 1) }} km</span>
                        </button>
                    @endforeach
                </div>

                <div class="grid gap-3.5 sm:grid-cols-3">
                    <div>
                        <label for="gps-jenjang" class="mb-1.5 block text-xs font-semibold text-[#5A5147]">Jenjang</label>
                        <select id="gps-jenjang" wire:model="jenjang" wire:change="simulate" class="w-full rounded-xl border border-[rgba(29,26,23,0.2)] bg-[#E9DFD0] px-3 py-2.5 text-sm font-medium text-[#1D1A17]">
                            <option value="TK">TK</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                        </select>
                    </div>
                    <div>
                        <label for="gps-materi" class="mb-1.5 block text-xs font-semibold text-[#5A5147]">Mata Pelajaran</label>
                        <select id="gps-materi" wire:model="materi" wire:change="simulate" class="w-full rounded-xl border border-[rgba(29,26,23,0.2)] bg-[#E9DFD0] px-3 py-2.5 text-sm font-medium text-[#1D1A17]">
                            <option value="Calistung">Calistung</option>
                            <option value="Matematika">Matematika</option>
                            <option value="IPA">IPA</option>
                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                        </select>
                    </div>
                    <div>
                        <label for="gps-paket" class="mb-1.5 block text-xs font-semibold text-[#5A5147]">Paket Acuan</label>
                        <select id="gps-paket" wire:model="paketId" wire:change="simulate" class="w-full rounded-xl border border-[rgba(29,26,23,0.2)] bg-[#E9DFD0] px-3 py-2.5 text-sm font-medium text-[#1D1A17]">
                            <option value="0">Tarif Standar (Rp 5.000/km)</option>
                            @foreach ($pakets as $paket)
                                <option value="{{ $paket->id }}">{{ $paket->nama_paket }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Simulasi Status Perjalanan --}}
                <div class="border-t border-[rgba(29,26,23,0.14)] pt-5">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-[#1D1A17]">Simulasi Status Kedatangan Mentor</h3>
                        <span class="rounded-[99px] border border-[#1D1A17] px-3 py-1 text-xs font-semibold text-[#1D1A17]" x-text="simStep === 1 ? '1. Mentor Berangkat' : simStep === 2 ? '2. Dalam Perjalanan' : simStep === 3 ? '3. Tiba di Rumah' : '4. Sesi Selesai'">1. Mentor Berangkat</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <button type="button" @click="simStep = 1" :class="simStep === 1 ? 'border-[#1D1A17] bg-[#1D1A17] text-white' : 'border-[rgba(29,26,23,0.2)] bg-[#E9DFD0]/60 text-[#5A5147]'" class="rounded-[99px] border px-3 py-2 text-center text-xs font-semibold transition">1. Berangkat</button>
                        <button type="button" @click="simStep = 2" :class="simStep === 2 ? 'border-[#1D1A17] bg-[#1D1A17] text-white' : 'border-[rgba(29,26,23,0.2)] bg-[#E9DFD0]/60 text-[#5A5147]'" class="rounded-[99px] border px-3 py-2 text-center text-xs font-semibold transition">2. Di Jalan</button>
                        <button type="button" @click="simStep = 3" :class="simStep === 3 ? 'border-[#1D1A17] bg-[#1D1A17] text-white' : 'border-[rgba(29,26,23,0.2)] bg-[#E9DFD0]/60 text-[#5A5147]'" class="rounded-[99px] border px-3 py-2 text-center text-xs font-semibold transition">3. Tiba</button>
                        <button type="button" @click="simStep = 4" :class="simStep === 4 ? 'border-[#1D1A17] bg-[#1D1A17] text-white' : 'border-[rgba(29,26,23,0.2)] bg-[#E9DFD0]/60 text-[#5A5147]'" class="rounded-[99px] border px-3 py-2 text-center text-xs font-semibold transition">4. Selesai</button>
                    </div>
                </div>

                {{-- Daftar Mentor Terdekat --}}
                <div class="border-t border-[rgba(29,26,23,0.14)] pt-5">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#1D1A17]">Mentor Tersedia di Radius Wilayah Ini</h3>
                        <span wire:loading class="text-xs font-medium text-[#1D1A17]">Mencari mentor...</span>
                    </div>
                    <div class="space-y-2.5" wire:loading.class="opacity-60 transition-opacity">
                        @forelse ($matchedMentors as $item)
                            <div class="flex items-center justify-between rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/60 p-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full border border-[rgba(29,26,23,0.2)] bg-[#F5EFE6] text-xs font-bold text-[#1D1A17]">
                                        {{ strtoupper(substr($item['nama'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1D1A17]">{{ $item['nama'] }}</p>
                                        <p class="text-xs text-[#5A5147]">Jangkauan {{ $item['radius_km'] }} km &bull; Rating {{ $item['rating'] }}/5</p>
                                    </div>
                                </div>
                                <div class="text-right tabular-nums">
                                    <span class="block text-sm font-bold text-[#1D1A17]">{{ number_format($item['jarak_km'], 2) }} km</span>
                                    <span class="block text-xs text-[#5A5147]">Rp {{ number_format($item['ongkos_per_sesi'], 0, ',', '.') }}/sesi</span>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-[rgba(29,26,23,0.24)] bg-[#E9DFD0]/50 p-4 text-xs leading-relaxed text-[#5A5147]">
                                Belum ada mentor yang sedang online di titik koordinat ini. Anda tetap bisa mendaftar melalui antrean <strong class="text-[#1D1A17]">Daftar Tunggu</strong> agar Admin kami menjadwalkan mentor terdekat.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Peta Rute Interaktif & Rincian Transparansi Biaya + Keamanan --}}
            <div class="flex flex-col justify-between gap-6 rounded-2xl border border-[rgba(29,26,23,0.16)] bg-[#F5EFE6] p-6 sm:p-7 lg:col-span-6">
                <div class="space-y-5">
                    <h2 class="font-display text-2xl text-[#1D1A17]">2. Peta Rute &amp; Rincian Ongkos Transport</h2>

                    <div class="relative h-60 overflow-hidden rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]">
                        <svg viewBox="0 0 520 220" class="h-full w-full" fill="none" aria-label="Peta Rute Simulasi Semarang">
                            <defs>
                                <pattern id="live-gps-grid" width="24" height="24" patternUnits="userSpaceOnUse">
                                    <circle cx="2" cy="2" r="1" fill="rgba(29,26,23,0.16)" />
                                </pattern>
                            </defs>
                            <rect width="520" height="220" fill="url(#live-gps-grid)" />
                            <circle cx="280" cy="110" r="85" stroke="#1D1A17" stroke-width="1.2" stroke-dasharray="4 4" opacity="0.3" />
                            <circle cx="280" cy="110" r="46" stroke="#1D1A17" stroke-width="1.2" opacity="0.22" />
                            <path d="M 140 150 Q 210 125 280 110" stroke="#1D1A17" stroke-width="2.5"
                                :stroke-dasharray="simStep === 1 ? '60 300' : simStep === 2 ? '120 300' : '300 300'" />
                            <circle cx="140" cy="150" r="6.5" fill="#1D1A17" />
                            <circle cx="280" cy="110" r="7.5" fill="#1D1A17" />
                            <text x="295" y="108" font-size="11.5" fill="#1D1A17" font-weight="600">{{ $zones[$selectedZone]['label'] ?? 'Lokasi Siswa' }}</text>
                            <text x="90" y="172" font-size="11" fill="#5A5147" font-weight="600">Mentor Terdekat ({{ number_format($estimatedDistanceKm, 2) }} km)</text>
                        </svg>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3 tabular-nums">
                        <div class="rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/70 p-4">
                            <span class="block text-xs text-[#5A5147]">Jarak Terdekat</span>
                            <strong class="font-display mt-1 block text-2xl text-[#1D1A17]">{{ number_format($estimatedDistanceKm, 2) }} km</strong>
                        </div>
                        <div class="rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/70 p-4">
                            <span class="block text-xs text-[#5A5147]">Ongkos / Sesi</span>
                            <strong class="font-display mt-1 block text-2xl text-[#1D1A17]">Rp {{ number_format($estimatedFeePerSession, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/70 p-4">
                            <span class="block text-xs text-[#5A5147]">Total Transport Paket</span>
                            <strong class="font-display mt-1 block text-2xl text-[#1D1A17]">Rp {{ number_format($estimatedTotalTransport, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="space-y-2 rounded-xl border border-[rgba(29,26,23,0.16)] bg-[#E9DFD0]/55 p-4 text-xs leading-relaxed text-[#5A5147]">
                        <p class="font-semibold text-[#1D1A17]">Jaminan Keamanan Sesi HomeVisit</p>
                        <p>&#10003; Identitas, CV, dan Ijazah mentor telah diverifikasi penuh oleh tim Admin Bimbel Aqila.</p>
                        <p>&#10003; Lokasi mentor hanya dibagikan kepada orang tua saat status perjalanan aktif menuju rumah.</p>
                        <p>&#10003; Orang tua memiliki waktu 24 jam setelah sesi selesai untuk mengonfirmasi kehadiran atau melaporkan kendala.</p>
                    </div>
                </div>

                <a href="{{ route('daftar') }}" wire:navigate class="pill-btn inline-flex w-full items-center justify-center px-6 py-3.5 text-sm font-semibold">
                    Lanjut ke Form Pendaftaran &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
