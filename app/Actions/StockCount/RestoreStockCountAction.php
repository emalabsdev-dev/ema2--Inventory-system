<?php

declare(strict_types=1);

namespace App\Actions\StockCount;

use App\Models\StockCount;
use App\Services\StockCount\StockCountService;

class RestoreStockCountAction
{
    public function __construct(
        private readonly StockCountService $stockCountService,
    ) {}

    public function execute(string $id): StockCount
    {
        return $this->stockCountService->restoreStockCount($id);
    }
}
