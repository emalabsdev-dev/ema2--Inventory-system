<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Models\Category;
use App\Services\Category\CategoryService;

class UpdateCategoryAction
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $data */
    public function execute(Category $category, array $data): Category
    {
        return $this->categoryService->updateCategory($category, $data);
    }
}
