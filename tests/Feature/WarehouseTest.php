<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;

class WarehouseTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_warehouses(): void
    {
        Warehouse::factory()->count(3)->create();

        $response = $this->getJson('/api/warehouses');

        $response->assertStatus(200);
    }

    public function test_store_creates_warehouse(): void
    {
        $response = $this->postJson('/api/warehouses', [
            'name' => 'Main Warehouse',
            'code' => 'WH-001',
            'city' => 'New York',
            'country' => 'USA',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'warehouse']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/warehouses', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_warehouse(): void
    {
        $warehouse = Warehouse::factory()->create();

        $response = $this->getJson("/api/warehouses/{$warehouse->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['warehouse']);
    }

    public function test_update_modifies_warehouse(): void
    {
        $warehouse = Warehouse::factory()->create();

        $response = $this->putJson("/api/warehouses/{$warehouse->id}", [
            'name' => 'Updated Warehouse',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'warehouse']);
    }

    public function test_destroy_deletes_warehouse(): void
    {
        $warehouse = Warehouse::factory()->create();

        $response = $this->deleteJson("/api/warehouses/{$warehouse->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_warehouse_statistics(): void
    {
        $response = $this->getJson('/api/warehouses/stats');

        $response->assertStatus(200);
    }

    public function test_bulk_delete_deletes_multiple_warehouses(): void
    {
        $warehouses = Warehouse::factory()->count(3)->create();
        $ids = $warehouses->pluck('id')->toArray();

        $response = $this->postJson('/api/warehouses/bulk-delete', ['ids' => $ids]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_restore_restores_soft_deleted_warehouse(): void
    {
        $warehouse = Warehouse::factory()->create();
        $warehouse->delete();

        $response = $this->postJson("/api/warehouses/{$warehouse->id}/restore");

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'warehouse']);
    }
}
