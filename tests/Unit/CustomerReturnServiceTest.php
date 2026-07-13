<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\CustomerReturn\CustomerReturnService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class CustomerReturnServiceTest extends TestCase
{
    use RefreshDatabase;

    private CustomerReturnService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CustomerReturnService;
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('draft', $stats);
        $this->assertArrayHasKey('completed', $stats);
        $this->assertArrayHasKey('cancelled', $stats);
        $this->assertArrayHasKey('quantity', $stats);
    }

    public function test_list_returns_returns_paginated_results(): void
    {
        $request = new Request(['per_page' => 15]);
        $result = $this->service->listReturns($request);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }
}
