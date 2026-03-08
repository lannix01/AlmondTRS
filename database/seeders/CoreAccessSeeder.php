<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CoreAccessSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'transport.view',
            'transport.manage',
            'transport.payments',
            'rentals.view',
            'rentals.manage',
            'rentals.payments',
            'maintenance.view',
            'maintenance.manage',
            'reports.view',
            'settings.manage',
            'tenant-billing.manage',
            'system-billing.manage',
        ];

        foreach ($permissions as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'super_admin' => $permissions,
            'admin' => [
                'transport.view',
                'transport.manage',
                'transport.payments',
                'rentals.view',
                'rentals.manage',
                'rentals.payments',
                'maintenance.view',
                'maintenance.manage',
                'reports.view',
                'settings.manage',
                'tenant-billing.manage',
            ],
            'manager' => [
                'transport.view',
                'rentals.view',
                'maintenance.view',
                'reports.view',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }
    }
}
