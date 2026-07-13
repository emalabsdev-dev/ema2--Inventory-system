<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class WarehouseProductTest extends TestCase
{
    private User $admin;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);
    }

    public function test_index_returns_warehouse_products(): void
    {
        WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->getJson('/api/warehouse-products');

        $response->assertStatus(200);
    }

    public function test_store_creates_warehouse_product(): void
    {
        $response = $this->postJson('/api/warehouse-products', [
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 50,
            'minimum_stock' => 10,
            'maximum_stock' => 200,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'warehouse_product']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/warehouse-products', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_warehouse_product(): void
    {
        $wp = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->getJson("/api/warehouse-products/{$wp->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['warehouse_product']);
    }

    public function test_update_modifies_warehouse_product(): void
    {
        $wp = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->putJson("/api/warehouse-products/{$wp->id}", [
            'quantity' => 200,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'warehouse_product']);
    }

    public function test_destroy_deletes_warehouse_product(): void
    {
        $wp = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->deleteJson("/api/warehouse-products/{$wp->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_statistics(): void
    {
        $response = $this->getJson('/api/warehouse-products/stats');

        $response->assertStatus(200);
    }
}
