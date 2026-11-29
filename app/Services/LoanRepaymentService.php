<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanRepayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanRepaymentService
{
    /**
     * Post a repayment and allocate it to the oldest unpaid
     * instalments, interest first and then principal.
     */
    public function record(
        int $loanId,
        string $amount,
        string $paymentMethod,
        ?string $reference = null,
        ?int $receivedBy = null,
        ?string $notes = null
    ): LoanRepayment {

        return DB::transaction(function () use (
            $loanId,
            $amount,
            $paymentMethod,
            $reference,
            $receivedBy,
            $notes
        ) {

            $loan = Loan::whereKey($loanId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'active') {
                throw ValidationException::withMessages([
                    'loan' => 'Repayments can only be posted to active loans.',
                ]);
            }

            if (!in_array($paymentMethod, ['cash', 'mpesa', 'bank'], true)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Invalid repayment method.',
                ]);
            }

            if ($paymentMethod === 'mpesa' && blank($reference)) {
                throw ValidationException::withMessages([
                    'reference' => 'M-Pesa receipt number is required.',
                ]);
            }

            $amountCents = $this->toCents($amount);

            if ($amountCents <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Repayment amount must be greater than zero.',
                ]);
            }

            // Prevent the same M-Pesa reference being posted twice.
            if ($paymentMethod === 'mpesa') {
                $existing = LoanRepayment::where('reference', $reference)
                    ->where('payment_method', 'mpesa')
                    ->first();

                if ($existing) {
                    if (
                        (int) $existing->loan_id === (int) $loan->id &&
                        $this->toCents($existing->amount) === $amountCents
                    ) {
                        return $existing;
                    }

                    throw ValidationException::withMessages([
                        'reference' => 'This M-Pesa reference has already been used.',
                    ]);
                }
            }

            $outstandingCents = $this->toCents(
                $loan->outstanding_balance
            );

            if ($outstandingCents <= 0) {
                throw ValidationException::withMessages([
                    'loan' => 'This loan has no outstanding balance.',
                ]);
            }

            if ($amountCents > $outstandingCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the outstanding loan balance.',
                ]);
            }

            $schedules = $loan->repaymentSchedules()
                ->whereIn('status', ['pending', 'partial'])
                ->orderBy('due_date')
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

            if ($schedules->isEmpty()) {
                throw ValidationException::withMessages([
                    'loan' => 'No unpaid repayment schedules were found.',
                ]);
            }

            $receipt = $this->generateReceiptNumber();

            $repayment = LoanRepayment::create([
                'loan_id' => $loan->id,
                'customer_id' => $loan->customer_id,
                'receipt_number' => $receipt,
                'amount' => $this->money($amountCents),
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'received_by' => $receivedBy,
                'paid_at' => now(),
                'notes' => $notes,
                'status' => 'posted',
            ]);

            $remainingCents = $amountCents;
            $totalPrincipalCents = 0;
            $totalInterestCents = 0;

            foreach ($schedules as $schedule) {

                if ($remainingCents <= 0) {
                    break;
                }

                $interestDue = max(
                    0,
                    $this->toCents($schedule->interest_due) -
                    $this->toCents($schedule->interest_paid)
                );

                $principalDue = max(
                    0,
                    $this->toCents($schedule->principal_due) -
                    $this->toCents($schedule->principal_paid)
                );

                // Allocate interest first.
                $interestPaid = min($remainingCents, $interestDue);

                $remainingCents -= $interestPaid;

                // Then allocate principal.
                $principalPaid = min($remainingCents, $principalDue);

                $remainingCents -= $principalPaid;

                $allocationCents = $interestPaid + $principalPaid;

                if ($allocationCents <= 0) {
                    continue;
                }

                $newInterestPaid =
                    $this->toCents($schedule->interest_paid) + $interestPaid;

                $newPrincipalPaid =
                    $this->toCents($schedule->principal_paid) + $principalPaid;

                $newTotalPaid =
                    $this->toCents($schedule->total_paid) + $allocationCents;

                $scheduleTotal = $this->toCents($schedule->total_due);

                $fullyPaid = $newTotalPaid >= $scheduleTotal;

                $schedule->update([
                    'interest_paid' => $this->money($newInterestPaid),
                    'principal_paid' => $this->money($newPrincipalPaid),
                    'total_paid' => $this->money($newTotalPaid),
                    'status' => $fullyPaid ? 'paid' : 'partial',
                    'paid_at' => $fullyPaid ? now() : null,
                ]);

                DB::table('loan_repayment_allocations')->insert([
                    'loan_repayment_id' => $repayment->id,
                    'loan_repayment_schedule_id' => $schedule->id,
                    'principal_amount' => $this->money($principalPaid),
                    'interest_amount' => $this->money($interestPaid),
                    'amount' => $this->money($allocationCents),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $totalPrincipalCents += $principalPaid;
                $totalInterestCents += $interestPaid;
            }

            // Never leave money posted without a corresponding allocation.
            if ($remainingCents > 0) {
                throw ValidationException::withMessages([
                    'amount' => 'The repayment schedules cannot accommodate the full payment. No payment was posted.',
                ]);
            }

            $newPrincipal = max(
                0,
                $this->toCents($loan->outstanding_principal) -
                $totalPrincipalCents
            );

            $newInterest = max(
                0,
                $this->toCents($loan->outstanding_interest) -
                $totalInterestCents
            );

            $newOutstanding = max(
                0,
                $outstandingCents - $amountCents
            );

            $loan->update([
                'outstanding_principal' => $this->money($newPrincipal),
                'outstanding_interest' => $this->money($newInterest),
                'outstanding_balance' => $this->money($newOutstanding),
                'status' => $newOutstanding === 0 ? 'completed' : 'active',
            ]);

            return $repayment->load('allocations');
        });
    }

    private function generateReceiptNumber(): string
    {
        do {
            $receipt = 'LAX-RCP-' .
                now()->format('YmdHis') . '-' .
                strtoupper(Str::random(5));

        } while (
            LoanRepayment::where('receipt_number', $receipt)->exists()
        );

        return $receipt;
    }

    private function toCents($amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    private function money(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
