<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('app.super_admin.name');
        $email = config('app.super_admin.email');
        $password = config('app.super_admin.password');

        if (! $name || ! $email || ! $password) {
            throw new RuntimeException('Configure the super administrator credentials in .env.');
        }

        if (strlen($password) < 12) {
            throw new RuntimeException('Administrator password must be at least 12 characters.');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $role = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $role->syncPermissions(
            \Spatie\Permission\Models\Permission::where('guard_name', 'web')->get()
        );

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
            ]
        );

        $user->forceFill([
            'region_id' => null,
            'area_id' => null,
            'branch_id' => null,
        ])->save();

        $user->syncRoles([$role]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command->info('Head Office administrator created or verified.');
        $this->command->info('Email: '.$email);
    }
}