import { useCallback, useMemo } from 'react';
import { cn } from '@/lib/utils';
import { Skeleton } from '@/components/ui/skeleton';
import EmptyState from '@/components/shared/EmptyState';
import { Loader2, ChevronUp, ChevronDown, ChevronsUpDown } from 'lucide-react';

export interface Column<T> {
    key: string;
    header: string;
    render?: (item: T) => React.ReactNode;
    sortable?: boolean;
    className?: string;
    headerClassName?: string;
    hideOnMobile?: boolean;
    width?: number | string;
}

interface DataTableProps<T> {
    columns: Column<T>[];
    data: T[];
    loading?: boolean;
    emptyTitle?: string;
    emptyDescription?: string;
    selectedIds?: string[];
    onSelectionChange?: (ids: string[]) => void;
    getRowId: (item: T) => string;
    sortBy?: string;
    sortDir?: 'asc' | 'desc';
    onSort?: (key: string) => void;
    onRowClick?: (item: T) => void;
    actions?: (item: T) => React.ReactNode;
    rows?: number;
}

function SortIcon({ active, direction }: { active: boolean; direction?: 'asc' | 'desc' }) {
    if (!active)
        return <ChevronsUpDown className="h-3 w-3 text-muted-foreground/40 ml-1 shrink-0" />;
    return direction === 'asc' ? (
        <ChevronUp className="h-3 w-3 text-primary ml-1 shrink-0" />
    ) : (
        <ChevronDown className="h-3 w-3 text-primary ml-1 shrink-0" />
    );
}

