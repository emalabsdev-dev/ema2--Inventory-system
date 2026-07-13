<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class TransferOrderTest extends TestCase
{
    private User $admin;

    private Warehouse $origin;

    private Warehouse $destination;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
        $category = $this->createCategory();
        $this->origin = Warehouse::factory()->create(['status' => 'active']);
        $this->destination = Warehouse::factory()->create(['status' => 'active']);
        $this->product = Product::factory()->create(['category_id' => $category->id]);

        WarehouseProduct::factory()->create([
            'warehouse_id' => $this->origin->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 80,
        ]);
    }

    public function test_index_returns_transfer_orders(): void
    {
        TransferOrder::factory()->count(3)->create([
            'origin_warehouse_id' => $this->origin->id,
            'destination_warehouse_id' => $this->destination->id,
        ]);

        $response = $this->getJson('/api/transfers');

        $response->assertStatus(200);
    }

    public function test_store_creates_transfer_order(): void
    {
        $response = $this->postJson('/api/transfers', [
            'origin_warehouse_id' => $this->origin->id,
            'destination_warehouse_id' => $this->destination->id,
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 5],
            ],
            'notes' => 'Test transfer',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'transfer']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/transfers', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_transfer_order(): void
    {
        $to = TransferOrder::factory()->create([
            'origin_warehouse_id' => $this->origin->id,
            'destination_warehouse_id' => $this->destination->id,
        ]);

        $response = $this->getJson("/api/transfers/{$to->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['transfer']);
    }

    public function test_update_modifies_transfer_order(): void
    {
        $to = TransferOrder::factory()->create([
            'origin_warehouse_id' => $this->origin->id,
            'destination_warehouse_id' => $this->destination->id,
            'status' => 'draft',
        ]);

        $response = $this->putJson("/api/transfers/{$to->id}", [
            'notes' => 'Updated notes',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'transfer']);
    }

    public function test_destroy_deletes_transfer_order(): void
    {
        $to = TransferOrder::factory()->create([
            'origin_warehouse_id' => $this->origin->id,
            'destination_warehouse_id' => $this->destination->id,
        ]);

        $response = $this->deleteJson("/api/transfers/{$to->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
