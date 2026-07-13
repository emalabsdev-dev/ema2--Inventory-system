<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use App\Services\SystemSetting\SystemSettingService;
use Tests\TestCase;

class SystemSettingTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_settings(): void
    {
        SystemSetting::factory()->count(3)->create();

        $response = $this->getJson('/api/settings');

        $response->assertStatus(200);
    }

    public function test_store_creates_setting(): void
    {
        $response = $this->postJson('/api/settings', [
            'group' => 'company',
            'key' => 'support_email',
            'type' => 'email',
            'value' => 'support@example.com',
            'description' => 'Support email',
            'is_public' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'setting']);
    }

    public function test_store_validates_typed_value(): void
    {
        $response = $this->postJson('/api/settings', [
            'group' => 'inventory',
            'key' => 'low_stock_threshold',
            'type' => 'integer',
            'value' => 'not-integer',
        ]);

        $response->assertStatus(422);
    }

    public function test_show_returns_setting(): void
    {
        $setting = SystemSetting::factory()->create();

        $response = $this->getJson("/api/settings/{$setting->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['setting']);
    }

    public function test_update_modifies_setting(): void
    {
        $setting = SystemSetting::factory()->create(['type' => 'string', 'value' => ['value' => 'old']]);

        $response = $this->putJson("/api/settings/{$setting->id}", [
            'value' => 'new value',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('setting.value', 'new value');
    }

    public function test_destroy_deletes_setting(): void
    {
        $setting = SystemSetting::factory()->create();

        $response = $this->deleteJson("/api/settings/{$setting->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_restore_restores_setting(): void
    {
        $setting = SystemSetting::factory()->create();
        $setting->delete();

        $response = $this->postJson("/api/settings/{$setting->id}/restore");

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'setting']);
    }

    public function test_stats_returns_setting_statistics(): void
    {
        SystemSetting::factory()->count(2)->create();

        $response = $this->getJson('/api/settings/stats');

        $response->assertStatus(200)
            ->assertJsonStructure(['total', 'public', 'private', 'trashed', 'by_group', 'by_type']);
    }

    public function test_service_returns_cached_grouped_settings(): void
    {
        SystemSetting::factory()->create([
            'group' => 'company',
            'key' => 'company_name',
            'type' => 'string',
            'value' => ['value' => 'InventoryPro'],
            'is_public' => true,
        ]);

        $settings = app(SystemSettingService::class)->cachedSettings(publicOnly: true);

        $this->assertSame('InventoryPro', $settings['company']['company_name']);
    }
}
