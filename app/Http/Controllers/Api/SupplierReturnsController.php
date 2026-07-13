<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\SupplierReturn\BulkDeleteSupplierReturnsAction;
use App\Actions\SupplierReturn\CompleteSupplierReturnAction;
use App\Actions\SupplierReturn\CreateSupplierReturnAction;
use App\Actions\SupplierReturn\DeleteSupplierReturnAction;
use App\Actions\SupplierReturn\RestoreSupplierReturnAction;
use App\Actions\SupplierReturn\UpdateSupplierReturnAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierReturnRequest;
use App\Http\Requests\UpdateSupplierReturnRequest;
use App\Http\Resources\SupplierReturnResource;
use App\Models\SupplierReturn;
use App\Services\SupplierReturn\SupplierReturnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SupplierReturnsController extends Controller
{
    public function __construct(
        private readonly SupplierReturnService $supplierReturnService,
        private readonly CreateSupplierReturnAction $createSupplierReturnAction,
        private readonly UpdateSupplierReturnAction $updateSupplierReturnAction,
        private readonly DeleteSupplierReturnAction $deleteSupplierReturnAction,
        private readonly BulkDeleteSupplierReturnsAction $bulkDeleteSupplierReturnsAction,
        private readonly RestoreSupplierReturnAction $restoreSupplierReturnAction,
        private readonly CompleteSupplierReturnAction $completeSupplierReturnAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', SupplierReturn::class);

        $returns = $this->supplierReturnService->listReturns($request);

        return SupplierReturnResource::collection($returns);
    }

    public function store(StoreSupplierReturnRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $return = $this->createSupplierReturnAction->execute(
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución a proveedor creada exitosamente.',
            'supplier_return' => new SupplierReturnResource($return),
        ], 201);
    }

    public function show(SupplierReturn $supplierReturn): JsonResponse
    {
        $this->authorize('view', $supplierReturn);

        return response()->json([
            'supplier_return' => new SupplierReturnResource($supplierReturn->loadAll()),
        ]);
    }

    public function update(UpdateSupplierReturnRequest $request, SupplierReturn $supplierReturn): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $updated = $this->updateSupplierReturnAction->execute(
            $supplierReturn,
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución a proveedor actualizada exitosamente.',
            'supplier_return' => new SupplierReturnResource($updated),
        ]);
    }

    public function destroy(SupplierReturn $supplierReturn): JsonResponse
    {
        $this->authorize('delete', $supplierReturn);

        $this->deleteSupplierReturnAction->execute($supplierReturn);

        return response()->json(['message' => 'Devolución a proveedor eliminada exitosamente.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new SupplierReturn);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:supplier_returns,id'],
        ]);

        $this->bulkDeleteSupplierReturnsAction->execute($validated['ids']);

        return response()->json(['message' => 'Devoluciones a proveedor eliminadas exitosamente.']);
    }

    public function restore(string $id): JsonResponse
    {
        $return = SupplierReturn::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $return);

        $return = $this->restoreSupplierReturnAction->execute($id);

        return response()->json([
            'message' => 'Devolución restaurada exitosamente.',
            'supplier_return' => new SupplierReturnResource($return),
        ]);
    }

    public function complete(string $id, Request $request): JsonResponse
    {
        $return = SupplierReturn::findOrFail($id);
        $this->authorize('complete', $return);

        $completed = $this->completeSupplierReturnAction->execute(
            $id,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución completada exitosamente.',
            'supplier_return' => new SupplierReturnResource($completed),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', SupplierReturn::class);

        return response()->json($this->supplierReturnService->getStats());
    }
}
