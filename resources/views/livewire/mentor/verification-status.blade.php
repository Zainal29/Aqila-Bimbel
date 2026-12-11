<div class="mx-auto max-w-3xl space-y-6 py-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Status Verifikasi Mitra</flux:heading>
            <flux:text class="mt-1">Pantau status peninjauan dokumen CV &amp; Ijazah Anda.</flux:text>
        </div>

        <flux:badge :color="match ($mentor->verification_status->value) {
            'active' => 'emerald',
            'revision' => 'amber',
            'rejected' => 'red',
            default => 'sky',
        }">
            {{ $mentor->verification_status->label() }}
        </flux:badge>
    </div>

    @if ($feedbackMessage !== '')
        <flux:callout variant="success" icon="check-circle" :heading="$feedbackMessage" />
    @endif

    @if ($errorMessage !== '')
        <flux:callout variant="danger" icon="exclamation-triangle" :heading="$errorMessage" />
    @endif

    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <flux:text class="text-xs uppercase tracking-wider">Revisi Terpakai</flux:text>
                <flux:heading size="lg" class="mt-1 tabular-nums">{{ $mentor->revision_count }} / {{ $maxRevisions }}</flux:heading>
            </div>

            <div>
                <flux:text class="text-xs uppercase tracking-wider">Dokumen Terdaftar</flux:text>
                <div class="mt-2 flex flex-wrap gap-2">
                    <flux:button size="sm" variant="outline" :href="route('mentors.documents.show', [$mentor, 'cv'])" target="_blank">
                        Lihat CV
                    </flux:button>
                    <flux:button size="sm" variant="outline" :href="route('mentors.documents.show', [$mentor, 'ijazah'])" target="_blank">
                        Lihat Ijazah
                    </flux:button>
                </div>
            </div>
        </div>

        @if ($mentor->catatan_revisi)
            <div class="mt-5 rounded-lg border border-amber-500/30 bg-amber-500/10 p-4">
                <flux:heading size="sm">Catatan Admin</flux:heading>
                <flux:text class="mt-1 whitespace-pre-line">{{ $mentor->catatan_revisi }}</flux:text>
            </div>
        @endif
    </div>

    @if ($mentor->verification_status->value === 'revision' && $mentor->revision_count < $maxRevisions)
        <form wire:submit="resubmit" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">Unggah Ulang Dokumen Revisi</flux:heading>
            <flux:text>Unggah CV dan/atau Ijazah yang telah diperbaiki. Hitungan revisi Anda tetap tercatat ({{ $mentor->revision_count }}/{{ $maxRevisions }}).</flux:text>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:label for="reupload_cv">CV Baru (Opsional)</flux:label>
                    <input id="reupload_cv" type="file" wire:model="cv_file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 w-full rounded-lg border border-zinc-300 p-2 text-xs dark:border-zinc-700" />
                    @error('cv_file') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <flux:label for="reupload_ijazah">Ijazah Baru (Opsional)</flux:label>
                    <input id="reupload_ijazah" type="file" wire:model="ijazah_file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 w-full rounded-lg border border-zinc-300 p-2 text-xs dark:border-zinc-700" />
                    @error('ijazah_file') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                    Kirim Dokumen Revisi
                </flux:button>
            </div>
        </form>
    @elseif ($mentor->verification_status->value === 'rejected')
        <flux:callout variant="danger" icon="x-circle" heading="Pendaftaran Ditolak" text="Akun mitra Anda tidak dapat diaktifkan karena telah melewati batas revisi atau ditolak oleh Admin." />
    @elseif ($mentor->verification_status->value === 'active')
        <flux:callout variant="success" icon="check-badge" heading="Akun Mitra Aktif" text="Selamat! Dokumen Anda telah terverifikasi dan Anda siap menerima jadwal mengajar." />
    @endif
</div>
