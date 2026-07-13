import { Button } from '@/components/ui/button';
import type { DashboardFilters as Filters } from '@/types';

interface DashboardFiltersProps {
    filters: Filters;
    onChange: (filters: Filters) => void;
}

export default function DashboardFilters({ filters, onChange }: DashboardFiltersProps) {
    const set = (key: keyof Filters, value: string) =>
        onChange({ ...filters, [key]: value || undefined });

    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <div className="grid grid-cols-1 gap-3 md:grid-cols-4 xl:grid-cols-7">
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
                    value={filters.warehouse_id ?? ''}
                    onChange={(event) => set('warehouse_id', event.target.value)}
                    placeholder="Almacén UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.category_id ?? ''}
                    onChange={(event) => set('category_id', event.target.value)}
                    placeholder="Categoría UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.product_id ?? ''}
                    onChange={(event) => set('product_id', event.target.value)}
                    placeholder="Producto UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={filters.user_id ?? ''}
                    onChange={(event) => set('user_id', event.target.value)}
                    placeholder="Usuario UUID"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <div className="flex gap-2">
                    <input
                        value={filters.branch ?? ''}
                        onChange={(event) => set('branch', event.target.value)}
                        placeholder="Sucursal"
                        className="h-10 min-w-0 flex-1 rounded-lg border border-input bg-background px-3 text-sm"
                    />
                    <Button variant="outline" onClick={() => onChange({})}>
                        Limpiar
                    </Button>
                </div>
            </div>
        </div>
    );
}
