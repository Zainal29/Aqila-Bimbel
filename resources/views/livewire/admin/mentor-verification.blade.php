<div class="space-y-6 py-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Verifikasi Mitra Pengajar</flux:heading>
            <flux:text class="mt-1">Tinjau dokumen CV &amp; Ijazah pendaftar mitra pengajar (maksimal {{ $maxRevisions }}x revisi).</flux:text>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Menunggu', 'revision' => 'Revisi', 'active' => 'Aktif', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
                <flux:button
                    size="sm"
                    :variant="$statusFilter === $key ? 'primary' : 'outline'"
                    wire:click="$set('statusFilter', '{{ $key }}')"
                >
                    {{ $label }}
                </flux:button>
            @endforeach
        </div>
    </div>

    @if ($feedbackMessage !== '')
        <flux:callout variant="success" icon="check-circle" :heading="$feedbackMessage" />
    @endif

    @if ($errorMessage !== '')
        <flux:callout variant="danger" icon="exclamation-triangle" :heading="$errorMessage" />
    @endif

    <div class="space-y-4">
        @forelse ($mentors as $mentor)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <flux:heading size="lg">{{ $mentor->user->name }}</flux:heading>
                            <flux:badge :color="match ($mentor->verification_status->value) {
                                'active' => 'emerald',
                                'revision' => 'amber',
                                'rejected' => 'red',
                                default => 'sky',
                            }">
                                {{ $mentor->verification_status->label() }}
                            </flux:badge>
                            <flux:badge color="zinc">Revisi: {{ $mentor->revision_count }}/{{ $maxRevisions }}</flux:badge>
                        </div>

                        <flux:text class="text-xs">
                            {{ $mentor->user->email }} &bull; WA: {{ $mentor->user->no_wa ?? '-' }} &bull; Radius: {{ $mentor->lokasi?->radius_km ?? 0 }} km
                        </flux:text>

                        <div class="flex flex-wrap gap-1.5 pt-1 text-xs">
                            @foreach ($mentor->jenjang_ajar as $jenjang)
                                <flux:badge size="sm" color="zinc">{{ $jenjang }}</flux:badge>
                            @endforeach
                            @foreach ($mentor->keahlian_materi as $materi)
                                <flux:badge size="sm" color="sky">{{ $materi }}</flux:badge>
                            @endforeach
                        </div>

                        @if ($mentor->catatan_revisi)
                            <flux:text class="mt-2 text-xs text-amber-500">Catatan terakhir: {{ $mentor->catatan_revisi }}</flux:text>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <flux:button size="sm" variant="outline" :href="route('mentors.documents.show', [$mentor, 'cv'])" target="_blank">
                            Lihat CV
                        </flux:button>
                        <flux:button size="sm" variant="outline" :href="route('mentors.documents.show', [$mentor, 'ijazah'])" target="_blank">
                            Lihat Ijazah
                        </flux:button>

                        @if ($mentor->verification_status->value === 'pending')
                            <flux:button size="sm" variant="primary" wire:click="approve({{ $mentor->id }})">
                                Setujui
                            </flux:button>
                            <flux:button size="sm" variant="outline" wire:click="openReviewModal({{ $mentor->id }})">
                                Revisi / Tolak
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                <flux:text>Tidak ada data mitra untuk filter status ini.</flux:text>
            </div>
        @endforelse
    </div>

    @if ($reviewingMentorId !== null)
        <div class="rounded-xl border border-amber-500/40 bg-zinc-50 p-6 dark:bg-zinc-900">
            <flux:heading size="lg">Catatan Revisi atau Penolakan</flux:heading>
            <flux:text class="mt-1">Masukkan alasan yang jelas untuk mitra pengajar.</flux:text>

            <div class="mt-4">
                <flux:textarea wire:model="catatanRevisi" rows="3" placeholder="Contoh: Scan ijazah buram, mohon unggah ulang dalam format PDF yang terbaca jelas." />
                @error('catatanRevisi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <flux:button variant="ghost" wire:click="$set('reviewingMentorId', null)">Batal</flux:button>
                <flux:button variant="outline" wire:click="requestRevision">Kirim Permintaan Revisi</flux:button>
                <flux:button variant="danger" wire:click="reject">Tolak Permanen</flux:button>
            </div>
        </div>
    @endif
</div>
