import { useNavigate } from 'react-router-dom';
import { Pencil, Trash2 } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import WarehouseStockBadge from '@/components/warehouse-products/WarehouseStockBadge';
import WarehouseAvailabilityBadge from '@/components/warehouse-products/WarehouseAvailabilityBadge';
import type { WarehouseProduct } from '@/types';

interface WarehouseProductTableProps {
    rows: WarehouseProduct[];
    loading: boolean;
    selectedIds: string[];
    sortBy: string;
    sortDir: 'asc' | 'desc';
    canEdit?: boolean;
    canDelete?: boolean;
    onSelectionChange: (ids: string[]) => void;
    onSort: (key: string) => void;
    onPreview: (id: string) => void;
    onDelete: (id: string) => void;
}

export default function WarehouseProductTable({
    rows,
    loading,
    selectedIds,
    sortBy,
    sortDir,
    canEdit,
    canDelete,
    onSelectionChange,
    onSort,
    onPreview,
    onDelete,
}: WarehouseProductTableProps) {
    const navigate = useNavigate();
    const columns: Column<WarehouseProduct>[] = [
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
            key: 'quantity',
            header: 'Cantidad',
            sortable: true,
            className: 'text-right',
            render: (row) => <span className="font-semibold">{row.quantity}</span>,
        },
        {
            key: 'available_quantity',
            header: 'Disponible',
            sortable: true,
            className: 'text-center',
            render: (row) => (
                <WarehouseAvailabilityBadge
                    available={row.available_quantity}
                    reserved={row.reserved_quantity}
                />
            ),
        },
        {
            key: 'minimum_stock',
            header: 'Mínimo',
            sortable: true,
            hideOnMobile: true,
            className: 'text-right',
            render: (row) => row.minimum_stock,
        },
        {
            key: 'status',
            header: 'Estado',
            className: 'text-center',
            render: (row) => (
                <WarehouseStockBadge
                    available={row.available_quantity}
                    minimum={row.minimum_stock}
                />
            ),
        },
    ];

    return (
        <DataTable
            columns={columns}
            data={rows}
            loading={loading}
            emptyTitle="Sin stock por almacén"
            emptyDescription="Asigna productos a almacenes para empezar."
            selectedIds={selectedIds}
            onSelectionChange={onSelectionChange}
            getRowId={(row) => row.id}
            sortBy={sortBy}
            sortDir={sortDir}
            onSort={onSort}
            onRowClick={(row) => onPreview(row.id)}
            rows={5}
            actions={(row) => (
                <div className="flex justify-end gap-1">
                    {canEdit && (
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                navigate(`/warehouse-products/${row.id}/edit`);
                            }}
                        >
                            <Pencil className="h-3.5 w-3.5" />
                        </Button>
                    )}
                    {canDelete && (
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                onDelete(row.id);
                            }}
                        >
                            <Trash2 className="h-3.5 w-3.5 text-destructive" />
                        </Button>
                    )}
                </div>
            )}
        />
    );
}
