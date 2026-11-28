<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */

        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Identification
            $table->string('customer_number')->unique();
            $table->string('national_id')->nullable()->unique();
            $table->string('national_id_type')->default('national_id');
            $table->string('passport_number')->nullable()->unique();
            $table->string('kra_pin')->nullable()->unique();

            // Personal details
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 30)->nullable();
            $table->string('profile_photo')->nullable();

            // Contact details
            $table->string('phone', 30)->index();
            $table->string('alternative_phone', 30)->nullable();
            $table->string('email')->nullable();

            // Residence
            $table->string('county')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('ward')->nullable();
            $table->string('village')->nullable();
            $table->string('estate')->nullable();
            $table->text('physical_address')->nullable();
            $table->string('postal_address')->nullable();

            // Employment and business
            $table->string('employment_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_type')->nullable();
            $table->decimal('monthly_income', 14, 2)->default(0);
            $table->decimal('monthly_expenses', 14, 2)->default(0);
            $table->text('work_address')->nullable();

            // Primary next of kin
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_relationship')->nullable();
            $table->string('next_of_kin_phone', 30)->nullable();
            $table->string('next_of_kin_id_number')->nullable();
            $table->text('next_of_kin_address')->nullable();

            // Automatic organisational assignment
            $table->foreignId('branch_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('loan_officer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Customer status
            $table->string('status')->default('registered')->index();
            $table->boolean('is_active')->default(true);
            $table->boolean('blacklisted')->default(false);
            $table->text('blacklist_reason')->nullable();

            // Audit
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'status']);
            $table->index(['branch_id', 'loan_officer_id']);
            $table->index(['first_name', 'last_name']);
        });

        /*
        |--------------------------------------------------------------------------
        | Customer Documents
        |--------------------------------------------------------------------------
        */

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('document_type');
            $table->string('document_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['customer_id', 'document_type']);
        });

        /*
        |--------------------------------------------------------------------------
        | Customer Address History
        |--------------------------------------------------------------------------
        */

        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('address_type')->default('residential');
            $table->string('county')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('ward')->nullable();
            $table->string('village')->nullable();
            $table->string('estate')->nullable();
            $table->text('physical_address')->nullable();
            $table->string('postal_address')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Customer Employment History
        |--------------------------------------------------------------------------
        */

        Schema::create('customer_employments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('employment_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_type')->nullable();
            $table->decimal('monthly_income', 14, 2)->default(0);
            $table->decimal('monthly_expenses', 14, 2)->default(0);
            $table->text('work_address')->nullable();
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->boolean('is_current')->default(true);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Additional Next of Kin
        |--------------------------------------------------------------------------
        */

        Schema::create('customer_next_of_kin', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('full_name');
            $table->string('relationship');
            $table->string('phone', 30);
            $table->string('national_id')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_primary')->default(false);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Customer Guarantors
        |--------------------------------------------------------------------------
        */

        Schema::create('customer_guarantors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            // Can link to another registered customer
            $table->foreignId('guarantor_customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            // Or store an external guarantor
            $table->string('full_name');
            $table->string('national_id')->nullable();
            $table->string('phone', 30);
            $table->string('relationship')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_guarantors');
        Schema::dropIfExists('customer_next_of_kin');
        Schema::dropIfExists('customer_employments');
        Schema::dropIfExists('customer_addresses');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
    }
};