<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class PayHeroWebhookController extends Controller
{
    /**
     * Receive PayHero payment callbacks.
     *
     * This is a safe initial handler. It records incoming callbacks
     * but does not mark any loan or savings payment as successful.
     * Payment verification and reconciliation must be implemented
     * before changing financial records.
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('PayHero webhook received.', [
            'payload' => $payload,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Webhook received.',
        ], 200);
    }
}
