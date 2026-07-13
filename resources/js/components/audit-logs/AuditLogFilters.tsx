interface AuditLogFiltersProps {
    module: string;
    action: string;
    dateFrom: string;
    dateTo: string;
    ip: string;
    onModuleChange: (value: string) => void;
    onActionChange: (value: string) => void;
    onDateFromChange: (value: string) => void;
    onDateToChange: (value: string) => void;
    onIpChange: (value: string) => void;
}

const modules = [
    'products',
    'categories',
    'clients',
    'suppliers',
    'warehouses',
    'stock',
    'inventory',
    'purchases',
    'sales',
    'transfers',
    'stock_counts',
    'returns',
    'accounts_receivable',
    'accounts_payable',
    'permissions',
    'users',
];
const actions = [
    'created',
    'updated',
    'deleted',
    'restored',
    'login',
    'logout',
    'password_changed',
];

export default function AuditLogFilters({
    module,
    action,
    dateFrom,
    dateTo,
    ip,
    onModuleChange,
    onActionChange,
    onDateFromChange,
    onDateToChange,
    onIpChange,
}: AuditLogFiltersProps) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <div className="grid grid-cols-1 md:grid-cols-5 gap-3">
                <select
                    value={module}
                    onChange={(e) => onModuleChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todos los módulos</option>
                    {modules.map((item) => (
                        <option key={item} value={item}>
                            {item.replaceAll('_', ' ')}
                        </option>
                    ))}
                </select>
                <select
                    value={action}
                    onChange={(e) => onActionChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todas las acciones</option>
                    {actions.map((item) => (
                        <option key={item} value={item}>
                            {item.replaceAll('_', ' ')}
                        </option>
                    ))}
                </select>
                <input
                    type="date"
                    value={dateFrom}
                    onChange={(e) => onDateFromChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    type="date"
                    value={dateTo}
                    onChange={(e) => onDateToChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
                <input
                    value={ip}
                    onChange={(e) => onIpChange(e.target.value)}
                    placeholder="Filtrar IP"
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                />
            </div>
        </div>
    );
}
