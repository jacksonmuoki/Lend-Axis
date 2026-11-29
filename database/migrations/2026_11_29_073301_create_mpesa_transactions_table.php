
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();

            // Payment provider and transaction direction
            $table->string('provider', 30)->default('finoq');

            $table->enum('direction', [
                'collection',
                'disbursement',
            ])->default('collection');

            $table->string('transaction_type', 50)->nullable();
            // Examples: C2B, STK_PUSH, B2C

            // Financial details
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('KES');

            $table->string('phone_number', 20)->nullable();
            $table->string('account_reference', 100)->nullable();

            // Customer and financial record matching
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('loan_id')
                ->nullable()
                ->constrained('loans')
                ->nullOnDelete();

            $table->foreignId('loan_application_id')
                ->nullable()
                ->constrained('loan_applications')
                ->nullOnDelete();

            $table->foreignId('savings_account_id')
                ->nullable()
                ->constrained('savings_accounts')
                ->nullOnDelete();

            $table->foreignId('loan_repayment_id')
                ->nullable()
                ->constrained('loan_repayments')
                ->nullOnDelete();

            $table->foreignId('savings_transaction_id')
                ->nullable()
                ->constrained('savings_transactions')
                ->nullOnDelete();

            // Provider transaction identifiers
            $table->string('provider_reference', 120)->nullable();
            $table->string('mpesa_receipt_number', 100)->nullable();

            $table->string('merchant_request_id', 120)->nullable();
            $table->string('checkout_request_id', 120)->nullable();

            $table->string('conversation_id', 120)->nullable();
            $table->string('originator_conversation_id', 120)->nullable();

            // Provider response
            $table->string('result_code', 50)->nullable();
            $table->text('result_description')->nullable();

            // Payment processing status
            $table->enum('status', [
                'received',
                'pending',
                'successful',
                'failed',
            ])->default('received');

            // Internal ledger posting status
            $table->enum('posting_status', [
                'pending',
                'posted',
                'unmatched',
                'failed',
                'reversed',
            ])->default('pending');

            $table->text('failure_reason')->nullable();

            // Complete callback/request data for auditing
            $table->json('raw_payload')->nullable();

            $table->timestamp('received_at')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            // Prevent duplicate provider transaction records
            $table->unique(
                ['provider', 'provider_reference'],
                'mpesa_provider_reference_unique'
            );

            $table->unique(
                ['provider', 'mpesa_receipt_number'],
                'mpesa_receipt_unique'
            );

            // Lookup indexes
            $table->index(['customer_id', 'created_at']);
            $table->index(['phone_number', 'created_at']);
            $table->index(['account_reference']);
            $table->index(['status', 'posting_status']);
            $table->index(['direction', 'created_at']);
            $table->index(['checkout_request_id']);
            $table->index(['loan_id']);
            $table->index(['savings_account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mpesa_transactions');
    }
};
