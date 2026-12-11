<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidTurnstileToken implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secretKey = config('services.turnstile.secret_key');

        if (app()->isLocal() && empty($secretKey)) {
            return;
        }

        if (! is_string($value) || trim($value) === '') {
            $fail('Verifikasi keamanan Turnstile wajib diselesaikan.');

            return;
        }

        $response = Http::asForm()
            ->timeout(5)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => is_string($secretKey) ? $secretKey : '',
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

        if (! $response->successful() || $response->json('success') !== true) {
            $fail('Verifikasi keamanan Turnstile gagal. Silakan coba lagi.');
        }
    }
}
