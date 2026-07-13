import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { AlertTriangle, Boxes, PackageCheck, Plus, Trash2, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import WarehouseProductFilters from '@/components/warehouse-products/WarehouseProductFilters';
import WarehouseProductPreviewPanel from '@/components/warehouse-products/WarehouseProductPreviewPanel';
import WarehouseProductTable from '@/components/warehouse-products/WarehouseProductTable';
import {
    bulkDeleteWarehouseProducts,
    deleteWarehouseProduct,
    fetchWarehouseProducts,
    fetchWarehouseProductStats,
} from '@/lib/api/warehouseProducts';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';

export default function WarehouseProductsListPage() {
    useEffect(() => {
        document.title = 'Stock por Almacén - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [stockStatus, setStockStatus] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [previewId, setPreviewId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('warehouse-products.create');
    const canEdit = user?.permissions?.includes('warehouse-products.edit');
    const canDelete = user?.permissions?.includes('warehouse-products.delete');

    const { data: stats } = useQuery({
        queryKey: ['warehouse-product-stats'],
        queryFn: fetchWarehouseProductStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['warehouse-products', { page, search, stockStatus, sortBy, sortDir }],
        queryFn: () =>
            fetchWarehouseProducts({
                page,
                per_page: 15,
                search,
                stock_status: stockStatus === 'available' ? undefined : stockStatus,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (previous) => previous,
    });

    const deleteMutation = useMutation({
        mutationFn: async (): Promise<number | void> =>
            deleteId === '__bulk__'
                ? bulkDeleteWarehouseProducts(selectedIds)
                : deleteWarehouseProduct(deleteId!),
        onSuccess: (deleted) => {
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-product-stats'] });
            setDeleteId(null);
            setSelectedIds([]);
            setPreviewId(null);
            toast({
                variant: 'success',
                title:
                    typeof deleted === 'number'
                        ? `${deleted} registro(s) eliminado(s)`
                        : 'Registro eliminado',
            });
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

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Stock por Almacén</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Consulta y administra cantidades por producto y almacén
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/warehouse-products/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Stock
                    </Button>
                )}
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <Metric
                    icon={<Warehouse className="h-4 w-4" />}
                    label="Registros"
                    value={stats?.records ?? '-'}
                />
                <Metric
                    icon={<Boxes className="h-4 w-4" />}
                    label="Cantidad Total"
                    value={stats?.total_quantity ?? '-'}
                />
                <Metric
                    icon={<PackageCheck className="h-4 w-4" />}
                    label="Disponible"
                    value={stats?.available_quantity ?? '-'}
                    badge={stats ? `${stats.reserved_quantity} reservados` : undefined}
                />
                <Metric
                    icon={<AlertTriangle className="h-4 w-4" />}
                    label="Alertas"
                    value={(stats?.low_stock ?? 0) + (stats?.out_of_stock ?? 0)}
                />
            </div>
            <WarehouseProductFilters
                value={stockStatus}
                onChange={(value) => {
                    setStockStatus(value);
                    setPage(1);
                    setSelectedIds([]);
                }}
            />
            <div className="flex items-center gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(value) => {
                            setSearch(value);
                            setPage(1);
                            setSelectedIds([]);
                        }}
                        placeholder="Buscar producto o almacén..."
                    />
                </div>
                {selectedIds.length > 0 && (
                    <div className="flex items-center gap-2 text-sm text-muted-foreground">
                        <span className="font-medium text-foreground">{selectedIds.length}</span>{' '}
                        seleccionados
                        {canDelete && (
                            <Button
                                variant="outline"
                                size="sm"
                                onClick={() => setDeleteId('__bulk__')}
                            >
                                <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                Eliminar
                            </Button>
                        )}
                        <Button variant="ghost" size="sm" onClick={() => setSelectedIds([])}>
                            Limpiar
                        </Button>
                    </div>
                )}
            </div>
            <div className="flex gap-6">
                <div className="flex-1 min-w-0">
                    <WarehouseProductTable
                        rows={rows}
                        loading={isLoading}
                        selectedIds={selectedIds}
                        sortBy={sortBy}
                        sortDir={sortDir}
                        canEdit={canEdit}
                        canDelete={canDelete}
                        onSelectionChange={setSelectedIds}
                        onSort={handleSort}
                        onPreview={setPreviewId}
                        onDelete={setDeleteId}
                    />
                    {pagination && (
                        <div className="mt-4">
                            <Pagination
                                currentPage={pagination.currentPage}
                                lastPage={pagination.lastPage}
                                total={pagination.total}
                                onPageChange={(nextPage) => {
                                    setPage(nextPage);
                                    setSelectedIds([]);
                                    setPreviewId(null);
                                }}
                            />
                        </div>
                    )}
                </div>
                <div className="hidden lg:block shrink-0">
                    <WarehouseProductPreviewPanel
                        stockId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar Stock por Almacén"
                message="¿Estás seguro de eliminar este registro? Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
        </div>
    );
}

function Metric({
    icon,
    label,
    value,
    badge,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | number;
    badge?: string;
}) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="flex items-center justify-between mb-3">
                <div className="p-2 rounded-lg bg-primary/10 text-primary">{icon}</div>
                {badge && (
                    <Badge variant="info" size="sm">
                        {badge}
                    </Badge>
                )}
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
