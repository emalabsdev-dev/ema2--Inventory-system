<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Services\StockCount\StockCountService;

class BulkDeleteStockCountsAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->stockCountService->bulkDeleteStockCounts($ids);
    }
}
