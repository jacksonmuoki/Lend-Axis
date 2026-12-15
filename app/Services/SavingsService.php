<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

class SavingsService
{
    /**
     * Open a savings account for an approved customer.
     *
     * Account numbers:
     * SAV-A0001 ... SAV-A9999
     * SAV-B0001 ... SAV-B9999
     * ...
     * SAV-Z0001 ... SAV-Z9999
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

            if (! $customer->branch_id) {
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
     * Record a savings deposit.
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

            if (! in_array($paymentMethod, ['cash', 'mpesa', 'bank'], true)) {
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

            $account->balance = number_format(
                $afterCents / 100,
                2,
                '.',
                ''
            );

            $account->save();

            return SavingsTransaction::create([
                'savings_account_id' => $account->id,
                'transaction_number' => $this->nextTransactionNumber(),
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

    /**
     * Generate the next account number using the database sequence.
     *
     * Must be called inside a database transaction.
     */
    private function generateAccountNumber(): string
    {
        $nextNumber = $this->incrementSequence('savings_account');

        $maximumNumber = 26 * 9999;

        if ($nextNumber > $maximumNumber) {
            throw ValidationException::withMessages([
                'account_number' => 'The savings account number sequence has reached its limit.',
            ]);
        }

        $letterIndex = intdiv($nextNumber - 1, 9999);
        $serialNumber = (($nextNumber - 1) % 9999) + 1;

        $letter = chr(65 + $letterIndex);

        return 'SAV-' . $letter . str_pad(
            (string) $serialNumber,
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Generate the next transaction number.
     *
     * This method is public so other services and controllers,
     * including LoanBookingController, can use the same sequence.
     *
     * Must be called inside a database transaction.
     */
    public function nextTransactionNumber(): string
    {
        $nextNumber = $this->incrementSequence('savings_transaction');

        return 'STX' . str_pad(
            (string) $nextNumber,
            8,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Atomically increment a named database sequence.
     *
     * The sequence row is locked until the surrounding transaction
     * commits or rolls back.
     */
    private function incrementSequence(string $name): int
    {
        if (DB::transactionLevel() < 1) {
            throw new LogicException(
                'Number sequences must be generated inside a database transaction.'
            );
        }

        $sequence = DB::table('number_sequences')
            ->where('name', $name)
            ->lockForUpdate()
            ->first();

        if (! $sequence) {
            throw new LogicException(
                "The number sequence [{$name}] has not been initialized. Run the number sequences migration."
            );
        }

        $nextNumber = (int) $sequence->last_number + 1;

        DB::table('number_sequences')
            ->where('id', $sequence->id)
            ->update([
                'last_number' => $nextNumber,
                'updated_at' => now(),
            ]);

        return $nextNumber;
    }
}
