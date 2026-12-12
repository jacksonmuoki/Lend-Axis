<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DarajaTransaction;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\LoanRepaymentAllocation;
use App\Models\LoanRepaymentSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DarajaCallbackService
{
    public function __construct(
        private DarajaService $darajaService,
        private LoanDisbursementService $disbursementService
    ) {}

    /**
     * Validate an incoming C2B payment reference.
     */
    public function validateC2B(array $payload): array
    {
        $accountReference = trim(
            (string) ($payload['BillRefNumber'] ?? '')
        );

        if ($accountReference === '') {
            return [
                'ResultCode' => '1',
                'ResultDesc' => 'Missing account reference.',
            ];
        }

        $customer = $this->findCustomer($accountReference);

        if (!$customer) {
            return [
                'ResultCode' => '1',
                'ResultDesc' => 'Customer could not be identified.',
            ];
        }

        return [
            'ResultCode' => '0',
            'ResultDesc' => 'Accepted.',
        ];
    }

    /**
     * Process a confirmed C2B payment.
     */
    public function processC2B(array $payload): DarajaTransaction
    {
        $receipt = trim((string) ($payload['TransID'] ?? ''));

        $accountReference = trim(
            (string) ($payload['BillRefNumber'] ?? '')
        );

        $amount = round((float) ($payload['TransAmount'] ?? 0), 2);

        if ($receipt === '' || $accountReference === '' || $amount <= 0) {
            throw new RuntimeException(
                'C2B callback is missing a receipt, account reference or valid amount.'
            );
        }

        $existing = DarajaTransaction::where(
            'provider_receipt',
            $receipt
        )->first();

        if ($existing) {
            return $existing;
        }

        try {
            return DB::transaction(function () use (
                $payload,
                $receipt,
                $accountReference,
                $amount
            ) {
                $existing = DarajaTransaction::where(
                    'provider_receipt',
                    $receipt
                )->lockForUpdate()->first();

                if ($existing) {
                    return $existing;
                }

                $customer = $this->findCustomer($accountReference);

                $phone = $this->normaliseCallbackPhone(
                    (string) ($payload['MSISDN'] ?? '')
                );

                $transaction = DarajaTransaction::create([
                    'transaction_type' => 'c2b',
                    'direction' => 'incoming',
                    'local_reference' => 'C2B-' . Str::upper(Str::random(15)),
                    'provider_receipt' => $receipt,
                    'account_reference' => $accountReference,
                    'phone_number' => $phone,
                    'customer_id' => $customer?->id,
                    'amount' => $amount,
                    'allocated_amount' => 0,
                    'suspense_amount' => $amount,
                    'currency' => 'KES',
                    'status' => 'suspense',
                    'callback_payload' => $payload,
                    'transacted_at' => $this->parseTransactionDate(
                        $payload['TransTime'] ?? null
                    ),
                ]);

                if (!$customer) {
                    $transaction->update([
                        'result_description' =>
                            'Customer not found or account reference is ambiguous. Payment held in suspense.',
                        'processed_at' => now(),
                    ]);

                    return $transaction;
                }

                return $this->allocatePayment(
                    $transaction,
                    $customer
                );
            });
        } catch (Throwable $e) {
            $existing = DarajaTransaction::where(
                'provider_receipt',
                $receipt
            )->first();

            if ($existing) {
                return $existing;
            }

            throw $e;
        }
    }

    /**
     * Find a customer using exact national ID or registered phone.
     */
    private function findCustomer(string $reference): ?Customer
    {
        $reference = trim($reference);

        if ($reference === '') {
            return null;
        }

        $phoneVariants = $this->phoneVariants($reference);

        $customers = Customer::query()
            ->where(function ($query) use ($reference, $phoneVariants) {
                $query->where('national_id', $reference);

                if ($phoneVariants) {
                    $query->orWhereIn('phone', $phoneVariants)
                        ->orWhereIn('alternative_phone', $phoneVariants);
                }
            })
            ->get();

        $matches = $customers->filter(function (
            Customer $customer
        ) use ($reference) {
            if (
                trim((string) $customer->national_id) === $reference
            ) {
                return true;
            }

            $referencePhone = $this->normaliseCallbackPhone($reference);

            if (!$referencePhone) {
                return false;
            }

            return $this->normaliseCallbackPhone(
                (string) $customer->phone
            ) === $referencePhone
                || $this->normaliseCallbackPhone(
                    (string) $customer->alternative_phone
                ) === $referencePhone;
        });

        return $matches->count() === 1
            ? $matches->first()
            : null;
    }

    private function phoneVariants(string $phone): array
    {
        $normalised = $this->normaliseCallbackPhone($phone);

        if (!$normalised) {
            return [];
        }

        return [
            $normalised,
            '0' . substr($normalised, 3),
            '+' . $normalised,
            substr($normalised, 3),
        ];
    }

    private function normaliseCallbackPhone(string $phone): ?string
    {
        $phone = preg_replace('/[\s\-\(\)\+]/', '', $phone);

        if (!$phone) {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (
            str_starts_with($phone, '7') ||
            str_starts_with($phone, '1')
        ) {
            $phone = '254' . $phone;
        }

        return preg_match('/^254[71]\d{8}$/', $phone)
            ? $phone
            : null;
    }

    /**
     * Allocate payment across the customer's oldest outstanding loans.
     * Interest is paid before principal on each schedule.
     */
    private function allocatePayment(
        DarajaTransaction $transaction,
        Customer $customer
    ): DarajaTransaction {
        $remaining = (float) $transaction->amount;
        $totalAllocated = 0;
        $firstRepaymentId = null;

        $loans = Loan::query()
            ->where('customer_id', $customer->id)
            ->where('status', 'active')
            ->where('outstanding_balance', '>', 0)
            ->orderBy('disbursed_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($loans as $loan) {
            if ($remaining <= 0) {
                break;
            }

            $schedules = LoanRepaymentSchedule::query()
                ->where('loan_id', $loan->id)
                ->whereColumn('total_paid', '<', 'total_due')
                ->orderBy('due_date')
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

            $allocations = [];
            $loanAllocated = 0;

            foreach ($schedules as $schedule) {
                if ($remaining <= 0) {
                    break;
                }

                $interestOutstanding = max(
                    0,
                    round(
                        (float) $schedule->interest_due
                        - (float) $schedule->interest_paid,
                        2
                    )
                );

                $principalOutstanding = max(
                    0,
                    round(
                        (float) $schedule->principal_due
                        - (float) $schedule->principal_paid,
                        2
                    )
                );

                $interestPayment = min(
                    $remaining,
                    $interestOutstanding
                );

                $remaining = round(
                    $remaining - $interestPayment,
                    2
                );

                $principalPayment = min(
                    $remaining,
                    $principalOutstanding
                );

                $remaining = round(
                    $remaining - $principalPayment,
                    2
                );

                $allocated = round(
                    $interestPayment + $principalPayment,
                    2
                );

                if ($allocated <= 0) {
                    continue;
                }

                $allocations[] = [
                    'schedule' => $schedule,
                    'interest' => $interestPayment,
                    'principal' => $principalPayment,
                    'amount' => $allocated,
                ];

                $loanAllocated += $allocated;
            }

            if ($loanAllocated <= 0) {
                continue;
            }

            $repayment = LoanRepayment::create([
                'loan_id' => $loan->id,
                'customer_id' => $customer->id,
                'daraja_transaction_id' => $transaction->id,
                'receipt_number' => $this->generateReceiptNumber(),
                'amount' => $loanAllocated,
                'payment_method' => 'mpesa',
                'reference' => $transaction->provider_receipt,
                'received_by' => null,
                'paid_at' => $transaction->transacted_at ?? now(),
                'notes' => 'Safaricom Daraja C2B payment.',
                'status' => 'posted',
            ]);

            $firstRepaymentId ??= $repayment->id;

            foreach ($allocations as $allocation) {
                /** @var LoanRepaymentSchedule $schedule */
                $schedule = $allocation['schedule'];

                $newInterestPaid = round(
                    (float) $schedule->interest_paid
                    + $allocation['interest'],
                    2
                );

                $newPrincipalPaid = round(
                    (float) $schedule->principal_paid
                    + $allocation['principal'],
                    2
                );

                $newTotalPaid = round(
                    $newInterestPaid + $newPrincipalPaid,
                    2
                );

                $fullyPaid = $newTotalPaid >=
                    (float) $schedule->total_due;

                $schedule->update([
                    'interest_paid' => $newInterestPaid,
                    'principal_paid' => $newPrincipalPaid,
                    'total_paid' => min(
                        $newTotalPaid,
                        (float) $schedule->total_due
                    ),
                    'status' => $fullyPaid ? 'paid' : 'partial',
                    'paid_at' => $fullyPaid ? now() : null,
                ]);

                LoanRepaymentAllocation::create([
                    'loan_repayment_id' => $repayment->id,
                    'loan_repayment_schedule_id' => $schedule->id,
                    'principal_amount' => $allocation['principal'],
                    'interest_amount' => $allocation['interest'],
                    'amount' => $allocation['amount'],
                ]);
            }

            $remainingPrincipal = LoanRepaymentSchedule::where(
                'loan_id',
                $loan->id
            )->selectRaw(
                'COALESCE(SUM(principal_due - principal_paid), 0) as balance'
            )->value('balance');

            $remainingInterest = LoanRepaymentSchedule::where(
                'loan_id',
                $loan->id
            )->selectRaw(
                'COALESCE(SUM(interest_due - interest_paid), 0) as balance'
            )->value('balance');

            $remainingPrincipal = max(
                0,
                round((float) $remainingPrincipal, 2)
            );

            $remainingInterest = max(
                0,
                round((float) $remainingInterest, 2)
            );

            $remainingBalance = round(
                $remainingPrincipal + $remainingInterest,
                2
            );

            $loan->update([
                'outstanding_principal' => $remainingPrincipal,
                'outstanding_interest' => $remainingInterest,
                'outstanding_balance' => $remainingBalance,
                'status' => $remainingBalance <= 0 ? 'closed' : 'active',
            ]);

            $totalAllocated += $loanAllocated;
        }

        $suspense = max(
            0,
            round((float) $transaction->amount - $totalAllocated, 2)
        );

        $transaction->update([
            'loan_repayment_id' => $firstRepaymentId,
            'allocated_amount' => $totalAllocated,
            'suspense_amount' => $suspense,
            'status' => $suspense > 0 ? 'suspense' : 'successful',
            'result_description' => $suspense > 0
                ? 'Payment partially allocated. Remaining amount held in suspense.'
                : 'Payment fully allocated to outstanding loans.',
            'processed_at' => now(),
        ]);

        return $transaction->fresh();
    }

    private function generateReceiptNumber(): string
    {
        do {
            $receipt = 'DRJ-' . Str::upper(Str::random(15));
        } while (
            LoanRepayment::where('receipt_number', $receipt)->exists()
        );

        return $receipt;
    }

    private function parseTransactionDate(?string $value): Carbon
    {
        if ($value && preg_match('/^\d{14}$/', $value)) {
            return Carbon::createFromFormat('YmdHis', $value);
        }

        return now();
    }

    /*
    |--------------------------------------------------------------------------
    | B2C Result Processing
    |--------------------------------------------------------------------------
    */

    /**
     * Process Safaricom's final B2C result.
     *
     * A loan is created only after ResultCode = 0.
     */
    public function processB2CResult(array $payload): void
    {
        $result = $payload['Result'] ?? $payload;

        if (!is_array($result)) {
            throw new RuntimeException(
                'Invalid B2C result callback payload.'
            );
        }

        $transaction = $this->findB2CTransaction($result);

        $resultCode = $result['ResultCode'] ?? null;

        if ($resultCode === null) {
            throw new RuntimeException(
                'B2C result callback has no ResultCode.'
            );
        }

        $successful = (string) $resultCode === '0';

        // Check callback amount against the original payout amount
        // whenever Safaricom supplies the amount.
        $callbackAmount = $this->extractResultParameter(
            $result,
            'TransactionAmount'
        );

        if (
            $successful &&
            $callbackAmount !== null &&
            round((float) $callbackAmount, 2) !==
                round((float) $transaction->amount, 2)
        ) {
            $transaction->update([
                'callback_payload' => $result,
                'result_code' => (string) $resultCode,
                'result_description' =>
                    'Safaricom callback amount does not match the initiated B2C amount. Manual review required.',
                'status' => 'review',
                'processed_at' => now(),
            ]);

            Log::warning('Daraja B2C callback amount mismatch.', [
                'daraja_transaction_id' => $transaction->id,
                'expected_amount' => $transaction->amount,
                'callback_amount' => $callbackAmount,
            ]);

            return;
        }

        DB::transaction(function () use (
            $transaction,
            $result,
            $resultCode,
            $successful
        ) {
            $locked = DarajaTransaction::whereKey(
                $transaction->id
            )->lockForUpdate()->firstOrFail();

            // A previously finalised loan must never be duplicated.
            if ($locked->loan_finalized_at) {
                return;
            }

            // Do not allow a late callback to overwrite an already
            // finalised transaction.
            if ($locked->loan_id) {
                $locked->update([
                    'loan_finalized_at' => now(),
                    'status' => 'successful',
                ]);

                return;
            }

            $locked->update([
                'callback_payload' => $result,
                'result_code' => (string) $resultCode,
                'result_description' =>
                    $result['ResultDesc'] ?? null,
                'status' => $successful ? 'successful' : 'failed',
                'processed_at' => now(),
                'transacted_at' => now(),
            ]);
        });

        if (!$successful) {
            Log::warning('Daraja B2C payout failed.', [
                'daraja_transaction_id' => $transaction->id,
                'result_code' => $resultCode,
                'result_description' => $result['ResultDesc'] ?? null,
            ]);

            return;
        }

        // Finalise separately so the successful Safaricom callback
        // remains recorded even if loan creation encounters an error.
        $this->finaliseB2CLoan($transaction->id, $result);
    }

    /**
     * Finalise the loan using the existing disbursement service.
     *
     * The Daraja transaction row is locked during finalisation to
     * prevent duplicate callbacks from creating duplicate loans.
     */
    private function finaliseB2CLoan(
        int $transactionId,
        array $result
    ): void {
        try {
            DB::transaction(function () use ($transactionId, $result) {
                $transaction = DarajaTransaction::whereKey(
                    $transactionId
                )->lockForUpdate()->firstOrFail();

                if ($transaction->loan_finalized_at) {
                    return;
                }

                if ($transaction->status !== 'successful') {
                    throw new RuntimeException(
                        'The B2C transaction is not marked successful.'
                    );
                }

                if (
                    (string) $transaction->result_code !== '0'
                ) {
                    throw new RuntimeException(
                        'The B2C transaction does not have a successful Safaricom result code.'
                    );
                }

                if (!$transaction->loan_application_id) {
                    throw new RuntimeException(
                        'The B2C transaction has no linked loan application.'
                    );
                }

                if (!$transaction->initiated_by) {
                    throw new RuntimeException(
                        'The original user who initiated this disbursement is missing.'
                    );
                }

                if (!$transaction->first_payment_date) {
                    throw new RuntimeException(
                        'The first repayment date is missing from the B2C transaction.'
                    );
                }

                // If a loan already exists for this application,
                // link it instead of creating another one.
                $existingLoan = Loan::where(
                    'loan_application_id',
                    $transaction->loan_application_id
                )->first();

                if ($existingLoan) {
                    $transaction->update([
                        'loan_id' => $existingLoan->id,
                        'loan_finalized_at' => now(),
                        'result_description' =>
                            'Successful B2C payout linked to the existing loan.',
                    ]);

                    return;
                }

                $initiatingUser = User::find(
                    $transaction->initiated_by
                );

                if (!$initiatingUser) {
                    throw new RuntimeException(
                        'The original initiating user no longer exists.'
                    );
                }

                $receipt = $this->extractB2CReceipt($result);

                $reference = $receipt
                    ?: ($transaction->conversation_id
                        ?: ($transaction->originator_conversation_id
                            ?: $transaction->local_reference));

                $loan = $this->disbursementService->disburse(
                    (int) $transaction->loan_application_id,
                    $initiatingUser,
                    [
                        'first_payment_date' => Carbon::parse(
                            $transaction->first_payment_date
                        )->format('Y-m-d'),
                        'payment_method' => 'mpesa',
                        'reference' => $reference,
                        'notes' =>
                            'Automatic Safaricom Daraja B2C disbursement.',
                    ]
                );

                $transaction->update([
                    'loan_id' => $loan->id,
                    'loan_finalized_at' => now(),
                    'result_description' =>
                        'Safaricom B2C payout confirmed. Loan and repayment schedule created successfully.',
                ]);
            });
        } catch (Throwable $e) {
            // The loan finalisation transaction rolls back, but the
            // successful Safaricom callback remains recorded.
            DarajaTransaction::whereKey($transactionId)->update([
                'status' => 'review',
                'result_description' =>
                    'Safaricom confirmed the payout, but loan finalisation requires review: '
                    . Str::limit($e->getMessage(), 400),
            ]);

            Log::error('Daraja B2C loan finalisation failed.', [
                'daraja_transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Safely locate a B2C transaction using supplied callback identifiers.
     */
    private function findB2CTransaction(array $result): DarajaTransaction
    {
        $originatorId = trim(
            (string) ($result['OriginatorConversationID'] ?? '')
        );

        $conversationId = trim(
            (string) ($result['ConversationID'] ?? '')
        );

        if ($originatorId === '' && $conversationId === '') {
            throw new RuntimeException(
                'B2C callback is missing its conversation identifiers.'
            );
        }

        return DarajaTransaction::query()
            ->where('transaction_type', 'b2c')
            ->where(function ($query) use (
                $originatorId,
                $conversationId
            ) {
                if ($originatorId !== '') {
                    $query->orWhere(
                        'originator_conversation_id',
                        $originatorId
                    )->orWhere('local_reference', $originatorId);
                }

                if ($conversationId !== '') {
                    $query->orWhere(
                        'conversation_id',
                        $conversationId
                    );
                }
            })
            ->firstOrFail();
    }

    /**
     * Read a Safaricom ResultParameter value.
     */
    private function extractResultParameter(
        array $result,
        string $key
    ): mixed {
        if (array_key_exists($key, $result)) {
            return $result[$key];
        }

        $parameters = $result['ResultParameters']['ResultParameter'] ?? [];

        foreach ($parameters as $parameter) {
            if (
                ($parameter['Key'] ?? null) === $key
            ) {
                return $parameter['Value'] ?? null;
            }
        }

        return null;
    }

    /**
     * Extract the actual Safaricom B2C receipt/reference.
     */
    private function extractB2CReceipt(array $result): ?string
    {
        $receipt = $this->extractResultParameter(
            $result,
            'TransactionReceipt'
        );

        if (!$receipt) {
            $receipt = $this->extractResultParameter(
                $result,
                'TransactionID'
            );
        }

        $receipt = trim((string) ($receipt ?? ''));

        return $receipt !== '' ? $receipt : null;
    }

    /**
     * Process a B2C timeout.
     *
     * A timeout does not prove that Safaricom failed to pay.
     */
    public function processB2CTimeout(array $payload): void
    {
        $result = $payload['Result'] ?? $payload;

        if (!is_array($result)) {
            throw new RuntimeException(
                'Invalid B2C timeout callback payload.'
            );
        }

        $transaction = $this->findB2CTransaction($result);

        DB::transaction(function () use ($transaction, $result) {
            $locked = DarajaTransaction::whereKey(
                $transaction->id
            )->lockForUpdate()->firstOrFail();

            // A successful final result or finalised loan takes
            // precedence over a late timeout notification.
            if (
                $locked->status === 'successful' ||
                $locked->loan_finalized_at ||
                $locked->loan_id
            ) {
                return;
            }

            $locked->update([
                'callback_payload' => $result,
                'status' => 'review',
                'result_description' =>
                    'Safaricom B2C timeout received. Payout outcome must be verified before any further action.',
            ]);
        });
    }
}
