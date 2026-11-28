<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->foreignId('area_id')
                ->after('id')
                ->constrained('areas')
                ->restrictOnDelete();

            $table->index(['area_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropIndex(['area_id', 'is_active']);
            $table->dropColumn('area_id');
        });
    }
};