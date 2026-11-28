<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_disbursements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_id')
                ->unique()
                ->constrained('loans')
                ->restrictOnDelete();

            $table->foreignId('loan_application_id')
                ->unique()
                ->constrained('loan_applications')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->string('payment_method', 30);
            $table->string('reference')->nullable();

            $table->foreignId('disbursed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('disbursed_at');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['payment_method', 'disbursed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_disbursements');
    }
};