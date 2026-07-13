<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Models\Sale;
use App\Services\AccountsReceivable\AccountsReceivableService;

class CreateAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    public function execute(Sale $sale, ?string $dueAt = null): AccountsReceivable
    {
        return $this->service->createFromSale($sale, $dueAt);
    }
}
