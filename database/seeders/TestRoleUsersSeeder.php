<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class TestRoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $now = now();

        // Create a test region.
        DB::table('regions')->updateOrInsert(
            ['code' => 'TEST-REGION'],
            [
                'name' => 'Test Region',
                'description' => 'Test organisational region',
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $regionId = DB::table('regions')
            ->where('code', 'TEST-REGION')
            ->value('id');

        // Create a test area.
        DB::table('areas')->updateOrInsert(
            ['code' => 'TEST-AREA'],
            [
                'region_id' => $regionId,
                'name' => 'Test Area',
                'description' => 'Test organisational area',
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $areaId = DB::table('areas')
            ->where('code', 'TEST-AREA')
            ->value('id');

        // Create a test branch.
        DB::table('branches')->updateOrInsert(
            ['code' => 'TEST-BRANCH'],
            [
                'area_id' => $areaId,
                'name' => 'Test Branch',
                'phone' => '0700000000',
                'email' => 'test.branch@lendaxis.test',
                'address' => 'Test Address',
                'city' => 'Nairobi',
                'is_head_office' => false,
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $branchId = DB::table('branches')
            ->where('code', 'TEST-BRANCH')
            ->value('id');

        $accounts = [
            [
                'role' => 'super_admin',
                'name' => 'Test Super Administrator',
                'email' => 'superadmin@lendaxis.test',
                'employee_number' => 'TEST001',
                'job_title' => 'Super Administrator',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => null,
            ],
            [
                'role' => 'operations_manager',
                'name' => 'Test Operations Manager',
                'email' => 'operations@lendaxis.test',
                'employee_number' => 'TEST002',
                'job_title' => 'Operations Manager',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => null,
            ],
            [
                'role' => 'regional_manager',
                'name' => 'Test Regional Manager',
                'email' => 'regional@lendaxis.test',
                'employee_number' => 'TEST003',
                'job_title' => 'Regional Manager',
                'region_id' => $regionId,
                'area_id' => null,
                'branch_id' => null,
            ],
            [
                'role' => 'area_manager',
                'name' => 'Test Area Manager',
                'email' => 'area@lendaxis.test',
                'employee_number' => 'TEST004',
                'job_title' => 'Area Manager',
                'region_id' => null,
                'area_id' => $areaId,
                'branch_id' => null,
            ],
            [
                'role' => 'branch_manager',
                'name' => 'Test Branch Manager',
                'email' => 'branchmanager@lendaxis.test',
                'employee_number' => 'TEST005',
                'job_title' => 'Branch Manager',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
            [
                'role' => 'loan_officer',
                'name' => 'Test Loan Officer',
                'email' => 'loanofficer@lendaxis.test',
                'employee_number' => 'TEST006',
                'job_title' => 'Loan Officer',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
            [
                'role' => 'credit_officer',
                'name' => 'Test Credit Officer',
                'email' => 'creditofficer@lendaxis.test',
                'employee_number' => 'TEST007',
                'job_title' => 'Credit Officer',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
            [
                'role' => 'cashier',
                'name' => 'Test Cashier',
                'email' => 'cashier@lendaxis.test',
                'employee_number' => 'TEST008',
                'job_title' => 'Cashier',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
            [
                'role' => 'accountant',
                'name' => 'Test Accountant',
                'email' => 'accountant@lendaxis.test',
                'employee_number' => 'TEST009',
                'job_title' => 'Accountant',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
            [
                'role' => 'auditor',
                'name' => 'Test Auditor',
                'email' => 'auditor@lendaxis.test',
                'employee_number' => 'TEST010',
                'job_title' => 'Auditor',
                'region_id' => null,
                'area_id' => null,
                'branch_id' => $branchId,
            ],
        ];

        DB::transaction(function () use ($accounts) {
            foreach ($accounts as $account) {
                $roleName = $account['role'];
                unset($account['role']);

                $role = Role::where('name', $roleName)
                    ->where('guard_name', 'web')
                    ->firstOrFail();

                $email = $account['email'];

                $user = User::firstOrNew(['email' => $email]);

                $user->forceFill(array_merge($account, [
                    'password' => Hash::make('Test@12345'),
                    'phone' => '0700000000',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]));

                $user->save();
                $user->syncRoles([$role]);
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command->info('All 10 test role accounts created or updated.');
    }
}
