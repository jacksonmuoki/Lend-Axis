<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();

            $table->string('application_number', 50)->unique();

            // Customer and organisational ownership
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
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('booked_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Requested loan
            $table->decimal('requested_amount', 15, 2);
            $table->unsignedInteger('repayment_term');
            $table->string('repayment_frequency', 30);

            // Product terms snapshot
            $table->decimal('interest_rate', 8, 4);
            $table->string('interest_method', 30);
            $table->string('interest_rate_basis', 30);

            // Processing fee snapshot
            $table->string('processing_fee_type', 30);
            $table->decimal('processing_fee_value', 15, 2);
            $table->decimal('processing_fee_amount', 15, 2);

            $table->string('processing_fee_status', 30)->default('unpaid');
            $table->timestamp('processing_fee_paid_at')->nullable();

            // Approval workflow
            $table->string('status', 50)->default('draft')->index();

            // Final approved terms
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->unsignedInteger('approved_term')->nullable();

            // Disbursement information
            $table->decimal('disbursed_amount', 15, 2)->nullable();
            $table->timestamp('disbursed_at')->nullable();
            $table->string('disbursement_method', 30)->nullable();
            $table->string('disbursement_reference', 100)->nullable();
            $table->foreignId('disbursed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('loan_officer_notes')->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'status']);
            $table->index(['customer_id', 'status']);
            $table->index(['loan_officer_id', 'status']);
        });

        // Processing fee payment records
        Schema::create('loan_processing_fee_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->constrained('loan_applications')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->string('payment_method', 30);
            $table->string('transaction_reference', 100)->nullable();

            $table->string('status', 30)->default('pending');

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['loan_application_id', 'status']);
        });

        // Three-stage loan approval history
        Schema::create('loan_application_approvals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->constrained('loan_applications')
                ->restrictOnDelete();

            $table->string('stage', 30);
            // branch, regional, super_admin

            $table->string('decision', 30)->default('pending');
            // pending, approved, rejected, returned

            $table->foreignId('approver_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('comments')->nullable();

            $table->timestamp('decided_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['loan_application_id', 'stage'],
                'loan_application_stage_unique'
            );

            $table->index(['stage', 'decision']);
        });

        // Guarantors selected for each application
        Schema::create('loan_application_guarantors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->constrained('loan_applications')
                ->restrictOnDelete();

            $table->foreignId('guarantor_id')
                ->constrained('guarantors')
                ->restrictOnDelete();

            $table->decimal('guarantee_amount', 15, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['loan_application_id', 'guarantor_id'],
                'loan_application_guarantor_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_application_guarantors');
        Schema::dropIfExists('loan_application_approvals');
        Schema::dropIfExists('loan_processing_fee_payments');
        Schema::dropIfExists('loan_applications');
    }
};