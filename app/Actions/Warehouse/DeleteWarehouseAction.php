<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Models\Warehouse;
use App\Services\Warehouse\WarehouseService;

class DeleteWarehouseAction
{
    public function __construct(
        private readonly WarehouseService $warehouseService,
    ) {}

    public function execute(Warehouse $warehouse): void
    {
        $this->warehouseService->deleteWarehouse($warehouse);
    }
}
