<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_permissions(): void
    {
        $response = $this->getJson('/api/permissions');

        $response->assertStatus(200);
    }
}
