<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->unique()
                ->constrained('loan_applications')
                ->restrictOnDelete();

            $table->string('loan_number')->unique();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('loan_product_id')
                ->constrained('loan_products')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->foreignId('loan_officer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('disbursed_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Approved loan terms snapshot
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_rate', 8, 4);
            $table->string('interest_method', 30);
            $table->string('interest_rate_basis', 30);
            $table->string('repayment_frequency', 20);
            $table->unsignedInteger('repayment_term');

            // Calculated loan amounts
            $table->decimal('total_interest', 15, 2)->default(0);
            $table->decimal('total_repayable', 15, 2);
            $table->decimal('installment_amount', 15, 2);

            // Outstanding balances
            $table->decimal('outstanding_principal', 15, 2);
            $table->decimal('outstanding_interest', 15, 2);
            $table->decimal('outstanding_balance', 15, 2);

            $table->date('first_payment_date')->nullable();
            $table->date('maturity_date')->nullable();

            $table->timestamp('disbursed_at');

            $table->string('status', 30)->default('active');

            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index(['customer_id', 'status']);
            $table->index(['loan_officer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};