import type { InventoryMovementType } from '@/types';

interface InventoryMovementFiltersProps {
    value: string;
    onChange: (value: string) => void;
}

export const movementTypeOptions: { value: InventoryMovementType; label: string }[] = [
    { value: 'manual_entry', label: 'Entrada manual' },
    { value: 'manual_exit', label: 'Salida manual' },
    { value: 'adjustment', label: 'Ajuste' },
    { value: 'initial_stock', label: 'Stock inicial' },
    { value: 'purchase', label: 'Compra' },
    { value: 'sale', label: 'Venta' },
    { value: 'transfer_in', label: 'Transferencia entrada' },
    { value: 'transfer_out', label: 'Transferencia salida' },
    { value: 'return_customer', label: 'Devolución cliente' },
    { value: 'return_supplier', label: 'Devolución proveedor' },
];

const filters = [{ label: 'Todos', value: '' }, ...movementTypeOptions.slice(0, 4)];

export default function InventoryMovementFilters({
    value,
    onChange,
}: InventoryMovementFiltersProps) {
    return (
        <div className="flex items-center gap-2 flex-wrap">
            {filters.map((filter) => (
                <button
                    key={filter.value}
                    type="button"
                    onClick={() => onChange(filter.value)}
                    className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${value === filter.value ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'}`}
                >
                    {filter.label}
                </button>
            ))}
        </div>
    );
}
