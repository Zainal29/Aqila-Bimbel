<div class="bg-[#FAF8F3] py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Header & Tab Peran --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5DFD3] pb-6">
            <div class="space-y-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1B6B54]">Formulir Pendaftaran</span>
                <h1 class="font-display text-3xl font-semibold text-[#0F2922] sm:text-4xl">
                    Pendaftaran Program Belajar
                </h1>
                <p class="text-sm text-[#3D524B]">
                    Pilih paket dan titik lokasi belajar di peta. Setelah pembayaran terkonfirmasi, Admin &amp; Mentor akan segera mengatur jadwal pertemuan terbaik.
                </p>
            </div>

            <div class="inline-flex rounded-full border border-[#E5DFD3] bg-white p-1.5">
                <span class="rounded-full bg-[#1B6B54] px-5 py-2 text-xs font-semibold text-white">
                    Pendaftaran Siswa Baru
                </span>
                <a href="{{ route('mentor.register') }}" wire:navigate class="rounded-full px-5 py-2 text-xs font-semibold text-[#3D524B] transition hover:text-[#0F2922]">
                    Pendaftaran Mitra Mentor
                </a>
            </div>
        </div>

        @if ($kodePendaftaran !== null)
            <div class="rounded-2xl border border-[#1B6B54]/30 bg-white p-8 shadow-xs">
                @if ($errorMessage)
                    <div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-medium text-red-700">
                        {{ $errorMessage }}
                    </div>
                @endif

                @if ($infoMessage)
                    <div class="mb-4 rounded-xl border border-[#1B6B54]/30 bg-[#1B6B54]/10 p-4 text-sm font-medium text-[#1B6B54]">
                        {{ $infoMessage }}
                    </div>
                @endif

                @if ($isManualPayment)
                    <span class="inline-flex rounded-full bg-[#D97706]/15 px-3.5 py-1 text-xs font-semibold text-[#D97706]">
                        Menunggu Konfirmasi Pembayaran Admin
                    </span>
                    <h2 class="font-display mt-4 text-2xl font-semibold text-[#0F2922]">
                        Pendaftaran Berhasil &bull; Kode: {{ $kodePendaftaran }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#3D524B]">
                        Total tagihan Anda sebesar <strong class="text-[#0F2922]">Rp {{ number_format($totalTagihanPreview, 0, ',', '.') }}</strong>. Silakan selesaikan pembayaran melalui transfer bank atau tunai di kantor Bimbel Aqila, lalu konfirmasikan ke Admin kami.
                    </p>

                    <div class="mt-5 grid max-w-2xl gap-3 rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] p-4 text-xs text-[#3D524B] sm:grid-cols-2">
                        <div>
                            <p class="font-semibold text-[#0F2922]">Transfer Bank (BCA / BRI / Mandiri)</p>
                            <p class="mt-1">Rekening Resmi Bimbel Aqila Semarang (Konfirmasi nomor rekening via WhatsApp Admin).</p>
                        </div>
                        <div>
                            <p class="font-semibold text-[#0F2922]">Pembayaran Tunai di Kantor</p>
                            <p class="mt-1">Sebutkan kode pendaftaran <strong class="font-mono text-[#0F2922]">{{ $kodePendaftaran }}</strong> kepada staf admin.</p>
                        </div>
                    </div>

                    @php
                        $waText = rawurlencode("Halo Admin Bimbel Aqila, saya telah mendaftar dengan kode *{$kodePendaftaran}* atas nama siswa *{$nama_siswa}* (Total Rp " . number_format($totalTagihanPreview, 0, ',', '.') . '). Mohon konfirmasi pembayaran dan penjadwalan kelas.');
                    @endphp

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a
                            href="https://wa.me/{{ $adminWaNumber }}?text={{ $waText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B6B54] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#145341]"
                        >
                            <span>Kirim Bukti &amp; Konfirmasi via WhatsApp Admin</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-5 py-3 text-xs font-semibold text-[#0F2922] hover:border-[#1B6B54]">
                            Kembali ke Beranda
                        </a>
                    </div>
                @else
                    <span class="inline-flex rounded-full bg-[#1B6B54]/12 px-3.5 py-1 text-xs font-semibold text-[#1B6B54]">
                        Invoice Otomatis Xendit Siap Dibayar
                    </span>
                    <h2 class="font-display mt-4 text-2xl font-semibold text-[#0F2922]">
                        Tagihan Siap Dibayar &bull; {{ $kodePendaftaran }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#3D524B]">
                        Selesaikan pembayaran online sebelum <strong class="text-[#0F2922]">{{ $expiresAtLabel }}</strong> agar akun portal orang tua otomatis aktif dan Admin segera menjadwalkan mentor untuk Anda.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if ($invoiceUrl)
                            <a href="{{ $invoiceUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#1B6B54] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#145341]">
                                <span>Bayar Sekarang via Xendit</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        <button type="button" wire:click="regenerateInvoice" wire:loading.attr="disabled" class="inline-flex items-center gap-2 rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-5 py-3 text-xs font-semibold text-[#0F2922] transition hover:border-[#1B6B54] disabled:opacity-50">
                            <span wire:loading.remove wire:target="regenerateInvoice">Buat Ulang Invoice (Maks. 3x/Jam)</span>
                            <span wire:loading wire:target="regenerateInvoice">Menerbitkan Ulang...</span>
                        </button>
                    </div>
                @endif
            </div>
        @else
            <form wire:submit="submit" class="grid items-start gap-8 lg:grid-cols-12">
                {{-- Kolom Kiri: Form Input Simpel --}}
                <div class="space-y-6 lg:col-span-7">
                    @if ($errorMessage)
                        <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-medium text-red-700">
                            {{ $errorMessage }}
                        </div>
                    @endif

                    {{-- Bagian 1: Pilih Paket & Mata Pelajaran --}}
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <h2 class="font-display text-lg font-semibold text-[#0F2922]">1. Pilih Paket &amp; Mata Pelajaran</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="paket_belajar_id" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Paket Belajar</label>
                                <select id="paket_belajar_id" wire:model.live="paket_belajar_id" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white">
                                    @foreach ($pakets as $paket)
                                        <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->jenjang->value }} &bull; {{ $paket->mode_layanan->value }})</option>
                                    @endforeach
                                </select>
                                @error('paket_belajar_id') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="materi_dipilih" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Mata Pelajaran</label>
                                <select id="materi_dipilih" wire:model.live="materi_dipilih" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white">
                                    @foreach ($materiOptions as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('materi_dipilih') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Biodata Siswa & Orang Tua --}}
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <h2 class="font-display text-lg font-semibold text-[#0F2922]">2. Data Siswa &amp; Orang Tua</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="nama_siswa" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Nama Lengkap Siswa</label>
                                <input id="nama_siswa" type="text" wire:model="nama_siswa" placeholder="Contoh: Naufal Pratama" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('nama_siswa') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="nama_ortu" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Nama Orang Tua / Wali</label>
                                <input id="nama_ortu" type="text" wire:model="nama_ortu" placeholder="Contoh: Ibu Ratna" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('nama_ortu') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="no_wa_ortu" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">No. WhatsApp Orang Tua</label>
                                <input id="no_wa_ortu" type="text" wire:model="no_wa_ortu" placeholder="081234567890" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('no_wa_ortu') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email_ortu" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Email Orang Tua (Login Portal)</label>
                                <input id="email_ortu" type="email" wire:model="email_ortu" placeholder="orangtua@example.com" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('email_ortu') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 3: Pinpoint Lokasi Rumah di Peta & Metode Pembayaran --}}
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-display text-lg font-semibold text-[#0F2922]">3. Lokasi Belajar &amp; Metode Pembayaran</h2>
                            <span class="rounded-full bg-[#1B6B54]/10 px-2.5 py-0.5 text-[11px] font-semibold text-[#1B6B54]">
                                {{ $availableMentorsCount }} Mentor Terdekat Tersedia
                            </span>
                        </div>

                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="alamat_siswa" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Alamat Lengkap Rumah / Patokan</label>
                                <input id="alamat_siswa" type="text" wire:model="alamat_siswa" placeholder="Jl. Pandanaran No. 45, Semarang (Dekat Simpang Lima)" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('alamat_siswa') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            {{-- Peta Interaktif Leaflet OSM --}}
                            <div>
                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-[#3D524B]">
                                        Klik atau geser pin di peta untuk menandai titik rumah Anda:
                                    </span>
                                    <button
                                        type="button"
                                        id="btn-use-current-gps"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-[#1B6B54]/40 bg-[#1B6B54]/10 px-3 py-1 text-[11px] font-semibold text-[#1B6B54] transition hover:bg-[#1B6B54] hover:text-white"
                                    >
                                        <span>&#128205; Gunakan Lokasi GPS Saya</span>
                                    </button>
                                </div>

                                <div wire:ignore class="overflow-hidden rounded-xl border border-[#E5DFD3]">
                                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                                    <div id="parent-location-map" class="h-64 w-full z-0"></div>
                                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#3D524B]">
                                    <span id="gps-status-text">Geser pin biru atau klik area rumah pada peta Semarang.</span>
                                    <span class="rounded-md bg-[#FAF8F3] px-2 py-0.5 font-mono tabular-nums text-[#0F2922]">
                                        Pin: {{ number_format((float) $latitude, 5) }}, {{ number_format((float) $longitude, 5) }}
                                    </span>
                                </div>

                                @error('latitude') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                                @error('longitude') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <label class="mb-2 block text-xs font-semibold text-[#3D524B]">Pilih Metode Pembayaran</label>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border p-3.5 text-xs transition {{ $payment_mode === 'manual' ? 'border-[#1B6B54] bg-[#1B6B54]/8' : 'border-[#E5DFD3] bg-[#FAF8F3]' }}">
                                    <input type="radio" wire:model.live="payment_mode" value="manual" class="mt-0.5 text-[#1B6B54] focus:ring-[#1B6B54]" />
                                    <span>
                                        <strong class="block text-[#0F2922]">Tunai / Transfer Manual</strong>
                                        <span class="text-[#3D524B]">Bayar via transfer bank / di kantor &amp; konfirmasi Admin.</span>
                                    </span>
                                </label>

                                <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border p-3.5 text-xs transition {{ $payment_mode === 'xendit' ? 'border-[#1B6B54] bg-[#1B6B54]/8' : 'border-[#E5DFD3] bg-[#FAF8F3]' }}">
                                    <input type="radio" wire:model.live="payment_mode" value="xendit" class="mt-0.5 text-[#1B6B54] focus:ring-[#1B6B54]" />
                                    <span>
                                        <strong class="block text-[#0F2922]">Otomatis Online (Xendit)</strong>
                                        <span class="text-[#3D524B]">QRIS, Virtual Account Bank, atau E-Wallet otomatis.</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Ringkasan Tagihan --}}
                <aside class="space-y-5 lg:col-span-5 lg:sticky lg:top-24">
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between border-b border-[#E5DFD3] pb-4">
                            <h2 class="font-display text-lg font-semibold text-[#0F2922]">Ringkasan Tagihan</h2>
                            <span class="rounded-full bg-[#1B6B54]/10 px-3 py-1 text-xs font-semibold text-[#1B6B54]">Transparan</span>
                        </div>

                        @php
                            $hargaPaket = $selectedPaket ? (float) $selectedPaket->harga_paket : 0.0;
                            $totalTagihan = $hargaPaket + $estimatedTransportTotal;
                        @endphp

                        <div class="mt-4 space-y-3 border-b border-dashed border-[#E5DFD3] pb-4 text-sm">
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Paket Terpilih</span>
                                <strong class="text-right font-semibold text-[#0F2922]">{{ $selectedPaket?->nama_paket ?? '-' }}</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Biaya Kelas ({{ $selectedPaket?->jumlah_pertemuan ?? 0 }} Sesi)</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">Rp {{ number_format($hargaPaket, 0, ',', '.') }}</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Estimasi Jarak Terdekat</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">{{ number_format($estimatedDistanceKm, 2) }} km</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Estimasi Transport</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">Rp {{ number_format($estimatedTransportTotal, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        <div class="mt-4 flex items-baseline justify-between tabular-nums">
                            <span class="text-sm font-semibold text-[#3D524B]">Total Tagihan</span>
                            <strong class="text-2xl font-bold text-[#1B6B54]">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-[#1B6B54] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#145341] disabled:opacity-50">
                            <span wire:loading.remove wire:target="submit">Daftar &amp; Buat Tagihan &rarr;</span>
                            <span wire:loading wire:target="submit">Memproses Pendaftaran...</span>
                        </button>

                        <a href="{{ route('program') }}" wire:navigate class="mt-3 inline-flex w-full items-center justify-center rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-5 py-2.5 text-xs font-semibold text-[#0F2922] transition hover:border-[#1B6B54]">
                            &larr; Ubah Paket Program
                        </a>
                    </div>

                    <div class="rounded-2xl border border-[#E5DFD3] bg-[#F4EFE6]/70 p-5 text-xs leading-relaxed text-[#3D524B]">
                        <p class="font-semibold text-[#0F2922]">Langkah Setelah Mendaftar</p>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-4">
                            <li>Selesaikan pembayaran (Manual Admin atau Otomatis Xendit).</li>
                            <li>Akun portal belajar orang tua otomatis aktif.</li>
                            <li>Admin &amp; Mentor menghubungi Anda untuk menyepakati jadwal pertemuan pertama.</li>
                        </ol>
                    </div>
                </aside>
            </form>

            {{-- Inisialisasi Peta Pinpoint Orang Tua --}}
            <script>
                (function () {
                    function initParentLocationMap() {
                        const mapEl = document.getElementById('parent-location-map');
                        if (!mapEl || mapEl.dataset.initialized || typeof L === 'undefined') return;
                        mapEl.dataset.initialized = '1';

                        const initialLat = parseFloat(@json($latitude)) || -6.9932;
                        const initialLng = parseFloat(@json($longitude)) || 110.4203;

                        const map = L.map('parent-location-map').setView([initialLat, initialLng], 14);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap'
                        }).addTo(map);

                        const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
                        marker.bindPopup('<strong>Lokasi Rumah Siswa</strong><br>Geser pin atau klik peta untuk memindahkan.').openPopup();

                        function syncToLivewire(lat, lng) {
                            const statusEl = document.getElementById('gps-status-text');
                            if (statusEl) {
                                statusEl.textContent = 'Menghitung jarak & ongkos transport...';
                            }
                            @this.call('setCoordinates', lat, lng).then(() => {
                                if (statusEl) {
                                    statusEl.textContent = 'Titik lokasi berhasil diperbarui.';
                                }
                            });
                        }

                        marker.on('dragend', function (e) {
                            const pos = e.target.getLatLng();
                            syncToLivewire(pos.lat, pos.lng);
                        });

                        map.on('click', function (e) {
                            marker.setLatLng(e.latlng);
                            syncToLivewire(e.latlng.lat, e.latlng.lng);
                        });

                        const gpsBtn = document.getElementById('btn-use-current-gps');
                        if (gpsBtn) {
                            gpsBtn.addEventListener('click', function () {
                                const statusEl = document.getElementById('gps-status-text');
                                if (!navigator.geolocation) {
                                    if (statusEl) statusEl.textContent = 'Browser tidak mendukung GPS otomatis. Silakan klik peta.';
                                    return;
                                }
                                if (statusEl) statusEl.textContent = 'Mendeteksi lokasi GPS perangkat Anda...';

                                navigator.geolocation.getCurrentPosition(
                                    function (position) {
                                        const lat = position.coords.latitude;
                                        const lng = position.coords.longitude;
                                        map.setView([lat, lng], 16);
                                        marker.setLatLng([lat, lng]);
                                        syncToLivewire(lat, lng);
                                    },
                                    function () {
                                        if (statusEl) statusEl.textContent = 'Izin lokasi ditolak. Silakan klik langsung titik rumah Anda di peta.';
                                    },
                                    { enableHighAccuracy: true, timeout: 10000 }
                                );
                            });
                        }
                    }

                    document.addEventListener('DOMContentLoaded', initParentLocationMap);
                    document.addEventListener('livewire:navigated', initParentLocationMap);
                    setTimeout(initParentLocationMap, 150);
                })();
            </script>
        @endif
    </div>
</div>