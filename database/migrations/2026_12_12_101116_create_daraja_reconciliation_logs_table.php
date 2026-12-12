
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daraja_reconciliation_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('daraja_transaction_id')
                ->constrained('daraja_transactions')
                ->restrictOnDelete();

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Examples: reviewed, customer_matched, loan_matched,
            // allocation_adjusted, marked_reconciled, reopened.
            $table->string('action', 50);

            $table->string('previous_status', 30)->nullable();
            $table->string('new_status', 30)->nullable();

            $table->decimal('amount', 15, 2)->nullable();

            $table->foreignId('matched_customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('matched_loan_id')
                ->nullable()
                ->constrained('loans')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['daraja_transaction_id', 'action']);
            $table->index('performed_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daraja_reconciliation_logs');
    }
};
