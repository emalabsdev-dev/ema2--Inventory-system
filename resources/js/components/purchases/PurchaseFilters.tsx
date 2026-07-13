interface PurchaseFiltersProps {
    value: string;
    onChange: (value: string) => void;
}

const filters = [
    { label: 'Todas', value: '' },
    { label: 'Borrador', value: 'draft' },
    { label: 'Aprobadas', value: 'approved' },
    { label: 'Ordenadas', value: 'ordered' },
    { label: 'Enviadas', value: 'sent' },
    { label: 'Parciales', value: 'partial_received' },
    { label: 'Recibidas', value: 'received' },
    { label: 'Canceladas', value: 'cancelled' },
];

export default function PurchaseFilters({ value, onChange }: PurchaseFiltersProps) {
    return (
        <div className="flex items-center gap-2 flex-wrap">
            {filters.map((filter) => (
                <button
                    key={filter.value}
                    type="button"
                    onClick={() => onChange(filter.value)}
                    className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                        value === filter.value
                            ? 'bg-primary text-primary-foreground'
                            : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'
                    }`}
                >
                    {filter.label}
                </button>
            ))}
        </div>
    );
}
