import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import SupplierDrawer from '@/components/suppliers/SupplierDrawer';
import { fetchSuppliers, deleteSupplier, fetchSupplierStats } from '@/lib/api/suppliers';
import { useAuthStore } from '@/stores/authStore';
import type { Supplier } from '@/types';
import { Plus, Pencil, Trash2, Eye, Building2, Truck, UserPlus } from 'lucide-react';

const statusConfig: Record<
    string,
    { variant: 'success' | 'warning' | 'destructive'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    blocked: { variant: 'destructive', label: 'Bloqueado' },
};

const quickFilters = [
    { label: 'Todos', value: '' },
    { label: 'Activos', value: 'active' },
    { label: 'Inactivos', value: 'inactive' },
    { label: 'Bloqueados', value: 'blocked' },
];

export default function SuppliersListPage() {
    useEffect(() => {
        document.title = 'Proveedores - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [drawerId, setDrawerId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('suppliers.create');
    const canEdit = user?.permissions?.includes('suppliers.edit');
    const canDelete = user?.permissions?.includes('suppliers.delete');

    const { data: stats } = useQuery({
        queryKey: ['supplier-stats'],
        queryFn: fetchSupplierStats,
    });

    const { data, isLoading } = useQuery({
        queryKey: [
            'suppliers',
            { page, search, status: statusFilter, sort_by: sortBy, sort_dir: sortDir },
        ],
        queryFn: () =>
            fetchSuppliers({
                page,
                per_page: 15,
                search,
                status: statusFilter,
                sort_by: sortBy,
                sort_dir: sortDir,
            }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () => deleteSupplier(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            queryClient.invalidateQueries({ queryKey: ['supplier-stats'] });
            setDeleteId(null);
        },
    });

    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) {
                setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
            } else {
                setSortBy(key);
                setSortDir('asc');
            }
            setPage(1);
        },
        [sortBy],
    );

    const suppliers = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    const columns: Column<Supplier>[] = [
        {
            key: 'company_name',
            header: 'Empresa',
            sortable: true,
            render: (supplier) => (
                <div className="flex items-center gap-3">
                    <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-primary/10 text-primary text-xs font-semibold shrink-0">
                        {supplier.company_name.charAt(0).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <p className="font-medium text-sm truncate">{supplier.company_name}</p>
                        <p className="text-xs text-muted-foreground truncate">
                            ID: {supplier.id.slice(0, 8)}
                        </p>
                    </div>
                </div>
            ),
        },
        {
            key: 'contact_name',
            header: 'Contacto',
            sortable: true,
            render: (supplier) => (
                <div className="flex items-center gap-2">
                    <div className="flex items-center justify-center w-7 h-7 rounded-full bg-muted text-muted-foreground text-xs font-medium shrink-0">
                        {supplier.contact_name.charAt(0).toUpperCase()}
                    </div>
                    <span className="text-sm">{supplier.contact_name}</span>
                </div>
            ),
        },
        {
            key: 'email',
            header: 'Email y Teléfono',
            hideOnMobile: true,
            render: (supplier) => (
                <div className="min-w-0">
                    <p className="text-sm">{supplier.email}</p>
                    <p className="text-xs text-muted-foreground">{supplier.phone || '—'}</p>
                </div>
            ),
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            className: 'text-center',
            render: (supplier) => {
                const sc = statusConfig[supplier.status] || {
                    variant: 'success' as const,
                    label: supplier.status,
                };
                return (
                    <Badge variant={sc.variant} size="sm" dot>
                        {sc.label}
                    </Badge>
                );
            },
        },
    ];

    return (
        <div className="space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Proveedores</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona tus proveedores y sus pedidos
                    </p>
                </div>
                <div className="flex items-center gap-2">
                    {canCreate && (
                        <Button onClick={() => navigate('/suppliers/create')}>
                            <Plus className="h-4 w-4" />
                            Añadir Proveedor
                        </Button>
                    )}
                </div>
            </div>

            {/* KPI Cards */}
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-primary/10 text-primary">
                            <Truck className="h-4 w-4" />
                        </div>
                        {stats && (
                            <Badge variant="success" size="sm">
                                +{stats.active} activos
                            </Badge>
                        )}
                    </div>
                    <p className="text-sm text-muted-foreground">Total Proveedores</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.total ?? '-'}</p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                            <Building2 className="h-4 w-4" />
                        </div>
                        {stats && (
                            <Badge variant="success" size="sm">
                                Activos
                            </Badge>
                        )}
                    </div>
                    <p className="text-sm text-muted-foreground">Proveedores Activos</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.active ?? '-'}</p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400">
                            <UserPlus className="h-4 w-4" />
                        </div>
                        {stats && (
                            <Badge variant="info" size="sm">
                                Nuevos
                            </Badge>
                        )}
                    </div>
                    <p className="text-sm text-muted-foreground">Nuevos (Este Mes)</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.new_this_month ?? '-'}</p>
                </div>
            </div>

            {/* Quick Filters */}
            <div className="flex items-center gap-2">
                {quickFilters.map((f) => (
                    <button
                        key={f.value}
                        onClick={() => {
                            setStatusFilter(f.value);
                            setPage(1);
                            setSelectedIds([]);
                        }}
                        className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                            statusFilter === f.value
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'
                        }`}
                    >
                        {f.label}
                    </button>
                ))}
            </div>

            {/* Search + Bulk Actions */}
            <div className="flex items-center gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(v) => {
                            setSearch(v);
                            setPage(1);
                            setSelectedIds([]);
                        }}
                        placeholder="Buscar proveedores..."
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

            {/* Table */}
            <DataTable
                columns={columns}
                data={suppliers}
                loading={isLoading}
                emptyTitle="Sin proveedores"
                emptyDescription="No se encontraron proveedores. Crea uno nuevo para empezar."
                selectedIds={selectedIds}
                onSelectionChange={setSelectedIds}
                getRowId={(s) => s.id}
                sortBy={sortBy}
                sortDir={sortDir}
                onSort={handleSort}
                onRowClick={(s) => setDrawerId(s.id)}
                actions={(supplier) => (
                    <div className="flex justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            onClick={(e) => {
                                e.stopPropagation();
                                setDrawerId(supplier.id);
                            }}
                        >
                            <Eye className="h-3.5 w-3.5" />
                        </Button>
                        {canEdit && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    navigate(`/suppliers/${supplier.id}/edit`);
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
                                    setDeleteId(supplier.id);
                                }}
                            >
                                <Trash2 className="h-3.5 w-3.5 text-destructive" />
                            </Button>
                        )}
                    </div>
                )}
            />

            {/* Pagination */}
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

            {/* Delete Confirm */}
            <ConfirmDialog
                open={deleteId !== null && deleteId !== '__bulk__'}
                title="Eliminar Proveedor"
                message="¿Estás seguro de eliminar este proveedor? Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />

            {/* Quick View Drawer */}
            <SupplierDrawer
                supplierId={drawerId}
                onClose={() => setDrawerId(null)}
                onEdit={(id) => navigate(`/suppliers/${id}/edit`)}
            />
        </div>
    );
}
