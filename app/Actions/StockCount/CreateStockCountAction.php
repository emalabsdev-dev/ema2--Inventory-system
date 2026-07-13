<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Models\StockCount;
use App\Services\StockCount\StockCountService;

class CreateStockCountAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $validated
     * @param  array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}>  $items
     */
    public function execute(array $validated, array $items, ?string $userId): StockCount
    {
        return $this->stockCountService->createStockCount($validated, $items, $userId);
    }
}
