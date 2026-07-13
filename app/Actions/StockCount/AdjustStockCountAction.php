<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Models\StockCount;
use App\Services\StockCount\StockCountService;

class AdjustStockCountAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    public function execute(string $id, ?string $userId): StockCount
    {
        return $this->stockCountService->adjustStockCount($id, $userId);
    }
}
