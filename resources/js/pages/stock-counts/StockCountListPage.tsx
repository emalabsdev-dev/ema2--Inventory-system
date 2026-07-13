import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import StockCountFilters from '@/components/stock-counts/StockCountFilters';
import StockCountPreviewPanel from '@/components/stock-counts/StockCountPreviewPanel';
import StockCountStatusBadge from '@/components/stock-counts/StockCountStatusBadge';
import StockCountSummaryCard from '@/components/stock-counts/StockCountSummaryCard';
import {
    adjustStockCount,
    bulkDeleteStockCounts,
    deleteStockCount,
    fetchStockCountStats,
    fetchStockCounts,
} from '@/lib/api/stockCounts';
import { useAuthStore } from '@/stores/authStore';
import type { StockCount } from '@/types';
import { CheckCircle, Eye, Pencil, Plus, Trash2 } from 'lucide-react';

export default function StockCountListPage() {
    useEffect(() => {
        document.title = 'Conteos Físicos - InventoryPro';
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
    const [adjustId, setAdjustId] = useState<string | null>(null);
    const [previewId, setPreviewId] = useState<string | null>(null);
    const canCreate = user?.permissions?.includes('stock-counts.create');
    const canEdit = user?.permissions?.includes('stock-counts.edit');
    const canDelete = user?.permissions?.includes('stock-counts.delete');
    const canAdjust = user?.permissions?.includes('stock-counts.adjust');
    const { data: stats } = useQuery({
        queryKey: ['stock-count-stats'],
        queryFn: fetchStockCountStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['stock-counts', { page, search, status, sortBy, sortDir }],
        queryFn: () =>
            fetchStockCounts({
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
        queryClient.invalidateQueries({ queryKey: ['stock-counts'] });
        queryClient.invalidateQueries({ queryKey: ['stock-count-stats'] });
        queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
        queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
        queryClient.invalidateQueries({ queryKey: ['kardex'] });
    };
    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__'
                ? bulkDeleteStockCounts(selectedIds)
                : deleteStockCount(deleteId!),
        onSuccess: () => {
            invalidate();
            setDeleteId(null);
            setSelectedIds([]);
            setPreviewId(null);
        },
    });
    const adjustMutation = useMutation({
        mutationFn: () => adjustStockCount(adjustId!),
        onSuccess: () => {
            invalidate();
            setAdjustId(null);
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
    const columns: Column<StockCount>[] = [
        {
            key: 'number',
            header: 'Número',
            sortable: true,
            render: (stockCount) => (
                <span className="font-semibold text-primary">{stockCount.number}</span>
            ),
        },
        {
            key: 'warehouse',
            header: 'Almacén',
            render: (stockCount) => (
                <span className="text-sm font-medium">{stockCount.warehouse?.name || '—'}</span>
            ),
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            render: (stockCount) => (
                <div className="flex flex-col gap-1">
                    <StockCountStatusBadge status={stockCount.status} />
                    {stockCount.adjusted_at && (
                        <span className="text-[10px] font-medium text-success">
                            Inventario ajustado
                        </span>
                    )}
                </div>
            ),
        },
        {
            key: 'items',
            header: 'Productos',
            render: (stockCount) => (
                <span className="text-sm">
                    {stockCount.items_count ?? stockCount.items?.length ?? 0}
                </span>
            ),
        },
        {
            key: 'user',
            header: 'Usuario',
            hideOnMobile: true,
            render: (stockCount) => (
                <span className="text-sm">{stockCount.created_user?.name || '—'}</span>
            ),
        },
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            hideOnMobile: true,
            render: (stockCount) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(stockCount.created_at).toLocaleDateString('es-ES')}
                </span>
            ),
        },
        {
            key: 'total_difference',
            header: 'Diferencia',
            className: 'text-right',
            render: (stockCount) => (
                <span
                    className={
                        stockCount.total_difference === 0
                            ? 'font-semibold'
                            : stockCount.total_difference > 0
                              ? 'font-semibold text-success'
                              : 'font-semibold text-destructive'
                    }
                >
                    {stockCount.total_difference > 0
                        ? `+${stockCount.total_difference}`
                        : stockCount.total_difference}
                </span>
            ),
        },
    ];
    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Conteos Físicos</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Inventarios físicos por almacén sobre warehouse_products
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/stock-counts/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Conteo
                    </Button>
                )}
            </div>
            <StockCountSummaryCard stats={stats} />
            <StockCountFilters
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
                        placeholder="Buscar conteo..."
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
                        actions={(stockCount) => (
                            <div className="flex justify-end gap-1">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    onClick={() => navigate(`/stock-counts/${stockCount.id}`)}
                                >
                                    <Eye className="h-4 w-4" />
                                </Button>
                                {canAdjust &&
                                    stockCount.status !== 'adjusted' &&
                                    stockCount.status !== 'cancelled' && (
                                        <Button
                                            variant="ghost"
                                            size="icon-sm"
                                            onClick={() => setAdjustId(stockCount.id)}
                                        >
                                            <CheckCircle className="h-4 w-4 text-success" />
                                        </Button>
                                    )}
                                {canEdit && stockCount.status !== 'adjusted' && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() =>
                                            navigate(`/stock-counts/${stockCount.id}/edit`)
                                        }
                                    >
                                        <Pencil className="h-4 w-4" />
                                    </Button>
                                )}
                                {canDelete && stockCount.status !== 'adjusted' && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => setDeleteId(stockCount.id)}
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
                    <StockCountPreviewPanel
                        stockCountId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar conteo físico"
                message="Esta acción eliminará el conteo seleccionado. Los conteos ajustados no pueden eliminarse."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
            <ConfirmDialog
                open={adjustId !== null}
                title="Ajustar inventario"
                message="Se actualizará warehouse_products y se crearán movimientos de ajuste. Esta acción no puede repetirse."
                confirmLabel="Ajustar"
                variant="default"
                loading={adjustMutation.isPending}
                onConfirm={() => adjustMutation.mutate()}
                onCancel={() => setAdjustId(null)}
            />
        </div>
    );
}
