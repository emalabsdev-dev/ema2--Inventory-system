<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_categories(): void
    {
        $this->createCategory();
        $this->createCategory(['name' => 'Another Category', 'slug' => 'another-category']);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200);
    }

    public function test_store_creates_category(): void
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Test Category',
            'type' => 'product',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'category']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/categories', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_category(): void
    {
        $category = $this->createCategory();

        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['category']);
    }

    public function test_update_modifies_category(): void
    {
        $category = $this->createCategory();

        $response = $this->putJson("/api/categories/{$category->id}", [
            'name' => 'Updated Category',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'category']);
    }

    public function test_destroy_deletes_category(): void
    {
        $category = $this->createCategory();

        $response = $this->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
