
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_repayments', function (Blueprint $table) {
            $table->foreignId('daraja_transaction_id')
                ->nullable()
                ->after('loan_id')
                ->constrained('daraja_transactions')
                ->nullOnDelete();

            $table->index('daraja_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('loan_repayments', function (Blueprint $table) {
            $table->dropForeign(['daraja_transaction_id']);
            $table->dropIndex(['daraja_transaction_id']);
            $table->dropColumn('daraja_transaction_id');
        });
    }
};
