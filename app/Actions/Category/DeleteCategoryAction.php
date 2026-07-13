<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Models\Category;
use App\Services\Category\CategoryService;

class DeleteCategoryAction
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    public function execute(Category $category): void
    {
        $this->categoryService->deleteCategory($category);
    }
}
