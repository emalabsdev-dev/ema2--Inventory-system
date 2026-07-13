<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Models\AccountsPayable;
use App\Services\AccountsPayable\AccountsPayableService;

class PayAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(AccountsPayable $accountsPayable, array $data, string $userId): AccountsPayable
    {
        return $this->service->payAccount($accountsPayable, $data, $userId);
    }
}
