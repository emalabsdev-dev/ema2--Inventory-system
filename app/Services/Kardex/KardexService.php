<?php

declare(strict_types=1);

namespace App\Services\Kardex;

use App\Enums\InventoryMovementTypeEnum;
use App\Http\Resources\KardexResource;
use App\Models\InventoryMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class KardexService
{
    /** @return LengthAwarePaginator<int, InventoryMovement> */
    public function listKardex(Request $request): LengthAwarePaginator
    {
        $query = $this->baseQuery($request);
        $this->applySorting($query, $request);

        return $query->paginate($request->integer('per_page', 15));
    }

    /** @return array<string, mixed> */
    public function getStats(Request $request): array
    {
        $query = $this->baseQuery($request, false);
        $entryTypes = $this->entryTypes();
        $exitTypes = $this->exitTypes();
        $lastMovement = (clone $query)->with('product.category', 'warehouse', 'user', 'reference')->latest('created_at')->first();

        return [
            'total_movements' => (clone $query)->count(),
            'entries' => (int) (clone $query)->whereIn('movement_type', $entryTypes)->sum('quantity') + (int) (clone $query)->where('movement_type', InventoryMovementTypeEnum::ADJUSTMENT->value)->where('quantity', '>', 0)->sum('quantity'),
            'exits' => (int) (clone $query)->whereIn('movement_type', $exitTypes)->sum('quantity') + abs((int) (clone $query)->where('movement_type', InventoryMovementTypeEnum::ADJUSTMENT->value)->where('quantity', '<', 0)->sum('quantity')),
            'affected_products' => (clone $query)->distinct('product_id')->count('product_id'),
            'used_warehouses' => (clone $query)->distinct('warehouse_id')->count('warehouse_id'),
            'last_movement' => $lastMovement ? new KardexResource($lastMovement) : null,
        ];
    }

    /** @return LengthAwarePaginator<int, InventoryMovement> */
    public function getByProduct(Request $request, string $product): LengthAwarePaginator
    {
        $query = $this->baseQuery($request)->where('product_id', $product);
        $this->applySorting($query, $request);

        return $query->paginate($request->integer('per_page', 15));
    }

    /** @return LengthAwarePaginator<int, InventoryMovement> */
    public function getByWarehouse(Request $request, string $warehouse): LengthAwarePaginator
    {
        $query = $this->baseQuery($request)->where('warehouse_id', $warehouse);
        $this->applySorting($query, $request);

        return $query->paginate($request->integer('per_page', 15));
    }

    /** @return LengthAwarePaginator<int, InventoryMovement> */
    public function getByProductWarehouse(Request $request, string $product, string $warehouse): LengthAwarePaginator
    {
        $query = $this->baseQuery($request)->where('product_id', $product)->where('warehouse_id', $warehouse);
        $this->applySorting($query, $request);

        return $query->paginate($request->integer('per_page', 15));
    }

    /** @return array<string, mixed> */
    public function exportKardex(Request $request): array
    {
        $format = $request->string('format', 'csv')->toString() === 'xlsx' ? 'xlsx' : 'csv';
        $query = $this->baseQuery($request);
        $this->applySorting($query, $request);
        $rows = $query->limit(5000)->get();
        $csv = $this->buildCsv($rows);

        return [
            'content' => $csv,
            'filename' => 'kardex-'.now()->format('Y-m-d').'.'.$format,
            'mime' => $format === 'xlsx' ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' : 'text/csv;charset=utf-8',
        ];
    }

    /** @return list<string> */
    public function entryTypes(): array
    {
        return [
            InventoryMovementTypeEnum::MANUAL_ENTRY->value,
            InventoryMovementTypeEnum::INITIAL_STOCK->value,
            InventoryMovementTypeEnum::PURCHASE->value,
            InventoryMovementTypeEnum::TRANSFER_IN->value,
            InventoryMovementTypeEnum::RETURN_CUSTOMER->value,
        ];
    }

    /** @return list<string> */
    public function exitTypes(): array
    {
        return [
            InventoryMovementTypeEnum::MANUAL_EXIT->value,
            InventoryMovementTypeEnum::SALE->value,
            InventoryMovementTypeEnum::TRANSFER_OUT->value,
            InventoryMovementTypeEnum::RETURN_SUPPLIER->value,
        ];
    }

    /** @return Builder<InventoryMovement> */
    private function baseQuery(Request $request, bool $withRelations = true): Builder
    {
        $query = InventoryMovement::query();

        if ($withRelations) {
            $query->with('warehouse', 'warehouseProduct', 'product.category', 'user', 'reference');
        }

        return $query
            ->when($request->filled('product_id'), fn (Builder $query) => $query->where('product_id', $request->string('product_id')))
            ->when($request->filled('warehouse_id'), fn (Builder $query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->when($request->filled('movement_type'), fn (Builder $query) => $query->where('movement_type', $request->string('movement_type')))
            ->when($request->filled('created_by'), fn (Builder $query) => $query->where('created_by', $request->string('created_by')))
            ->when($request->filled('date_from'), fn (Builder $query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn (Builder $query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->when($request->filled('reference'), fn (Builder $query) => $query->where(function (Builder $sub) use ($request): void {
                $reference = $request->string('reference')->toString();
                $sub->where('reference_type', 'ilike', "%{$reference}%")->orWhere('reference_id', 'ilike', "%{$reference}%");
            }))
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('notes', 'ilike', "%{$search}%")
                        ->orWhere('reference_type', 'ilike', "%{$search}%")
                        ->orWhere('reference_id', 'ilike', "%{$search}%")
                        ->orWhereHas('product', fn (Builder $product) => $product->where('name', 'ilike', "%{$search}%")->orWhere('sku', 'ilike', "%{$search}%"))
                        ->orWhereHas('warehouse', fn (Builder $warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'ilike', "%{$search}%")->orWhere('email', 'ilike', "%{$search}%"));
                });
            });
    }

    /** @param Builder<InventoryMovement> $query */
    private function applySorting(Builder $query, Request $request): void
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';

        match ($sortBy) {
            'product' => $query->leftJoin('products', 'inventory_movements.product_id', '=', 'products.id')->select('inventory_movements.*')->orderBy('products.name', $sortDir),
            'warehouse' => $query->leftJoin('warehouses', 'inventory_movements.warehouse_id', '=', 'warehouses.id')->select('inventory_movements.*')->orderBy('warehouses.name', $sortDir),
            'user' => $query->leftJoin('users', 'inventory_movements.created_by', '=', 'users.id')->select('inventory_movements.*')->orderBy('users.name', $sortDir),
            'movement_type', 'quantity', 'stock_after', 'created_at' => $query->orderBy($sortBy, $sortDir),
            default => $query->orderBy('created_at', 'desc'),
        };
    }

    /** @param Collection<int, InventoryMovement> $rows */
    private function buildCsv(Collection $rows): string
    {
        $headers = ['Fecha', 'Hora', 'Producto', 'SKU', 'Almacén', 'Movimiento', 'Usuario', 'Cantidad', 'Entrada', 'Salida', 'Stock anterior', 'Stock posterior', 'Referencia', 'Documento', 'Observaciones'];
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }
        fputcsv($handle, $headers);

        foreach ($rows as $row) {
            /** @var array<string, string|int|float|null> $resource */
            $resource = (new KardexResource($row))->toArray(request());
            $date = strval($resource['date'] ?? '');
            $time = strval($resource['time'] ?? '');
            $quantity = strval($resource['quantity'] ?? '');
            $entry = strval($resource['entry'] ?? '');
            $exit = strval($resource['exit'] ?? '');
            $stockBefore = strval($resource['stock_before'] ?? '');
            $stockAfter = strval($resource['stock_after'] ?? '');
            $reference = strval($resource['reference'] ?? '');
            $document = strval($resource['document'] ?? '');
            $notes = str_replace(["\r", "\n"], ' ', strval($resource['notes'] ?? ''));
            fputcsv($handle, [
                $date,
                $time,
                strval($row->product->name ?? ''),
                strval($row->product->sku ?? ''),
                strval($row->warehouse->name ?? ''),
                $row->movement_type instanceof InventoryMovementTypeEnum ? $row->movement_type->value : strval($row->movement_type),
                strval($row->user->name ?? ''),
                $quantity,
                $entry,
                $exit,
                $stockBefore,
                $stockAfter,
                $reference,
                $document,
                $notes,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $csv;
    }
}
