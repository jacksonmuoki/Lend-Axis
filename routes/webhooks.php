
<?php

use App\Http\Controllers\Webhooks\FinQWebhookController;
use App\Http\Controllers\Webhooks\PayHeroWebhookController;
use App\Http\Controllers\Webhooks\DarajaWebhookController;
use Illuminate\Support\Facades\Route;

// Existing integrations — preserved
Route::post('payhero/{secret}', [PayHeroWebhookController::class, 'handle']);
Route::post('finq/{secret}', [FinQWebhookController::class, 'handle']);

// Safaricom Daraja C2B callbacks
Route::post(
    'daraja/c2b/validation',
    [DarajaWebhookController::class, 'validation']
);

Route::post(
    'daraja/c2b/confirmation',
    [DarajaWebhookController::class, 'confirmation']
);

// Safaricom Daraja B2C callbacks
Route::post(
    'daraja/b2c/result',
    [DarajaWebhookController::class, 'result']
);

Route::post(
    'daraja/b2c/timeout',
    [DarajaWebhookController::class, 'timeout']
);
