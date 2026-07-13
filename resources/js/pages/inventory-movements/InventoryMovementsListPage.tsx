import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Activity, ArrowDown, ArrowUp, Plus, SlidersHorizontal } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Select } from '@/components/ui/select';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import InventoryMovementFilters, {
    movementTypeOptions,
} from '@/components/inventory-movements/InventoryMovementFilters';
import InventoryMovementPreviewPanel from '@/components/inventory-movements/InventoryMovementPreviewPanel';
import InventoryMovementTable from '@/components/inventory-movements/InventoryMovementTable';
import { fetchInventoryMovements, fetchInventoryMovementStats } from '@/lib/api/inventoryMovements';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchUsers } from '@/lib/api/users';
import { useAuthStore } from '@/stores/authStore';

export default function InventoryMovementsListPage() {
    useEffect(() => {
        document.title = 'Movimientos de Inventario - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [movementType, setMovementType] = useState('');
    const [productId, setProductId] = useState('');
    const [warehouseId, setWarehouseId] = useState('');
    const [createdBy, setCreatedBy] = useState('');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [previewId, setPreviewId] = useState<string | null>(null);
    const canCreate = user?.permissions?.includes('inventory.create');

    const { data: stats } = useQuery({
        queryKey: ['inventory-movement-stats'],
        queryFn: fetchInventoryMovementStats,
    });
    const { data: products } = useQuery({
        queryKey: ['products-select'],
        queryFn: () => fetchProducts({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: warehouses } = useQuery({
        queryKey: ['warehouses-select'],
        queryFn: () => fetchWarehouses({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: users } = useQuery({
        queryKey: ['users-select'],
        queryFn: () => fetchUsers({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data, isLoading } = useQuery({
        queryKey: [
            'inventory-movements',
            {
                page,
                search,
                movementType,
                productId,
                warehouseId,
                createdBy,
                dateFrom,
                dateTo,
                sortBy,
                sortDir,
            },
        ],
        queryFn: () =>
            fetchInventoryMovements({
                page,
                per_page: 15,
                search,
                movement_type: movementType,
                product_id: productId,
                warehouse_id: warehouseId,
                created_by: createdBy,
                date_from: dateFrom,
                date_to: dateTo,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (previous) => previous,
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
    const resetPage = () => {
        setPage(1);
        setPreviewId(null);
    };

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Movimientos de Inventario</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Historial inmutable de entradas, salidas y ajustes manuales
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/inventory-movements/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Movimiento
                    </Button>
                )}
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <Metric
                    icon={<Activity className="h-4 w-4" />}
                    label="Movimientos"
                    value={stats?.movements ?? '-'}
                />
                <Metric
                    icon={<Activity className="h-4 w-4" />}
                    label="Hoy"
                    value={stats?.today ?? '-'}
                />
                <Metric
                    icon={<ArrowUp className="h-4 w-4" />}
                    label="Entradas"
                    value={stats?.manual_entries ?? '-'}
                />
                <Metric
                    icon={<ArrowDown className="h-4 w-4" />}
                    label="Salidas/Ajustes"
                    value={(stats?.manual_exits ?? 0) + (stats?.adjustments ?? 0)}
                />
            </div>
            <InventoryMovementFilters
                value={movementType}
                onChange={(value) => {
                    setMovementType(value);
                    resetPage();
                }}
            />
            <div className="rounded-xl border border-border/50 bg-card p-4 space-y-4">
                <div className="flex items-center gap-2 text-sm font-semibold">
                    <SlidersHorizontal className="h-4 w-4 text-muted-foreground" />
                    Filtros
                </div>
                <div className="grid gap-3 md:grid-cols-3 xl:grid-cols-6">
                    <SearchInput
                        value={search}
                        onChange={(value) => {
                            setSearch(value);
                            resetPage();
                        }}
                        placeholder="Buscar..."
                    />
                    <Select
                        value={movementType}
                        onChange={(event) => {
                            setMovementType(event.target.value);
                            resetPage();
                        }}
                        options={[{ value: '', label: 'Tipo' }, ...movementTypeOptions]}
                    />
                    <Select
                        value={productId}
                        onChange={(event) => {
                            setProductId(event.target.value);
                            resetPage();
                        }}
                        options={[
                            { value: '', label: 'Producto' },
                            ...(products?.data ?? []).map((product) => ({
                                value: product.id,
                                label: product.name,
                            })),
                        ]}
                    />
                    <Select
                        value={warehouseId}
                        onChange={(event) => {
                            setWarehouseId(event.target.value);
                            resetPage();
                        }}
                        options={[
                            { value: '', label: 'Almacén' },
                            ...(warehouses?.data ?? []).map((warehouse) => ({
                                value: warehouse.id,
                                label: warehouse.name,
                            })),
                        ]}
                    />
                    <Select
                        value={createdBy}
                        onChange={(event) => {
                            setCreatedBy(event.target.value);
                            resetPage();
                        }}
                        options={[
                            { value: '', label: 'Usuario' },
                            ...(users?.data ?? []).map((item) => ({
                                value: item.id,
                                label: item.name,
                            })),
                        ]}
                    />
                    <div className="grid grid-cols-2 gap-2">
                        <input
                            type="date"
                            value={dateFrom}
                            onChange={(event) => {
                                setDateFrom(event.target.value);
                                resetPage();
                            }}
                            className="h-10 rounded-md border border-input bg-background px-3 text-sm"
                        />
                        <input
                            type="date"
                            value={dateTo}
                            onChange={(event) => {
                                setDateTo(event.target.value);
                                resetPage();
                            }}
                            className="h-10 rounded-md border border-input bg-background px-3 text-sm"
                        />
                    </div>
                </div>
            </div>
            <div className="flex gap-6">
                <div className="flex-1 min-w-0">
                    <InventoryMovementTable
                        rows={rows}
                        loading={isLoading}
                        sortBy={sortBy}
                        sortDir={sortDir}
                        onSort={handleSort}
                        onPreview={setPreviewId}
                    />
                    {pagination && (
                        <div className="mt-4">
                            <Pagination
                                currentPage={pagination.currentPage}
                                lastPage={pagination.lastPage}
                                total={pagination.total}
                                onPageChange={(nextPage) => {
                                    setPage(nextPage);
                                    setPreviewId(null);
                                }}
                            />
                        </div>
                    )}
                </div>
                <div className="hidden lg:block shrink-0">
                    <InventoryMovementPreviewPanel
                        movementId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
        </div>
    );
}

function Metric({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | number;
}) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="flex items-center justify-between mb-3">
                <div className="p-2 rounded-lg bg-primary/10 text-primary">{icon}</div>
                <Badge variant="info" size="sm">
                    Manual
                </Badge>
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
