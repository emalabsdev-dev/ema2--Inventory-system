<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Models\AccountsPayable;
use App\Services\AccountsPayable\AccountsPayableService;

class MarkPaidAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    public function execute(AccountsPayable $accountsPayable, string $userId): AccountsPayable
    {
        return $this->service->markPaid($accountsPayable, $userId);
    }
}
