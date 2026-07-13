<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Services\Warehouse\WarehouseService;

class BulkDeleteWarehousesAction
{
    public function __construct(
        private readonly WarehouseService $warehouseService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): int
    {
        return $this->warehouseService->bulkDeleteWarehouses($ids);
    }
}
