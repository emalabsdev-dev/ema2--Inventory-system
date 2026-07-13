<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ReportTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_inventory_report_returns_data(): void
    {
        $response = $this->getJson('/api/reports/inventory');

        $response->assertStatus(200);
    }

    public function test_inventory_report_with_date_filters(): void
    {
        $response = $this->getJson('/api/reports/inventory?date_from=2024-01-01&date_to=2024-12-31');

        $response->assertStatus(200);
    }

    public function test_sales_report_returns_data(): void
    {
        $response = $this->getJson('/api/reports/sales');

        $response->assertStatus(200);
    }

    public function test_sales_report_with_filters(): void
    {
        $response = $this->getJson('/api/reports/sales?date_from=2024-01-01&date_to=2024-12-31');

        $response->assertStatus(200);
    }

    public function test_purchases_report_returns_data(): void
    {
        $response = $this->getJson('/api/reports/purchases');

        $response->assertStatus(200);
    }

    public function test_purchases_report_with_filters(): void
    {
        $response = $this->getJson('/api/reports/purchases?date_from=2024-01-01&date_to=2024-12-31');

        $response->assertStatus(200);
    }

    public function test_profit_loss_report_returns_data(): void
    {
        $response = $this->getJson('/api/reports/profit-loss');

        $response->assertStatus(200);
    }

    public function test_profit_loss_report_with_filters(): void
    {
        $response = $this->getJson('/api/reports/profit-loss?date_from=2024-01-01&date_to=2024-12-31');

        $response->assertStatus(200);
    }
}
