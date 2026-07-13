<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Services\Product\ProductService;
use Illuminate\Http\Request;

class ExportProductsAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /** @return array<string, mixed> */
    public function execute(Request $request): array
    {
        return $this->productService->exportProducts($request);
    }
}
