<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Models\StockCount;
use App\Services\StockCount\StockCountService;

class UpdateStockCountAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $validated
     * @param  array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}>|null  $items
     */
    public function execute(StockCount $stockCount, array $validated, ?array $items): StockCount
    {
        return $this->stockCountService->updateStockCount($stockCount, $validated, $items);
    }
}
