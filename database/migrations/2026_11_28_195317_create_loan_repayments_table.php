
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_id')
                ->constrained('loans')
                ->restrictOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->string('receipt_number')->unique();

            $table->decimal('amount', 15, 2);

            $table->enum('payment_method', [
                'cash',
                'mpesa',
                'bank',
            ]);

            $table->string('reference')->nullable();

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('paid_at');

            $table->text('notes')->nullable();

            $table->enum('status', [
                'posted',
                'reversed',
            ])->default('posted');

            $table->timestamps();

            $table->index(['loan_id', 'paid_at']);
            $table->index(['customer_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
    }
};