function DataTable<T>({
    columns,
    data,
    loading,
    emptyTitle = 'Sin datos',
    emptyDescription,
    selectedIds = [],
    onSelectionChange,
    getRowId,
    sortBy,
    sortDir,
    onSort,
    onRowClick,
    actions,
    rows = 8,
}: DataTableProps<T>) {
    const selectedIdSet = useMemo(() => new Set(selectedIds), [selectedIds]);
    const allSelected = data.length > 0 && data.every((item) => selectedIdSet.has(getRowId(item)));
    const someSelected = !allSelected && data.some((item) => selectedIdSet.has(getRowId(item)));

    const handleSelectAll = useCallback(() => {
        if (allSelected) {
            onSelectionChange?.([]);
        } else {
            onSelectionChange?.(data.map(getRowId));
        }
    }, [allSelected, data, getRowId, onSelectionChange]);

    const handleSelect = useCallback(
        (id: string) => {
            if (selectedIdSet.has(id)) {
                onSelectionChange?.(selectedIds.filter((i) => i !== id));
            } else {
                onSelectionChange?.([...selectedIds, id]);
            }
        },
        [selectedIds, selectedIdSet, onSelectionChange],
    );

    return (
        <div className="rounded-xl border border-border/50 bg-card overflow-hidden">
            <div className="overflow-x-auto">
                <table className="w-full">
                    <thead>
                        <tr className="border-b border-border/50 bg-muted/30">
                            {onSelectionChange && (
                                <th className="w-10 px-3 py-3">
                                    <input
                                        type="checkbox"
                                        checked={allSelected}
                                        ref={(el) => {
                                            if (el) el.indeterminate = someSelected;
                                        }}
                                        onChange={handleSelectAll}
                                        className="h-4 w-4 rounded border-border text-primary focus:ring-primary/20 cursor-pointer"
                                    />
                                </th>
                            )}
                            {columns.map((col) => (
                                <th
                                    key={col.key}
                                    className={cn(
                                        'px-4 py-3 text-left text-xs font-semibold text-muted-foreground uppercase tracking-wider',
                                        col.sortable &&
                                            'cursor-pointer select-none hover:text-foreground transition-colors',
                                        col.hideOnMobile && 'hidden md:table-cell',
                                        col.headerClassName,
                                    )}
                                    style={col.width ? { width: col.width } : undefined}
                                    onClick={() => col.sortable && onSort?.(col.key)}
                                >
                                    <div className="flex items-center">
                                        {col.header}
                                        {col.sortable && (
                                            <SortIcon
                                                active={sortBy === col.key}
                                                direction={sortBy === col.key ? sortDir : undefined}
                                            />
                                        )}
                                    </div>
                                </th>
                            ))}
                            {actions && (
                                <th className="px-4 py-3 text-right text-xs font-semibold text-muted-foreground uppercase tracking-wider w-20">
                                    Acciones
                                </th>
                            )}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-border/50">
                        {loading && (
                            <tr>
                                <td
                                    colSpan={
                                        columns.length +
                                        (actions ? 1 : 0) +
                                        (onSelectionChange ? 1 : 0)
                                    }
                                    className="p-0"
                                >
                                    <div className="divide-y divide-border/50">
                                        {Array.from({ length: rows }).map((_, i) => (
                                            <div key={i} className="flex items-center gap-4 p-4">
                                                {onSelectionChange && (
                                                    <Skeleton className="h-4 w-4 rounded ml-1" />
                                                )}
                                                {columns.map((col) => (
                                                    <div
                                                        key={col.key}
                                                        className={cn(
                                                            'flex-1',
                                                            col.hideOnMobile && 'hidden md:block',
                                                        )}
                                                    >
                                                        <Skeleton className="h-4 w-3/4" />
                                                    </div>
                                                ))}
                                                {actions && (
                                                    <Skeleton className="h-8 w-16 shrink-0" />
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                </td>
                            </tr>
                        )}
                        {!loading && data.length === 0 && (
                            <tr>
                                <td
                                    colSpan={
                                        columns.length +
                                        (actions ? 1 : 0) +
                                        (onSelectionChange ? 1 : 0)
                                    }
                                >
                                    <EmptyState title={emptyTitle} description={emptyDescription} />
                                </td>
                            </tr>
                        )}
                        {!loading &&
                            data.map((item) => {
                                const id = getRowId(item);
                                const isSelected = selectedIdSet.has(id);
                                return (
                                    <tr
                                        key={id}
                                        className={cn(
                                            'transition-colors',
                                            onRowClick
                                                ? 'cursor-pointer hover:bg-muted/20'
                                                : 'hover:bg-muted/20',
                                            isSelected && 'bg-primary/5',
                                        )}
                                        onClick={() => onRowClick?.(item)}
                                    >
                                        {onSelectionChange && (
                                            <td
                                                className="px-3 py-3"
                                                onClick={(e) => e.stopPropagation()}
                                            >
                                                <input
                                                    type="checkbox"
                                                    checked={isSelected}
                                                    onChange={() => handleSelect(id)}
                                                    className="h-4 w-4 rounded border-border text-primary focus:ring-primary/20 cursor-pointer"
                                                />
                                            </td>
                                        )}
                                        {columns.map((col) => (
                                            <td
                                                key={col.key}
                                                className={cn(
                                                    'px-4 py-3 text-sm',
                                                    col.hideOnMobile && 'hidden md:table-cell',
                                                    col.className,
                                                )}
                                                style={col.width ? { width: col.width } : undefined}
                                            >
                                                {col.render
                                                    ? col.render(item)
                                                    : String(
                                                          (item as Record<string, unknown>)[
                                                              col.key
                                                          ] ?? '',
                                                      )}
                                            </td>
                                        ))}
                                        {actions && (
                                            <td
                                                className="px-4 py-3 text-right"
                                                onClick={(e) => e.stopPropagation()}
                                            >
                                                {actions(item)}
                                            </td>
                                        )}
                                    </tr>
                                );
                            })}
                    </tbody>
                </table>
            </div>
            {loading && (
                <div className="flex items-center justify-center py-6 text-sm text-muted-foreground border-t border-border/50">
                    <Loader2 className="h-4 w-4 animate-spin mr-2" />
                    Cargando datos...
                </div>
            )}
        </div>
    );
}

export { DataTable };
