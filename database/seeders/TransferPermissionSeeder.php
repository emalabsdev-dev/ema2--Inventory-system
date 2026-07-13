<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class TransferPermissionSeeder extends Seeder
{
    private const array PERMISSIONS = [
        'transfers.view',
        'transfers.create',
        'transfers.edit',
        'transfers.delete',
        'transfers.restore',
        'transfers.approve',
    ];

    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findByName('Super Admin', 'web')->syncPermissions(Permission::all());
    }
}
