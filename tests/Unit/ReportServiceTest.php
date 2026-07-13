<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Services\Report\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private ReportService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ReportService;
    }

    public function test_stock_valuation_returns_expected_structure(): void
    {
        $category = $this->createCategory();
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $result = $this->service->stockValuation();

        $this->assertArrayHasKey('summary', $result);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('products', $result['summary']);
        $this->assertArrayHasKey('total_stock', $result['summary']);
        $this->assertArrayHasKey('total_value', $result['summary']);
    }

    public function test_low_stock_returns_expected_structure(): void
    {
        $category = $this->createCategory();
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $result = $this->service->lowStock();

        $this->assertArrayHasKey('summary', $result);
        $this->assertArrayHasKey('data', $result);
    }

    public function test_movements_returns_expected_structure(): void
    {
        $result = $this->service->movements([]);

        $this->assertArrayHasKey('summary', $result);
        $this->assertArrayHasKey('data', $result);
    }

    public function test_export_returns_expected_structure(): void
    {
        $result = $this->service->export(['type' => 'stock-valuation']);

        $this->assertArrayHasKey('filename', $result);
        $this->assertArrayHasKey('headers', $result);
        $this->assertArrayHasKey('rows', $result);
    }

    public function test_csv_headers_returns_correct_headers(): void
    {
        $stockHeaders = $this->service->csvHeaders('stock-valuation');
        $this->assertContains('SKU', $stockHeaders);
        $this->assertContains('Producto', $stockHeaders);

        $lowStockHeaders = $this->service->csvHeaders('low-stock');
        $this->assertContains('Stock actual', $lowStockHeaders);
    }
}
