<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Services\AccountsReceivable\AccountsReceivableService;

class PayAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(AccountsReceivable $accountsReceivable, array $data, string $userId): AccountsReceivable
    {
        return $this->service->payAccount($accountsReceivable, $data, $userId);
    }
}
