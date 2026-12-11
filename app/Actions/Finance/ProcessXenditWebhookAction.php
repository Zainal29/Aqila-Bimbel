<?php

namespace App\Actions\Finance;

use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SlotLockStatus;
use App\Jobs\ProvisionStudentLmsJob;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\SlotLock;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\DB;

class ProcessXenditWebhookAction
{
    /**
     * Process Xendit invoice webhook idempotently inside a pessimistic DB transaction.
     *
     * @param  array<string, mixed>  $payload
     * @return array{status: string, event_id: string}
     */
    public function execute(array $payload): array
    {
        $invoiceId = (string) ($payload['id'] ?? '');
        $externalId = (string) ($payload['external_id'] ?? '');
        $eventType = strtoupper((string) ($payload['status'] ?? 'UNKNOWN'));
        $eventId = (string) ($payload['event_id'] ?? ($invoiceId !== '' ? "{$invoiceId}:{$eventType}" : "{$externalId}:{$eventType}"));

        return DB::transaction(function () use ($payload, $invoiceId, $externalId, $eventType, $eventId): array {
            $existingLog = WebhookLog::query()
                ->where('event_id', $eventId)
                ->lockForUpdate()
                ->first();

            if ($existingLog !== null && $existingLog->process_status === 'processed') {
                return [
                    'status' => 'already_processed',
                    'event_id' => $eventId,
                ];
            }

            $log = $existingLog ?? WebhookLog::create([
                'provider' => 'xendit',
                'event_id' => $eventId,
                'event_type' => $eventType,
                'payload' => $payload,
                'process_status' => 'received',
                'received_at' => now(),
            ]);

            $pembayaran = Pembayaran::query()
                ->when($invoiceId !== '', fn ($q) => $q->where('xendit_invoice_id', $invoiceId))
                ->when($invoiceId === '' && $externalId !== '', fn ($q) => $q->where('external_id', $externalId))
                ->lockForUpdate()
                ->first();

            if ($pembayaran === null) {
                $log->update(['process_status' => 'ignored']);

                return [
                    'status' => 'ignored',
                    'event_id' => $eventId,
                ];
            }

            $pendaftaran = Pendaftaran::query()
                ->whereKey($pembayaran->pendaftaran_id)
                ->lockForUpdate()
                ->first();

            $slotLock = SlotLock::query()
                ->where('pendaftaran_id', $pembayaran->pendaftaran_id)
                ->lockForUpdate()
                ->first();

            if (in_array($eventType, ['PAID', 'SETTLED'], true)) {
                if ($pembayaran->status !== PembayaranStatus::Paid) {
                    $pembayaran->update([
                        'status' => PembayaranStatus::Paid,
                        'payment_method' => isset($payload['payment_method']) ? (string) $payload['payment_method'] : $pembayaran->payment_method,
                        'payment_channel' => isset($payload['payment_channel']) ? (string) $payload['payment_channel'] : $pembayaran->payment_channel,
                        'paid_at' => now(),
                    ]);

                    $pendaftaran?->update([
                        'status' => PendaftaranStatus::LunasMenungguMentor,
                    ]);

                    $slotLock?->update([
                        'lock_status' => SlotLockStatus::Permanent,
                    ]);

                    if ($pendaftaran !== null) {
                        ProvisionStudentLmsJob::dispatch($pendaftaran->id)->afterCommit();
                    }
                }
            } elseif (in_array($eventType, ['EXPIRED', 'FAILED'], true)) {
                if ($pembayaran->status !== PembayaranStatus::Paid) {
                    $pembayaran->update([
                        'status' => $eventType === 'FAILED' ? PembayaranStatus::Failed : PembayaranStatus::Expired,
                        'expired_at' => now(),
                    ]);

                    if ($pendaftaran !== null && $pendaftaran->status === PendaftaranStatus::MenungguBayar) {
                        $pendaftaran->update([
                            'status' => PendaftaranStatus::BatalExpired,
                        ]);
                    }

                    if ($slotLock !== null && $slotLock->lock_status === SlotLockStatus::SoftLocked) {
                        $slotLock->update([
                            'lock_status' => SlotLockStatus::Released,
                        ]);
                    }
                }
            }

            $log->update(['process_status' => 'processed']);

            return [
                'status' => 'processed',
                'event_id' => $eventId,
            ];
        });
    }
}
