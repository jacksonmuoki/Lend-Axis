<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->foreignId('region_id')
                ->nullable()
                ->after('id')
                ->constrained('regions')
                ->nullOnDelete();

            $table->foreignId('area_id')
                ->nullable()
                ->after('region_id')
                ->constrained('areas')
                ->nullOnDelete();

            $table->index(['region_id', 'area_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['region_id', 'area_id', 'branch_id']);

            $table->dropConstrainedForeignId('area_id');
            $table->dropConstrainedForeignId('region_id');
        });
    }
};