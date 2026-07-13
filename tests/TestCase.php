<?php

namespace Tests;

use App\Enums\UserStatusEnum;
use App\Models\Category;
use App\Models\Client;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPermissions();
    }

    protected function seedPermissions(): void
    {
        $permissions = [
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            'clients.view', 'clients.create', 'clients.edit', 'clients.delete',
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'warehouses.view', 'warehouses.create', 'warehouses.edit', 'warehouses.delete', 'warehouses.restore',
            'warehouse-products.view', 'warehouse-products.create', 'warehouse-products.edit', 'warehouse-products.delete', 'warehouse-products.restore',
            'inventory.view', 'inventory.create', 'inventory.edit', 'inventory.delete',
            'kardex.view', 'kardex.export',
            'suppliers.view', 'suppliers.create', 'suppliers.edit', 'suppliers.delete',
            'purchases.view', 'purchases.create', 'purchases.edit', 'purchases.delete',
            'sales.view', 'sales.create', 'sales.edit', 'sales.delete',
            'transfers.view', 'transfers.create', 'transfers.edit', 'transfers.delete', 'transfers.restore', 'transfers.approve',
            'stock-counts.view', 'stock-counts.create', 'stock-counts.edit', 'stock-counts.delete', 'stock-counts.restore', 'stock-counts.adjust',
            'customer-returns.view', 'customer-returns.create', 'customer-returns.edit', 'customer-returns.delete', 'customer-returns.restore', 'customer-returns.complete',
            'supplier-returns.view', 'supplier-returns.create', 'supplier-returns.edit', 'supplier-returns.delete', 'supplier-returns.restore', 'supplier-returns.complete',
            'audit.view', 'audit.export',
            'accounts-payable.view', 'accounts-payable.create', 'accounts-payable.edit', 'accounts-payable.delete', 'accounts-payable.restore', 'accounts-payable.pay',
            'accounts-receivable.view', 'accounts-receivable.create', 'accounts-receivable.edit', 'accounts-receivable.delete', 'accounts-receivable.restore', 'accounts-receivable.pay',
            'dashboard.view',
            'reports.view', 'reports.export', 'report.view', 'report.export',
            'notifications.view', 'notifications.create', 'notifications.edit', 'notifications.delete', 'notifications.restore', 'notifications.mark-read', 'notifications.mark-all-read',
            'settings.view', 'settings.create', 'settings.edit', 'settings.delete', 'settings.restore',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function createSuperAdmin(): User
    {
        $user = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'status' => UserStatusEnum::ACTIVE,
        ]);

        $role = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $role->syncPermissions(Permission::all());

        $user->assignRole('Super Admin');

        return $user;
    }

    protected function authenticate(): User
    {
        $user = $this->createSuperAdmin();

        $this->actingAs($user);

        return $user;
    }

    protected function createCategory(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'status' => 'active',
        ], $overrides));
    }

    protected function createSupplier(array $overrides = []): Supplier
    {
        return Supplier::create(array_merge([
            'company_name' => 'Test Supplier',
            'contact_name' => 'Contact',
            'email' => 'supplier@test.com',
            'phone' => '123456789',
            'status' => 'active',
        ], $overrides));
    }

    protected function createClient(array $overrides = []): Client
    {
        return Client::create(array_merge([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'status' => 'active',
        ], $overrides));
    }
}
