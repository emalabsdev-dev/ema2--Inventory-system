<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\SupplierReturn;
use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;

class SupplierReturnTest extends TestCase
{
    private User $admin;

    private PurchaseOrder $purchaseOrder;

    private PurchaseOrderItem $poItem;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $supplier = $this->createSupplier();
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);

        $this->purchaseOrder = PurchaseOrder::factory()->create([
            'supplier_id' => $supplier->id,
            'warehouse_id' => $this->warehouse->id,
            'status' => 'received',
        ]);

        $this->poItem = PurchaseOrderItem::factory()->create([
            'purchase_order_id' => $this->purchaseOrder->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
            'received_quantity' => 10,
            'unit_cost' => 50,
        ]);
    }

    public function test_index_returns_supplier_returns(): void
    {
        SupplierReturn::factory()->count(3)->create([
            'purchase_order_id' => $this->purchaseOrder->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson('/api/supplier-returns');

        $response->assertStatus(200);
    }

    public function test_store_creates_supplier_return(): void
    {
        $response = $this->postJson('/api/supplier-returns', [
            'purchase_order_id' => $this->purchaseOrder->id,
            'warehouse_id' => $this->warehouse->id,
            'items' => [
                ['purchase_order_item_id' => $this->poItem->id, 'product_id' => $this->product->id, 'quantity' => 2],
            ],
            'reason' => 'Defective item',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'supplier_return']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/supplier-returns', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_supplier_return(): void
    {
        $sr = SupplierReturn::factory()->create([
            'purchase_order_id' => $this->purchaseOrder->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->getJson("/api/supplier-returns/{$sr->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['supplier_return']);
    }

    public function test_destroy_deletes_supplier_return(): void
    {
        $sr = SupplierReturn::factory()->create([
            'purchase_order_id' => $this->purchaseOrder->id,
            'warehouse_id' => $this->warehouse->id,
        ]);

        $response = $this->deleteJson("/api/supplier-returns/{$sr->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
