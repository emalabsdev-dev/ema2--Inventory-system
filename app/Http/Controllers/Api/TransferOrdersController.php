<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Transfer\BulkDeleteTransfersAction;
use App\Actions\Transfer\CreateTransferAction;
use App\Actions\Transfer\DeleteTransferAction;
use App\Actions\Transfer\RestoreTransferAction;
use App\Actions\Transfer\UpdateTransferAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransferOrderRequest;
use App\Http\Requests\UpdateTransferOrderRequest;
use App\Http\Resources\TransferOrderResource;
use App\Models\TransferOrder;
use App\Services\Transfer\TransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransferOrdersController extends Controller
{
    public function __construct(
        private readonly TransferService $transferService,
        private readonly CreateTransferAction $createTransferAction,
        private readonly UpdateTransferAction $updateTransferAction,
        private readonly DeleteTransferAction $deleteTransferAction,
        private readonly BulkDeleteTransfersAction $bulkDeleteTransfersAction,
        private readonly RestoreTransferAction $restoreTransferAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', TransferOrder::class);

        $transfers = $this->transferService->listTransfers($request);

        return TransferOrderResource::collection($transfers);
    }

    public function store(StoreTransferOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{product_id: string, quantity: int}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $transfer = $this->createTransferAction->execute(
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Transferencia creada exitosamente.',
            'transfer' => new TransferOrderResource($transfer),
        ], 201);
    }

    public function show(TransferOrder $transfer): JsonResponse
    {
        $this->authorize('view', $transfer);

        $transfer->load('originWarehouse', 'destinationWarehouse', 'requestedBy', 'approvedBy', 'items');

        return response()->json([
            'transfer' => new TransferOrderResource($transfer),
        ]);
    }

    public function update(UpdateTransferOrderRequest $request, TransferOrder $transfer): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{product_id: string, quantity: int}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $updated = $this->updateTransferAction->execute(
            $transfer,
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Transferencia actualizada exitosamente.',
            'transfer' => new TransferOrderResource($updated),
        ]);
    }

    public function destroy(TransferOrder $transfer): JsonResponse
    {
        $this->authorize('delete', $transfer);

        $this->deleteTransferAction->execute($transfer);

        return response()->json(['message' => 'Transferencia eliminada exitosamente.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new TransferOrder);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:transfer_orders,id'],
        ]);

        $this->bulkDeleteTransfersAction->execute($validated['ids']);

        return response()->json(['message' => 'Transferencias eliminadas exitosamente.']);
    }

    public function restore(string $id): JsonResponse
    {
        $transfer = TransferOrder::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $transfer);

        $transfer = $this->restoreTransferAction->execute($id);

        return response()->json([
            'message' => 'Transferencia restaurada exitosamente.',
            'transfer' => new TransferOrderResource($transfer),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', TransferOrder::class);

        return response()->json($this->transferService->getStats());
    }
}
