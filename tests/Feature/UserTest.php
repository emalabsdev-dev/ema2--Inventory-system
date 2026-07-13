<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_paginated_users(): void
    {
        User::factory()->count(5)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);
    }

    public function test_store_creates_user(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'Str0ng!P@ssw0rd#2024',
            'password_confirmation' => 'Str0ng!P@ssw0rd#2024',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'user']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/users', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_user(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['user']);
    }

    public function test_update_modifies_user(): void
    {
        $user = User::factory()->create();

        $response = $this->putJson("/api/users/{$user->id}", [
            'name' => 'Modified Name',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'user']);
    }

    public function test_destroy_deletes_user(): void
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
