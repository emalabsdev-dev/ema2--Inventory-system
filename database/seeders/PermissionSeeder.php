<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserStatusEnum;
use App\Models\Role;
use App\Models\RoleMetadata;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    private const array PERMISSIONS = [
        'users.view',
        'users.create',
        'users.edit',
        'users.delete',
        'roles.view',
        'roles.create',
        'roles.edit',
        'roles.delete',
        'categories.view',
        'categories.create',
        'categories.edit',
        'categories.delete',
        'clients.view',
        'clients.create',
        'clients.edit',
        'clients.delete',
    ];

    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = Permission::all();

        $superAdmin = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        RoleMetadata::create(['role_id' => $superAdmin->id, 'is_system' => true, 'description' => 'Acceso total al sistema']);
        $superAdmin->syncPermissions($allPermissions);

        $admin = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        RoleMetadata::create(['role_id' => $admin->id, 'is_system' => true, 'description' => 'Acceso administrativo']);
        $admin->syncPermissions(Permission::whereIn('name', [
            'users.view', 'users.create', 'users.edit',
            'roles.view', 'roles.create', 'roles.edit',
        ])->get());

        $user = Role::create(['name' => 'User', 'guard_name' => 'web']);
        RoleMetadata::create(['role_id' => $user->id, 'is_system' => true, 'description' => 'Usuario estándar']);
        $user->syncPermissions(Permission::where('name', 'users.view')->get());

        $adminUser = new User;
        $adminUser->id = (string) Str::uuid();
        $adminUser->name = 'Administrador';
        $adminUser->email = 'admin@inventario.app';
        $adminUser->password = bcrypt('Admin123!');
        $adminUser->status = UserStatusEnum::ACTIVE;
        $adminUser->save();

        $adminUser->assignRole('Super Admin');
    }
}
