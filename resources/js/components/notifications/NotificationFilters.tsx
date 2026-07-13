interface NotificationFiltersProps {
    category: string;
    level: string;
    isRead: string;
    dateFrom: string;
    dateTo: string;
    onCategoryChange: (value: string) => void;
    onLevelChange: (value: string) => void;
    onIsReadChange: (value: string) => void;
    onDateFromChange: (value: string) => void;
    onDateToChange: (value: string) => void;
}

const categories = [
    'purchase',
    'sale',
    'inventory',
    'warehouse',
    'transfer',
    'stock_count',
    'return',
    'payable',
    'receivable',
    'audit',
    'finance',
    'system',
    'security',
    'user',
];
const levels = ['success', 'info', 'warning', 'danger'];

export default function NotificationFilters({
    category,
    level,
    isRead,
    dateFrom,
    dateTo,
    onCategoryChange,
    onLevelChange,
    onIsReadChange,
    onDateFromChange,
    onDateToChange,
}: NotificationFiltersProps) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <div className="grid grid-cols-1 md:grid-cols-5 gap-3">
                <select
                    value={category}
                    onChange={(e) => onCategoryChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todas las categorías</option>
                    {categories.map((item) => (
                        <option key={item} value={item}>
                            {item.replaceAll('_', ' ')}
                        </option>
                    ))}
                </select>
                <select
                    value={level}
                    onChange={(e) => onLevelChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todos los niveles</option>
                    {levels.map((item) => (
                        <option key={item} value={item}>
                            {item}
                        </option>
                    ))}
                </select>
                <select
                    value={isRead}
                    onChange={(e) => onIsReadChange(e.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todos los estados</option>
                    <option value="false">No leídas</option>
                    <option value="true">Leídas</option>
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
            </div>
        </div>
    );
}
