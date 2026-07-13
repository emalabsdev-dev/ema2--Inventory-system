<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Models\Warehouse;
use App\Services\Warehouse\WarehouseService;

class RestoreWarehouseAction
{
    public function __construct(
        private readonly WarehouseService $warehouseService,
    ) {}

    public function execute(string $id): Warehouse
    {
        return $this->warehouseService->restoreWarehouse($id);
    }
}
