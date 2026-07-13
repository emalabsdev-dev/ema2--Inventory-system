<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;

class PurchaseOrderTest extends TestCase
{
    private User $admin;

    private Supplier $supplier;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $this->supplier = $this->createSupplier();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id, 'cost' => 50]);
    }

    public function test_index_returns_purchase_orders(): void
    {
        PurchaseOrder::factory()->count(3)->create([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson('/api/purchases');

        $response->assertStatus(200);
    }

    public function test_store_creates_purchase_order(): void
    {
        $response = $this->postJson('/api/purchases', [
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'order_date' => now()->format('Y-m-d'),
            'items' => [
                ['product_id' => $this->product->id, 'product_name' => 'Test Product', 'quantity' => 5, 'unit_cost' => 50],
            ],
            'notes' => 'Test order',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'purchase_order']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/purchases', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_purchase_order(): void
    {
        $po = PurchaseOrder::factory()->create([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson("/api/purchases/{$po->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['purchase_order']);
    }

    public function test_update_modifies_purchase_order(): void
    {
        $po = PurchaseOrder::factory()->create([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'status' => 'draft',
        ]);

        $response = $this->putJson("/api/purchases/{$po->id}", [
            'notes' => 'Updated notes',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'purchase_order']);
    }

    public function test_destroy_deletes_purchase_order(): void
    {
        $po = PurchaseOrder::factory()->create([
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'status' => 'draft',
        ]);

        $response = $this->deleteJson("/api/purchases/{$po->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
