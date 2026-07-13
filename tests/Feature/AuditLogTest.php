<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_audit_logs(): void
    {
        AuditLog::factory()->count(3)->create();

        $response = $this->getJson('/api/audit-logs');

        $response->assertStatus(200);
    }

    public function test_show_returns_audit_log(): void
    {
        $log = AuditLog::factory()->create();

        $response = $this->getJson("/api/audit-logs/{$log->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['audit_log']);
    }
}
