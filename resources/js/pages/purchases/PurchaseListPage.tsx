import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import PurchasePreviewPanel from '@/components/purchases/PurchasePreviewPanel';
import PurchaseFilters from '@/components/purchases/PurchaseFilters';
import {
    PaymentStatusBadge,
    PurchaseStatusBadge,
} from '@/components/purchases/PurchaseStatusBadge';
import {
    fetchPurchases,
    deletePurchase,
    fetchPurchaseStats,
    bulkDeletePurchases,
} from '@/lib/api/purchases';
import { useAuthStore } from '@/stores/authStore';
import type { PurchaseOrder } from '@/types';
import { Plus, Pencil, Trash2, ShoppingCart, Send, Clock, AlertTriangle } from 'lucide-react';

export default function PurchaseListPage() {
    useEffect(() => {
        document.title = 'Compras - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [sortBy, setSortBy] = useState('order_date');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [previewId, setPreviewId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('purchases.create');
    const canEdit = user?.permissions?.includes('purchases.edit');
    const canDelete = user?.permissions?.includes('purchases.delete');

    const { data: stats } = useQuery({
        queryKey: ['purchase-stats'],
        queryFn: fetchPurchaseStats,
    });

    const { data, isLoading } = useQuery({
        queryKey: [
            'purchases',
            { page, search, status: statusFilter, sort_by: sortBy, sort_dir: sortDir },
        ],
        queryFn: () =>
            fetchPurchases({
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
        mutationFn: () =>
            deleteId === '__bulk__' ? bulkDeletePurchases(selectedIds) : deletePurchase(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchases'] });
            queryClient.invalidateQueries({ queryKey: ['purchase-stats'] });
            setDeleteId(null);
            setSelectedIds([]);
            setPreviewId(null);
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

    const orders = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    const formatCurrency = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const columns: Column<PurchaseOrder>[] = [
        {
            key: 'order_number',
            header: 'Orden',
            sortable: true,
            render: (order) => (
                <span className="font-medium text-primary text-sm">{order.order_number}</span>
            ),
        },
        {
            key: 'supplier',
            header: 'Proveedor',
            sortable: true,
            render: (order) => (
                <div>
                    <p className="text-sm">{order.supplier?.company_name ?? '—'}</p>
                    <p className="text-xs text-muted-foreground">
                        {order.warehouse?.name ?? 'Sin almacén'}
                    </p>
                </div>
            ),
        },
        {
            key: 'order_date',
            header: 'Fecha',
            sortable: true,
            hideOnMobile: true,
            render: (order) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(order.order_date).toLocaleDateString('es-ES', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                    })}
                </span>
            ),
        },
        {
            key: 'total_amount',
            header: 'Total',
            sortable: true,
            hideOnMobile: true,
            className: 'text-right',
            render: (order) => (
                <span className="text-sm font-semibold">{formatCurrency(order.total_amount)}</span>
            ),
        },
        {
            key: 'received_quantity',
            header: 'Recibido',
            hideOnMobile: true,
            className: 'text-right',
            render: (order) => (
                <span className="text-sm font-semibold text-success">
                    {order.total_received_quantity}
                </span>
            ),
        },
        {
            key: 'pending_quantity',
            header: 'Pendiente',
            hideOnMobile: true,
            className: 'text-right',
            render: (order) => (
                <span
                    className={
                        order.total_pending_quantity > 0
                            ? 'text-sm font-semibold text-warning'
                            : 'text-sm font-semibold text-success'
                    }
                >
                    {order.total_pending_quantity}
                </span>
            ),
        },
        {
            key: 'received_percentage',
            header: 'Progreso',
            hideOnMobile: true,
            render: (order) => <Progress value={order.received_percentage} />,
        },
        {
            key: 'payment_status',
            header: 'Pago',
            sortable: true,
            render: (order) => <PaymentStatusBadge status={order.payment_status} />,
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            className: 'text-right',
            render: (order) => <PurchaseStatusBadge status={order.status} />,
        },
    ];

    return (
        <div className="space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Compras</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona órdenes de compra y recepciones de stock
                    </p>
                </div>
                <div className="flex items-center gap-2">
                    {canCreate && (
                        <Button onClick={() => navigate('/purchases/create')}>
                            <Plus className="h-4 w-4" />
                            Nueva Orden
                        </Button>
                    )}
                </div>
            </div>

            {/* KPI Cards */}
            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400">
                            <Send className="h-4 w-4" />
                        </div>
                    </div>
                    <p className="text-sm text-muted-foreground">Total Pendiente</p>
                    <p className="text-2xl font-bold mt-0.5">
                        {stats ? formatCurrency(stats.total_pending_amount) : '-'}
                    </p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-primary/10 text-primary">
                            <ShoppingCart className="h-4 w-4" />
                        </div>
                    </div>
                    <p className="text-sm text-muted-foreground">Órdenes Enviadas</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.orders_sent ?? '-'}</p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                            <Clock className="h-4 w-4" />
                        </div>
                    </div>
                    <p className="text-sm text-muted-foreground">Pend. Recibir</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.pending_received ?? '-'}</p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400">
                            <AlertTriangle className="h-4 w-4" />
                        </div>
                    </div>
                    <p className="text-sm text-muted-foreground">Pagos Vencidos</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.overdue_payments ?? '-'}</p>
                </div>
            </div>

            {/* Quick Filters */}
            <PurchaseFilters
                value={statusFilter}
                onChange={(value) => {
                    setStatusFilter(value);
                    setPage(1);
                    setSelectedIds([]);
                }}
            />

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
                        placeholder="Buscar órdenes o proveedores..."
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

            {/* Split Layout: Table + Preview Panel */}
            <div className="flex gap-6">
                {/* Table */}
                <div className="flex-1 min-w-0">
                    <DataTable
                        columns={columns}
                        data={orders}
                        loading={isLoading}
                        emptyTitle="Sin órdenes de compra"
                        emptyDescription="Crea una nueva orden para empezar."
                        selectedIds={selectedIds}
                        onSelectionChange={setSelectedIds}
                        getRowId={(o) => o.id}
                        sortBy={sortBy}
                        sortDir={sortDir}
                        onSort={handleSort}
                        onRowClick={(o) => setPreviewId(o.id)}
                        rows={5}
                        actions={(order) => (
                            <div className="flex justify-end gap-1">
                                {canEdit && (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={(e) => {
                                            e.stopPropagation();
                                            navigate(`/purchases/${order.id}/edit`);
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
                                            setDeleteId(order.id);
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
                        <div className="mt-4">
                            <Pagination
                                currentPage={pagination.currentPage}
                                lastPage={pagination.lastPage}
                                total={pagination.total}
                                onPageChange={(p) => {
                                    setPage(p);
                                    setSelectedIds([]);
                                    setPreviewId(null);
                                }}
                            />
                        </div>
                    )}
                </div>

                {/* Preview Panel */}
                <div className="hidden lg:block shrink-0">
                    <PurchasePreviewPanel
                        purchaseId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>

            {/* Delete Confirm */}
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar Orden de Compra"
                message="¿Estás seguro de eliminar esta orden de compra? Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
        </div>
    );
}

function Progress({ value }: { value: number }) {
    return (
        <div className="min-w-[90px]">
            <div className="h-2 rounded-full bg-muted overflow-hidden">
                <div
                    className="h-full rounded-full bg-primary"
                    style={{ width: `${Math.min(100, value)}%` }}
                />
            </div>
            <p className="mt-1 text-right text-xs text-muted-foreground">{value}%</p>
        </div>
    );
}
