<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_reports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('dataset', 50);
            $table->text('query');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('dataset');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_reports');
    }
};