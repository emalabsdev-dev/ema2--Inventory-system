<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Models\Category;
use App\Services\Category\CategoryService;

class CreateCategoryAction
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $data */
    public function execute(array $data): Category
    {
        return $this->categoryService->createCategory($data);
    }
}
