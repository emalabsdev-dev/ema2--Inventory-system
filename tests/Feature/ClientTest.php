<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ClientTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_clients(): void
    {
        $this->createClient();
        $this->createClient(['name' => 'Another Client', 'email' => 'another@test.com']);

        $response = $this->getJson('/api/clients');

        $response->assertStatus(200);
    }

    public function test_store_creates_client(): void
    {
        $response = $this->postJson('/api/clients', [
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'phone' => '123456789',
            'status' => 'active',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'client']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/clients', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_client(): void
    {
        $client = $this->createClient();

        $response = $this->getJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['client']);
    }

    public function test_update_modifies_client(): void
    {
        $client = $this->createClient();

        $response = $this->putJson("/api/clients/{$client->id}", [
            'name' => 'Updated Client',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'client']);
    }

    public function test_destroy_deletes_client(): void
    {
        $client = $this->createClient();

        $response = $this->deleteJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_client_statistics(): void
    {
        $response = $this->getJson('/api/clients/stats');

        $response->assertStatus(200);
    }
}
