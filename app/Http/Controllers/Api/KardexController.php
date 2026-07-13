<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Kardex\ExportKardexAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\KardexResource;
use App\Models\Kardex;
use App\Services\Kardex\KardexService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KardexController extends Controller
{
    public function __construct(
        private KardexService $kardexService,
        private ExportKardexAction $exportKardexAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Kardex::class);

        return KardexResource::collection(
            $this->kardexService->listKardex($request)
        );
    }

    public function stats(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Kardex::class);

        return response()->json($this->kardexService->getStats($request));
    }

    public function product(Request $request, string $product): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Kardex::class);

        return KardexResource::collection(
            $this->kardexService->getByProduct($request, $product)
        );
    }

    public function warehouse(Request $request, string $warehouse): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Kardex::class);

        return KardexResource::collection(
            $this->kardexService->getByWarehouse($request, $warehouse)
        );
    }

    public function productWarehouse(Request $request, string $product, string $warehouse): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Kardex::class);

        return KardexResource::collection(
            $this->kardexService->getByProductWarehouse($request, $product, $warehouse)
        );
    }

    public function export(Request $request): JsonResponse
    {
        $this->authorize('export', Kardex::class);

        return response()->json($this->exportKardexAction->execute($request));
    }
}
