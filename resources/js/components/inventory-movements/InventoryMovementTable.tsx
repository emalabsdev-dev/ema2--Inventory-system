import { useNavigate } from 'react-router-dom';
import { Eye } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import MovementTypeBadge from '@/components/inventory-movements/MovementTypeBadge';
import type { InventoryMovement } from '@/types';

interface InventoryMovementTableProps {
    rows: InventoryMovement[];
    loading: boolean;
    sortBy: string;
    sortDir: 'asc' | 'desc';
    onSort: (key: string) => void;
    onPreview: (id: string) => void;
}

export default function InventoryMovementTable({
    rows,
    loading,
    sortBy,
    sortDir,
    onSort,
    onPreview,
}: InventoryMovementTableProps) {
    const navigate = useNavigate();
    const columns: Column<InventoryMovement>[] = [
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            render: (row) => (
                <div>
                    <p className="text-sm font-medium">
                        {new Date(row.created_at).toLocaleDateString('es-ES')}
                    </p>
                    <p className="text-xs text-muted-foreground">
                        {new Date(row.created_at).toLocaleTimeString('es-ES')}
                    </p>
                </div>
            ),
        },
        {
            key: 'product',
            header: 'Producto',
            render: (row) => (
                <div>
                    <p className="font-medium text-sm">{row.product?.name || '—'}</p>
                    <p className="text-xs text-muted-foreground font-mono">
                        {row.product?.sku || '—'}
                    </p>
                </div>
            ),
        },
        {
            key: 'warehouse',
            header: 'Almacén',
            render: (row) => (
                <div>
                    <p className="text-sm font-medium">{row.warehouse?.name || '—'}</p>
                    <p className="text-xs text-muted-foreground">{row.warehouse?.code || '—'}</p>
                </div>
            ),
        },
        {
            key: 'movement_type',
            header: 'Tipo',
            sortable: true,
            render: (row) => <MovementTypeBadge type={row.movement_type} />,
        },
        {
            key: 'quantity',
            header: 'Cantidad',
            sortable: true,
            className: 'text-right',
            render: (row) => <span className="font-semibold">{row.quantity}</span>,
        },
        {
            key: 'stock_after',
            header: 'Stock Final',
            sortable: true,
            className: 'text-right',
            render: (row) => <span className="font-semibold text-primary">{row.stock_after}</span>,
        },
    ];

    return (
        <DataTable
            columns={columns}
            data={rows}
            loading={loading}
            emptyTitle="Sin movimientos"
            emptyDescription="Registra un movimiento manual para iniciar el historial."
            getRowId={(row) => row.id}
            sortBy={sortBy}
            sortDir={sortDir}
            onSort={onSort}
            onRowClick={(row) => onPreview(row.id)}
            rows={5}
            actions={(row) => (
                <Button
                    variant="ghost"
                    size="icon-sm"
                    onClick={(event) => {
                        event.stopPropagation();
                        navigate(`/inventory-movements/${row.id}`);
                    }}
                >
                    <Eye className="h-3.5 w-3.5" />
                </Button>
            )}
        />
    );
}
