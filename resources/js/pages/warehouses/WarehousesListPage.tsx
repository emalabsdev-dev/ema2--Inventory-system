import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import {
    Building2,
    MapPin,
    Pencil,
    Plus,
    Star,
    Trash2,
    Warehouse as WarehouseIcon,
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import WarehouseFilters from '@/components/warehouses/WarehouseFilters';
import WarehousePreviewPanel from '@/components/warehouses/WarehousePreviewPanel';
import WarehouseStatusBadge from '@/components/warehouses/WarehouseStatusBadge';
import {
    bulkDeleteWarehouses,
    deleteWarehouse,
    fetchWarehouses,
    fetchWarehouseStats,
} from '@/lib/api/warehouses';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';
import type { Warehouse } from '@/types';

export default function WarehousesListPage() {
    useEffect(() => {
        document.title = 'Almacenes - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [previewId, setPreviewId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('warehouses.create');
    const canEdit = user?.permissions?.includes('warehouses.edit');
    const canDelete = user?.permissions?.includes('warehouses.delete');

    const { data: stats } = useQuery({
        queryKey: ['warehouse-stats'],
        queryFn: fetchWarehouseStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: [
            'warehouses',
            { page, search, status: statusFilter, sort_by: sortBy, sort_dir: sortDir },
        ],
        queryFn: () =>
            fetchWarehouses({
                page,
                per_page: 15,
                search,
                status: statusFilter,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (previous) => previous,
    });

    const deleteMutation = useMutation({
        mutationFn: async (): Promise<number | void> =>
            deleteId === '__bulk__'
                ? bulkDeleteWarehouses(selectedIds)
                : deleteWarehouse(deleteId!),
        onSuccess: (deleted) => {
            queryClient.invalidateQueries({ queryKey: ['warehouses'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-stats'] });
            setDeleteId(null);
            setSelectedIds([]);
            setPreviewId(null);
            toast({
                variant: 'success',
                title:
                    typeof deleted === 'number'
                        ? `${deleted} almacén(es) eliminado(s)`
                        : 'Almacén eliminado',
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

    const warehouses = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    const columns: Column<Warehouse>[] = [
        {
            key: 'name',
            header: 'Almacén',
            sortable: true,
            render: (warehouse) => (
                <div className="flex items-center gap-3">
                    <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary text-xs font-semibold">
                        {warehouse.name.charAt(0).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <div className="flex items-center gap-2">
                            <p className="font-medium text-sm truncate">{warehouse.name}</p>
                            {warehouse.is_main && (
                                <Badge variant="info" size="sm">
                                    Principal
                                </Badge>
                            )}
                        </div>
                        <p className="text-xs text-muted-foreground font-mono">{warehouse.code}</p>
                    </div>
                </div>
            ),
        },
        {
            key: 'city',
            header: 'Ubicación',
            sortable: true,
            render: (warehouse) => (
                <div>
                    <p className="text-sm">
                        {[warehouse.city, warehouse.state].filter(Boolean).join(', ') || '—'}
                    </p>
                    <p className="text-xs text-muted-foreground">{warehouse.country || '—'}</p>
                </div>
            ),
        },
        {
            key: 'manager',
            header: 'Responsable',
            hideOnMobile: true,
            render: (warehouse) => (
                <span className="text-sm text-muted-foreground">{warehouse.manager || '—'}</span>
            ),
        },
        {
            key: 'phone',
            header: 'Contacto',
            hideOnMobile: true,
            render: (warehouse) => (
                <div>
                    <p className="text-sm">{warehouse.phone || '—'}</p>
                    <p className="text-xs text-muted-foreground">{warehouse.email || '—'}</p>
                </div>
            ),
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            className: 'text-center',
            render: (warehouse) => <WarehouseStatusBadge status={warehouse.status} />,
        },
    ];

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Almacenes</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona bodegas, sucursales y responsables operativos
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/warehouses/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Almacén
                    </Button>
                )}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <Metric
                    icon={<WarehouseIcon className="h-4 w-4" />}
                    label="Total Almacenes"
                    value={stats?.total ?? '-'}
                    badge={stats ? `+${stats.active} activos` : undefined}
                />
                <Metric
                    icon={<Building2 className="h-4 w-4" />}
                    label="Activos"
                    value={stats?.active ?? '-'}
                />
                <Metric
                    icon={<Star className="h-4 w-4" />}
                    label="Principal"
                    value={stats?.main ?? '-'}
                />
                <Metric
                    icon={<MapPin className="h-4 w-4" />}
                    label="Nuevos (Mes)"
                    value={stats?.new_this_month ?? '-'}
                />
            </div>

            <WarehouseFilters
                value={statusFilter}
                onChange={(value) => {
                    setStatusFilter(value);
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
                        placeholder="Buscar almacenes..."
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
                    <DataTable
                        columns={columns}
                        data={warehouses}
                        loading={isLoading}
                        emptyTitle="Sin almacenes"
                        emptyDescription="Crea un nuevo almacén para empezar."
                        selectedIds={selectedIds}
                        onSelectionChange={setSelectedIds}
                        getRowId={(warehouse) => warehouse.id}
                        sortBy={sortBy}
                        sortDir={sortDir}
                        onSort={handleSort}
                        onRowClick={(warehouse) => setPreviewId(warehouse.id)}
                        rows={5}
                        actions={(warehouse) => (
                            <div className="flex justify-end gap-1">
                                {canEdit && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={(event) => {
                                            event.stopPropagation();
                                            navigate(`/warehouses/${warehouse.id}/edit`);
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
                                            setDeleteId(warehouse.id);
                                        }}
                                    >
                                        <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                    </Button>
                                )}
                            </div>
                        )}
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
                    <WarehousePreviewPanel
                        warehouseId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>

            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar Almacén"
                message="¿Estás seguro de eliminar este almacén? Esta acción no se puede deshacer."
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
                    <Badge variant="success" size="sm">
                        {badge}
                    </Badge>
                )}
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
