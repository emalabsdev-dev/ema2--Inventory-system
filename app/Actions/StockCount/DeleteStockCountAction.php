<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Models\StockCount;
use App\Services\StockCount\StockCountService;

class DeleteStockCountAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    public function execute(StockCount $stockCount): void
    {
        $this->stockCountService->deleteStockCount($stockCount);
    }
}
