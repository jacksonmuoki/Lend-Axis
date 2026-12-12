<?php

namespace App\Services;

use App\Models\DarajaTransaction;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DarajaService
{
    private string $baseUrl;

    public function __construct()
    {
        $baseUrl = config('services.daraja.base_url');

        if (!$baseUrl) {
            throw new RuntimeException(
                'Daraja base URL is not configured.'
            );
        }

        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Retrieve or generate a Safaricom OAuth access token.
     */
    public function accessToken(): string
    {
        $cacheKey = 'daraja_access_token_' .
            config('services.daraja.environment');

        if ($token = Cache::get($cacheKey)) {
            return $token;
        }

        $consumerKey = config('services.daraja.consumer_key');
        $consumerSecret = config('services.daraja.consumer_secret');

        if (!$consumerKey || !$consumerSecret) {
            throw new RuntimeException(
                'Daraja consumer credentials are not configured.'
            );
        }

        try {
            $response = Http::withBasicAuth(
                $consumerKey,
                $consumerSecret
            )
                ->acceptJson()
                ->timeout(30)
                ->get($this->baseUrl . '/oauth/v1/generate', [
                    'grant_type' => 'client_credentials',
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Could not connect to Safaricom OAuth service.',
                previous: $e
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'Daraja authentication failed: ' . $response->body()
            );
        }

        $token = $response->json('access_token');

        if (!$token) {
            throw new RuntimeException(
                'Safaricom did not return an access token.'
            );
        }

        $expiresIn = (int) $response->json('expires_in', 3600);

        Cache::put(
            $cacheKey,
            $token,
            now()->addSeconds(max(60, $expiresIn - 120))
        );

        return $token;
    }

    /**
     * Register C2B validation and confirmation URLs.
     */
    public function registerC2BUrls(): array
    {
        $shortCode = config('services.daraja.shortcode');
        $validationUrl = config('services.daraja.validation_url');
        $confirmationUrl = config('services.daraja.confirmation_url');

        if (!$shortCode || !$validationUrl || !$confirmationUrl) {
            throw new RuntimeException(
                'Daraja shortcode or C2B callback URLs are missing.'
            );
        }

        foreach ([$validationUrl, $confirmationUrl] as $url) {
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                throw new RuntimeException(
                    'Daraja C2B callback URLs must be valid URLs.'
                );
            }

            if (!str_starts_with(strtolower($url), 'https://')) {
                throw new RuntimeException(
                    'Daraja C2B callback URLs must use HTTPS.'
                );
            }
        }

        $responseType = config(
            'services.daraja.c2b_response_type',
            'Cancelled'
        );

        if (!in_array($responseType, ['Completed', 'Cancelled'], true)) {
            throw new RuntimeException(
                'Invalid C2B response type.'
            );
        }

        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post(
                    $this->baseUrl . '/mpesa/c2b/v2/registerurl',
                    [
                        'ShortCode' => $shortCode,
                        'ResponseType' => $responseType,
                        'ConfirmationURL' => $confirmationUrl,
                        'ValidationURL' => $validationUrl,
                    ]
                );
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Could not connect to Safaricom C2B registration service.',
                previous: $e
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'C2B URL registration failed: ' . $response->body()
            );
        }

        return $response->json() ?? [];
    }

    /**
     * Initiate a B2C payment for a previously saved transaction.
     *
     * This method never creates a loan.
     * Loan finalisation happens only after a successful Safaricom
     * result callback.
     */
    public function initiateB2C(
        DarajaTransaction $transaction,
        string $remarks = 'Loan disbursement',
        string $occasion = ''
    ): array {
        if (
            $transaction->transaction_type !== 'b2c' ||
            $transaction->direction !== 'outgoing'
        ) {
            throw new RuntimeException(
                'Invalid Daraja B2C transaction.'
            );
        }

        if ($transaction->status !== 'pending') {
            throw new RuntimeException(
                'Only pending B2C transactions can be submitted. Current status: '
                . $transaction->status
            );
        }

        if (
            !$transaction->customer_id ||
            !$transaction->loan_application_id ||
            !$transaction->initiated_by ||
            !$transaction->first_payment_date
        ) {
            throw new RuntimeException(
                'The B2C transaction is missing required loan information.'
            );
        }

        if (
            !$transaction->local_reference ||
            strlen($transaction->local_reference) > 20
        ) {
            throw new RuntimeException(
                'The local transaction reference must not exceed 20 characters.'
            );
        }

        $amount = (float) $transaction->amount;

        if (
            $amount <= 0 ||
            abs($amount - round($amount)) > 0.001
        ) {
            throw new RuntimeException(
                'B2C amount must be a positive whole number of KES.'
            );
        }

        $initiatorName = config('services.daraja.initiator_name');

        $securityCredential = config(
            'services.daraja.security_credential'
        );

        $partyA = config('services.daraja.party_a')
            ?: config('services.daraja.shortcode');

        $resultUrl = config('services.daraja.result_url');
        $timeoutUrl = config('services.daraja.timeout_url');

        if (
            !$initiatorName ||
            !$securityCredential ||
            !$partyA ||
            !$resultUrl ||
            !$timeoutUrl
        ) {
            throw new RuntimeException(
                'Daraja B2C configuration is incomplete.'
            );
        }

        foreach ([$resultUrl, $timeoutUrl] as $url) {
            if (
                !filter_var($url, FILTER_VALIDATE_URL) ||
                !str_starts_with(strtolower($url), 'https://')
            ) {
                throw new RuntimeException(
                    'Daraja B2C callback URLs must be valid HTTPS URLs.'
                );
            }
        }

        $phoneNumber = $this->normalizeKenyanPhone(
            (string) $transaction->phone_number
        );

        $originatorId = $transaction->local_reference;

        $commandId = config(
            'services.daraja.command_id',
            'BusinessPayment'
        );

        if (!in_array(
            $commandId,
            ['SalaryPayment', 'BusinessPayment', 'PromotionPayment'],
            true
        )) {
            throw new RuntimeException(
                'Invalid Daraja B2C CommandID.'
            );
        }

        $payload = [
            'OriginatorConversationID' => $originatorId,
            'InitiatorName' => $initiatorName,
            'SecurityCredential' => $securityCredential,
            'CommandID' => $commandId,
            'Amount' => (int) round($amount),
            'PartyA' => $partyA,
            'PartyB' => $phoneNumber,
            'Remarks' => $remarks,
            'QueueTimeOutURL' => $timeoutUrl,
            'ResultURL' => $resultUrl,
            'Occasion' => $occasion,
        ];

        /*
         * Obtain the token before claiming the transaction.
         * An OAuth failure must not leave the transaction stuck
         * in processing when no B2C request was sent.
         */
        $accessToken = $this->accessToken();

        /*
         * Atomically claim the transaction.
         *
         * This prevents two concurrent requests from submitting
         * the same B2C payment.
         */
        DB::transaction(function () use (
            $transaction,
            $phoneNumber,
            $payload
        ) {
            $locked = DarajaTransaction::whereKey(
                $transaction->id
            )->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'pending') {
                throw new RuntimeException(
                    'This B2C transaction has already been claimed or processed.'
                );
            }

            $locked->update([
                'phone_number' => $phoneNumber,
                'request_payload' => [
                    'OriginatorConversationID' =>
                        $payload['OriginatorConversationID'],
                    'CommandID' => $payload['CommandID'],
                    'Amount' => $payload['Amount'],
                    'PartyA' => $payload['PartyA'],
                    'PartyB' => $payload['PartyB'],
                    'Remarks' => $payload['Remarks'],
                    'Occasion' => $payload['Occasion'],
                ],
                'status' => 'processing',
            ]);
        });

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post(
                    $this->baseUrl . '/mpesa/b2c/v3/paymentrequest',
                    $payload
                );
        } catch (ConnectionException $e) {
            /*
             * Safaricom may have received the request even though
             * our application did not receive its response.
             * Never automatically submit it again.
             */
            $transaction->update([
                'status' => 'review',
                'result_description' =>
                    'Connection error during B2C submission. Verify with Safaricom before taking further action.',
            ]);

            throw new RuntimeException(
                'B2C connection outcome is uncertain. Transaction requires review.',
                previous: $e
            );
        }

        $result = $response->json() ?? [];

        /*
         * An HTTP error can still leave uncertainty about whether
         * Safaricom received the request.
         */
        if (!$response->successful()) {
            $transaction->update([
                'status' => 'review',
                'response_payload' => $result,
                'result_description' =>
                    'Safaricom HTTP response requires investigation. Do not automatically retry.',
            ]);

            throw new RuntimeException(
                'B2C request outcome is uncertain. Check the transaction before retrying.'
            );
        }

        $responseCode = $result['ResponseCode'] ?? null;

        if ($responseCode === null) {
            $transaction->update([
                'status' => 'review',
                'response_payload' => $result,
                'result_description' =>
                    'Safaricom returned an unexpected B2C response.',
            ]);

            throw new RuntimeException(
                'Unexpected Safaricom response. Transaction requires review.'
            );
        }

        if ((string) $responseCode !== '0') {
            $transaction->update([
                'status' => 'failed',
                'response_payload' => $result,
                'result_code' => (string) $responseCode,
                'result_description' =>
                    $result['ResponseDescription']
                    ?? 'Safaricom rejected the B2C request.',
            ]);

            throw new RuntimeException(
                $result['ResponseDescription']
                ?? 'Safaricom rejected the B2C request.'
            );
        }

        $transaction->update([
            'status' => 'processing',
            'response_payload' => $result,
            'conversation_id' => $result['ConversationID'] ?? null,
            'originator_conversation_id' =>
                $result['OriginatorConversationID'] ?? $originatorId,
            'result_code' => (string) $responseCode,
            'result_description' =>
                $result['ResponseDescription'] ?? 'Request accepted.',
        ]);

        return $result;
    }

    /**
     * Normalize Kenyan mobile numbers.
     */
    public function normalizeKenyanPhone(string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)\+]/', '', $phone);

        if (!$phone) {
            throw new RuntimeException(
                'M-Pesa phone number is required.'
            );
        }

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (
            str_starts_with($phone, '7') ||
            str_starts_with($phone, '1')
        ) {
            $phone = '254' . $phone;
        }

        if (!preg_match('/^254[71]\d{8}$/', $phone)) {
            throw new RuntimeException(
                'Invalid Kenyan M-Pesa phone number.'
            );
        }

        return $phone;
    }
}
