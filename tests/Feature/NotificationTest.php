<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->authenticate();
    }

    public function test_notification_endpoints_are_registered(): void
    {
        $user = auth()->user();
        $notification = Notification::factory()->create(['user_id' => $user?->id]);

        $this->getJson('/api/notifications')->assertOk();
        $this->getJson('/api/notifications/stats')->assertOk();
        $this->getJson('/api/notifications/unread-count')->assertOk();
        $this->getJson("/api/notifications/{$notification->id}")->assertOk();
    }

    public function test_notification_state_actions_are_registered(): void
    {
        $user = auth()->user();
        $notification = Notification::factory()->create(['user_id' => $user?->id]);

        $this->patchJson("/api/notifications/{$notification->id}/mark-read")->assertOk();
        $this->patchJson('/api/notifications/mark-all-read')->assertOk();
        $this->postJson('/api/notifications/delete-all-read')->assertOk();
    }
}
