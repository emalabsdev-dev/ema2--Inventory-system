<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_roles(): void
    {
        $response = $this->getJson('/api/roles');

        $response->assertStatus(200);
    }

    public function test_store_creates_role(): void
    {
        $response = $this->postJson('/api/roles', [
            'name' => 'editor',
            'guard_name' => 'web',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'role']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/roles', []);

        $response->assertStatus(422);
    }

    public function test_show_returns_role(): void
    {
        $role = Role::create(['name' => 'custom-role', 'guard_name' => 'web']);

        $response = $this->getJson("/api/roles/{$role->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['role']);
    }

    public function test_update_modifies_role(): void
    {
        $role = Role::create(['name' => 'custom-role', 'guard_name' => 'web']);

        $response = $this->putJson("/api/roles/{$role->id}", [
            'name' => 'super-editor',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'role']);
    }

    public function test_destroy_deletes_role(): void
    {
        $role = Role::create(['name' => 'custom-role', 'guard_name' => 'web']);

        $response = $this->deleteJson("/api/roles/{$role->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }
}
