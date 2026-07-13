import { Button } from '@/components/ui/button';
import type { ReportCenterFilters } from '@/types';

export default function ReportFilters({
    filters,
    onChange,
}: {
    filters: ReportCenterFilters;
    onChange: (filters: ReportCenterFilters) => void;
}) {
    const set = (key: keyof ReportCenterFilters, value: string) =>
        onChange({ ...filters, [key]: value || undefined });

    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <div className="grid gap-3 md:grid-cols-3 xl:grid-cols-6">
                <input
                    type="date"
                    value={filters.date_from ?? ''}
                    onChange={(event) => set('date_from', event.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    type="date"
                    value={filters.date_to ?? ''}
                    onChange={(event) => set('date_to', event.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.product_id ?? ''}
                    onChange={(event) => set('product_id', event.target.value)}
                    placeholder="Producto UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.warehouse_id ?? ''}
                    onChange={(event) => set('warehouse_id', event.target.value)}
                    placeholder="Almacén UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.status ?? ''}
                    onChange={(event) => set('status', event.target.value)}
                    placeholder="Estado"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <div className="flex gap-2">
                    <input
                        value={filters.search ?? ''}
                        onChange={(event) => set('search', event.target.value)}
                        placeholder="Buscar"
                        className="h-10 min-w-0 flex-1 rounded-lg border border-input bg-background px-3 text-sm"
                    />
                    <Button variant="outline" onClick={() => onChange({})}>
                        Limpiar
                    </Button>
                </div>
                <input
                    value={filters.category_id ?? ''}
                    onChange={(event) => set('category_id', event.target.value)}
                    placeholder="Categoría UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.supplier_id ?? ''}
                    onChange={(event) => set('supplier_id', event.target.value)}
                    placeholder="Proveedor UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.client_id ?? ''}
                    onChange={(event) => set('client_id', event.target.value)}
                    placeholder="Cliente UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.user_id ?? ''}
                    onChange={(event) => set('user_id', event.target.value)}
                    placeholder="Usuario UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.type ?? ''}
                    onChange={(event) => set('type', event.target.value)}
                    placeholder="Tipo"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
            </div>
        </div>
    );
}
