<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanDisbursement;
use App\Models\LoanRepaymentSchedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanDisbursementService
{
    public function __construct(
        protected LoanScheduleService $scheduleService
    ) {
    }

    /**
     * Disburse a finally approved loan application.
     */
    public function disburse(
        int $applicationId,
        User $disbursedBy,
        array $data
    ): Loan {
        $this->authorizeDisbursement($disbursedBy);

        return DB::transaction(function () use (
            $applicationId,
            $disbursedBy,
            $data
        ) {
            $application = LoanApplication::query()
                ->with(['customer', 'product'])
                ->lockForUpdate()
                ->findOrFail($applicationId);

            if ($application->status !== 'approved') {
                throw ValidationException::withMessages([
                    'application' => 'Only finally approved applications can be disbursed.',
                ]);
            }

            if (Loan::where('loan_application_id', $application->id)->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'This application has already been disbursed.',
                ]);
            }

            if (LoanDisbursement::where('loan_application_id', $application->id)->exists()) {
                throw ValidationException::withMessages([
                    'application' => 'A disbursement record already exists for this application.',
                ]);
            }

            if ($application->processing_fee_status !== 'paid') {
                throw ValidationException::withMessages([
                    'application' => 'The processing fee must be paid before disbursement.',
                ]);
            }

            $approvedAmount = round((float) $application->approved_amount, 2);
            $approvedTerm = (int) $application->approved_term;

            if ($approvedAmount <= 0 || $approvedTerm < 1) {
                throw ValidationException::withMessages([
                    'application' => 'The approved amount and approved repayment term must be valid.',
                ]);
            }

            if ($approvedAmount > (float) $application->requested_amount) {
                throw ValidationException::withMessages([
                    'application' => 'The approved amount cannot exceed the requested amount.',
                ]);
            }

            $customer = Customer::query()
                ->lockForUpdate()
                ->findOrFail($application->customer_id);

            if ($customer->approval_status !== 'approved') {
                throw ValidationException::withMessages([
                    'application' => 'The customer must be approved before disbursement.',
                ]);
            }

            // Record one consistent disbursement timestamp.
            $disbursedAt = now();

            /*
             * Weekly loans:
             * First repayment is automatically due seven days
             * after the actual disbursement date.
             */
            if ($application->repayment_frequency === 'weekly') {
                $firstPaymentDate = $disbursedAt
                    ->copy()
                    ->addWeek()
                    ->toDateString();
            } else {
                $firstPaymentDate = $data['first_payment_date'] ?? null;

                if (! $firstPaymentDate) {
                    throw ValidationException::withMessages([
                        'first_payment_date' => 'The first repayment date is required.',
                    ]);
                }
            }

            $paymentMethod = $data['payment_method'] ?? null;

            if (! in_array($paymentMethod, ['cash', 'mpesa', 'bank'], true)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Select a valid disbursement payment method.',
                ]);
            }

            $reference = isset($data['reference'])
                ? trim((string) $data['reference'])
                : null;

            if (in_array($paymentMethod, ['mpesa', 'bank'], true) && blank($reference)) {
                throw ValidationException::withMessages([
                    'reference' => 'A transaction reference is required for this payment method.',
                ]);
            }

            $schedule = $this->scheduleService->generate([
                'principal_amount' => $approvedAmount,
                'interest_rate' => $application->interest_rate,
                'interest_method' => $application->interest_method,
                'interest_rate_basis' => $application->interest_rate_basis,
                'repayment_frequency' => $application->repayment_frequency,
                'repayment_term' => $approvedTerm,
                'first_payment_date' => $firstPaymentDate,
            ]);

            $loan = Loan::create([
                'loan_application_id' => $application->id,
                'loan_number' => $this->generateLoanNumber(),
                'customer_id' => $application->customer_id,
                'loan_product_id' => $application->loan_product_id,
                'branch_id' => $application->branch_id,
                'loan_officer_id' => $application->loan_officer_id,
                'disbursed_by' => $disbursedBy->id,

                'principal_amount' => $approvedAmount,
                'interest_rate' => $application->interest_rate,
                'interest_method' => $application->interest_method,
                'interest_rate_basis' => $application->interest_rate_basis,
                'repayment_frequency' => $application->repayment_frequency,
                'repayment_term' => $approvedTerm,

                'total_interest' => $schedule['total_interest'],
                'total_repayable' => $schedule['total_repayable'],
                'installment_amount' => $schedule['installment_amount'],

                'outstanding_principal' => $approvedAmount,
                'outstanding_interest' => $schedule['total_interest'],
                'outstanding_balance' => $schedule['total_repayable'],

                'first_payment_date' => $schedule['first_payment_date'],
                'maturity_date' => $schedule['maturity_date'],
                'disbursed_at' => $disbursedAt,
                'status' => 'active',
            ]);

            LoanDisbursement::create([
                'loan_id' => $loan->id,
                'loan_application_id' => $application->id,
                'amount' => $approvedAmount,
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'disbursed_by' => $disbursedBy->id,
                'disbursed_at' => $disbursedAt,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($schedule['schedule'] as $row) {
                $row['loan_id'] = $loan->id;

                LoanRepaymentSchedule::create($row);
            }

            $application->update([
                'status' => 'disbursed',
                'disbursed_amount' => $approvedAmount,
                'disbursed_at' => $disbursedAt,
                'disbursement_method' => $paymentMethod,
                'disbursement_reference' => $reference,
                'disbursed_by' => $disbursedBy->id,
            ]);

            $customer->update([
                'is_active' => true,
                'status' => 'active',
            ]);

            return $loan->fresh([
                'customer',
                'product',
                'disbursement',
                'repaymentSchedules',
            ]);
        }, 3);
    }

    /**
     * Only Super Admin and Accountant can disburse.
     */
    private function authorizeDisbursement(User $user): void
    {
        if (
            ! $user->is_active ||
            ! $user->hasAnyRole(['super_admin', 'accountant']) ||
            ! $user->can('disburse loans')
        ) {
            abort(403, 'You are not authorized to disburse loans.');
        }
    }

    /**
     * Generate a unique loan number.
     */
    private function generateLoanNumber(): string
    {
        do {
            $number = 'LAX-' . now()->format('Ymd') . '-' .
                strtoupper(\Illuminate\Support\Str::random(6));
        } while (Loan::where('loan_number', $number)->exists());

        return $number;
    }
}
