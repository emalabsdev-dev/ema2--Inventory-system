<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Purchase\BulkDeletePurchaseOrdersAction;
use App\Actions\Purchase\CreatePurchaseOrderAction;
use App\Actions\Purchase\DeletePurchaseOrderAction;
use App\Actions\Purchase\ReceivePurchaseAction;
use App\Actions\Purchase\UpdatePurchaseOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Http\Requests\UpdatePurchaseOrderRequest;
use App\Http\Resources\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use App\Services\Purchase\PurchaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PurchaseOrdersController extends Controller
{
    public function __construct(
        private readonly PurchaseService $purchaseService,
        private readonly CreatePurchaseOrderAction $createPurchaseOrderAction,
        private readonly UpdatePurchaseOrderAction $updatePurchaseOrderAction,
        private readonly DeletePurchaseOrderAction $deletePurchaseOrderAction,
        private readonly BulkDeletePurchaseOrdersAction $bulkDeletePurchaseOrdersAction,
        private readonly ReceivePurchaseAction $receivePurchaseAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $orders = $this->purchaseService->listPurchaseOrders($request);

        return PurchaseOrderResource::collection($orders);
    }

    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        /** @var array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_cost: float}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $order = $this->createPurchaseOrderAction->execute(
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => __('purchases.created'),
            'purchase_order' => new PurchaseOrderResource($order),
        ], 201);
    }

    public function show(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('view', $purchaseOrder);

        $purchaseOrder->load('items.product', 'supplier', 'warehouse', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');

        return response()->json([
            'purchase_order' => new PurchaseOrderResource($purchaseOrder),
        ]);
    }

    public function update(UpdatePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        /** @var array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_cost: float}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $order = $this->updatePurchaseOrderAction->execute(
            $purchaseOrder,
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => __('purchases.updated'),
            'purchase_order' => new PurchaseOrderResource($order),
        ]);
    }

    public function destroy(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('delete', $purchaseOrder);

        $this->deletePurchaseOrderAction->execute($purchaseOrder);

        return response()->json(['message' => __('purchases.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new PurchaseOrder);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:purchase_orders,id'],
        ]);

        $this->bulkDeletePurchaseOrdersAction->execute($validated['ids']);

        return response()->json(['message' => __('purchases.bulk_deleted')]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        return response()->json($this->purchaseService->getStats());
    }

    public function receive(Request $request, string $id): JsonResponse
    {
        $order = PurchaseOrder::findOrFail($id);
        $this->authorize('update', $order);

        /** @var array{items: array<int, array{purchase_order_item_id: string, received_quantity: int}>} $validated */
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => ['required', 'string', 'exists:purchase_order_items,id'],
            'items.*.received_quantity' => ['required', 'integer', 'min:1'],
        ]);

        $received = $this->receivePurchaseAction->execute(
            $order->id,
            $validated['items'],
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Recepción registrada exitosamente.',
            'purchase_order' => new PurchaseOrderResource($received),
        ]);
    }
}
