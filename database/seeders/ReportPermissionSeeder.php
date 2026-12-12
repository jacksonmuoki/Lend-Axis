<?php

// database/seeders/ReportPermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ReportPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Must match the keys in ReportController::catalog()
        $reports = [
            'loan_register', 'portfolio_branch', 'portfolio_product', 'portfolio_officer', 'par', 'provisioning',
            'arrears', 'npl', 'writeoffs', 'maturing', 'top_borrowers',
            'dues', 'repayments', 'collections_daily',
            'income', 'income_summary', 'disbursements',
            'customer_register', 'new_customers', 'dormant', 'applications',
            'savings_register',
        ];

        foreach ($reports as $report) {
            Permission::firstOrCreate(['name' => "reports.$report", 'guard_name' => 'web']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}