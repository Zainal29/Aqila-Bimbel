<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyXenditWebhookToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $providedToken = $request->header('x-callback-token');
        $expectedToken = (string) config('services.xendit.callback_token', '');

        if ($expectedToken === '' || ! is_string($providedToken) || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json([
                'message' => 'Unauthorized webhook token.',
            ], 401);
        }

        return $next($request);
    }
}
