<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Sale\BulkDeleteSalesAction;
use App\Actions\Sale\CreateSaleAction;
use App\Actions\Sale\DeleteSaleAction;
use App\Actions\Sale\UpdateSaleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\Sale\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SalesController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService,
        private readonly CreateSaleAction $createSaleAction,
        private readonly UpdateSaleAction $updateSaleAction,
        private readonly DeleteSaleAction $deleteSaleAction,
        private readonly BulkDeleteSalesAction $bulkDeleteSalesAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Sale::class);

        $sales = $this->saleService->listSales($request);

        return SaleResource::collection($sales);
    }

    public function store(StoreSaleRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $sale = $this->createSaleAction->execute(
            $validated,
            $items,
        );

        return response()->json([
            'message' => __('sales.created'),
            'sale' => new SaleResource($sale),
        ], 201);
    }

    public function show(Sale $sale): JsonResponse
    {
        $this->authorize('view', $sale);

        $sale->load('client', 'warehouse', 'items');

        return response()->json([
            'sale' => new SaleResource($sale),
        ]);
    }

    public function update(UpdateSaleRequest $request, Sale $sale): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $updated = $this->updateSaleAction->execute(
            $sale,
            $validated,
            $items,
        );

        return response()->json([
            'message' => __('sales.updated'),
            'sale' => new SaleResource($updated),
        ]);
    }

    public function destroy(Sale $sale): JsonResponse
    {
        $this->authorize('delete', $sale);

        $this->deleteSaleAction->execute($sale);

        return response()->json(['message' => __('sales.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new Sale);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:sales,id'],
        ]);

        $this->bulkDeleteSalesAction->execute($validated['ids']);

        return response()->json(['message' => __('sales.bulk_deleted')]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Sale::class);

        return response()->json($this->saleService->getStats());
    }
}
