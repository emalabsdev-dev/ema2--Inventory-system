import { SlidersHorizontal } from 'lucide-react';
import SearchInput from '@/components/shared/SearchInput';
import { Select } from '@/components/ui/select';
import { Input } from '@/components/ui/input';
import { movementTypeOptions } from '@/components/inventory-movements/InventoryMovementFilters';
import type { Product, User, Warehouse } from '@/types';

interface KardexFiltersProps {
    search: string;
    movementType: string;
    productId: string;
    warehouseId: string;
    createdBy: string;
    dateFrom: string;
    dateTo: string;
    reference: string;
    products: Product[];
    warehouses: Warehouse[];
    users: User[];
    onChange: (field: string, value: string) => void;
}

export default function KardexFilters({
    search,
    movementType,
    productId,
    warehouseId,
    createdBy,
    dateFrom,
    dateTo,
    reference,
    products,
    warehouses,
    users,
    onChange,
}: KardexFiltersProps) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4 space-y-4">
            <div className="flex items-center gap-2 text-sm font-semibold">
                <SlidersHorizontal className="h-4 w-4 text-muted-foreground" />
                Filtros
            </div>
            <div className="grid gap-3 md:grid-cols-3 xl:grid-cols-8">
                <SearchInput
                    value={search}
                    onChange={(value) => onChange('search', value)}
                    placeholder="Buscar..."
                />
                <Select
                    value={movementType}
                    onChange={(event) => onChange('movementType', event.target.value)}
                    options={[{ value: '', label: 'Tipo' }, ...movementTypeOptions]}
                />
                <Select
                    value={productId}
                    onChange={(event) => onChange('productId', event.target.value)}
                    options={[
                        { value: '', label: 'Producto' },
                        ...products.map((product) => ({ value: product.id, label: product.name })),
                    ]}
                />
                <Select
                    value={warehouseId}
                    onChange={(event) => onChange('warehouseId', event.target.value)}
                    options={[
                        { value: '', label: 'Almacén' },
                        ...warehouses.map((warehouse) => ({
                            value: warehouse.id,
                            label: warehouse.name,
                        })),
                    ]}
                />
                <Select
                    value={createdBy}
                    onChange={(event) => onChange('createdBy', event.target.value)}
                    options={[
                        { value: '', label: 'Usuario' },
                        ...users.map((user) => ({ value: user.id, label: user.name })),
                    ]}
                />
                <Input
                    type="date"
                    value={dateFrom}
                    onChange={(event) => onChange('dateFrom', event.target.value)}
                />
                <Input
                    type="date"
                    value={dateTo}
                    onChange={(event) => onChange('dateTo', event.target.value)}
                />
                <Input
                    value={reference}
                    onChange={(event) => onChange('reference', event.target.value)}
                    placeholder="Referencia"
                />
            </div>
        </div>
    );
}
