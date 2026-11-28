
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('savings_account_id')
                ->constrained('savings_accounts')
                ->restrictOnDelete();

            $table->string('transaction_number', 50)->unique();

            $table->enum('type', [
                'deposit',
                'withdrawal',
                'loan_processing_fee',
            ]);

            $table->decimal('amount', 15, 2);

            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);

            $table->enum('payment_method', [
                'cash',
                'mpesa',
                'bank',
                'internal',
            ]);

            $table->string('reference')->nullable();

            $table->foreignId('related_loan_application_id')
                ->nullable()
                ->constrained('loan_applications')
                ->nullOnDelete();

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->enum('status', [
                'posted',
                'reversed',
            ])->default('posted');

            $table->timestamps();

            $table->index(['savings_account_id', 'type']);
            $table->index(['savings_account_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_transactions');
    }
};
