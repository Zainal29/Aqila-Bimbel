<div class="mx-auto max-w-7xl space-y-6 p-6 text-zinc-100">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-800 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400">Pembukuan &amp; Audit</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#f2efe9]">Rekap Keuangan &amp; Laporan CSV</h1>
            <p class="mt-1 text-xs text-zinc-400">Pantau pemasukan dari pembayaran manual Admin maupun invoice Xendit, lalu unduh rekap CSV siap buka di Excel.</p>
        </div>

        <button
            type="button"
            wire:click="exportCsv"
            wire:loading.attr="disabled"
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-zinc-950 transition hover:bg-emerald-400 disabled:opacity-50"
        >
            <span>&#8681; Export Laporan CSV</span>
        </button>
    </div>

    {{-- Filter Bar --}}
    <div class="grid gap-4 rounded-2xl border border-zinc-800 bg-[#121215] p-4 sm:grid-cols-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-zinc-400">Dari Tanggal</label>
            <input type="date" wire:model.live="startDate" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100" />
        </div>

        <div>
            <label class="mb-1 block text-xs font-medium text-zinc-400">Sampai Tanggal</label>
            <input type="date" wire:model.live="endDate" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100" />
        </div>

        <div>
            <label class="mb-1 block text-xs font-medium text-zinc-400">Filter Status</label>
            <select wire:model.live="statusFilter" class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-xs text-zinc-100">
                <option value="ALL">Semua Status Pembayaran</option>
                @foreach ($statusOptions as $opt)
                    <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Ringkasan KPI Keuangan --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/5 p-5">
            <p class="text-xs font-medium text-zinc-400">Total Pemasukan Terkonfirmasi (Lunas)</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-emerald-400">Rp {{ number_format($totalOmzetLunas, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-zinc-400">Dari {{ $totalTransaksiLunas }} transaksi lunas pada periode terpilih</p>
        </div>

        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/5 p-5">
            <p class="text-xs font-medium text-zinc-400">Tagihan Menunggu Pembayaran (Pending)</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-amber-300">Rp {{ number_format($totalMenungguBayar, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-zinc-400">Dari {{ $totalTransaksiPending }} tagihan yang belum dibayar</p>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-[#121215]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-zinc-800 bg-zinc-900/70 text-[11px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Kode &amp; Siswa</th>
                        <th class="px-4 py-3">Paket</th>
                        <th class="px-4 py-3">Metode / Kanal</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Waktu Lunas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse ($pembayarans as $item)
                        <tr class="hover:bg-zinc-900/40">
                            <td class="px-4 py-3.5">
                                <p class="font-mono font-semibold text-white">{{ $item->pendaftaran?->kode_pendaftaran ?? '-' }}</p>
                                <p class="mt-0.5 text-[11px] text-zinc-400">{{ $item->pendaftaran?->nama_siswa ?? '-' }} ({{ $item->pendaftaran?->nama_ortu ?? '-' }})</p>
                            </td>
                            <td class="px-4 py-3.5 text-zinc-300">
                                {{ $item->pendaftaran?->paketBelajar?->nama_paket ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-zinc-300">
                                <span class="block font-medium">{{ $item->payment_method ?? 'XENDIT' }}</span>
                                <span class="text-[11px] text-zinc-400">{{ $item->payment_channel ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 font-semibold tabular-nums text-white">
                                Rp {{ number_format((float) $item->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                @php
                                    $badgeClass = match ($item->status->value) {
                                        'PAID' => 'bg-emerald-500/15 text-emerald-300',
                                        'PENDING' => 'bg-amber-500/15 text-amber-300',
                                        default => 'bg-rose-500/15 text-rose-300',
                                    };
                                @endphp
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeClass }}">
                                    {{ $item->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-zinc-400">
                                {{ $item->paid_at?->format('d M Y, H:i') ?? 'Belum lunas' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500">Tidak ada data transaksi pembayaran pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>