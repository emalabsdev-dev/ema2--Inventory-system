<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockCount;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class StockCountTest extends TestCase
{
    private User $admin;

    private Warehouse $warehouse;

    private Product $product;

    private WarehouseProduct $wp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);

        $this->wp = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 90,
        ]);
    }

    public function test_index_returns_stock_counts(): void
    {
        StockCount::factory()->count(3)->create([
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson('/api/stock-counts');

        $response->assertStatus(200);
    }

    public function test_store_creates_stock_count(): void
    {
        $response = $this->postJson('/api/stock-counts', [
            'warehouse_id' => $this->warehouse->id,
            'items' => [
                ['warehouse_product_id' => $this->wp->id, 'product_id' => $this->product->id, 'counted_quantity' => 95],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'stock_count']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/stock-counts', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_stock_count(): void
    {
        $sc = StockCount::factory()->create([
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson("/api/stock-counts/{$sc->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['stock_count']);
    }

    public function test_destroy_deletes_stock_count(): void
    {
        $sc = StockCount::factory()->create([
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->deleteJson("/api/stock-counts/{$sc->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
