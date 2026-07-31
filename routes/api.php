<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CashfreeWebhookController;

Route::post('/cashfree/webhook', [CashfreeWebhookController::class, 'handle']);
