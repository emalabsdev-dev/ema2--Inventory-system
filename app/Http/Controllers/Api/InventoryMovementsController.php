<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Inventory\CreateInventoryMovementAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryMovementRequest;
use App\Http\Resources\InventoryMovementResource;
use App\Models\InventoryMovement;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InventoryMovementsController extends Controller
{
    public function __construct(
        private InventoryService $inventoryService,
        private CreateInventoryMovementAction $createInventoryMovementAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', InventoryMovement::class);

        return InventoryMovementResource::collection(
            $this->inventoryService->listMovements($request)
        );
    }

    public function store(StoreInventoryMovementRequest $request): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        $movement = $this->createInventoryMovementAction->execute(
            $validated,
            (string) $request->user()?->id
        );

        return response()->json([
            'message' => __('inventory.created'),
            'movement' => new InventoryMovementResource($movement->load('warehouse', 'product.category', 'warehouseProduct', 'user')),
        ], 201);
    }

    public function show(InventoryMovement $inventoryMovement): JsonResponse
    {
        $this->authorize('view', $inventoryMovement);
        $inventoryMovement->load('warehouse', 'product.category', 'warehouseProduct', 'user');

        return response()->json(['movement' => new InventoryMovementResource($inventoryMovement)]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', InventoryMovement::class);

        return response()->json($this->inventoryService->getStats());
    }
}
