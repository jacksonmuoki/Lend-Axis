<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mpesa_transactions', function (Blueprint $table) {
            $table->string('external_reference')->nullable()->after('account_reference');
            $table->string('merchant_reference')->nullable()->after('external_reference');

            $table->index('external_reference');
            $table->index('merchant_reference');
        });
    }

    public function down(): void
    {
        Schema::table('mpesa_transactions', function (Blueprint $table) {
            $table->dropIndex(['external_reference']);
            $table->dropIndex(['merchant_reference']);

            $table->dropColumn([
                'external_reference',
                'merchant_reference',
            ]);
        });
    }
};