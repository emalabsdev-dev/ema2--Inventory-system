<?php

declare(strict_types=1);

namespace App\Services\Supplier;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class SupplierService
{
    /** @return LengthAwarePaginator<int, Supplier> */
    public function listSuppliers(Request $request): LengthAwarePaginator
    {
        return Supplier::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('company_name', 'ilike', "%{$search}%")
                        ->orWhere('contact_name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%")
                        ->orWhere('phone', 'ilike', "%{$search}%")
                        ->orWhere('tax_id', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->orderBy(
                $request->string('sort_by', 'created_at')->toString(),
                $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc'
            )
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, mixed> $validated */
    public function createSupplier(array $validated): Supplier
    {
        return Supplier::create([
            'company_name' => $validated['company_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'tax_id' => $validated['tax_id'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? null,
            'website' => $validated['website'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'notes' => $validated['notes'] ?? null,
        ]);
    }

    /** @param array<string, mixed> $validated */
    public function updateSupplier(Supplier $supplier, array $validated): Supplier
    {
        $fillable = array_filter([
            'company_name' => $validated['company_name'] ?? null,
            'contact_name' => $validated['contact_name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'tax_id' => $validated['tax_id'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? null,
            'website' => $validated['website'] ?? null,
            'status' => $validated['status'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ], static fn ($v) => $v !== null);

        if ($fillable !== []) {
            $supplier->update($fillable);
        }

        return $supplier;
    }

    public function deleteSupplier(Supplier $supplier): void
    {
        $supplier->delete();
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'total' => Supplier::count(),
            'active' => Supplier::where('status', 'active')->count(),
            'inactive' => Supplier::where('status', 'inactive')->count(),
            'blocked' => Supplier::where('status', 'blocked')->count(),
            'new_this_month' => Supplier::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }
}
