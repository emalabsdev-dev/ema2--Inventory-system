<?php

declare(strict_types=1);

namespace App\Actions\CustomerReturn;

use App\Models\CustomerReturn;
use App\Services\CustomerReturn\CustomerReturnService;

class DeleteCustomerReturnAction
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
    ) {}

    public function execute(CustomerReturn $customerReturn): void
    {
        $this->customerReturnService->deleteReturn($customerReturn);
    }
}
