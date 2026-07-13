<?php

declare(strict_types=1);

namespace App\Actions\Purchase;

use App\Models\PurchaseOrder;
use App\Services\Purchase\PurchaseService;

class DeletePurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseService $purchaseService,
    ) {}

    public function execute(PurchaseOrder $purchaseOrder): void
    {
        $this->purchaseService->deletePurchaseOrder($purchaseOrder);
    }
}
