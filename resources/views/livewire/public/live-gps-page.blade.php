<div class="bg-[#E9DFD0] py-14 sm:py-20" x-data="{ simStep: 1 }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-3 border-b border-[rgba(29,26,23,0.16)] pb-8">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#5A5147]">Cek Ongkos &amp; Pantauan Lokasi</span>
            <h1 class="font-display text-4xl leading-[1.06] text-[#1D1A17] sm:text-5xl">
                Simulasi Jarak Mentor &amp; <em class="italic">Transparansi</em> Biaya Transport
            </h1>
            <p class="text-sm leading-relaxed text-[#5A5147] sm:text-base">
                Pilih wilayah kecamatan, gunakan GPS perangkat Anda, atau klik langsung titik rumah di peta Semarang untuk melihat ketersediaan mentor terdekat serta perkiraan ongkos perjalanan HomeVisit.
            </p>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Panel Kontrol Pemilihan Lokasi & Simulasi Perjalanan --}}
            <div class="space-y-6 rounded-2xl border border-[rgba(29,26,23,0.16)] bg-[#F5EFE6] p-6 sm:p-7 lg:col-span-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-2xl text-[#1D1A17]">1. Pilih Wilayah / GPS Anda</h2>
                    <button
                        type="button"
                        id="btn-livegps-current"
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#1D1A17] bg-[#1D1A17] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:opacity-90"
                    >
                        <span>&#128205; Gunakan Lokasi GPS Saya</span>
                    </button>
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
                                Belum ada mentor yang sedang online di titik koordinat ini. Anda tetap bisa mendaftar agar Admin kami menjadwalkan mentor terdekat untuk Anda.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Peta Interaktif Leaflet & Rincian Ongkos --}}
            <div class="flex flex-col justify-between gap-6 rounded-2xl border border-[rgba(29,26,23,0.16)] bg-[#F5EFE6] p-6 sm:p-7 lg:col-span-6">
                <div class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-display text-2xl text-[#1D1A17]">2. Peta Lokasi &amp; Rincian Ongkos</h2>
                        <span class="rounded-md bg-[#E9DFD0] px-2.5 py-1 font-mono text-[11px] tabular-nums text-[#1D1A17]">
                            Pin: {{ number_format((float) $latitude, 5) }}, {{ number_format((float) $longitude, 5) }}
                        </span>
                    </div>

                    <div>
                        <div wire:ignore class="overflow-hidden rounded-xl border border-[rgba(29,26,23,0.2)]">
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                            <div id="livegps-interactive-map" class="h-64 w-full z-0"></div>
                            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                        </div>
                        <p id="livegps-status-text" class="mt-2 text-xs text-[#5A5147]">
                            Klik titik mana saja di peta atau geser pin untuk menghitung estimasi jarak &amp; biaya transport.
                        </p>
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

    <script>
        (function () {
            function initLiveGpsMap() {
                const mapEl = document.getElementById('livegps-interactive-map');
                if (!mapEl || mapEl.dataset.initialized || typeof L === 'undefined') return;
                mapEl.dataset.initialized = '1';

                const initialLat = parseFloat(@json($latitude)) || -7.0518;
                const initialLng = parseFloat(@json($longitude)) || 110.4391;

                const map = L.map('livegps-interactive-map').setView([initialLat, initialLng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
                marker.bindPopup('<strong>Titik Lokasi Pencarian</strong><br>Geser pin atau klik peta untuk cek ongkos.').openPopup();

                function syncCustomCoords(lat, lng) {
                    const statusEl = document.getElementById('livegps-status-text');
                    if (statusEl) statusEl.textContent = 'Menghitung jarak mentor & biaya transport...';

                    @this.call('setCustomLocation', lat, lng).then(() => {
                        if (statusEl) statusEl.textContent = 'Estimasi ongkos transport berhasil diperbarui sesuai titik pin.';
                    });
                }

                marker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    syncCustomCoords(pos.lat, pos.lng);
                });

                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                    syncCustomCoords(e.latlng.lat, e.latlng.lng);
                });

                window.addEventListener('live-gps-pin-moved', function (event) {
                    if (!event.detail) return;
                    const lat = parseFloat(event.detail.lat);
                    const lng = parseFloat(event.detail.lng);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        map.setView([lat, lng], 14);
                        marker.setLatLng([lat, lng]);
                    }
                });

                const gpsBtn = document.getElementById('btn-livegps-current');
                if (gpsBtn) {
                    gpsBtn.addEventListener('click', function () {
                        const statusEl = document.getElementById('livegps-status-text');
                        if (!navigator.geolocation) {
                            if (statusEl) statusEl.textContent = 'Browser tidak mendukung GPS otomatis. Silakan klik peta.';
                            return;
                        }
                        if (statusEl) statusEl.textContent = 'Mendeteksi lokasi GPS perangkat Anda...';

                        navigator.geolocation.getCurrentPosition(
                            function (position) {
                                const lat = position.coords.latitude;
                                const lng = position.coords.longitude;
                                map.setView([lat, lng], 15);
                                marker.setLatLng([lat, lng]);
                                syncCustomCoords(lat, lng);
                            },
                            function () {
                                if (statusEl) statusEl.textContent = 'Izin lokasi ditolak. Silakan klik langsung titik rumah Anda di peta.';
                            },
                            { enableHighAccuracy: true, timeout: 10000 }
                        );
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', initLiveGpsMap);
            document.addEventListener('livewire:navigated', initLiveGpsMap);
            setTimeout(initLiveGpsMap, 150);
        })();
    </script>
</div>