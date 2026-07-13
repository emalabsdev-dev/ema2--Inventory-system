<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class FinancePermissionSeeder extends Seeder
{
    private const array PERMISSIONS = [
        'accounts-receivable.view', 'accounts-receivable.create', 'accounts-receivable.edit', 'accounts-receivable.delete', 'accounts-receivable.restore', 'accounts-receivable.pay',
        'accounts-payable.view', 'accounts-payable.create', 'accounts-payable.edit', 'accounts-payable.delete', 'accounts-payable.restore', 'accounts-payable.pay',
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
