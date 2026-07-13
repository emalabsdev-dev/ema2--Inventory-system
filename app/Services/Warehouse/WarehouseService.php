<?php

declare(strict_types=1);

namespace App\Services\Warehouse;

use App\Models\Warehouse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseService
{
    /** @return LengthAwarePaginator<int, Warehouse> */
    public function listWarehouses(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['name', 'code', 'city', 'status', 'is_main', 'created_at'];

        return Warehouse::query()
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('code', 'ilike', "%{$search}%")
                        ->orWhere('city', 'ilike', "%{$search}%")
                        ->orWhere('country', 'ilike', "%{$search}%")
                        ->orWhere('manager', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('is_main'), fn ($query) => $query->where('is_main', $request->boolean('is_main')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, mixed> $data */
    public function saveWarehouse(Warehouse $warehouse, array $data): Warehouse
    {
        return DB::transaction(function () use ($warehouse, $data): Warehouse {
            if (($data['is_main'] ?? false) === true) {
                Warehouse::query()
                    ->when($warehouse->exists, fn ($query) => $query->whereKeyNot($warehouse->id))
                    ->update(['is_main' => false]);
            }

            $warehouse->fill([
                'name' => $data['name'] ?? $warehouse->name,
                'code' => $data['code'] ?? $warehouse->code,
                'address' => $data['address'] ?? $warehouse->address,
                'city' => $data['city'] ?? $warehouse->city,
                'state' => $data['state'] ?? $warehouse->state,
                'country' => $data['country'] ?? $warehouse->country,
                'phone' => $data['phone'] ?? $warehouse->phone,
                'email' => $data['email'] ?? $warehouse->email,
                'manager' => $data['manager'] ?? $warehouse->manager,
                'description' => $data['description'] ?? $warehouse->description,
                'status' => $data['status'] ?? $warehouse->status ?? 'active',
                'is_main' => $data['is_main'] ?? $warehouse->is_main ?? false,
            ])->save();

            return $warehouse->fresh() ?? $warehouse;
        });
    }

    public function deleteWarehouse(Warehouse $warehouse): void
    {
        $warehouse->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteWarehouses(array $ids): int
    {
        $deleted = Warehouse::whereIn('id', $ids)->delete();

        /** @var int $deleted */
        return $deleted;
    }

    public function restoreWarehouse(string $id): Warehouse
    {
        $warehouse = Warehouse::onlyTrashed()->findOrFail($id);
        $warehouse->restore();

        return $warehouse->fresh() ?? $warehouse;
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'total' => Warehouse::count(),
            'active' => Warehouse::where('status', 'active')->count(),
            'inactive' => Warehouse::where('status', 'inactive')->count(),
            'main' => Warehouse::where('is_main', true)->count(),
            'new_this_month' => Warehouse::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }
}
