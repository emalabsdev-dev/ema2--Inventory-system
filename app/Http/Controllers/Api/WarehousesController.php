<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Warehouse\BulkDeleteWarehousesAction;
use App\Actions\Warehouse\CreateWarehouseAction;
use App\Actions\Warehouse\DeleteWarehouseAction;
use App\Actions\Warehouse\RestoreWarehouseAction;
use App\Actions\Warehouse\UpdateWarehouseAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWarehouseRequest;
use App\Http\Requests\UpdateWarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Models\Warehouse;
use App\Services\Warehouse\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WarehousesController extends Controller
{
    public function __construct(
        private WarehouseService $warehouseService,
        private CreateWarehouseAction $createWarehouseAction,
        private UpdateWarehouseAction $updateWarehouseAction,
        private DeleteWarehouseAction $deleteWarehouseAction,
        private BulkDeleteWarehousesAction $bulkDeleteWarehousesAction,
        private RestoreWarehouseAction $restoreWarehouseAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Warehouse::class);

        return WarehouseResource::collection(
            $this->warehouseService->listWarehouses($request)
        );
    }

    public function store(StoreWarehouseRequest $request): JsonResponse
    {
        $warehouse = $this->createWarehouseAction->execute($request->validated());

        return response()->json([
            'message' => __('warehouses.created'),
            'warehouse' => new WarehouseResource($warehouse),
        ], 201);
    }

    public function show(Warehouse $warehouse): JsonResponse
    {
        $this->authorize('view', $warehouse);

        return response()->json(['warehouse' => new WarehouseResource($warehouse)]);
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): JsonResponse
    {
        $warehouse = $this->updateWarehouseAction->execute($warehouse, $request->validated());

        return response()->json([
            'message' => __('warehouses.updated'),
            'warehouse' => new WarehouseResource($warehouse),
        ]);
    }

    public function destroy(Warehouse $warehouse): JsonResponse
    {
        $this->authorize('delete', $warehouse);
        $this->deleteWarehouseAction->execute($warehouse);

        return response()->json(['message' => __('warehouses.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new Warehouse);
        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:warehouses,id'],
        ]);
        $deleted = $this->bulkDeleteWarehousesAction->execute($validated['ids']);

        return response()->json([
            'message' => __('warehouses.bulk_deleted', ['count' => $deleted]),
            'deleted' => $deleted,
        ]);
    }

    public function restore(string $id): JsonResponse
    {
        $warehouse = $this->restoreWarehouseAction->execute($id);

        return response()->json([
            'message' => __('warehouses.restored'),
            'warehouse' => new WarehouseResource($warehouse),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Warehouse::class);

        return response()->json($this->warehouseService->getStats());
    }
}
