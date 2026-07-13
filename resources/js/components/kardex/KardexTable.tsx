import { DataTable, type Column } from '@/components/shared/DataTable';
import MovementTypeBadge from '@/components/kardex/MovementTypeBadge';
import StockChangeBadge from '@/components/kardex/StockChangeBadge';
import type { KardexEntry } from '@/types';

interface KardexTableProps {
    rows: KardexEntry[];
    loading: boolean;
    sortBy: string;
    sortDir: 'asc' | 'desc';
    onSort: (key: string) => void;
    onPreview: (id: string) => void;
}

export default function KardexTable({
    rows,
    loading,
    sortBy,
    sortDir,
    onSort,
    onPreview,
}: KardexTableProps) {
    const columns: Column<KardexEntry>[] = [
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            render: (row) => (
                <span className="text-sm font-medium">
                    {new Date(row.created_at).toLocaleDateString('es-ES')}
                </span>
            ),
        },
        {
            key: 'time',
            header: 'Hora',
            render: (row) => <span className="text-xs text-muted-foreground">{row.time}</span>,
        },
        {
            key: 'product',
            header: 'Producto',
            sortable: true,
            render: (row) => (
                <div>
                    <p className="font-medium text-sm">{row.product?.name || '—'}</p>
                    <p className="text-xs text-muted-foreground font-mono">
                        {row.product?.sku || row.sku || '—'}
                    </p>
                </div>
            ),
        },
        {
            key: 'warehouse',
            header: 'Almacén',
            sortable: true,
            render: (row) => (
                <div>
                    <p className="text-sm font-medium">{row.warehouse?.name || '—'}</p>
                    <p className="text-xs text-muted-foreground">{row.warehouse?.code || '—'}</p>
                </div>
            ),
        },
        {
            key: 'movement_type',
            header: 'Movimiento',
            sortable: true,
            render: (row) => <MovementTypeBadge type={row.movement_type} />,
        },
        {
            key: 'entry',
            header: 'Entrada',
            className: 'text-right',
            render: (row) =>
                row.entry > 0 ? (
                    <StockChangeBadge entry={row.entry} exit={0} />
                ) : (
                    <span className="text-muted-foreground">—</span>
                ),
        },
        {
            key: 'exit',
            header: 'Salida',
            className: 'text-right',
            render: (row) =>
                row.exit > 0 ? (
                    <StockChangeBadge entry={0} exit={row.exit} />
                ) : (
                    <span className="text-muted-foreground">—</span>
                ),
        },
        {
            key: 'stock_before',
            header: 'Stock Ant.',
            className: 'text-right',
            render: (row) => <span className="font-medium">{row.stock_before}</span>,
        },
        {
            key: 'stock_after',
            header: 'Stock Post.',
            sortable: true,
            className: 'text-right',
            render: (row) => <span className="font-semibold text-primary">{row.stock_after}</span>,
        },
        {
            key: 'user',
            header: 'Usuario',
            sortable: true,
            hideOnMobile: true,
            render: (row) => <span className="text-sm">{row.user?.name || '—'}</span>,
        },
        {
            key: 'reference',
            header: 'Referencia',
            hideOnMobile: true,
            render: (row) => (
                <div>
                    <p className="text-sm font-medium">{row.document || '—'}</p>
                    <p className="text-xs text-muted-foreground">{row.reference || '—'}</p>
                </div>
            ),
        },
    ];

    return (
        <DataTable
            columns={columns}
            data={rows}
            loading={loading}
            emptyTitle="Sin movimientos"
            emptyDescription="El Kardex se alimenta automáticamente desde inventory_movements."
            getRowId={(row) => row.id}
            sortBy={sortBy}
            sortDir={sortDir}
            onSort={onSort}
            onRowClick={(row) => onPreview(row.id)}
            rows={8}
        />
    );
}
