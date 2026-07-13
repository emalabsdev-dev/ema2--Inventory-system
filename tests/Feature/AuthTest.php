<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_login_with_valid_credentials_returns_token(): void
    {
        $this->authenticate();

        $response = $this->postJson('/api/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'user']);
    }

    public function test_login_with_invalid_credentials_returns_error(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'nonexistent@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_user_can_access_protected_endpoints(): void
    {
        $user = $this->authenticate();

        $response = $this->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJsonStructure(['user']);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->authenticate();

        $response = $this->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_protected_endpoints_require_authentication(): void
    {
        $response = $this->getJson('/api/users');

        $response->assertStatus(401);
    }
}
