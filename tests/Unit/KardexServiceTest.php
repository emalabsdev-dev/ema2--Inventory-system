<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\InventoryMovementTypeEnum;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\Kardex\KardexService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class KardexServiceTest extends TestCase
{
    use RefreshDatabase;

    private KardexService $service;

    private Warehouse $warehouse;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new KardexService;
    }

    public function test_entry_types_returns_correct_values(): void
    {
        $entries = $this->service->entryTypes();

        $this->assertContains(InventoryMovementTypeEnum::MANUAL_ENTRY->value, $entries);
        $this->assertContains(InventoryMovementTypeEnum::INITIAL_STOCK->value, $entries);
        $this->assertContains(InventoryMovementTypeEnum::PURCHASE->value, $entries);
        $this->assertContains(InventoryMovementTypeEnum::TRANSFER_IN->value, $entries);
        $this->assertContains(InventoryMovementTypeEnum::RETURN_CUSTOMER->value, $entries);
        $this->assertCount(5, $entries);
    }

    public function test_exit_types_returns_correct_values(): void
    {
        $exits = $this->service->exitTypes();

        $this->assertContains(InventoryMovementTypeEnum::MANUAL_EXIT->value, $exits);
        $this->assertContains(InventoryMovementTypeEnum::SALE->value, $exits);
        $this->assertContains(InventoryMovementTypeEnum::TRANSFER_OUT->value, $exits);
        $this->assertContains(InventoryMovementTypeEnum::RETURN_SUPPLIER->value, $exits);
        $this->assertCount(4, $exits);
    }

    public function test_list_kardex_returns_paginated_results(): void
    {
        $request = new Request(['per_page' => 15]);
        $result = $this->service->listKardex($request);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
