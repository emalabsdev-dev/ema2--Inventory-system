<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\CustomerReturn\BulkDeleteCustomerReturnsAction;
use App\Actions\CustomerReturn\CompleteCustomerReturnAction;
use App\Actions\CustomerReturn\CreateCustomerReturnAction;
use App\Actions\CustomerReturn\DeleteCustomerReturnAction;
use App\Actions\CustomerReturn\RestoreCustomerReturnAction;
use App\Actions\CustomerReturn\UpdateCustomerReturnAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerReturnRequest;
use App\Http\Requests\UpdateCustomerReturnRequest;
use App\Http\Resources\CustomerReturnResource;
use App\Models\CustomerReturn;
use App\Services\CustomerReturn\CustomerReturnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerReturnsController extends Controller
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
        private readonly CreateCustomerReturnAction $createCustomerReturnAction,
        private readonly UpdateCustomerReturnAction $updateCustomerReturnAction,
        private readonly DeleteCustomerReturnAction $deleteCustomerReturnAction,
        private readonly BulkDeleteCustomerReturnsAction $bulkDeleteCustomerReturnsAction,
        private readonly RestoreCustomerReturnAction $restoreCustomerReturnAction,
        private readonly CompleteCustomerReturnAction $completeCustomerReturnAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', CustomerReturn::class);

        $returns = $this->customerReturnService->listReturns($request);

        return CustomerReturnResource::collection($returns);
    }

    public function store(StoreCustomerReturnRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $return = $this->createCustomerReturnAction->execute(
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución de cliente creada exitosamente.',
            'customer_return' => new CustomerReturnResource($return),
        ], 201);
    }

    public function show(CustomerReturn $customerReturn): JsonResponse
    {
        $this->authorize('view', $customerReturn);

        return response()->json([
            'customer_return' => new CustomerReturnResource($customerReturn->loadAll()),
        ]);
    }

    public function update(UpdateCustomerReturnRequest $request, CustomerReturn $customerReturn): JsonResponse
    {
        $validated = $request->validated();
        /** @var array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}> $items */
        $items = (array) ($validated['items'] ?? []);
        unset($validated['items']);

        $updated = $this->updateCustomerReturnAction->execute(
            $customerReturn,
            $validated,
            $items,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución de cliente actualizada exitosamente.',
            'customer_return' => new CustomerReturnResource($updated),
        ]);
    }

    public function destroy(CustomerReturn $customerReturn): JsonResponse
    {
        $this->authorize('delete', $customerReturn);

        $this->deleteCustomerReturnAction->execute($customerReturn);

        return response()->json(['message' => 'Devolución de cliente eliminada exitosamente.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new CustomerReturn);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:customer_returns,id'],
        ]);

        $this->bulkDeleteCustomerReturnsAction->execute($validated['ids']);

        return response()->json(['message' => 'Devoluciones de cliente eliminadas exitosamente.']);
    }

    public function restore(string $id): JsonResponse
    {
        $return = CustomerReturn::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $return);

        $return = $this->restoreCustomerReturnAction->execute($id);

        return response()->json([
            'message' => 'Devolución restaurada exitosamente.',
            'customer_return' => new CustomerReturnResource($return),
        ]);
    }

    public function complete(string $id, Request $request): JsonResponse
    {
        $return = CustomerReturn::findOrFail($id);
        $this->authorize('complete', $return);

        $completed = $this->completeCustomerReturnAction->execute(
            $id,
            (string) $request->user()?->id,
        );

        return response()->json([
            'message' => 'Devolución completada exitosamente.',
            'customer_return' => new CustomerReturnResource($completed),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', CustomerReturn::class);

        return response()->json($this->customerReturnService->getStats());
    }
}
