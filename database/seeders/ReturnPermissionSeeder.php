<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ReturnPermissionSeeder extends Seeder
{
    private const array PERMISSIONS = [
        'customer-returns.view', 'customer-returns.create', 'customer-returns.edit', 'customer-returns.delete', 'customer-returns.restore', 'customer-returns.complete',
        'supplier-returns.view', 'supplier-returns.create', 'supplier-returns.edit', 'supplier-returns.delete', 'supplier-returns.restore', 'supplier-returns.complete',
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
