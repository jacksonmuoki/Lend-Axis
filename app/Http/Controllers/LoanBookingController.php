<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Services\SavingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanBookingController extends Controller
{
    private function authorizeBooking(): void
    {
        $user = auth()->user();

        abort_unless(
            $user
            && $user->hasRole('loan_officer')
            && $user->can('create loan applications'),
            403,
            'You are not authorized to book loan applications.'
        );

        abort_unless(
            $user->branch_id,
            403,
            'Your account is not assigned to a branch.'
        );
    }

    /**
     * Check whether the customer has an application
     * still being processed or an outstanding loan.
     */
    private function hasExistingLoanRestriction(int $customerId): bool
    {
        $existingApplication = LoanApplication::query()
            ->where('customer_id', $customerId)
            ->whereIn('status', [
                'draft',
                'submitted',
                'pending_branch_approval',
                'pending_regional_approval',
                'pending_super_admin_approval',
                'approved',
            ])
            ->exists();

        if ($existingApplication) {
            return true;
        }

        return Loan::query()
            ->where('customer_id', $customerId)
            ->where('status', 'active')
            ->where('outstanding_balance', '>', 0)
            ->exists();
    }

    public function create()
    {
        $this->authorizeBooking();

        $products = LoanProduct::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'minimum_amount',
                'maximum_amount',
                'minimum_term',
                'maximum_term',
                'interest_rate',
                'interest_method',
                'interest_rate_basis',
                'repayment_frequency',
                'processing_fee_type',
                'processing_fee_value',
                'minimum_processing_fee',
                'maximum_processing_fee',
                'requires_guarantor',
                'minimum_guarantors',
            ]);

        return view('loan-applications.create', compact('products'));
    }

    public function lookupCustomer(Request $request)
    {
        $this->authorizeBooking();

        $request->validate([
            'search' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        $search = trim($request->search);
        $user = auth()->user();

        $customer = Customer::query()
            ->with(['branch', 'loanOfficer', 'savingsAccount'])
            ->where('branch_id', $user->branch_id)
            ->where(function ($query) use ($search) {
                $query->where('national_id', $search)
                    ->orWhere('passport_number', $search)
                    ->orWhere('phone', $search)
                    ->orWhere('alternative_phone', $search);
            })
            ->first();

        if (! $customer) {
            return response()->json([
                'message' => 'No customer matching that ID number or phone was found in your branch.',
            ], 404);
        }

        if ($customer->approval_status !== 'approved') {
            return response()->json([
                'message' => 'This customer has not been approved. Customer approval must be completed before loan booking.',
            ], 422);
        }

        if (
            $customer->loan_officer_id &&
            (int) $customer->loan_officer_id !== (int) $user->id
        ) {
            return response()->json([
                'message' => 'This customer is assigned to another Loan Officer.',
            ], 403);
        }

        $loanLimit = (float) ($customer->loan_limit ?? 0);

        if ($loanLimit <= 0) {
            return response()->json([
                'message' => 'This customer does not have an approved loan limit. Please contact your Branch Manager.',
            ], 422);
        }

        if ($this->hasExistingLoanRestriction($customer->id)) {
            return response()->json([
                'message' => 'This customer already has an application in progress or an outstanding loan.',
            ], 422);
        }

        $activeGuarantors = $customer->guarantorRecords()
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get([
                'id',
                'full_name',
                'national_id',
                'phone',
                'relationship',
                'guarantee_amount',
            ]);

        $savingsAccount = $customer->savingsAccount;

        return response()->json([
            'customer' => [
                'id' => $customer->id,
                'customer_number' => $customer->customer_number,
                'name' => $customer->full_name,
                'national_id' => $customer->national_id,
                'passport_number' => $customer->passport_number,
                'phone' => $customer->phone,
                'alternative_phone' => $customer->alternative_phone,
                'email' => $customer->email,
                'gender' => $customer->gender,
                'date_of_birth' => $customer->date_of_birth
                    ? $customer->date_of_birth->format('d M Y')
                    : null,
                'marital_status' => $customer->marital_status,
                'county' => $customer->county,
                'sub_county' => $customer->sub_county,
                'ward' => $customer->ward,
                'village' => $customer->village,
                'physical_address' => $customer->physical_address,
                'employment_status' => $customer->employment_status,
                'occupation' => $customer->occupation,
                'employer_name' => $customer->employer_name,
                'business_name' => $customer->business_name,
                'monthly_income' => $customer->monthly_income,
                'monthly_expenses' => $customer->monthly_expenses,
                'loan_limit' => $loanLimit,
                'branch' => $customer->branch?->name,
                'loan_officer' => $customer->loanOfficer?->name,
            ],

            'savings_account' => $savingsAccount ? [
                'id' => $savingsAccount->id,
                'account_number' => $savingsAccount->account_number,
                'balance' => (float) $savingsAccount->balance,
                'status' => $savingsAccount->status,
            ] : null,

            'guarantors' => $activeGuarantors,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeBooking();

        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'loan_product_id' => ['required', 'integer', 'exists:loan_products,id'],
            'requested_amount' => ['required', 'numeric', 'min:0.01'],
            'repayment_term' => ['required', 'integer', 'min:1'],
            'guarantor_ids' => ['nullable', 'array'],
            'guarantor_ids.*' => [
                'integer',
                'distinct',
                'exists:guarantors,id',
            ],
            'loan_officer_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $user = auth()->user();

        $application = DB::transaction(function () use ($data, $user) {

            $customer = Customer::query()
                ->where('branch_id', $user->branch_id)
                ->whereKey($data['customer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($customer->approval_status !== 'approved') {
                throw ValidationException::withMessages([
                    'customer_id' => 'Only approved customers can be booked for a loan.',
                ]);
            }

            if (
                $customer->loan_officer_id &&
                (int) $customer->loan_officer_id !== (int) $user->id
            ) {
                throw ValidationException::withMessages([
                    'customer_id' => 'This customer is assigned to another Loan Officer.',
                ]);
            }

            // Check existing applications and outstanding loans.
            if ($this->hasExistingLoanRestriction($customer->id)) {
                throw ValidationException::withMessages([
                    'customer_id' => 'This customer already has an application in progress or an outstanding loan.',
                ]);
            }

            $amountCents = (int) round(
                (float) $data['requested_amount'] * 100
            );

            $loanLimitCents = (int) round(
                (float) ($customer->loan_limit ?? 0) * 100
            );

            if ($loanLimitCents <= 0 || $amountCents > $loanLimitCents) {
                throw ValidationException::withMessages([
                    'requested_amount' => 'The requested amount exceeds this customer’s approved loan limit.',
                ]);
            }

            $product = LoanProduct::query()
                ->where('is_active', true)
                ->whereKey($data['loan_product_id'])
                ->firstOrFail();

            if (
                $amountCents < (int) round((float) $product->minimum_amount * 100) ||
                $amountCents > (int) round((float) $product->maximum_amount * 100)
            ) {
                throw ValidationException::withMessages([
                    'requested_amount' => 'The amount must be within the selected product limits.',
                ]);
            }

            if (
                $data['repayment_term'] < $product->minimum_term ||
                $data['repayment_term'] > $product->maximum_term
            ) {
                throw ValidationException::withMessages([
                    'repayment_term' => 'The repayment term is outside the selected product limits.',
                ]);
            }

            // Validate active guarantors belonging to this customer.
            $guarantorIds = $data['guarantor_ids'] ?? [];

            $activeGuarantors = $customer->guarantorRecords()
                ->where('status', 'active')
                ->whereIn('id', $guarantorIds)
                ->get();

            if ($activeGuarantors->count() !== count($guarantorIds)) {
                throw ValidationException::withMessages([
                    'guarantor_ids' => 'One or more selected guarantors are not active or do not belong to this customer.',
                ]);
            }

            if (
                $product->requires_guarantor &&
                $activeGuarantors->count() < $product->minimum_guarantors
            ) {
                throw ValidationException::withMessages([
                    'guarantor_ids' => 'This product requires at least '
                        . $product->minimum_guarantors
                        . ' active guarantor(s).',
                ]);
            }

            /*
             * Calculate the full processing fee.
             */
            if ($product->processing_fee_type === 'percentage') {
                $feeCents = (int) round(
                    $amountCents * (float) $product->processing_fee_value / 100
                );
            } else {
                $feeCents = (int) round(
                    (float) $product->processing_fee_value * 100
                );
            }

            if ($product->minimum_processing_fee !== null) {
                $feeCents = max(
                    $feeCents,
                    (int) round((float) $product->minimum_processing_fee * 100)
                );
            }

            if ($product->maximum_processing_fee !== null) {
                $feeCents = min(
                    $feeCents,
                    (int) round((float) $product->maximum_processing_fee * 100)
                );
            }

            $fee = number_format($feeCents / 100, 2, '.', '');

            /*
<<<<<<< Updated upstream
             * Check and deduct savings BEFORE creating the application.
=======
             * Check and deduct savings before creating the application.
>>>>>>> Stashed changes
             */
            $savingsAccount = SavingsAccount::query()
                ->where('customer_id', $customer->id)
                ->lockForUpdate()
                ->first();

            if (! $savingsAccount) {
                throw ValidationException::withMessages([
                    'savings' => 'Loan booking blocked. This customer does not have a savings account. Open and fund the savings account before booking.',
                ]);
            }

            if (
                $savingsAccount->status !== 'active' ||
                (int) $savingsAccount->branch_id !== (int) $customer->branch_id
            ) {
                throw ValidationException::withMessages([
                    'savings' => 'Loan booking blocked. The customer savings account is not active or does not belong to this branch.',
                ]);
            }

            $balanceCents = (int) round(
                (float) $savingsAccount->balance * 100
            );

            if ($balanceCents < $feeCents) {
                $shortfall = number_format(
                    ($feeCents - $balanceCents) / 100,
                    2
                );

                throw ValidationException::withMessages([
                    'savings' => 'Loan booking blocked. Processing fee is KES '
                        . $fee
                        . ', but available savings are KES '
                        . number_format($balanceCents / 100, 2)
                        . '. Customer needs an additional KES '
                        . $shortfall
                        . ' before booking.',
                ]);
            }

            /*
             * Deduct the full processing fee.
             */
            $balanceBefore = null;
            $balanceAfter = null;

            if ($feeCents > 0) {
                $newBalanceCents = $balanceCents - $feeCents;

                $balanceBefore = number_format(
                    $balanceCents / 100,
                    2,
                    '.',
                    ''
                );

                $balanceAfter = number_format(
                    $newBalanceCents / 100,
                    2,
                    '.',
                    ''
                );

                $savingsAccount->balance = $balanceAfter;
                $savingsAccount->save();
            }

            /*
             * Create the loan application.
             */
            $application = LoanApplication::create([
                'application_number' => $this->generateApplicationNumber(),
                'customer_id' => $customer->id,
                'loan_product_id' => $product->id,
                'branch_id' => $customer->branch_id,
                'loan_officer_id' => $user->id,
                'booked_by' => $user->id,
                'requested_amount' => number_format(
                    $amountCents / 100,
                    2,
                    '.',
                    ''
                ),
                'repayment_term' => $data['repayment_term'],
                'repayment_frequency' => $product->repayment_frequency,
                'interest_rate' => $product->interest_rate,
                'interest_method' => $product->interest_method,
                'interest_rate_basis' => $product->interest_rate_basis,
                'processing_fee_type' => $product->processing_fee_type,
                'processing_fee_value' => $product->processing_fee_value,
                'processing_fee_amount' => $fee,
                'processing_fee_status' => 'paid',
                'processing_fee_paid_at' => now(),
                'status' => 'draft',
                'loan_officer_notes' => $data['loan_officer_notes'] ?? null,
            ]);

            /*
             * Record the savings deduction in the ledger.
             */
            if ($feeCents > 0) {
                $savingsService = app(SavingsService::class);

                SavingsTransaction::create([
                    'savings_account_id' => $savingsAccount->id,
                    'transaction_number' => $savingsService->nextTransactionNumber(),
                    'type' => 'loan_processing_fee',
                    'amount' => $fee,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'payment_method' => 'internal',
                    'reference' => $application->application_number,
                    'related_loan_application_id' => $application->id,
                    'received_by' => $user->id,
                    'notes' => 'Full processing fee deducted from customer savings during loan booking.',
                    'status' => 'posted',
                ]);
            }

            /*
             * Attach selected active guarantors.
             */
            foreach ($activeGuarantors as $guarantor) {
                $application->guarantors()->attach($guarantor->id, [
                    'guarantee_amount' => 0,
                ]);
            }

            return $application;
        });

        return redirect()
            ->route('loan-applications.create')
            ->with(
                'success',
                'Loan application booked successfully.'
            )
            ->with('created_application_number', $application->application_number);
    }

    private function generateApplicationNumber(): string
    {
        do {
            $number = Str::upper(Str::random(5));
        } while (
            LoanApplication::where('application_number', $number)->exists()
        );

        return $number;
    }
}
