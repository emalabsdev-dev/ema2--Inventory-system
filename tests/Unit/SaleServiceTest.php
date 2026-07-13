<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Services\Sale\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleServiceTest extends TestCase
{
    use RefreshDatabase;

    private SaleService $service;

    private Warehouse $warehouse;

    private Product $product;

    private WarehouseProduct $stock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new SaleService;
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id, 'price' => 100]);
        $this->stock = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'reserved_quantity' => 10,
            'available_quantity' => 90,
        ]);
    }

    public function test_save_sale_creates_sale_with_items(): void
    {
        $client = $this->createClient();
        $sale = $this->service->saveSale(new Sale, [
            'client_id' => $client->id,
            'warehouse_id' => $this->warehouse->id,
            'sale_date' => now()->format('Y-m-d'),
            'status' => 'pending',
        ], [
            [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'quantity' => 5,
                'unit_price' => 100,
            ],
        ]);

        $this->assertInstanceOf(Sale::class, $sale);
        $this->assertEquals(5, $sale->items->first()->quantity);
        $this->assertEquals(500, $sale->subtotal);
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('monthly_total', $stats);
        $this->assertArrayHasKey('transactions', $stats);
        $this->assertArrayHasKey('refunded', $stats);
        $this->assertArrayHasKey('average_ticket', $stats);
        $this->assertArrayHasKey('pending_payments', $stats);
        $this->assertArrayHasKey('reserved_sales', $stats);
    }
}
