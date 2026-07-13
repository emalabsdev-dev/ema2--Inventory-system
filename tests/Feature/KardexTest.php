<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class KardexTest extends TestCase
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
        $stock = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 90,
        ]);
    }

    public function test_index_returns_kardex(): void
    {
        $response = $this->getJson('/api/kardex');

        $response->assertStatus(200);
    }

    public function test_stats_returns_kardex_statistics(): void
    {
        $response = $this->getJson('/api/kardex/stats');

        $response->assertStatus(200);
    }

    public function test_export_returns_export_data(): void
    {
        $response = $this->getJson('/api/kardex/export');

        $response->assertStatus(200);
    }
}
