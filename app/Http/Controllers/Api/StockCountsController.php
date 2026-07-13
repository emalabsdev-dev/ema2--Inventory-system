<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\StockCount\AdjustStockCountAction;
use App\Actions\StockCount\BulkDeleteStockCountsAction;
use App\Actions\StockCount\CreateStockCountAction;
use App\Actions\StockCount\DeleteStockCountAction;
use App\Actions\StockCount\RestoreStockCountAction;
use App\Actions\StockCount\UpdateStockCountAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockCountRequest;
use App\Http\Requests\UpdateStockCountRequest;
use App\Http\Resources\StockCountResource;
use App\Models\StockCount;
use App\Services\StockCount\StockCountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockCountsController extends Controller
{
    public function __construct(
        private readonly StockCountService $stockCountService,
        private readonly CreateStockCountAction $createStockCountAction,
        private readonly UpdateStockCountAction $updateStockCountAction,
        private readonly DeleteStockCountAction $deleteStockCountAction,
        private readonly BulkDeleteStockCountsAction $bulkDeleteStockCountsAction,
        private readonly RestoreStockCountAction $restoreStockCountAction,
        private readonly AdjustStockCountAction $adjustStockCountAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', StockCount::class);

        $stockCounts = $this->stockCountService->listStockCounts($request);

        return StockCountResource::collection($stockCounts);
    }

    public function store(StoreStockCountRequest $request): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        /** @var array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $stockCount = $this->createStockCountAction->execute(
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Conteo físico creado exitosamente.',
            'stock_count' => new StockCountResource($stockCount),
        ], 201);
    }

    public function show(StockCount $stockCount): JsonResponse
    {
        $this->authorize('view', $stockCount);

        $stockCount->load('warehouse', 'createdBy', 'approvedBy', 'items', 'inventoryMovements');

        return response()->json([
            'stock_count' => new StockCountResource($stockCount),
        ]);
    }

    public function update(UpdateStockCountRequest $request, StockCount $stockCount): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        /** @var array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $updated = $this->updateStockCountAction->execute(
            $stockCount,
            $validated,
            $items,
        );

        return response()->json([
            'message' => 'Conteo físico actualizado exitosamente.',
            'stock_count' => new StockCountResource($updated),
        ]);
    }

    public function destroy(StockCount $stockCount): JsonResponse
    {
        $this->authorize('delete', $stockCount);

        $this->deleteStockCountAction->execute($stockCount);

        return response()->json(['message' => 'Conteo físico eliminado exitosamente.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new StockCount);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:stock_counts,id'],
        ]);

        $this->bulkDeleteStockCountsAction->execute($validated['ids']);

        return response()->json(['message' => 'Conteos físicos eliminados exitosamente.']);
    }

    public function restore(string $id): JsonResponse
    {
        $stockCount = StockCount::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $stockCount);

        $stockCount = $this->restoreStockCountAction->execute($id);

        return response()->json([
            'message' => 'Conteo físico restaurado exitosamente.',
            'stock_count' => new StockCountResource($stockCount),
        ]);
    }

    public function adjust(string $id, Request $request): JsonResponse
    {
        $stockCount = StockCount::findOrFail($id);
        $this->authorize('adjust', $stockCount);

        $adjusted = $this->adjustStockCountAction->execute(
            $id,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Conteo físico ajustado exitosamente.',
            'stock_count' => new StockCountResource($adjusted),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', StockCount::class);

        return response()->json($this->stockCountService->getStats());
    }
}
