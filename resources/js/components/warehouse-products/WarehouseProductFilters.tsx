interface WarehouseProductFiltersProps {
    value: string;
    onChange: (value: string) => void;
}

const filters = [
    { label: 'Todos', value: '' },
    { label: 'Disponibles', value: 'available' },
    { label: 'Stock bajo', value: 'low' },
    { label: 'Sin stock', value: 'out' },
];

export default function WarehouseProductFilters({ value, onChange }: WarehouseProductFiltersProps) {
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
