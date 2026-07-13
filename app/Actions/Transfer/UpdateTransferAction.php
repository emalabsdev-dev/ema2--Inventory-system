<?php

declare(strict_types=1);

namespace App\Actions\Transfer;

use App\Models\TransferOrder;
use App\Services\Transfer\TransferService;

class UpdateTransferAction
{
    public function __construct(
        private readonly TransferService $transferService,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{product_id: string, quantity: int}>|null  $items
     */
    public function execute(TransferOrder $transfer, array $validated, ?array $items, ?string $userId): TransferOrder
    {
        return $this->transferService->updateTransfer($transfer, $validated, $items, $userId);
    }
}
