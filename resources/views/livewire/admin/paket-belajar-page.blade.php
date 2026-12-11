<div class="mx-auto max-w-7xl space-y-6 p-6 text-zinc-100">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-800 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400">Master Data Akademik</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#f2efe9]">Manajemen Paket Belajar</h1>
            <p class="mt-1 text-xs text-zinc-400">Kelola daftar harga, jenjang, kuota pertemuan, dan tarif transport per kilometer yang tampil di halaman pendaftaran.</p>
        </div>
    </div>

    @if ($feedbackMessage)
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-300">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-300">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Form Tambah / Edit Paket --}}
        <form wire:submit="save" class="space-y-4 rounded-2xl border border-zinc-800 bg-[#121215] p-5 lg:col-span-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-[#f2efe9]">
                    {{ $editingId ? 'Edit Paket Belajar' : 'Tambah Paket Baru' }}
                </h2>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="text-xs font-medium text-amber-400 hover:underline">
                        Batal Edit
                    </button>
                @endif
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-zinc-300">Nama Paket</label>
                <input type="text" wire:model="nama_paket" placeholder="Contoh: Privat SD 8 Pertemuan" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100" />
                @error('nama_paket') <span class="mt-1 block text-xs text-rose-400">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Jenjang</label>
                    <select wire:model="jenjang" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100">
                        @foreach ($jenjangOptions as $opt)
                            <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Metode Belajar</label>
                    <select wire:model.live="metode_belajar" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100">
                        @foreach ($metodeOptions as $opt)
                            <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-zinc-300">Mode Layanan</label>
                <select wire:model.live="mode_layanan" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100">
                    @foreach ($modeOptions as $opt)
                        <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Jumlah Pertemuan</label>
                    <input type="number" min="1" max="100" wire:model="jumlah_pertemuan" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100" />
                    @error('jumlah_pertemuan') <span class="mt-1 block text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Kapasitas Siswa</label>
                    <input type="number" min="1" max="20" wire:model="kapasitas_maksimal" @disabled($metode_belajar === 'Privat') class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100 disabled:opacity-50" />
                    @error('kapasitas_maksimal') <span class="mt-1 block text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Harga Paket (Rp)</label>
                    <input type="number" min="0" step="1000" wire:model="harga_paket" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100" />
                    @error('harga_paket') <span class="mt-1 block text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-zinc-300">Transport / km (Rp)</label>
                    <input type="number" min="0" step="500" wire:model="tarif_transport_per_km" @disabled($mode_layanan === 'Online') class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100 disabled:opacity-50" />
                    @error('tarif_transport_per_km') <span class="mt-1 block text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>
            </div>

            <label class="flex items-center gap-2 pt-1 text-xs text-zinc-300">
                <input type="checkbox" wire:model="is_active" class="rounded border-zinc-700 bg-zinc-900 text-emerald-500" />
                <span>Tampilkan paket ini di formulir pendaftaran publik</span>
            </label>

            <button type="submit" class="w-full rounded-lg bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-zinc-950 transition hover:bg-emerald-400">
                {{ $editingId ? 'Simpan Perubahan Paket' : '+ Tambah Paket Belajar' }}
            </button>
        </form>

        {{-- Tabel Daftar Paket --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-[#121215] lg:col-span-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-zinc-800 bg-zinc-900/70 text-[11px] uppercase tracking-wider text-zinc-400">
                        <tr>
                            <th class="px-4 py-3">Paket &amp; Jenjang</th>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Harga &amp; Transport</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/80">
                        @forelse ($pakets as $paket)
                            <tr class="hover:bg-zinc-900/40">
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-white">{{ $paket->nama_paket }}</p>
                                    <p class="mt-0.5 text-[11px] text-zinc-400">
                                        Jenjang {{ $paket->jenjang->value }} &bull; {{ $paket->jumlah_pertemuan }} Pertemuan &bull; {{ $paket->pendaftarans_count }} Pendaftar
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-zinc-300">
                                    <span class="block">{{ $paket->metode_belajar->value }} ({{ $paket->kapasitas_maksimal }} siswa)</span>
                                    <span class="text-[11px] text-zinc-400">{{ $paket->mode_layanan->value }}</span>
                                </td>
                                <td class="px-4 py-3.5 tabular-nums">
                                    <p class="font-semibold text-emerald-400">Rp {{ number_format((float) $paket->harga_paket, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-zinc-400">Transport: Rp {{ number_format((float) $paket->tarif_transport_per_km, 0, ',', '.') }}/km</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <button type="button" wire:click="toggleActive({{ $paket->id }})" class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $paket->is_active ? 'bg-emerald-500/15 text-emerald-300' : 'bg-zinc-800 text-zinc-400' }}">
                                        {{ $paket->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="edit({{ $paket->id }})" class="rounded-lg border border-zinc-700 bg-zinc-900 px-2.5 py-1 text-[11px] font-medium text-zinc-200 hover:border-sky-500/50">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="delete({{ $paket->id }})" wire:confirm="Hapus paket belajar ini?" class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-2.5 py-1 text-[11px] font-medium text-rose-300 hover:bg-rose-500/20">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada paket belajar terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> 