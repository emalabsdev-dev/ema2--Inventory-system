<?php

declare(strict_types=1);

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryService
{
    /** @return LengthAwarePaginator<int, Category> */
    public function listCategories(Request $request): LengthAwarePaginator
    {
        return Category::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->orderBy(
                $request->string('sort_by', 'name')->toString(),
                $request->string('sort_dir', 'asc')->toString() === 'desc' ? 'desc' : 'asc'
            )
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, string|int|float|bool|null> $data */
    public function createCategory(array $data): Category
    {
        return DB::transaction(function () use ($data) {
            return Category::create([
                'name' => $data['name'],
                'slug' => Str::slug((string) ($data['name'] ?? '')),
                'description' => $data['description'] ?? null,
                'icon' => $data['icon'] ?? null,
                'status' => $data['status'] ?? 'active',
                'responsible' => $data['responsible'] ?? null,
            ]);
        });
    }

    /** @param array<string, string|int|float|bool|null> $data */
    public function updateCategory(Category $category, array $data): Category
    {
        DB::transaction(function () use ($category, $data) {
            $fillable = array_filter([
                'name' => $data['name'] ?? null,
                'description' => $data['description'] ?? null,
                'icon' => $data['icon'] ?? null,
                'status' => $data['status'] ?? null,
                'responsible' => $data['responsible'] ?? null,
            ], static fn ($v) => $v !== null);

            if (isset($data['name'])) {
                $fillable['slug'] = Str::slug((string) ($data['name'] ?? ''));
            }

            if ($fillable !== []) {
                $category->update($fillable);
            }
        });

        return $category->fresh() ?? $category;
    }

    public function deleteCategory(Category $category): void
    {
        $category->delete();
    }
}
