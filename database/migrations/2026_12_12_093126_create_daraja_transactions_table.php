
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daraja_transactions', function (Blueprint $table) {
            $table->id();

            // Collection or disbursement
            $table->string('transaction_type', 40);
            $table->string('direction', 20);

            // Internal and Safaricom references
            $table->string('local_reference')->unique();
            $table->string('provider_receipt')->nullable()->unique();
            $table->string('conversation_id')->nullable()->unique();
            $table->string('originator_conversation_id')->nullable()->unique();

            // Payment identification
            $table->string('account_reference')->nullable()->index();
            $table->string('phone_number', 20)->nullable()->index();

            // Related records
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('loan_application_id')
                ->nullable()
                ->constrained('loan_applications')
                ->nullOnDelete();

            $table->foreignId('loan_id')
                ->nullable()
                ->constrained('loans')
                ->nullOnDelete();

            $table->foreignId('loan_repayment_id')
                ->nullable()
                ->constrained('loan_repayments')
                ->nullOnDelete();

            $table->foreignId('initiated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Financial information
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('KES');

            // pending, successful, failed, suspense, review
            $table->string('status', 30)->default('pending')->index();

            // Safaricom callback information
            $table->string('result_code', 50)->nullable();
            $table->text('result_description')->nullable();

            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->json('callback_payload')->nullable();

            $table->timestamp('transacted_at')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['transaction_type', 'status']);
            $table->index(['customer_id', 'status']);
            $table->index(['loan_id', 'status']);
            $table->index(['direction', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daraja_transactions');
    }
};
