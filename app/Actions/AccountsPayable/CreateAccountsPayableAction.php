<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Models\AccountsPayable;
use App\Models\PurchaseOrder;
use App\Services\AccountsPayable\AccountsPayableService;

class CreateAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    public function execute(PurchaseOrder $order, ?string $dueAt = null): AccountsPayable
    {
        return $this->service->createFromPurchase($order, $dueAt);
    }
}
