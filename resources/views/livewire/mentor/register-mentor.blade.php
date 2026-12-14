<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
    <div class="mb-8 space-y-3">
        <span class="inline-flex items-center gap-2 rounded-full border border-[var(--line)] bg-[var(--surface)] px-3 py-1 text-xs font-medium text-[var(--blue)]">
            Rekrutmen Mitra Pengajar
        </span>
        <h1 class="font-[var(--serif)] text-3xl font-bold tracking-tight text-[var(--ink)] sm:text-4xl">
            Bergabung sebagai Mitra Pengajar Bimbel Aqila
        </h1>
        <p class="max-w-2xl text-sm leading-relaxed text-[var(--dim)]">
            Lengkapi profil keahlian, tandai titik lokasi domisili Anda di peta, serta unggah CV dan Ijazah. Tim Admin kami akan memverifikasi dokumen sebelum akun Anda aktif menerima order mengajar.
        </p>
    </div>

    <form wire:submit="submit" class="space-y-8 rounded-[24px] border border-[var(--line)] bg-[var(--surface)] p-6 sm:p-8">
        {{-- Bagian 1: Akun & Kontak --}}
        <div class="space-y-4">
            <h2 class="border-b border-[var(--line)] pb-2 text-base font-semibold text-[var(--ink)]">
                1. Informasi Akun &amp; Kontak
            </h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Nama Lengkap</label>
                    <input id="name" type="text" wire:model="name" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" placeholder="Contoh: Rina Kartika, S.Pd" />
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_wa" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Nomor WhatsApp Aktif</label>
                    <input id="no_wa" type="text" wire:model="no_wa" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" placeholder="081234567890" />
                    @error('no_wa') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Email</label>
                    <input id="email" type="email" wire:model="email" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" placeholder="nama@email.com" />
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Kata Sandi</label>
                    <input id="password" type="password" wire:model="password" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" />
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" />
                </div>
            </div>
        </div>

        {{-- Bagian 2: Keahlian & Mode Layanan --}}
        <div class="space-y-4">
            <h2 class="border-b border-[var(--line)] pb-2 text-base font-semibold text-[var(--ink)]">
                2. Keahlian Mengajar &amp; Layanan
            </h2>

            <div>
                <span class="mb-2 block text-xs font-medium text-[var(--dim)]">Materi yang Dikuasai</span>
                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                    @foreach ($materiOptions as $materi)
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3 py-2 text-xs text-[var(--ink)]">
                            <input type="checkbox" wire:model="keahlian_materi" value="{{ $materi }}" class="rounded border-[var(--line)] text-[var(--blue)] focus:ring-[var(--blue)]" />
                            <span>{{ $materi }}</span>
                        </label>
                    @endforeach
                </div>
                @error('keahlian_materi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <span class="mb-2 block text-xs font-medium text-[var(--dim)]">Jenjang Ajar</span>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($jenjangOptions as $jenjang)
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2 text-xs text-[var(--ink)]">
                                <input type="checkbox" wire:model="jenjang_ajar" value="{{ $jenjang }}" class="rounded border-[var(--line)] text-[var(--blue)] focus:ring-[var(--blue)]" />
                                <span>{{ $jenjang }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('jenjang_ajar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <span class="mb-2 block text-xs font-medium text-[var(--dim)]">Mode Layanan</span>
                    <div class="space-y-2">
                        @foreach ($modeOptions as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3 py-2 text-xs text-[var(--ink)]">
                                <input type="checkbox" wire:model="mode_layanan" value="{{ $value }}" class="rounded border-[var(--line)] text-[var(--blue)] focus:ring-[var(--blue)]" />
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('mode_layanan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Bagian 3: Lokasi & Radius Layanan (Interactive Map Picker) --}}
        <div class="space-y-4">
            <h2 class="border-b border-[var(--line)] pb-2 text-base font-semibold text-[var(--ink)]">
                3. Lokasi Domisili &amp; Radius Layanan
            </h2>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="alamat_lengkap" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Alamat Lengkap Basecamp / Domisili</label>
                    <input id="alamat_lengkap" type="text" wire:model="alamat_lengkap" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] focus:border-[var(--blue)] focus:outline-none" placeholder="Jl. Tlogosari Raya No. 12, Semarang" />
                    @error('alamat_lengkap') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="radius_km" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Radius Jangkauan (km)</label>
                    <input id="radius_km" type="number" min="1" max="100" wire:model.live="radius_km" oninput="window.updateMentorRadiusCircle && window.updateMentorRadiusCircle(this.value)" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3.5 py-2.5 text-sm text-[var(--ink)] tabular-nums focus:border-[var(--blue)] focus:outline-none" />
                    @error('radius_km') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-medium text-[var(--dim)]">
                        Klik peta atau geser pin untuk menentukan titik awal keberangkatan mengajar:
                    </span>
                    <button
                        type="button"
                        id="btn-mentor-gps"
                        class="inline-flex items-center gap-1.5 rounded-full border border-[var(--blue)]/40 bg-[var(--blue-soft)] px-3 py-1 text-[11px] font-semibold text-[var(--blue)] transition hover:opacity-90"
                    >
                        <span>&#128205; Gunakan Lokasi GPS Saya</span>
                    </button>
                </div>

                <div wire:ignore class="overflow-hidden rounded-xl border border-[var(--line)]">
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                    <div id="mentor-location-map" class="h-64 w-full z-0"></div>
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                </div>

                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[var(--dim)]">
                    <span id="mentor-gps-status">Lingkaran biru menunjukkan radius jangkauan ({{ $radius_km }} km) dari titik Anda.</span>
                    <span class="rounded-md bg-[var(--surface-2)] px-2 py-0.5 font-mono tabular-nums text-[var(--ink)]">
                        Pin: {{ number_format((float) $latitude, 5) }}, {{ number_format((float) $longitude, 5) }}
                    </span>
                </div>

                @error('latitude') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @error('longitude') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Bagian 4: Dokumen Privat --}}
        <div class="space-y-4">
            <h2 class="border-b border-[var(--line)] pb-2 text-base font-semibold text-[var(--ink)]">
                4. Dokumen Verifikasi (Disimpan Terenkripsi &amp; Privat)
            </h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="cv_file" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Curriculum Vitae (PDF/JPG/PNG, maks 5MB)</label>
                    <input id="cv_file" type="file" wire:model="cv_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3 py-2 text-xs text-[var(--ink)] file:mr-3 file:rounded-lg file:border-0 file:bg-[var(--blue-soft)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[var(--blue)]" />
                    @error('cv_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="ijazah_file" class="mb-1.5 block text-xs font-medium text-[var(--dim)]">Ijazah Terakhir (PDF/JPG/PNG, maks 5MB)</label>
                    <input id="ijazah_file" type="file" wire:model="ijazah_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full rounded-xl border border-[var(--line)] bg-[var(--surface-2)] px-3 py-2 text-xs text-[var(--ink)] file:mr-3 file:rounded-lg file:border-0 file:bg-[var(--blue-soft)] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[var(--blue)]" />
                    @error('ijazah_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Turnstile --}}
        @if (filled(config('services.turnstile.site_key')))
            <div wire:ignore>
                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-callback="onTurnstileSuccess"></div>
            </div>
            @push('head')
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                <script>
                    window.onTurnstileSuccess = function (token) {
                        @this.set('turnstile_token', token);
                    };
                </script>
            @endpush
        @endif
        @error('turnstile_token') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

        <div class="flex flex-col-reverse items-stretch justify-between gap-3 pt-2 sm:flex-row sm:items-center">
            <a href="{{ route('login') }}" class="text-center text-xs text-[var(--dim)] hover:text-[var(--blue)]">
                Sudah punya akun mitra? Masuk di sini
            </a>
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="btn-dark px-6 py-3 text-sm disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="submit">Kirim Pendaftaran Mitra</span>
                <span wire:loading wire:target="submit">Mengunggah &amp; Memproses...</span>
            </button>
        </div>
    </form>

    <script>
        (function () {
            function initMentorLocationMap() {
                const mapEl = document.getElementById('mentor-location-map');
                if (!mapEl || mapEl.dataset.initialized || typeof L === 'undefined') return;
                mapEl.dataset.initialized = '1';

                const initialLat = parseFloat(@json($latitude)) || -6.9932;
                const initialLng = parseFloat(@json($longitude)) || 110.4203;
                const initialRadiusKm = parseInt(@json($radius_km), 10) || 10;

                const map = L.map('mentor-location-map').setView([initialLat, initialLng], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const mentorPinIcon = L.divIcon({
                    className: '',
                    html: '<div style="width:28px;height:28px;border-radius:9999px;background:#0ea5e9;border:3px solid #ffffff;box-shadow:0 4px 12px rgba(14,165,233,0.65);display:flex;align-items:center;justify-content:center;"><div style="width:8px;height:8px;border-radius:9999px;background:#ffffff;"></div></div>',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });
                const marker = L.marker([initialLat, initialLng], { draggable: true, icon: mentorPinIcon }).addTo(map);
                const radiusCircle = L.circle([initialLat, initialLng], {
                    color: '#38bdf8',
                    fillColor: '#38bdf8',
                    fillOpacity: 0.14,
                    radius: initialRadiusKm * 1000
                }).addTo(map);

                window.updateMentorRadiusCircle = function (km) {
                    const parsed = parseFloat(km);
                    if (!isNaN(parsed) && parsed > 0) {
                        radiusCircle.setRadius(parsed * 1000);
                    }
                };

                function syncMentorCoords(lat, lng) {
                    radiusCircle.setLatLng([lat, lng]);
                    const statusEl = document.getElementById('mentor-gps-status');
                    if (statusEl) statusEl.textContent = 'Menyimpan titik lokasi domisili...';

                    @this.call('setCoordinates', lat, lng).then(() => {
                        if (statusEl) statusEl.textContent = 'Titik lokasi & radius layanan berhasil diperbarui.';
                    });
                }

                marker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    syncMentorCoords(pos.lat, pos.lng);
                });

                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                    syncMentorCoords(e.latlng.lat, e.latlng.lng);
                });

                const gpsBtn = document.getElementById('btn-mentor-gps');
                if (gpsBtn) {
                    gpsBtn.addEventListener('click', function () {
                        const statusEl = document.getElementById('mentor-gps-status');
                        if (!navigator.geolocation) {
                            if (statusEl) statusEl.textContent = 'Browser tidak mendukung GPS otomatis. Silakan klik peta.';
                            return;
                        }
                        if (statusEl) statusEl.textContent = 'Mendeteksi lokasi GPS perangkat Anda...';

                        navigator.geolocation.getCurrentPosition(
                            function (position) {
                                const lat = position.coords.latitude;
                                const lng = position.coords.longitude;
                                map.setView([lat, lng], 14);
                                marker.setLatLng([lat, lng]);
                                syncMentorCoords(lat, lng);
                            },
                            function () {
                                if (statusEl) statusEl.textContent = 'Izin lokasi ditolak. Silakan klik langsung titik Anda di peta.';
                            },
                            { enableHighAccuracy: true, timeout: 10000 }
                        );
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', initMentorLocationMap);
            document.addEventListener('livewire:navigated', initMentorLocationMap);
            setTimeout(initMentorLocationMap, 150);
        })();
    </script>
</div>
