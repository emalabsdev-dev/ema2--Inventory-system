<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SettingsPermissionSeeder extends Seeder
{
    private const array PERMISSIONS = [
        'settings.view',
        'settings.create',
        'settings.edit',
        'settings.delete',
        'settings.restore',
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        foreach (['Admin', 'Super Admin'] as $roleName) {
            $role = Role::query()->where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo(self::PERMISSIONS);
            }
        }
    }
}
