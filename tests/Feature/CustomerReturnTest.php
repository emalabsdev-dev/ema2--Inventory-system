<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class CustomerReturnTest extends TestCase
{
    private User $admin;

    private Client $client;

    private Sale $sale;

    private SaleItem $saleItem;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $this->client = $this->createClient();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);

        WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 90,
        ]);

        $this->sale = Sale::factory()->create([
            'client_id' => $this->client->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $this->saleItem = SaleItem::factory()->create([
            'sale_id' => $this->sale->id,
            'product_id' => $this->product->id,
            'quantity' => 5,
            'unit_price' => 100,
        ]);
    }

    public function test_index_returns_customer_returns(): void
    {
        CustomerReturn::factory()->count(3)->create([
            'sale_id' => $this->sale->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson('/api/customer-returns');

        $response->assertStatus(200);
    }

    public function test_store_creates_customer_return(): void
    {
        $response = $this->postJson('/api/customer-returns', [
            'sale_id' => $this->sale->id,
            'warehouse_id' => $this->warehouse->id,
            'items' => [
                ['sale_item_id' => $this->saleItem->id, 'product_id' => $this->product->id, 'quantity' => 2],
            ],
            'reason' => 'Damaged product',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'customer_return']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/customer-returns', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_customer_return(): void
    {
        $cr = CustomerReturn::factory()->create([
            'sale_id' => $this->sale->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson("/api/customer-returns/{$cr->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['customer_return']);
    }

    public function test_destroy_deletes_customer_return(): void
    {
        $cr = CustomerReturn::factory()->create([
            'sale_id' => $this->sale->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->deleteJson("/api/customer-returns/{$cr->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
