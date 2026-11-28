<?php

use App\Http\Controllers\Webhooks\FinQWebhookController;
use App\Http\Controllers\Webhooks\PayHeroWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('payhero/{secret}', [PayHeroWebhookController::class, 'handle']);
Route::post('finq/{secret}',    [FinQWebhookController::class,    'handle']);