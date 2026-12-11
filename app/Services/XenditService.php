<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class XenditService
{
    private function client(): PendingRequest
    {
        $secretKey = (string) config('services.xendit.secret_key', '');
        $baseUrl = rtrim((string) config('services.xendit.base_url', 'https://api.xendit.co'), '/');

        return Http::baseUrl($baseUrl)
            ->withBasicAuth($secretKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    /**
     * Create a new Xendit invoice via POST /v2/invoices.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createInvoice(array $payload): array
    {
        $response = $this->client()->post('/v2/invoices', $payload);

        if ($response->failed()) {
            throw new RuntimeException('Gagal membuat invoice Xendit: '.$response->body(), $response->status());
        }

        /** @var array<string, mixed> $data */
        $data = $response->json() ?? [];

        return $data;
    }

    /**
     * Expire an existing Xendit invoice via POST /v2/invoices/{id}/expire!.
     *
     * @return array<string, mixed>
     */
    public function expireInvoice(string $xenditInvoiceId): array
    {
        $response = $this->client()->post("/v2/invoices/{$xenditInvoiceId}/expire!");

        if ($response->failed()) {
            throw new RuntimeException('Gagal meng-expire invoice Xendit: '.$response->body(), $response->status());
        }

        /** @var array<string, mixed> $data */
        $data = $response->json() ?? [];

        return $data;
    }
}
