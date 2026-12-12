
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daraja_transactions', function (Blueprint $table) {
            $table->timestamp('loan_finalized_at')
                ->nullable()
                ->after('processed_at');
        });
    }

    public function down(): void
    {
        Schema::table('daraja_transactions', function (Blueprint $table) {
            $table->dropColumn('loan_finalized_at');
        });
    }
};
