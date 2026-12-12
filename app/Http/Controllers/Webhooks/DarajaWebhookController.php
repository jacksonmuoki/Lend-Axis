<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\DarajaCallbackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class DarajaWebhookController extends Controller
{
    public function __construct(
        private DarajaCallbackService $callbackService
    ) {}

    /**
     * C2B validation callback.
     *
     * Accept non-empty references so unmatched payments can reach
     * confirmation and be recorded in suspense.
     */
    public function validation(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();

            $accountReference = trim(
                (string) ($payload['BillRefNumber'] ?? '')
            );

            if ($accountReference === '') {
                return response()->json([
                    'ResultCode' => '1',
                    'ResultDesc' => 'Missing account reference.',
                ]);
            }

            return response()->json([
                'ResultCode' => '0',
                'ResultDesc' => 'Accepted.',
            ]);
        } catch (Throwable $e) {
            Log::error('Daraja C2B validation error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'ResultCode' => '1',
                'ResultDesc' => 'Unable to validate payment.',
            ]);
        }
    }

    /**
     * C2B payment confirmation callback.
     */
    public function confirmation(Request $request): JsonResponse
    {
        try {
            $this->callbackService->processC2B(
                $request->all()
            );

            return response()->json([
                'ResultCode' => '0',
                'ResultDesc' => 'Accepted',
            ]);
        } catch (Throwable $e) {
            Log::error('Daraja C2B confirmation error', [
                'message' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'ResultCode' => '1',
                'ResultDesc' => 'Payment processing failed.',
            ]);
        }
    }

    /**
     * B2C final result callback.
     */
    public function result(Request $request): JsonResponse
    {
        try {
            $this->callbackService->processB2CResult(
                $request->all()
            );

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        } catch (Throwable $e) {
            Log::error('Daraja B2C result error', [
                'message' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Result processing failed.',
            ]);
        }
    }

    /**
     * B2C timeout callback.
     *
     * A timeout does not prove that payment failed.
     */
    public function timeout(Request $request): JsonResponse
    {
        try {
            $this->callbackService->processB2CTimeout(
                $request->all()
            );

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        } catch (Throwable $e) {
            Log::error('Daraja B2C timeout error', [
                'message' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Timeout processing failed.',
            ]);
        }
    }
}
