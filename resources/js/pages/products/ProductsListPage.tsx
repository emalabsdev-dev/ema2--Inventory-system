import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import ProductDrawer from '@/components/products/ProductDrawer';
import ProductStatusBadge from '@/components/products/ProductStatusBadge';
import {
    bulkDeleteProducts,
    deleteProduct,
    exportProducts,
    fetchProducts,
    fetchProductStats,
} from '@/lib/api/products';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';
import type { Product } from '@/types';
import {
    AlertTriangle,
    Download,
    Package,
    Plus,
    Trash2,
    Pencil,
    Upload,
    DollarSign,
} from 'lucide-react';

const filters = [
    { label: 'Todos', value: '' },
    { label: 'Activos', value: 'active' },
    { label: 'Stock Bajo', value: 'low_stock' },
    { label: 'Sin Stock', value: 'out_of_stock' },
    { label: 'Inactivos', value: 'inactive' },
];

export default function ProductsListPage() {
    useEffect(() => {
        document.title = 'Productos - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [drawerId, setDrawerId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('products.create');
    const canEdit = user?.permissions?.includes('products.edit');
    const canDelete = user?.permissions?.includes('products.delete');

    const { data: stats } = useQuery({ queryKey: ['product-stats'], queryFn: fetchProductStats });
    const { data, isLoading } = useQuery({
        queryKey: ['products', { page, search, status, sortBy, sortDir }],
        queryFn: () =>
            fetchProducts({
                page,
                per_page: 15,
                search,
                status,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__' ? bulkDeleteProducts(selectedIds) : deleteProduct(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['products'] });
            queryClient.invalidateQueries({ queryKey: ['product-stats'] });
            setSelectedIds([]);
            setDeleteId(null);
            setDrawerId(null);
            toast({ variant: 'success', title: 'Producto eliminado' });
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

    const products = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const columns: Column<Product>[] = [
        {
            key: 'name',
            header: 'Producto',
            sortable: true,
            render: (p) => (
                <div className="flex items-center gap-3">
                    <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                        <Package className="h-4 w-4" />
                    </div>
                    <div>
                        <p className="font-semibold">{p.name}</p>
                        <p className="text-xs text-muted-foreground">SKU: {p.sku}</p>
                    </div>
                </div>
            ),
        },
        {
            key: 'brand',
            header: 'Marca',
            sortable: true,
            hideOnMobile: true,
            render: (p) => <span className="text-sm">{p.brand || '—'}</span>,
        },
        {
            key: 'category',
            header: 'Categoría',
            hideOnMobile: true,
            render: (p) => (
                <span className="text-sm text-muted-foreground">{p.category?.name || '—'}</span>
            ),
        },
        {
            key: 'current_stock',
            header: 'Stock',
            sortable: true,
            render: (p) => (
                <span
                    className={
                        p.current_stock <= p.stock_min
                            ? 'font-semibold text-destructive'
                            : 'font-semibold'
                    }
                >
                    {p.current_stock} {p.unit}
                </span>
            ),
        },
        {
            key: 'price',
            header: 'Precio',
            sortable: true,
            hideOnMobile: true,
            render: (p) => <span className="font-semibold">{money(p.price)}</span>,
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            render: (p) => <ProductStatusBadge status={p.status} />,
        },
    ];

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Productos</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona catálogo, precios, stock y variantes
                    </p>
                </div>
                <div className="flex gap-2">
                    <Button
                        variant="outline"
                        onClick={() =>
                            exportProducts('xlsx').then(() =>
                                toast({ variant: 'success', title: 'Exportación preparada' }),
                            )
                        }
                    >
                        <Download className="h-4 w-4" />
                        Excel
                    </Button>
                    <Button
                        variant="outline"
                        onClick={() =>
                            toast({ variant: 'info', title: 'Importación disponible vía API' })
                        }
                    >
                        <Upload className="h-4 w-4" />
                        Importar
                    </Button>
                    {canCreate && (
                        <Button onClick={() => navigate('/products/create')}>
                            <Plus className="h-4 w-4" />
                            Nuevo Producto
                        </Button>
                    )}
                </div>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <Metric
                    icon={<Package className="h-4 w-4" />}
                    label="Total Productos"
                    value={stats?.total ?? '-'}
                />
                <Metric
                    icon={<DollarSign className="h-4 w-4" />}
                    label="Valor Inventario"
                    value={stats ? money(stats.inventory_value) : '-'}
                />
                <Metric
                    icon={<AlertTriangle className="h-4 w-4" />}
                    label="Stock Bajo"
                    value={stats?.low_stock ?? '-'}
                />
                <Metric
                    icon={<Trash2 className="h-4 w-4" />}
                    label="Sin Stock"
                    value={stats?.out_of_stock ?? '-'}
                />
            </div>
            <div className="flex flex-wrap gap-2">
                {filters.map((f) => (
                    <button
                        key={f.value}
                        onClick={() => {
                            setStatus(f.value);
                            setPage(1);
                        }}
                        className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${status === f.value ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'}`}
                    >
                        {f.label}
                    </button>
                ))}
            </div>
            <div className="flex items-center gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(v) => {
                            setSearch(v);
                            setPage(1);
                        }}
                        placeholder="Buscar productos, SKU, marca..."
                    />
                </div>
                {selectedIds.length > 0 && (
                    <div className="flex items-center gap-2 text-sm">
                        <span className="font-semibold">{selectedIds.length}</span> seleccionados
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
                    </div>
                )}
            </div>
            <DataTable
                columns={columns}
                data={products}
                loading={isLoading}
                selectedIds={selectedIds}
                onSelectionChange={setSelectedIds}
                getRowId={(p) => p.id}
                sortBy={sortBy}
                sortDir={sortDir}
                onSort={handleSort}
                onRowClick={(p) => setDrawerId(p.id)}
                emptyTitle="Sin productos"
                emptyDescription="Crea tu primer producto para iniciar el catálogo."
                actions={(p) => (
                    <div className="flex justify-end gap-1">
                        {canEdit && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    navigate(`/products/${p.id}/edit`);
                                }}
                            >
                                <Pencil className="h-3.5 w-3.5" />
                            </Button>
                        )}
                        {canDelete && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    setDeleteId(p.id);
                                }}
                            >
                                <Trash2 className="h-3.5 w-3.5 text-destructive" />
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
                    onPageChange={(p) => {
                        setPage(p);
                        setSelectedIds([]);
                    }}
                />
            )}
            <ProductDrawer
                productId={drawerId}
                onClose={() => setDrawerId(null)}
                canEdit={canEdit}
            />
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar Producto"
                message="¿Estás seguro de eliminar este producto?"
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
}: {
    icon: React.ReactNode;
    label: string;
    value: string | number;
}) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                {icon}
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
