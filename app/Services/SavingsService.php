<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SavingsService
{
    /**
     * Open a savings account for an approved customer.
     */
    public function openAccount(Customer $customer, int $openedBy): SavingsAccount
    {
        return DB::transaction(function () use ($customer, $openedBy) {

            $customer = Customer::whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($customer->approval_status !== 'approved') {
                throw ValidationException::withMessages([
                    'customer' => 'Only approved customers can open savings accounts.',
                ]);
            }

            if (!$customer->branch_id) {
                throw ValidationException::withMessages([
                    'customer' => 'The customer must be assigned to a branch.',
                ]);
            }

            $existing = SavingsAccount::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return SavingsAccount::create([
                'customer_id' => $customer->id,
                'branch_id' => $customer->branch_id,
                'account_number' => $this->generateAccountNumber(),
                'balance' => 0,
                'status' => 'active',
                'opened_by' => $openedBy,
                'opened_at' => now(),
            ]);
        });
    }

    /**
     * Record a deposit.
     */
    public function deposit(
        int $accountId,
        string $amount,
        string $paymentMethod,
        ?string $reference,
        int $receivedBy,
        ?string $notes = null
    ): SavingsTransaction {

        return DB::transaction(function () use (
            $accountId,
            $amount,
            $paymentMethod,
            $reference,
            $receivedBy,
            $notes
        ) {

            $account = SavingsAccount::whereKey($accountId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($account->status !== 'active') {
                throw ValidationException::withMessages([
                    'account' => 'This savings account is not active.',
                ]);
            }

            $amountCents = (int) round((float) $amount * 100);

            if ($amountCents <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Deposit amount must be greater than zero.',
                ]);
            }

            if (!in_array($paymentMethod, ['cash', 'mpesa', 'bank'], true)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Invalid deposit payment method.',
                ]);
            }

            if ($paymentMethod === 'mpesa' && blank($reference)) {
                throw ValidationException::withMessages([
                    'reference' => 'An M-Pesa transaction reference is required.',
                ]);
            }

            $beforeCents = (int) round((float) $account->balance * 100);
            $afterCents = $beforeCents + $amountCents;

            $account->balance = number_format($afterCents / 100, 2, '.', '');
            $account->save();

            return SavingsTransaction::create([
                'savings_account_id' => $account->id,
                'transaction_number' => $this->generateTransactionNumber(),
                'type' => 'deposit',
                'amount' => number_format($amountCents / 100, 2, '.', ''),
                'balance_before' => number_format($beforeCents / 100, 2, '.', ''),
                'balance_after' => number_format($afterCents / 100, 2, '.', ''),
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'received_by' => $receivedBy,
                'notes' => $notes,
                'status' => 'posted',
            ]);
        });
    }

    private function generateAccountNumber(): string
    {
        do {
            $number = 'LAX-SAV-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
        } while (SavingsAccount::where('account_number', $number)->exists());

        return $number;
    }

    private function generateTransactionNumber(): string
    {
        do {
            $number = 'SAV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));
        } while (SavingsTransaction::where('transaction_number', $number)->exists());

        return $number;
    }
}
