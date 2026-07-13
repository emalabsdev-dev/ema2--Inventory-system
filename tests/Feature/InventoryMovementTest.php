<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryMovementTypeEnum;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Tests\TestCase;

class InventoryMovementTest extends TestCase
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
        WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'available_quantity' => 90,
        ]);
    }

    public function test_index_returns_movements(): void
    {
        $response = $this->getJson('/api/inventory-movements');

        $response->assertStatus(200);
    }

    public function test_store_creates_movement(): void
    {
        $response = $this->postJson('/api/inventory-movements', [
            'product_id' => $this->product->id,
            'warehouse_id' => $this->warehouse->id,
            'movement_type' => InventoryMovementTypeEnum::MANUAL_ENTRY->value,
            'quantity' => 10,
            'reference_type' => 'manual',
            'reference_id' => null,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'movement']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/inventory-movements', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_movement(): void
    {
        $movement = InventoryMovement::factory()->create();

        $response = $this->getJson("/api/inventory-movements/{$movement->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['movement']);
    }

    public function test_stats_returns_statistics(): void
    {
        $response = $this->getJson('/api/inventory-movements/stats');

        $response->assertStatus(200);
    }
}
