<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('number_sequences', function (Blueprint $table) {
            $table->id();

            $table->string('name')->unique();

            $table->unsignedBigInteger('last_number')->default(0);

            $table->timestamps();
        });

        /*
         * Find the highest existing account number in the new format.
         *
         * SAV-A0001 = 1
         * SAV-A9999 = 9999
         * SAV-B0001 = 10000
         *
         * Legacy account numbers are ignored.
         */
        $lastAccountNumber = 0;

        $accountNumbers = DB::table('savings_accounts')
            ->pluck('account_number');

        foreach ($accountNumbers as $accountNumber) {
            if (! preg_match('/^SAV-([A-Z])([0-9]{4})$/', $accountNumber, $matches)) {
                continue;
            }

            $letterIndex = ord($matches[1]) - 65;
            $serialNumber = (int) $matches[2];

            if ($letterIndex < 0 || $letterIndex > 25) {
                continue;
            }

            if ($serialNumber < 1 || $serialNumber > 9999) {
                continue;
            }

            $number = ($letterIndex * 9999) + $serialNumber;

            $lastAccountNumber = max(
                $lastAccountNumber,
                $number
            );
        }

        /*
         * Find the highest existing transaction number in the new format.
         *
         * STX00000001 = 1
         * STX00000002 = 2
         *
         * Legacy transaction numbers are ignored.
         */
        $lastTransactionNumber = 0;

        $transactionNumbers = DB::table('savings_transactions')
            ->pluck('transaction_number');

        foreach ($transactionNumbers as $transactionNumber) {
            if (! preg_match('/^STX([0-9]{8,})$/', $transactionNumber, $matches)) {
                continue;
            }

            $number = (int) $matches[1];

            $lastTransactionNumber = max(
                $lastTransactionNumber,
                $number
            );
        }

        /*
         * Initialize both independent sequences.
         */
        DB::table('number_sequences')->insert([
            [
                'name' => 'savings_account',
                'last_number' => $lastAccountNumber,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'savings_transaction',
                'last_number' => $lastTransactionNumber,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('number_sequences');
    }
};
