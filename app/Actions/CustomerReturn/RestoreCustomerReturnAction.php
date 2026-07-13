<?php

declare(strict_types=1);

namespace App\Actions\CustomerReturn;

use App\Models\CustomerReturn;
use App\Services\CustomerReturn\CustomerReturnService;

class RestoreCustomerReturnAction
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
    ) {}

    public function execute(string $id): CustomerReturn
    {
        return $this->customerReturnService->restoreReturn($id);
    }
}
