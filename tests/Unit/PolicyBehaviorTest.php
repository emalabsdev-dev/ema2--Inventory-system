<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\AccountsPayable;
use App\Models\Notification;
use App\Models\Role;
use App\Models\StockCount;
use App\Models\User;
use App\Models\Warehouse;
use App\Policies\AccountsPayablePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\RolePolicy;
use App\Policies\StockCountPolicy;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PolicyBehaviorTest extends TestCase
{
    public function test_role_policy_prevents_update_and_delete_of_system_roles(): void
    {
        $user = $this->userWithPermissions(['roles.edit', 'roles.delete']);
        $role = Role::create(['name' => 'System Role', 'guard_name' => 'web']);
        $role->metadata()->create(['is_system' => true, 'description' => 'Protected']);
        $policy = new RolePolicy;

        $this->assertFalse($policy->update($user, $role));
        $this->assertFalse($policy->delete($user, $role));
    }

    public function test_notification_policy_allows_owner_but_denies_other_users(): void
    {
        $owner = $this->userWithPermissions(['notifications.view', 'notifications.edit', 'notifications.delete']);
        $other = $this->userWithPermissions(['notifications.view', 'notifications.edit', 'notifications.delete']);
        $notification = Notification::factory()->create(['user_id' => $owner->id]);
        $policy = new NotificationPolicy;

        $this->assertTrue($policy->view($owner, $notification));
        $this->assertTrue($policy->update($owner, $notification));
        $this->assertTrue($policy->delete($owner, $notification));
        $this->assertFalse($policy->view($other, $notification));
        $this->assertFalse($policy->update($other, $notification));
        $this->assertFalse($policy->delete($other, $notification));
    }

    public function test_financial_and_stock_count_policies_require_specific_permissions(): void
    {
        $allowed = $this->userWithPermissions(['accounts-payable.pay', 'stock-counts.adjust']);
        $denied = $this->userWithPermissions([]);
        $payable = new AccountsPayable;
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $stockCount = StockCount::factory()->create(['warehouse_id' => $warehouse->id, 'status' => 'draft']);

        $this->assertTrue((new AccountsPayablePolicy)->pay($allowed, $payable));
        $this->assertFalse((new AccountsPayablePolicy)->pay($denied, $payable));
        $this->assertTrue((new StockCountPolicy)->adjust($allowed, $stockCount));
        $this->assertFalse((new StockCountPolicy)->adjust($denied, $stockCount));
    }

    /** @param array<int, string> $permissions */
    private function userWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Role '.uniqid(), 'guard_name' => 'web']);
        $role->syncPermissions(Permission::whereIn('name', $permissions)->get());
        $user->assignRole($role);

        return $user;
    }
}
