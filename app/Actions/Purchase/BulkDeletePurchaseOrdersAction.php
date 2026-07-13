<?php

declare(strict_types=1);

namespace App\Actions\Purchase;

use App\Services\Purchase\PurchaseService;

class BulkDeletePurchaseOrdersAction
{
    public function __construct(
        private readonly PurchaseService $purchaseService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->purchaseService->bulkDeletePurchaseOrders($ids);
    }
}
