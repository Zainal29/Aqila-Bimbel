<?php

namespace App\Http\Controllers\Api;

use App\Actions\Finance\ProcessXenditWebhookAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class XenditWebhookController extends Controller
{
    public function __invoke(Request $request, ProcessXenditWebhookAction $action): JsonResponse
    {
        /** @var array<string, mixed> $payload */
        $payload = $request->all();

        $result = $action->execute($payload);

        return response()->json($result, 200);
    }
}
