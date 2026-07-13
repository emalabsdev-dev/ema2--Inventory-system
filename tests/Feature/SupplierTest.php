<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_suppliers(): void
    {
        $this->createSupplier();
        $this->createSupplier(['company_name' => 'Another Supplier', 'email' => 'another@test.com']);

        $response = $this->getJson('/api/suppliers');

        $response->assertStatus(200);
    }

    public function test_store_creates_supplier(): void
    {
        $response = $this->postJson('/api/suppliers', [
            'company_name' => 'Test Supplier Corp',
            'contact_name' => 'John Doe',
            'email' => 'supplier@test.com',
            'phone' => '123456789',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'supplier']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/suppliers', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_supplier(): void
    {
        $supplier = $this->createSupplier();

        $response = $this->getJson("/api/suppliers/{$supplier->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['supplier']);
    }

    public function test_update_modifies_supplier(): void
    {
        $supplier = $this->createSupplier();

        $response = $this->putJson("/api/suppliers/{$supplier->id}", [
            'company_name' => 'Updated Supplier Corp',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'supplier']);
    }

    public function test_destroy_deletes_supplier(): void
    {
        $supplier = $this->createSupplier();

        $response = $this->deleteJson("/api/suppliers/{$supplier->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_supplier_statistics(): void
    {
        $response = $this->getJson('/api/suppliers/stats');

        $response->assertStatus(200);
    }
}
