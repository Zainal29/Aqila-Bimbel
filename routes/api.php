<?php

use App\Http\Controllers\Api\XenditWebhookController;
use App\Http\Middleware\VerifyXenditWebhookToken;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/xendit', XenditWebhookController::class)
    ->middleware(VerifyXenditWebhookToken::class)
    ->name('webhooks.xendit');
