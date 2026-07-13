<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Services\Sale\SaleService;

class CreateSaleAction
{
    public function __construct(
        private readonly SaleService $saleService,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}>  $items
     */
    public function execute(array $validated, array $items): Sale
    {
        return $this->saleService->saveSale(new Sale, $validated, $items);
    }
}
