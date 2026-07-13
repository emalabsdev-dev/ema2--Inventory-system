<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\Purchase\PurchaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PurchaseServiceTest extends TestCase
{
    use RefreshDatabase;

    private PurchaseService $service;

    private Supplier $supplier;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new PurchaseService;
        $this->supplier = $this->createSupplier();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);
    }

    public function test_create_purchase_order_creates_order_with_items(): void
    {
        $order = $this->service->createPurchaseOrder([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'order_date' => now()->format('Y-m-d'),
            'status' => 'draft',
        ], [
            [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'quantity' => 10,
                'unit_cost' => 50,
            ],
        ], Str::uuid()->toString());

        $this->assertInstanceOf(PurchaseOrder::class, $order);
        $this->assertEquals(10, $order->items->first()->quantity);
        $this->assertEquals(500, $order->subtotal);
        $this->assertEquals('draft', $order->status->value);
    }

    public function test_create_purchase_order_calculates_totals(): void
    {
        $order = $this->service->createPurchaseOrder([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'order_date' => now()->format('Y-m-d'),
            'tax_percentage' => 18,
            'discount_percentage' => 10,
            'shipping_cost' => 50,
            'status' => 'draft',
        ], [
            [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'quantity' => 10,
                'unit_cost' => 100,
            ],
        ], Str::uuid()->toString());

        $this->assertEquals(1000, $order->subtotal);
        $this->assertEquals(180, $order->tax_amount);
        $this->assertEquals(100, $order->discount_amount);
        $this->assertEquals(50, $order->shipping_cost);
        $this->assertEquals(1130, $order->total_amount);
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('total_pending_amount', $stats);
        $this->assertArrayHasKey('orders_sent', $stats);
        $this->assertArrayHasKey('pending_received', $stats);
        $this->assertArrayHasKey('overdue_payments', $stats);
    }
}
