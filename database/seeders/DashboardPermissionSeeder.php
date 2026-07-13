<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DashboardPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::query()->firstOrCreate(['name' => 'dashboard.view', 'guard_name' => 'web']);

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findByName('Super Admin', 'web')->syncPermissions(Permission::all());
    }
}
