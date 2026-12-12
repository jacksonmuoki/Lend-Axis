<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\LoanRepaymentAllocation;
use App\Models\LoanRepaymentSchedule;
use App\Models\SavingsAccount;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ManualLoanRepaymentService
{
    public function __construct(
        protected SavingsService $savingsService
    ) {
    }

    /**
     * Post a manual repayment.
     *
     * The payment is split into:
     * 1. Loan repayment, up to the outstanding loan balance.
     * 2. Savings deposit, for any excess amount.
     */
    public function post(
        Loan $loan,
        User $user,
        array $data
    ): LoanRepayment {
        return DB::transaction(function () use ($loan, $user, $data) {

            $loan = Loan::query()
                ->whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'active') {
                throw ValidationException::withMessages([
                    'loan_id' => 'Only active loans can receive repayments.',
                ]);
            }

            $amount = round((float) $data['amount'], 2);

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            $outstandingBalance = round(
                (float) $loan->outstanding_balance,
                2
            );

            if ($outstandingBalance <= 0) {
                throw ValidationException::withMessages([
                    'loan_id' => 'This loan has no outstanding balance.',
                ]);
            }

            // Only the outstanding loan balance is allocated to the loan.
            // Any excess will be transferred to savings.
            $loanPayment = min($amount, $outstandingBalance);

            $excessAmount = round(
                $amount - $loanPayment,
                2
            );

            $reference = trim((string) ($data['reference'] ?? ''));

            // Prevent duplicate payment references.
            if ($reference !== '') {
                $duplicate = LoanRepayment::query()
                    ->where('reference', $reference)
                    ->where('status', 'posted')
                    ->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'reference' => 'This payment reference has already been used.',
                    ]);
                }
            }

            // Lock outstanding schedules.
            $schedules = LoanRepaymentSchedule::query()
                ->where('loan_id', $loan->id)
                ->whereColumn('total_paid', '<', 'total_due')
                ->orderBy('due_date')
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

            $scheduleOutstanding = round(
                $schedules->sum(function ($schedule) {
                    return max(
                        0,
                        (float) $schedule->total_due
                            - (float) $schedule->total_paid
                    );
                }),
                2
            );

            // Do not incorrectly transfer money to savings if the loan
            // schedules cannot account for the recorded loan balance.
            if ($scheduleOutstanding < $outstandingBalance) {
                throw new RuntimeException(
                    'The repayment schedules have less outstanding balance than the loan record. Review the loan schedules before posting.'
                );
            }

            // Verify the savings destination before accepting an overpayment.
            $savingsAccount = null;

            if ($excessAmount > 0) {
                $savingsAccount = SavingsAccount::query()
                    ->where('customer_id', $loan->customer_id)
                    ->lockForUpdate()
                    ->first();

                if (!$savingsAccount) {
                    throw ValidationException::withMessages([
                        'amount' => 'This payment exceeds the loan balance, but the customer has no savings account. Open a savings account before accepting the overpayment.',
                    ]);
                }

                if ($savingsAccount->status !== 'active') {
                    throw ValidationException::withMessages([
                        'amount' => 'The customer savings account is not active. The overpayment cannot be transferred.',
                    ]);
                }

                if (
                    $data['payment_method'] === 'mpesa'
                    && $reference === ''
                ) {
                    throw ValidationException::withMessages([
                        'reference' => 'An M-Pesa reference is required when transferring an overpayment to savings.',
                    ]);
                }
            }

            $receiptNumber = $this->generateReceiptNumber();

            // Record the full amount received, not just the loan portion.
            $repayment = LoanRepayment::create([
                'loan_id' => $loan->id,
                'customer_id' => $loan->customer_id,
                'receipt_number' => $receiptNumber,
                'amount' => number_format($amount, 2, '.', ''),
                'payment_method' => $data['payment_method'],
                'reference' => $reference !== '' ? $reference : null,
                'received_by' => $user->id,
                'paid_at' => Carbon::parse(
                    $data['paid_at'] ?? now()
                ),
                'notes' => $data['notes'] ?? null,
                'status' => 'posted',
            ]);

            // Allocate only the amount actually owed by the loan.
            $remaining = $loanPayment;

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

                // Apply interest before principal.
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

                $newInterestPaid = round(
                    (float) $schedule->interest_paid
                        + $interestPayment,
                    2
                );

                $newPrincipalPaid = round(
                    (float) $schedule->principal_paid
                        + $principalPayment,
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
                    'paid_at' => $fullyPaid
                        ? Carbon::parse($data['paid_at'] ?? now())
                        : null,
                ]);

                LoanRepaymentAllocation::create([
                    'loan_repayment_id' => $repayment->id,
                    'loan_repayment_schedule_id' => $schedule->id,
                    'principal_amount' => $principalPayment,
                    'interest_amount' => $interestPayment,
                    'amount' => $allocated,
                ]);
            }

            if ($remaining > 0) {
                throw new RuntimeException(
                    'The loan portion could not be fully allocated. No payment was posted.'
                );
            }

            // Recalculate outstanding loan balances from schedules.
            $remainingPrincipal = (float) LoanRepaymentSchedule::query()
                ->where('loan_id', $loan->id)
                ->selectRaw(
                    'COALESCE(SUM(principal_due - principal_paid), 0) as balance'
                )
                ->value('balance');

            $remainingInterest = (float) LoanRepaymentSchedule::query()
                ->where('loan_id', $loan->id)
                ->selectRaw(
                    'COALESCE(SUM(interest_due - interest_paid), 0) as balance'
                )
                ->value('balance');

            $remainingPrincipal = max(
                0,
                round($remainingPrincipal, 2)
            );

            $remainingInterest = max(
                0,
                round($remainingInterest, 2)
            );

            $remainingBalance = round(
                $remainingPrincipal + $remainingInterest,
                2
            );

            $loan->update([
                'outstanding_principal' => $remainingPrincipal,
                'outstanding_interest' => $remainingInterest,
                'outstanding_balance' => $remainingBalance,
                'status' => $remainingBalance <= 0
                    ? 'closed'
                    : 'active',
            ]);

            // Transfer the excess into the customer's savings account.
            if ($excessAmount > 0) {
                $this->savingsService->deposit(
                    accountId: $savingsAccount->id,
                    amount: number_format($excessAmount, 2, '.', ''),
                    paymentMethod: $data['payment_method'],
                    reference: $reference !== '' ? $reference : null,
                    receivedBy: $user->id,
                    notes: 'Excess from loan repayment '
                        . $receiptNumber
                        . ' for loan '
                        . ($loan->loan_number ?? $loan->id)
                );
            }

            return $repayment->fresh([
                'loan',
                'customer',
                'receivedBy',
                'allocations.schedule',
            ]);
        }, 3);
    }

    /**
     * Generate a unique manual repayment receipt.
     */
    private function generateReceiptNumber(): string
    {
        do {
            $receipt = 'LAX-RCP-' . now()->format('Ymd')
                . '-' . Str::upper(Str::random(6));
        } while (
            LoanRepayment::where('receipt_number', $receipt)->exists()
        );

        return $receipt;
    }
}
