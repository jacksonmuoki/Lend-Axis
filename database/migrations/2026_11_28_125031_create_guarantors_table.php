
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guarantors', function (Blueprint $table) {
            $table->id();

            // Customer whose loan is being guaranteed
            $table->foreignId('customer_id')
                ->constrained()
                ->restrictOnDelete();

            // Optional link when the guarantor is an existing customer
            $table->foreignId('registered_guarantor_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            // Guarantor details
            $table->string('full_name', 150);
            $table->string('national_id', 100)->nullable();
            $table->string('phone', 30);
            $table->string('alternative_phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('relationship', 100)->nullable();

            // Residence
            $table->string('county', 100)->nullable();
            $table->string('sub_county', 100)->nullable();
            $table->string('ward', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->text('physical_address')->nullable();

            // Employment and financial details
            $table->string('occupation', 150)->nullable();
            $table->string('employer_name', 150)->nullable();
            $table->decimal('monthly_income', 15, 2)->default(0);

            // Guarantee information
            $table->decimal('guarantee_amount', 15, 2)->default(0);
            $table->string('status', 30)->default('pending');
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index('national_id');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantors');
    }
};
