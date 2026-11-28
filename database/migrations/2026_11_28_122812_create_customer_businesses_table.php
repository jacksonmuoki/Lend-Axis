
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_businesses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            // Business identity
            $table->string('business_name');
            $table->string('business_type')->nullable();
            $table->string('business_category')->nullable();
            $table->string('registration_number')->nullable();

            // Ownership
            $table->string('ownership_type')->nullable();
            $table->string('owner_position')->nullable();
            $table->unsignedSmallInteger('number_of_owners')->nullable();

            // Operations
            $table->text('nature_of_business')->nullable();
            $table->text('products_services')->nullable();
            $table->date('established_date')->nullable();

            // Business location
            $table->string('county')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('ward')->nullable();
            $table->string('village')->nullable();
            $table->string('estate')->nullable();
            $table->text('physical_address')->nullable();

            // Contact
            $table->string('business_phone', 30)->nullable();
            $table->string('business_email')->nullable();

            // Financial information
            $table->decimal('monthly_sales', 14, 2)->default(0);
            $table->decimal('monthly_expenses', 14, 2)->default(0);
            $table->decimal('monthly_profit', 14, 2)->default(0);

            // Employees
            $table->unsignedInteger('number_of_employees')->default(0);
            $table->unsignedInteger('permanent_employees')->default(0);
            $table->unsignedInteger('casual_employees')->default(0);

            // Premises
            $table->string('premises_type')->nullable();
            $table->decimal('monthly_rent', 14, 2)->default(0);
            $table->string('landlord_name')->nullable();
            $table->string('landlord_phone', 30)->nullable();

            // Licensing
            $table->string('business_permit_number')->nullable();
            $table->date('permit_expiry_date')->nullable();

            // Other business information
            $table->text('business_description')->nullable();
            $table->string('business_photo')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'is_active']);
            $table->index('business_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_businesses');
    }
};
