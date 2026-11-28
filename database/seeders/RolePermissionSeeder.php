<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'view dashboard',

            // Company
            'view company',
            'manage company',

            // Regions
            'view regions',
            'create regions',
            'edit regions',
            'delete regions',

            // Areas
            'view areas',
            'create areas',
            'edit areas',
            'delete areas',

            // Branches
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',

            // Staff
            'view staff',
            'create staff',
            'edit staff',
            'delete staff',
            'assign staff',

            // Customers
            'view customers',
            'create customers',
            'edit customers',
            'delete customers',
            'export customers',
            'view customer approvals',
            'approve customers',
            'reject customers',

            // Customer KYC
            'view customer documents',
            'manage customer documents',
            'verify customer kyc',

            // Guarantors
            'view guarantors',
            'manage guarantors',
            'create guarantors',
            'edit guarantors',
            'delete guarantors',
            'view guarantor approvals',
            'approve guarantors',

            // Loan products
            'view loan products',
            'create loan products',
            'edit loan products',
            'delete loan products',

            // Loan applications
            'view loan applications',
            'create loan applications',
            'edit loan applications',
            'submit loan applications',
            'review loan applications',

            // Loan approval workflow
            'view approvals',
            'approve loans',
            'reject loans',
            'return loan applications',
            'override loan approvals',

            // Processing fees
            'view processing fees',
            'record processing fees',
            'confirm processing fees',
            'reverse processing fees',

            // Disbursements
            'view disbursements',
            'disburse loans',
            'authorize disbursements',

            // Loan management
            'view loans',
            'manage loans',
            'restructure loans',
            'write off loans',

            // Repayments
            'view repayments',
            'collect repayments',
            'reverse repayments',
            'approve repayment reversals',

            // Savings
            'view savings',
            'manage savings',
            'approve withdrawals',

            // Accounting
            'view accounting',
            'manage accounting',
            'manage journal entries',
            'manage expenses',
            'approve expenses',

            // Cash management
            'view cash transactions',
            'manage cash transactions',
            'approve cash transactions',

            // Reports
            'view reports',
            'view company reports',
            'view regional reports',
            'view area reports',
            'export reports',

            // Settings
            'view settings',
            'manage settings',

            // Audit
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $allPermissions = Permission::where('guard_name', 'web')
            ->pluck('name')
            ->toArray();

        $roles = [

            // Head Office
            'super_admin' => $allPermissions,

            'operations_manager' => $allPermissions,

            // Regional management
            'regional_manager' => [
                'view dashboard',
                'view regions',
                'view areas',
                'view branches',
                'view staff',
                'view customers',
                'view customer documents',
                'verify customer kyc',
                'view guarantors',
                'view loan products',
                'view loan applications',
                'review loan applications',
                'view approvals',
                'approve loans',
                'reject loans',
                'return loan applications',
                'view disbursements',
                'view loans',
                'view repayments',
                'view savings',
                'view accounting',
                'view cash transactions',
                'view reports',
                'view regional reports',
                'view area reports',
                'export reports',
                'view audit logs',
                'view guarantor approvals',
                'approve guarantors',
                'view customer approvals',
                'approve customers',
                'reject customers',
            ],

            // Area management
            'area_manager' => [
                'view dashboard',
                'view areas',
                'view branches',
                'view staff',
                'view customers',
                'view customer documents',
                'verify customer kyc',
                'view guarantors',
                'view loan products',
                'view loan applications',
                'review loan applications',
                'view approvals',
                'view disbursements',
                'view loans',
                'view repayments',
                'view savings',
                'view accounting',
                'view cash transactions',
                'view reports',
                'view area reports',
                'export reports',
                'view audit logs',
                'view guarantor approvals',
                'approve guarantors',
                'view customer approvals',
                'approve customers',
                'reject customers',
            ],

            // Branch management
            'branch_manager' => [
                'view dashboard',
                'view staff',
                'create staff',
                'edit staff',
                'view customers',
                'create customers',
                'edit customers',
                'view customer documents',
                'manage customer documents',
                'verify customer kyc',
                'view guarantors',
                'manage guarantors',
                'view loan products',
                'view loan applications',
                'create loan applications',
                'edit loan applications',
                'submit loan applications',
                'review loan applications',
                'view approvals',
                'approve loans',
                'reject loans',
                'return loan applications',
                'view disbursements',
                'view guarantor approvals',
                'approve guarantors',
                'view loans',
                'view repayments',
                'collect repayments',
                'view savings',
                'view accounting',
                'manage expenses',
                'view cash transactions',
                'view reports',
                'export reports',
                'view customer approvals',
                'approve customers',
                'reject customers',
                'view processing fees',
                'confirm processing fees',
            ],

            // Lending staff
            'loan_officer' => [
                'view dashboard',
                'view customers',
                'create customers',
                'edit customers',
                'view customer documents',
                'manage customer documents',
                'view guarantors',
                'create guarantors',
                'edit guarantors',
                'manage guarantors',
                'view loan products',
                'view loan applications',
                'create loan applications',
                'edit loan applications',
                'submit loan applications',
                'view loans',
                'view reports',
                'view processing fees',
                'record processing fees',
            ],

            // Credit assessment staff
            'credit_officer' => [
                'view dashboard',
                'view customers',
                'view customer documents',
                'verify customer kyc',
                'view guarantors',
                'create guarantors',
                'edit guarantors',
                'delete guarantors',
                'view loan products',
                'view loan applications',
                'review loan applications',
                'view approvals',
                'view loans',
                'view reports',
                'view guarantor approvals',
                'approve guarantors',
            ],

            // Cashiers
            'cashier' => [
                'view dashboard',
                'view customers',
                'view loans',
                'view disbursements',
                'view repayments',
                'collect repayments',
                'view savings',
                'manage savings',
                'view cash transactions',
                'view processing fees',
                'record processing fees',
                'confirm processing fees',
            ],

            // Accountants
            'accountant' => [
                'view dashboard',
                'view accounting',
                'manage accounting',
                'manage journal entries',
                'manage expenses',
                'view cash transactions',
                'manage cash transactions',
                'view disbursements',
                'view repayments',
                'view reports',
                'export reports',
                'view processing fees',
                'confirm processing fees',
            ],

            // Auditors
            'auditor' => [
                'view dashboard',
                'view customers',
                'view customer documents',
                'view loan applications',
                'view approvals',
                'view loans',
                'view disbursements',
                'view repayments',
                'view savings',
                'view accounting',
                'view cash transactions',
                'view reports',
                'view audit logs',
                'export reports',
                'view processing fees',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($rolePermissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
