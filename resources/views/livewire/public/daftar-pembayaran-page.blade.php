<div class="bg-[#FAF8F3] py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Tab Pemilih Peran di Bagian Atas --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5DFD3] pb-6">
            <div class="space-y-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#1B6B54]">Formulir Pendaftaran</span>
                <h1 class="font-display text-3xl font-semibold text-[#0F2922] sm:text-4xl">
                    Pendaftaran Siswa &amp; Konfirmasi Jadwal
                </h1>
                <p class="text-sm text-[#3D524B]">
                    Jadwal sesi pertama minimal 12 jam dari waktu pendaftaran. Slot mentor diamankan selama 60 menit saat tagihan diterbitkan.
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

                @if ($isWaitingList)
                    <span class="inline-flex rounded-full bg-[#D97706]/15 px-3.5 py-1 text-xs font-semibold text-[#D97706]">
                        Masuk Antrean Daftar Tunggu
                    </span>
                    <h2 class="font-display mt-4 text-2xl font-semibold text-[#0F2922]">
                        Pendaftaran {{ $kodePendaftaran }} Tercatat
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#3D524B]">
                        Saat ini seluruh mentor di wilayah Anda sedang penuh pada jam tersebut. Tim Admin kami akan mencarikan mentor terdekat dan mengirimkan tautan pembayaran melalui WhatsApp.
                    </p>
                @else
                    <span class="inline-flex rounded-full bg-[#1B6B54]/12 px-3.5 py-1 text-xs font-semibold text-[#1B6B54]">
                        Slot Terkunci 60 Menit
                    </span>
                    <h2 class="font-display mt-4 text-2xl font-semibold text-[#0F2922]">
                        Tagihan Siap Dibayar &bull; {{ $kodePendaftaran }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#3D524B]">
                        Selesaikan pembayaran sebelum <strong class="text-[#0F2922]">{{ $expiresAtLabel }}</strong> agar akun portal orang tua otomatis aktif dan jadwal langsung diteruskan ke mentor pilihan.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if ($invoiceUrl)
                            <a href="{{ $invoiceUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#1B6B54] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#145341]">
                                <span>Lanjutkan ke Pembayaran</span>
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
                {{-- Kolom Kiri: Form Input --}}
                <div class="space-y-6 lg:col-span-7">
                    @if ($errorMessage)
                        <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-medium text-red-700">
                            {{ $errorMessage }}
                        </div>
                    @endif

                    {{-- Bagian 1: Paket & Jadwal --}}
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <h2 class="font-display text-lg font-semibold text-[#0F2922]">1. Pilih Paket, Mata Pelajaran &amp; Jadwal</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="paket_belajar_id" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Paket Belajar</label>
                                <select id="paket_belajar_id" wire:model.live="paket_belajar_id" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white">
                                    @foreach ($pakets as $paket)
                                        <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->jenjang->value }} - Rp {{ number_format((float) $paket->harga_paket, 0, ',', '.') }})</option>
                                    @endforeach
                                </select>
                                @error('paket_belajar_id') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="materi_dipilih" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Materi Dipilih</label>
                                <select id="materi_dipilih" wire:model.live="materi_dipilih" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white">
                                    @foreach ($materiOptions as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('materi_dipilih') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="waktu_mulai" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Jadwal Sesi Pertama (Minimal H-12 Jam)</label>
                                <input id="waktu_mulai" type="datetime-local" wire:model="waktu_mulai" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('waktu_mulai') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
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
                                <label for="email_ortu" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Email Orang Tua (Akses Portal)</label>
                                <input id="email_ortu" type="email" wire:model="email_ortu" placeholder="orangtua@example.com" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('email_ortu') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 3: Lokasi Rumah & Pilihan Mentor --}}
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-display text-lg font-semibold text-[#0F2922]">3. Alamat Rumah &amp; Pilihan Mentor</h2>
                            <span wire:loading wire:target="refreshCandidates,paket_belajar_id,materi_dipilih" class="text-xs font-medium text-[#1B6B54]">Mencari mentor...</span>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="alamat_siswa" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Alamat Lengkap Rumah</label>
                                <input id="alamat_siswa" type="text" wire:model="alamat_siswa" placeholder="Jl. Pandanaran No. 45, Semarang" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('alamat_siswa') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="latitude" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Koordinat Latitude</label>
                                <input id="latitude" type="text" wire:model.blur="latitude" wire:change="refreshCandidates" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm tabular-nums text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('latitude') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="longitude" class="mb-1.5 block text-xs font-semibold text-[#3D524B]">Koordinat Longitude</label>
                                <input id="longitude" type="text" wire:model.blur="longitude" wire:change="refreshCandidates" class="w-full rounded-xl border border-[#E5DFD3] bg-[#FAF8F3] px-3.5 py-2.5 text-sm tabular-nums text-[#0F2922] focus:border-[#1B6B54] focus:bg-white" />
                                @error('longitude') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if ($candidateMentors !== [])
                            <div class="mt-5">
                                <label class="mb-2 block text-xs font-semibold text-[#3D524B]">Mentor Tersedia di Wilayah Anda</label>
                                <div class="grid gap-2.5 sm:grid-cols-2">
                                    @foreach ($candidateMentors as $cand)
                                        <label class="flex cursor-pointer items-center justify-between rounded-xl border p-3.5 text-xs transition {{ $selected_mentor_id === $cand['id'] ? 'border-[#1B6B54] bg-[#1B6B54]/8' : 'border-[#E5DFD3] bg-[#FAF8F3] hover:border-[#1B6B54]' }}">
                                            <span class="flex items-center gap-2">
                                                <input type="radio" wire:model.live="selected_mentor_id" value="{{ $cand['id'] }}" class="text-[#1B6B54] focus:ring-[#1B6B54]" />
                                                <strong class="text-[#0F2922]">{{ $cand['nama'] }}</strong>
                                            </span>
                                            <span class="font-semibold tabular-nums text-[#1B6B54]">{{ number_format($cand['distance_km'], 2) }} km</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="mt-5 rounded-xl border border-dashed border-[#E5DFD3] bg-[#FAF8F3] p-4 text-xs leading-relaxed text-[#3D524B]">
                                Belum ada mentor yang sedang online di titik koordinat ini. Anda tetap dapat mengirim pendaftaran untuk masuk ke antrean <strong class="text-[#0F2922]">Daftar Tunggu</strong>.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan: Ringkasan Paket, Estimasi Biaya & Alur Konfirmasi Admin --}}
                <aside class="space-y-5 lg:col-span-5 lg:sticky lg:top-24">
                    <div class="rounded-2xl border border-[#E5DFD3] bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between border-b border-[#E5DFD3] pb-4">
                            <h2 class="font-display text-lg font-semibold text-[#0F2922]">Ringkasan Tagihan</h2>
                            <span class="rounded-full bg-[#1B6B54]/10 px-3 py-1 text-xs font-semibold text-[#1B6B54]">Pembayaran Resmi</span>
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
                                <span class="text-[#3D524B]">Biaya Kelas</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">Rp {{ number_format($hargaPaket, 0, ',', '.') }}</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Perkiraan Jarak</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">{{ number_format($estimatedDistanceKm, 2) }} km</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Estimasi Transport</span>
                                <strong class="font-semibold tabular-nums text-[#0F2922]">Rp {{ number_format($estimatedTransportTotal, 0, ',', '.') }}</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#3D524B]">Biaya Pendaftaran &amp; Modul</span>
                                <strong class="font-semibold text-[#1B6B54]">Gratis (Rp 0)</strong>
                            </div>
                        </div>

                        <div class="mt-4 flex items-baseline justify-between tabular-nums">
                            <span class="text-sm font-semibold text-[#3D524B]">Total Tagihan</span>
                            <strong class="text-2xl font-bold text-[#1B6B54]">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-[#1B6B54] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#145341] disabled:opacity-50">
                            <span wire:loading.remove wire:target="submit">Kunci Slot &amp; Buat Tagihan &rarr;</span>
                            <span wire:loading wire:target="submit">Memproses Pendaftaran...</span>
                        </button>

                        <a href="{{ route('program') }}" wire:navigate class="mt-3 inline-flex w-full items-center justify-center rounded-full border border-[#E5DFD3] bg-[#FAF8F3] px-5 py-2.5 text-xs font-semibold text-[#0F2922] transition hover:border-[#1B6B54]">
                            &larr; Ubah Paket Program
                        </a>
                    </div>

                    <div class="rounded-2xl border border-[#E5DFD3] bg-[#F4EFE6]/70 p-5 text-xs leading-relaxed text-[#3D524B]">
                        <p class="font-semibold text-[#0F2922]">Alur Konfirmasi Admin &amp; Penugasan Mentor</p>
                        <ol class="mt-2 list-decimal space-y-1.5 pl-4">
                            <li>Setelah tagihan dibayar, akun portal orang tua aktif otomatis.</li>
                            <li>Tim Admin dan sistem meneruskan jadwal ke mentor pilihan Anda (batas konfirmasi 30 menit).</li>
                            <li>Jika mentor berhalangan, Admin segera menugaskan mentor pengganti yang setara.</li>
                        </ol>
                    </div>
                </aside>
            </form>
        @endif
    </div>
</div>
