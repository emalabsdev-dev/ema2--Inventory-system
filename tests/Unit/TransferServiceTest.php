<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Services\Transfer\TransferService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class TransferServiceTest extends TestCase
{
    use RefreshDatabase;

    private TransferService $service;

    private Warehouse $origin;

    private Warehouse $destination;

    private Product $product;

    private WarehouseProduct $stock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new TransferService;
        $this->origin = Warehouse::factory()->create(['status' => 'active', 'is_main' => true]);
        $this->destination = Warehouse::factory()->create(['status' => 'active', 'is_main' => false]);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);
        $this->stock = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->origin->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'reserved_quantity' => 10,
            'available_quantity' => 90,
        ]);
    }

    public function test_has_duplicate_products_detects_duplicates(): void
    {
        $items = [
            ['product_id' => 'p1', 'quantity' => 5],
            ['product_id' => 'p2', 'quantity' => 3],
            ['product_id' => 'p1', 'quantity' => 2],
        ];

        $this->assertTrue($this->service->hasDuplicateProducts($items));
    }

    public function test_has_duplicate_products_returns_false_for_unique(): void
    {
        $items = [
            ['product_id' => 'p1', 'quantity' => 5],
            ['product_id' => 'p2', 'quantity' => 3],
        ];

        $this->assertFalse($this->service->hasDuplicateProducts($items));
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('pending', $stats);
        $this->assertArrayHasKey('completed', $stats);
        $this->assertArrayHasKey('products_transferred', $stats);
        $this->assertArrayHasKey('warehouses_used', $stats);
        $this->assertArrayHasKey('last_transfer', $stats);
    }

    public function test_list_transfers_returns_paginated_results(): void
    {
        $request = new Request(['per_page' => 15]);
        $result = $this->service->listTransfers($request);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
