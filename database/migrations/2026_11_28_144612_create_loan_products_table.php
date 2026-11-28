<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();

            // Product identification
            $table->string('name', 150);
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();

            // Loan amount limits
            $table->decimal('minimum_amount', 15, 2)->default(0);
            $table->decimal('maximum_amount', 15, 2);

            // Interest configuration
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->string('interest_method', 30)->default('reducing_balance');
            $table->string('interest_rate_basis', 30)->default('annual');

            // Repayment configuration
            // Terms represent the number of repayment periods.
            $table->unsignedInteger('minimum_term')->default(1);
            $table->unsignedInteger('maximum_term');
            $table->string('repayment_frequency', 30)->default('monthly');

            // Processing fee configuration
            $table->string('processing_fee_type', 30)->default('fixed');
            $table->decimal('processing_fee_value', 15, 2)->default(0);
            $table->decimal('minimum_processing_fee', 15, 2)->nullable();
            $table->decimal('maximum_processing_fee', 15, 2)->nullable();

            // Guarantor requirements
            $table->boolean('requires_guarantor')->default(true);
            $table->unsignedInteger('minimum_guarantors')->default(1);

            // Product availability
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_products');
    }
};