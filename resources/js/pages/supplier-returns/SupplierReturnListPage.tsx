import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import ReturnFilters from '@/components/returns/ReturnFilters';
import ReturnSummaryCard from '@/components/returns/ReturnSummaryCard';
import ReturnStatusBadge from '@/components/returns/ReturnStatusBadge';
import {
    bulkDeleteSupplierReturns,
    completeSupplierReturn,
    deleteSupplierReturn,
    fetchSupplierReturnStats,
    fetchSupplierReturns,
} from '@/lib/api/supplierReturns';
import type { SupplierReturn } from '@/types';
import { CheckCircle, Eye, Pencil, Plus, Trash2 } from 'lucide-react';

export default function SupplierReturnListPage() {
    useEffect(() => {
        document.title = 'Devoluciones Proveedores - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [completeId, setCompleteId] = useState<string | null>(null);
    const { data: stats } = useQuery({
        queryKey: ['supplier-return-stats'],
        queryFn: fetchSupplierReturnStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['supplier-returns', { page, search, status, sortBy, sortDir }],
        queryFn: () =>
            fetchSupplierReturns({
                page,
                per_page: 15,
                search,
                status,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (previous) => previous,
    });
    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['supplier-returns'] });
        queryClient.invalidateQueries({ queryKey: ['supplier-return-stats'] });
        queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
        queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
    };
    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__'
                ? bulkDeleteSupplierReturns(selectedIds)
                : deleteSupplierReturn(deleteId!),
        onSuccess: () => {
            invalidate();
            setDeleteId(null);
            setSelectedIds([]);
        },
    });
    const completeMutation = useMutation({
        mutationFn: () => completeSupplierReturn(completeId!),
        onSuccess: () => {
            invalidate();
            setCompleteId(null);
        },
    });
    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
            else {
                setSortBy(key);
                setSortDir('asc');
            }
            setPage(1);
        },
        [sortBy],
    );
    const rows = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const columns: Column<SupplierReturn>[] = [
        {
            key: 'number',
            header: 'Número',
            sortable: true,
            render: (row) => <span className="font-semibold text-primary">{row.number}</span>,
        },
        {
            key: 'purchase_order',
            header: 'Compra',
            render: (row) => (
                <span className="text-sm">{row.purchase_order?.order_number ?? '—'}</span>
            ),
        },
        {
            key: 'warehouse',
            header: 'Almacén',
            render: (row) => <span className="text-sm">{row.warehouse?.name ?? '—'}</span>,
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            render: (row) => <ReturnStatusBadge status={row.status} />,
        },
        {
            key: 'total_quantity',
            header: 'Cantidad',
            className: 'text-right',
            render: (row) => <span className="font-semibold">{row.total_quantity}</span>,
        },
    ];
    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Devoluciones Proveedores</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Retornos hacia proveedores desde compras existentes
                    </p>
                </div>
                <Button onClick={() => navigate('/supplier-returns/create')}>
                    <Plus className="h-4 w-4" />
                    Nueva Devolución
                </Button>
            </div>
            <ReturnSummaryCard stats={stats} />
            <ReturnFilters
                value={status}
                onChange={(value) => {
                    setStatus(value);
                    setPage(1);
                }}
            />
            <div className="flex items-center gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(value) => {
                            setSearch(value);
                            setPage(1);
                        }}
                        placeholder="Buscar devolución..."
                    />
                </div>
                {selectedIds.length > 0 && (
                    <Button variant="outline" size="sm" onClick={() => setDeleteId('__bulk__')}>
                        <Trash2 className="h-3.5 w-3.5 text-destructive" />
                        Eliminar
                    </Button>
                )}
            </div>
            <DataTable
                columns={columns}
                data={rows}
                loading={isLoading}
                selectedIds={selectedIds}
                onSelectionChange={setSelectedIds}
                getRowId={(row) => row.id}
                sortBy={sortBy}
                sortDir={sortDir}
                onSort={handleSort}
                actions={(row) => (
                    <div className="flex justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            onClick={() => navigate(`/supplier-returns/${row.id}`)}
                        >
                            <Eye className="h-4 w-4" />
                        </Button>
                        {row.status !== 'completed' && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => setCompleteId(row.id)}
                            >
                                <CheckCircle className="h-4 w-4 text-success" />
                            </Button>
                        )}
                        {row.status !== 'completed' && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => navigate(`/supplier-returns/${row.id}/edit`)}
                            >
                                <Pencil className="h-4 w-4" />
                            </Button>
                        )}
                        {row.status !== 'completed' && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => setDeleteId(row.id)}
                            >
                                <Trash2 className="h-4 w-4 text-destructive" />
                            </Button>
                        )}
                    </div>
                )}
            />
            {pagination && (
                <Pagination
                    currentPage={pagination.currentPage}
                    lastPage={pagination.lastPage}
                    total={pagination.total}
                    onPageChange={setPage}
                />
            )}
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar devolución"
                message="Esta acción no se puede deshacer."
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
            <ConfirmDialog
                open={completeId !== null}
                title="Completar devolución"
                message="Se actualizará inventario y se generará movimiento return_supplier."
                variant="default"
                confirmLabel="Completar"
                loading={completeMutation.isPending}
                onConfirm={() => completeMutation.mutate()}
                onCancel={() => setCompleteId(null)}
            />
        </div>
    );
}
