<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\StockCount\StockCountService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class StockCountServiceTest extends TestCase
{
    use RefreshDatabase;

    private StockCountService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new StockCountService;
    }

    public function test_has_duplicates_detects_duplicate_keys(): void
    {
        $items = [
            ['warehouse_product_id' => 'wp1', 'product_id' => 'p1', 'counted_quantity' => 10],
            ['warehouse_product_id' => 'wp2', 'product_id' => 'p2', 'counted_quantity' => 5],
            ['warehouse_product_id' => 'wp1', 'product_id' => 'p3', 'counted_quantity' => 3],
        ];

        $this->assertTrue($this->service->hasDuplicates($items, 'warehouse_product_id'));
        $this->assertFalse($this->service->hasDuplicates($items, 'product_id'));
    }

    public function test_has_duplicates_returns_false_for_unique(): void
    {
        $items = [
            ['warehouse_product_id' => 'wp1', 'product_id' => 'p1', 'counted_quantity' => 10],
            ['warehouse_product_id' => 'wp2', 'product_id' => 'p2', 'counted_quantity' => 5],
        ];

        $this->assertFalse($this->service->hasDuplicates($items, 'warehouse_product_id'));
        $this->assertFalse($this->service->hasDuplicates($items, 'product_id'));
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('open', $stats);
        $this->assertArrayHasKey('adjusted', $stats);
        $this->assertArrayHasKey('cancelled', $stats);
        $this->assertArrayHasKey('total_difference', $stats);
        $this->assertArrayHasKey('last_stock_count', $stats);
    }

    public function test_list_stock_counts_returns_paginated_results(): void
    {
        $request = new Request(['per_page' => 15]);
        $result = $this->service->listStockCounts($request);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
