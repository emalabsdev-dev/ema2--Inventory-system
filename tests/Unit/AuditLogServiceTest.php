<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Filters\AuditLogFilters;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\Category;
use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\StockCount;
use App\Models\Supplier;
use App\Models\SupplierReturn;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuditLogService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new AuditLogService;
    }

    public function test_module_for_maps_models_correctly(): void
    {
        $this->assertEquals('users', $this->service->moduleFor(User::class));
        $this->assertEquals('products', $this->service->moduleFor(Product::class));
        $this->assertEquals('categories', $this->service->moduleFor(Category::class));
        $this->assertEquals('clients', $this->service->moduleFor(Client::class));
        $this->assertEquals('suppliers', $this->service->moduleFor(Supplier::class));
        $this->assertEquals('warehouses', $this->service->moduleFor(Warehouse::class));
        $this->assertEquals('stock', $this->service->moduleFor(WarehouseProduct::class));
        $this->assertEquals('inventory', $this->service->moduleFor(InventoryMovement::class));
        $this->assertEquals('purchases', $this->service->moduleFor(PurchaseOrder::class));
        $this->assertEquals('sales', $this->service->moduleFor(Sale::class));
        $this->assertEquals('transfers', $this->service->moduleFor(TransferOrder::class));
        $this->assertEquals('stock_counts', $this->service->moduleFor(StockCount::class));
        $this->assertEquals('returns', $this->service->moduleFor(CustomerReturn::class));
        $this->assertEquals('returns', $this->service->moduleFor(SupplierReturn::class));
        $this->assertEquals('accounts_receivable', $this->service->moduleFor(AccountsReceivable::class));
        $this->assertEquals('accounts_payable', $this->service->moduleFor(AccountsPayable::class));
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('total_events', $stats);
        $this->assertArrayHasKey('events_today', $stats);
        $this->assertArrayHasKey('active_users', $stats);
        $this->assertArrayHasKey('top_modules', $stats);
        $this->assertArrayHasKey('top_actions', $stats);
        $this->assertArrayHasKey('last_event', $stats);
    }

    public function test_list_logs_returns_paginated_results(): void
    {
        $filters = new AuditLogFilters;
        $result = $this->service->listLogs($filters, 'created_at', 'desc', 15, []);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
