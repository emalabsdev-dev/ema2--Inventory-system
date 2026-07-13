<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Services\Sale\SaleService;

class UpdateSaleAction
{
    public function __construct(
        private readonly SaleService $saleService,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}>|null  $items
     */
    public function execute(Sale $sale, array $validated, ?array $items): Sale
    {
        return $this->saleService->saveSale($sale, $validated, $items);
    }
}
