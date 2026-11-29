<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\MpesaTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FinQWebhookController extends Controller
{
    public function handle(Request $request, string $secret)
    {
        $configuredSecret = (string) config('services.finoq.webhook_secret');

        // Reject requests if the secret is missing or incorrect.
        abort_unless(
            $configuredSecret !== ''
            && hash_equals($configuredSecret, $secret),
            404
        );

        $data = $request->json()->all();

        $validator = validator($data, [
            'status'             => 'required|in:success,failed',
            'transaction_type'   => 'required|in:inbound_payment,outbound_payment',
            'reference'           => 'required|string|max:255',
            'external_reference' => 'nullable|string|max:255',
            'amount'              => 'nullable|numeric|min:0',
            'currency'            => 'nullable|string|max:10',
            'provider_reference' => 'nullable|string|max:255',
            'provider'             => 'nullable|string|max:100',
            'transaction_id'       => 'nullable|string|max:255',
            'transaction_date'     => 'nullable|date',
            'message'              => 'nullable|string',
        ]);

        if ($validator->fails()) {
            Log::warning('Invalid FinoQ callback received.', [
                'errors' => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid callback payload.',
            ], 422);
        }

        $status = $data['status'] === 'success'
            ? 'successful'
            : 'failed';

        $direction = $data['transaction_type'] === 'inbound_payment'
            ? 'collection'
            : 'disbursement';

        try {
            DB::transaction(function () use (
                $data,
                $status,
                $direction
            ) {
                $externalReference = $data['external_reference'] ?? null;
                $merchantReference = $data['reference'];
                $providerReference = !empty($data['provider_reference'])
    ? $data['provider_reference']
    : null;

                /*
                 * Find the transaction created when the payment
                 * was initiated. Also check provider reference to
                 * make repeated callbacks idempotent.
                 */
                $transaction = MpesaTransaction::query()
                    ->where('provider', 'finoq')
                    ->where(function ($query) use (
                        $externalReference,
                        $merchantReference,
                        $providerReference
                    ) {
                        if ($externalReference) {
                            $query->orWhere(
                                'external_reference',
                                $externalReference
                            );
                        }

                        if ($merchantReference) {
                            $query->orWhere(
                                'merchant_reference',
                                $merchantReference
                            );
                        }

                        if ($providerReference) {
                            $query->orWhere(
                                'provider_reference',
                                $providerReference
                            );
                        }
                    })
                    ->lockForUpdate()
                    ->first();

                $attributes = [
                    'provider'             => 'finoq',
                    'direction'            => $direction,
                    'transaction_type'     => $data['transaction_type'],
                    'amount'               => $data['amount'] ?? 0,
                    'currency'             => $data['currency'] ?? 'KES',
                    'external_reference'   => $externalReference,
                    'merchant_reference'   => $merchantReference,
                    'provider_reference'   => $providerReference,
                    'status'               => $status,
                    'raw_payload'          => $data,
                    'failure_reason'       => $status === 'failed'
                        ? ($data['message'] ?? 'FinoQ transaction failed.')
                        : null,
                    'received_at'          => now(),
                ];

                if ($status === 'successful') {
                    /*
                     * A successful incoming payment is not yet
                     * a posted loan repayment or savings deposit.
                     * It must first be matched to the correct record.
                     */
                    $attributes['posting_status'] = 'unmatched';
                } else {
                    $attributes['posting_status'] = 'failed';
                }

                if ($transaction) {
                    $transaction->update($attributes);
                } else {
                    MpesaTransaction::create($attributes);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'FinoQ callback received.',
            ], 200);

        } catch (\Throwable $e) {
            Log::error('FinoQ callback could not be stored.', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Callback could not be stored.',
            ], 500);
        }
    }
}