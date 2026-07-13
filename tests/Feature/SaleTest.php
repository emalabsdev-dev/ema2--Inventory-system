<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class SaleTest extends TestCase
{
    private User $admin;

    private Client $client;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $this->client = $this->createClient();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id, 'price' => 100, 'cost' => 50]);

        WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 100,
        ]);
    }

    public function test_index_returns_sales(): void
    {
        Sale::factory()->count(3)->create([
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson('/api/sales');

        $response->assertStatus(200);
    }

    public function test_store_creates_sale(): void
    {
        $response = $this->postJson('/api/sales', [
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
            'sale_date' => now()->format('Y-m-d'),
            'items' => [
                ['product_id' => $this->product->id, 'product_name' => 'Test Product', 'quantity' => 2, 'unit_price' => 100],
            ],
            'payment_method' => 'cash',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'sale']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/sales', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_sale(): void
    {
        $sale = Sale::factory()->create([
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson("/api/sales/{$sale->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['sale']);
    }

    public function test_update_modifies_sale(): void
    {
        $sale = Sale::factory()->create([
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->putJson("/api/sales/{$sale->id}", [
            'notes' => 'Updated notes',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'sale']);
    }

    public function test_destroy_deletes_sale(): void
    {
        $sale = Sale::factory()->create([
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->deleteJson("/api/sales/{$sale->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
