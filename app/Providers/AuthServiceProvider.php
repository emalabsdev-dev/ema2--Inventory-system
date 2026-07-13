<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Kardex;
use App\Models\Notification;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Role;
use App\Models\Sale;
use App\Models\StockCount;
use App\Models\Supplier;
use App\Models\SupplierReturn;
use App\Models\SystemSetting;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Policies\AccountsPayablePolicy;
use App\Policies\AccountsReceivablePolicy;
use App\Policies\AuditLogPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ClientPolicy;
use App\Policies\CustomerReturnPolicy;
use App\Policies\DashboardPolicy;
use App\Policies\InventoryMovementPolicy;
use App\Policies\KardexPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\ProductPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\ReportPolicy;
use App\Policies\RolePolicy;
use App\Policies\SalePolicy;
use App\Policies\StockCountPolicy;
use App\Policies\SupplierPolicy;
use App\Policies\SupplierReturnPolicy;
use App\Policies\SystemSettingPolicy;
use App\Policies\TransferOrderPolicy;
use App\Policies\UserPolicy;
use App\Policies\WarehousePolicy;
use App\Policies\WarehouseProductPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        AccountsPayable::class => AccountsPayablePolicy::class,
        AccountsReceivable::class => AccountsReceivablePolicy::class,
        AuditLog::class => AuditLogPolicy::class,
        Category::class => CategoryPolicy::class,
        Client::class => ClientPolicy::class,
        CustomerReturn::class => CustomerReturnPolicy::class,
        Supplier::class => SupplierPolicy::class,
        SupplierReturn::class => SupplierReturnPolicy::class,
        PurchaseOrder::class => PurchaseOrderPolicy::class,
        Product::class => ProductPolicy::class,
        InventoryMovement::class => InventoryMovementPolicy::class,
        Kardex::class => KardexPolicy::class,
        Notification::class => NotificationPolicy::class,
        Sale::class => SalePolicy::class,
        StockCount::class => StockCountPolicy::class,
        SystemSetting::class => SystemSettingPolicy::class,
        TransferOrder::class => TransferOrderPolicy::class,
        Warehouse::class => WarehousePolicy::class,
        WarehouseProduct::class => WarehouseProductPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('viewDashboard', [DashboardPolicy::class, 'view']);
        Gate::define('viewReports', [ReportPolicy::class, 'view']);
        Gate::define('exportReports', [ReportPolicy::class, 'export']);
    }
}
