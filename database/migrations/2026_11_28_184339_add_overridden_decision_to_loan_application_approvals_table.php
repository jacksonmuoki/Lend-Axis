<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE loan_application_approvals
            MODIFY decision ENUM(
                'pending',
                'approved',
                'rejected',
                'returned',
                'overridden'
            ) NOT NULL DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::table('loan_application_approvals')
            ->where('decision', 'overridden')
            ->update(['decision' => 'pending']);

        DB::statement("
            ALTER TABLE loan_application_approvals
            MODIFY decision ENUM(
                'pending',
                'approved',
                'rejected',
                'returned'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};