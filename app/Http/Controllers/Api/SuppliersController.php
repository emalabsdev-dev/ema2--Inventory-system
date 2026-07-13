<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Supplier\CreateSupplierAction;
use App\Actions\Supplier\DeleteSupplierAction;
use App\Actions\Supplier\UpdateSupplierAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use App\Services\Supplier\SupplierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SuppliersController extends Controller
{
    public function __construct(
        private SupplierService $supplierService,
        private CreateSupplierAction $createSupplierAction,
        private UpdateSupplierAction $updateSupplierAction,
        private DeleteSupplierAction $deleteSupplierAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Supplier::class);

        return SupplierResource::collection(
            $this->supplierService->listSuppliers($request)
        );
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $supplier = $this->createSupplierAction->execute($request->validated());

        return response()->json([
            'message' => __('suppliers.created'),
            'supplier' => new SupplierResource($supplier),
        ], 201);
    }

    public function show(Supplier $supplier): JsonResponse
    {
        $this->authorize('view', $supplier);

        return response()->json([
            'supplier' => new SupplierResource($supplier),
        ]);
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): JsonResponse
    {
        $supplier = $this->updateSupplierAction->execute($supplier, $request->validated());

        return response()->json([
            'message' => __('suppliers.updated'),
            'supplier' => new SupplierResource($supplier),
        ]);
    }

    public function destroy(Supplier $supplier): JsonResponse
    {
        $this->authorize('delete', $supplier);

        $this->deleteSupplierAction->execute($supplier);

        return response()->json(['message' => __('suppliers.deleted')]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Supplier::class);

        return response()->json($this->supplierService->getStats());
    }
}
