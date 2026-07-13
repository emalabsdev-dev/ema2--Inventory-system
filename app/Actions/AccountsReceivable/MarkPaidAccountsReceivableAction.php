<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Services\AccountsReceivable\AccountsReceivableService;

class MarkPaidAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    public function execute(AccountsReceivable $accountsReceivable, string $userId): AccountsReceivable
    {
        return $this->service->markPaid($accountsReceivable, $userId);
    }
}
