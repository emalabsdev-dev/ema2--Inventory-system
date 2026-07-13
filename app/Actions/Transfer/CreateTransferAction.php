<?php

declare(strict_types=1);

namespace App\Actions\Transfer;

use App\Models\TransferOrder;
use App\Services\Transfer\TransferService;

class CreateTransferAction
{
    public function __construct(
        private readonly TransferService $transferService,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{product_id: string, quantity: int}>  $items
     */
    public function execute(array $validated, array $items, ?string $userId): TransferOrder
    {
        return $this->transferService->createTransfer($validated, $items, $userId);
    }
}
