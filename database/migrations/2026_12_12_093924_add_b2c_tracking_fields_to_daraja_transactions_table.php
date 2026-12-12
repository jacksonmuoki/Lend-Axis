
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daraja_transactions', function (Blueprint $table) {
            $table->date('first_payment_date')->nullable()->after('amount');
            $table->decimal('allocated_amount', 15, 2)
                ->default(0)
                ->after('first_payment_date');
            $table->decimal('suspense_amount', 15, 2)
                ->default(0)
                ->after('allocated_amount');
        });
    }

    public function down(): void
    {
        Schema::table('daraja_transactions', function (Blueprint $table) {
            $table->dropColumn([
                'first_payment_date',
                'allocated_amount',
                'suspense_amount',
            ]);
        });
    }
};
