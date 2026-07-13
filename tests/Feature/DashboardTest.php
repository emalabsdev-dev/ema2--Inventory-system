<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->authenticate();
    }

    public function test_dashboard_endpoints_are_registered_and_authorized(): void
    {
        foreach ([
            '/api/dashboard',
            '/api/dashboard/stats',
            '/api/dashboard/charts',
            '/api/dashboard/activity',
            '/api/dashboard/top-products',
            '/api/dashboard/top-warehouses',
            '/api/dashboard/financial',
            '/api/dashboard/inventory',
        ] as $endpoint) {
            $this->getJson($endpoint)->assertOk();
        }
    }

    public function test_dashboard_returns_expected_enterprise_sections(): void
    {
        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'summary' => ['generated_at', 'filters', 'headline'],
                    'stats' => ['inventory', 'purchases', 'sales', 'transfers', 'stock_counts', 'returns', 'financial', 'notifications', 'audit', 'users'],
                    'charts',
                    'activity',
                    'top_products',
                    'top_warehouses',
                    'financial',
                    'inventory',
                ],
            ]);

        $this->getJson('/api/dashboard/stats?date_from=2026-01-01&date_to=2026-12-31')
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['inventory', 'purchases', 'sales', 'transfers', 'stock_counts', 'returns', 'financial', 'notifications', 'audit', 'users'],
            ]);

        $this->getJson('/api/dashboard/stats?date_from=2026-12-31&date_to=2026-01-01')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['date_to']);
    }
}
