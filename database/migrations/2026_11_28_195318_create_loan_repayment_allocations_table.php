
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_repayment_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_repayment_id')
                ->constrained('loan_repayments')
                ->cascadeOnDelete();

            $table->foreignId('loan_repayment_schedule_id')
                ->constrained('loan_repayment_schedules')
                ->restrictOnDelete();

            $table->decimal('principal_amount', 15, 2)->default(0);

            $table->decimal('interest_amount', 15, 2)->default(0);

            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->unique(
                ['loan_repayment_id', 'loan_repayment_schedule_id'],
                'loan_repayment_allocation_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayment_allocations');
    }
};
