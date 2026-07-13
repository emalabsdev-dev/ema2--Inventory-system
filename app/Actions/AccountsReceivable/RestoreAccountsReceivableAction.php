<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Services\AccountsReceivable\AccountsReceivableService;

class RestoreAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    public function execute(string $id): AccountsReceivable
    {
        return $this->service->restoreAccount($id);
    }
}
