import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import TransferFilters from '@/components/transfers/TransferFilters';
import TransferPreviewPanel from '@/components/transfers/TransferPreviewPanel';
import TransferStatusBadge from '@/components/transfers/TransferStatusBadge';
import TransferSummaryCard from '@/components/transfers/TransferSummaryCard';
import {
    bulkDeleteTransfers,
    deleteTransfer,
    fetchTransferStats,
    fetchTransfers,
} from '@/lib/api/transfers';
import { useAuthStore } from '@/stores/authStore';
import type { TransferOrder } from '@/types';
import { ArrowRight, Pencil, Plus, Trash2 } from 'lucide-react';

export default function TransferListPage() {
    useEffect(() => {
        document.title = 'Transferencias - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [previewId, setPreviewId] = useState<string | null>(null);
    const canCreate = user?.permissions?.includes('transfers.create');
    const canEdit = user?.permissions?.includes('transfers.edit');
    const canDelete = user?.permissions?.includes('transfers.delete');
    const { data: stats } = useQuery({ queryKey: ['transfer-stats'], queryFn: fetchTransferStats });
    const { data, isLoading } = useQuery({
        queryKey: ['transfers', { page, search, status, sortBy, sortDir }],
        queryFn: () =>
            fetchTransfers({
                page,
                per_page: 15,
                search,
                status,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (previous) => previous,
    });
    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__' ? bulkDeleteTransfers(selectedIds) : deleteTransfer(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['transfers'] });
            queryClient.invalidateQueries({ queryKey: ['transfer-stats'] });
            setDeleteId(null);
            setSelectedIds([]);
            setPreviewId(null);
        },
    });
    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) setSortDir((previous) => (previous === 'asc' ? 'desc' : 'asc'));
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
    const columns: Column<TransferOrder>[] = [
        {
            key: 'transfer_number',
            header: 'Número',
            sortable: true,
            render: (transfer) => (
                <span className="font-semibold text-primary">{transfer.transfer_number}</span>
            ),
        },
        {
            key: 'origin',
            header: 'Origen / Destino',
            render: (transfer) => (
                <div>
                    <p className="text-sm font-medium">{transfer.origin_warehouse?.name || '—'}</p>
                    <p className="text-xs text-muted-foreground flex items-center gap-1">
                        <ArrowRight className="h-3 w-3" />
                        {transfer.destination_warehouse?.name || '—'}
                    </p>
                </div>
            ),
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            render: (transfer) => (
                <div className="flex flex-col gap-1">
                    <TransferStatusBadge status={transfer.status} />
                    {transfer.inventory_processed_at && (
                        <span className="text-[10px] font-medium text-success">
                            Inventario actualizado
                        </span>
                    )}
                </div>
            ),
        },
        {
            key: 'items',
            header: 'Productos',
            render: (transfer) => (
                <span className="text-sm">
                    {transfer.items_count ?? transfer.items?.length ?? 0}
                </span>
            ),
        },
        {
            key: 'user',
            header: 'Usuario',
            hideOnMobile: true,
            render: (transfer) => (
                <span className="text-sm">{transfer.requested_user?.name || '—'}</span>
            ),
        },
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            hideOnMobile: true,
            render: (transfer) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(transfer.created_at).toLocaleDateString('es-ES')}
                </span>
            ),
        },
        {
            key: 'total_quantity',
            header: 'Cantidad',
            className: 'text-right',
            render: (transfer) => <span className="font-semibold">{transfer.total_quantity}</span>,
        },
    ];
    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Transferencias</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Movimientos entre almacenes sobre warehouse_products
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/transfers/create')}>
                        <Plus className="h-4 w-4" />
                        Nueva Transferencia
                    </Button>
                )}
            </div>
            <TransferSummaryCard stats={stats} />
            <TransferFilters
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
                        placeholder="Buscar transferencia..."
                    />
                </div>
                {selectedIds.length > 0 && canDelete && (
                    <Button variant="outline" size="sm" onClick={() => setDeleteId('__bulk__')}>
                        <Trash2 className="h-3.5 w-3.5 text-destructive" />
                        Eliminar
                    </Button>
                )}
            </div>
            <div className="grid gap-4 xl:grid-cols-[1fr_400px]">
                <div className="space-y-4">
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
                        onRowClick={(row) => setPreviewId(row.id)}
                        actions={(transfer) => (
                            <div className="flex justify-end gap-1">
                                {canEdit && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => navigate(`/transfers/${transfer.id}/edit`)}
                                    >
                                        <Pencil className="h-4 w-4" />
                                    </Button>
                                )}
                                {canDelete && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => setDeleteId(transfer.id)}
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
                </div>
                <div className="hidden xl:block">
                    <TransferPreviewPanel
                        transferId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar transferencia"
                message="Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onCancel={() => setDeleteId(null)}
                onConfirm={() => deleteMutation.mutate()}
            />
        </div>
    );
}
