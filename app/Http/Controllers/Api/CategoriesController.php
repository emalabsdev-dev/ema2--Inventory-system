<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Category\CreateCategoryAction;
use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoriesController extends Controller
{
    public function __construct(
        private CategoryService $categoryService,
        private CreateCategoryAction $createCategoryAction,
        private UpdateCategoryAction $updateCategoryAction,
        private DeleteCategoryAction $deleteCategoryAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Category::class);

        return CategoryResource::collection(
            $this->categoryService->listCategories($request)
        );
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        $category = $this->createCategoryAction->execute($validated);

        return response()->json([
            'message' => __('categories.created'),
            'category' => new CategoryResource($category),
        ], 201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return response()->json([
            'category' => new CategoryResource($category),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validated();
        $category = $this->updateCategoryAction->execute($category, $validated);

        return response()->json([
            'message' => __('categories.updated'),
            'category' => new CategoryResource($category),
        ]);
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);
        $this->deleteCategoryAction->execute($category);

        return response()->json(['message' => __('categories.deleted')]);
    }
}
