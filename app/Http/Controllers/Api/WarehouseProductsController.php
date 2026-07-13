<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\WarehouseProduct\BulkDeleteWarehouseProductsAction;
use App\Actions\WarehouseProduct\CreateWarehouseProductAction;
use App\Actions\WarehouseProduct\DeleteWarehouseProductAction;
use App\Actions\WarehouseProduct\RestoreWarehouseProductAction;
use App\Actions\WarehouseProduct\UpdateWarehouseProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWarehouseProductRequest;
use App\Http\Requests\UpdateWarehouseProductRequest;
use App\Http\Resources\WarehouseProductResource;
use App\Models\WarehouseProduct;
use App\Services\WarehouseProduct\WarehouseProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WarehouseProductsController extends Controller
{
    public function __construct(
        private WarehouseProductService $warehouseProductService,
        private CreateWarehouseProductAction $createWarehouseProductAction,
        private UpdateWarehouseProductAction $updateWarehouseProductAction,
        private DeleteWarehouseProductAction $deleteWarehouseProductAction,
        private BulkDeleteWarehouseProductsAction $bulkDeleteWarehouseProductsAction,
        private RestoreWarehouseProductAction $restoreWarehouseProductAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', WarehouseProduct::class);

        return WarehouseProductResource::collection(
            $this->warehouseProductService->listWarehouseProducts($request)
        );
    }

    public function store(StoreWarehouseProductRequest $request): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        $stock = $this->createWarehouseProductAction->execute($validated);

        return response()->json([
            'message' => __('warehouse-products.created'),
            'warehouse_product' => new WarehouseProductResource($stock->load('warehouse', 'product.category')),
        ], 201);
    }

    public function show(WarehouseProduct $warehouseProduct): JsonResponse
    {
        $this->authorize('view', $warehouseProduct);
        $warehouseProduct->load('warehouse', 'product.category');

        return response()->json(['warehouse_product' => new WarehouseProductResource($warehouseProduct)]);
    }

    public function update(UpdateWarehouseProductRequest $request, WarehouseProduct $warehouseProduct): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        $stock = $this->updateWarehouseProductAction->execute($warehouseProduct, $validated);

        return response()->json([
            'message' => __('warehouse-products.updated'),
            'warehouse_product' => new WarehouseProductResource($stock->load('warehouse', 'product.category')),
        ]);
    }

    public function destroy(WarehouseProduct $warehouseProduct): JsonResponse
    {
        $this->authorize('delete', $warehouseProduct);
        $this->deleteWarehouseProductAction->execute($warehouseProduct);

        return response()->json(['message' => __('warehouse-products.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new WarehouseProduct);
        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:warehouse_products,id'],
        ]);
        $deleted = $this->bulkDeleteWarehouseProductsAction->execute($validated['ids']);

        return response()->json([
            'message' => __('warehouse-products.bulk_deleted', ['count' => $deleted]),
            'deleted' => $deleted,
        ]);
    }

    public function restore(string $id): JsonResponse
    {
        $stock = $this->restoreWarehouseProductAction->execute($id);

        if ($stock === null) {
            return response()->json(['message' => __('warehouse-products.not_found')], 404);
        }

        return response()->json([
            'message' => __('warehouse-products.restored'),
            'warehouse_product' => new WarehouseProductResource($stock->load('warehouse', 'product.category')),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', WarehouseProduct::class);

        return response()->json($this->warehouseProductService->getStats());
    }
}
