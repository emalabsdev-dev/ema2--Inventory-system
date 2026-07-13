<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class ProductTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_products(): void
    {
        $category = $this->createCategory();
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
    }

    public function test_store_creates_product(): void
    {
        $category = $this->createCategory();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'category_id' => $category->id,
            'price' => 99.99,
            'cost' => 50.00,
            'unit' => 'unit',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'product']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_product(): void
    {
        $category = $this->createCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['product']);
    }

    public function test_update_modifies_product(): void
    {
        $category = $this->createCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product',
            'price' => 149.99,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'product']);
    }

    public function test_destroy_deletes_product(): void
    {
        $category = $this->createCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_bulk_delete_deletes_multiple_products(): void
    {
        $category = $this->createCategory();
        $products = Product::factory()->count(3)->create(['category_id' => $category->id]);
        $ids = $products->pluck('id')->toArray();

        $response = $this->postJson('/api/products/bulk-delete', ['ids' => $ids]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_restore_restores_soft_deleted_product(): void
    {
        $category = $this->createCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $product->delete();

        $response = $this->postJson("/api/products/{$product->id}/restore");

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'product']);
    }

    public function test_stats_returns_product_statistics(): void
    {
        $response = $this->getJson('/api/products/stats');

        $response->assertStatus(200);
    }

    public function test_export_returns_export_data(): void
    {
        $response = $this->getJson('/api/products/export');

        $response->assertStatus(200);
    }
}
