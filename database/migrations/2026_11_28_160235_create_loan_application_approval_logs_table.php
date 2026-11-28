
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_application_approval_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->constrained('loan_applications')
                ->cascadeOnDelete();

            $table->string('stage', 40);
            $table->string('action', 40);
            $table->foreignId('performed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('comments')->nullable();

            $table->string('previous_status', 50)->nullable();
            $table->string('new_status', 50)->nullable();

            $table->timestamp('performed_at');

            $table->timestamps();

            $table->index(['loan_application_id', 'stage']);
            $table->index(['performed_by', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_application_approval_logs');
    }
};
