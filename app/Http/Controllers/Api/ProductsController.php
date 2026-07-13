<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Product\BulkDeleteProductsAction;
use App\Actions\Product\CreateProductAction;
use App\Actions\Product\DeleteProductAction;
use App\Actions\Product\ExportProductsAction;
use App\Actions\Product\ImportProductsAction;
use App\Actions\Product\RestoreProductAction;
use App\Actions\Product\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductsController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private CreateProductAction $createProductAction,
        private UpdateProductAction $updateProductAction,
        private DeleteProductAction $deleteProductAction,
        private BulkDeleteProductsAction $bulkDeleteProductsAction,
        private RestoreProductAction $restoreProductAction,
        private ExportProductsAction $exportProductsAction,
        private ImportProductsAction $importProductsAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Product::class);

        return ProductResource::collection(
            $this->productService->listProducts($request)
        );
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->createProductAction->execute($request->validated());

        return response()->json([
            'message' => __('products.created'),
            'product' => new ProductResource($product),
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        $this->authorize('view', $product);
        $product->load('category');

        return response()->json(['product' => new ProductResource($product)]);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->updateProductAction->execute($product, $request->validated());

        return response()->json([
            'message' => __('products.updated'),
            'product' => new ProductResource($product),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);
        $this->deleteProductAction->execute($product);

        return response()->json(['message' => __('products.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new Product);
        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:products,id'],
        ]);
        $this->bulkDeleteProductsAction->execute($validated['ids']);

        return response()->json(['message' => __('products.bulk_deleted')]);
    }

    public function restore(string $id): JsonResponse
    {
        $product = $this->restoreProductAction->execute($id);

        return response()->json([
            'message' => __('products.restored'),
            'product' => new ProductResource($product),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        return response()->json($this->productService->getStats());
    }

    public function export(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        return response()->json($this->exportProductsAction->execute($request));
    }

    public function import(Request $request): JsonResponse
    {
        $this->authorize('create', Product::class);
        /** @var array{products: array<int, array{sku: string, name: string, price?: float, unit?: string, status?: string}>} $validated */
        $validated = $request->validate([
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string'],
            'products.*.sku' => ['required', 'string'],
            'products.*.cost' => ['required', 'numeric', 'min:0'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
        ]);
        $imported = $this->importProductsAction->execute($validated['products']);

        return response()->json(['message' => __('products.imported'), 'imported' => $imported]);
    }
}
