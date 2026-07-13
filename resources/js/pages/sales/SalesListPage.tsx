import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import SaleDrawer from '@/components/sales/SaleDrawer';
import { SalePaymentBadge, SaleStatusBadge } from '@/components/sales/SaleStatusBadge';
import { bulkDeleteSales, deleteSale, fetchSales, fetchSaleStats } from '@/lib/api/sales';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';
import type { Sale, SaleReservationStatus } from '@/types';
import { DollarSign, Pencil, Plus, Receipt, RefreshCcw, ShoppingCart, Trash2 } from 'lucide-react';

const filters = [
    { label: 'Todas', value: '' },
    { label: 'Borradores', value: 'draft' },
    { label: 'Cotizaciones', value: 'quote' },
    { label: 'Pendientes', value: 'pending' },
    { label: 'Aprobadas', value: 'approved' },
    { label: 'Completadas', value: 'completed' },
    { label: 'Facturadas', value: 'invoiced' },
    { label: 'Pagadas', value: 'paid' },
    { label: 'Canceladas', value: 'cancelled' },
];

export default function SalesListPage() {
    useEffect(() => {
        document.title = 'Ventas - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');
    const [sortBy, setSortBy] = useState('sale_date');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [drawerId, setDrawerId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('sales.create');
    const canEdit = user?.permissions?.includes('sales.edit');
    const canDelete = user?.permissions?.includes('sales.delete');
    const { data: stats } = useQuery({ queryKey: ['sale-stats'], queryFn: fetchSaleStats });
    const { data, isLoading } = useQuery({
        queryKey: ['sales', { page, search, status, sortBy, sortDir }],
        queryFn: () =>
            fetchSales({ page, per_page: 15, search, status, sort_by: sortBy, sort_dir: sortDir }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__' ? bulkDeleteSales(selectedIds) : deleteSale(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['sales'] });
            queryClient.invalidateQueries({ queryKey: ['sale-stats'] });
            setDeleteId(null);
            setSelectedIds([]);
            setDrawerId(null);
            toast({ variant: 'success', title: 'Venta eliminada' });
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

    const sales = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const columns: Column<Sale>[] = [
        {
            key: 'invoice_number',
            header: 'Factura #',
            sortable: true,
            render: (sale) => (
                <span className="font-semibold text-primary">{sale.invoice_number}</span>
            ),
        },
        {
            key: 'client',
            header: 'Cliente',
            render: (sale) => (
                <div>
                    <p className="font-medium">
                        {sale.client?.full_name || sale.client?.name || 'Cliente general'}
                    </p>
                    <p className="text-xs text-muted-foreground">{sale.client?.email || '—'}</p>
                </div>
            ),
        },
        {
            key: 'warehouse',
            header: 'Almacén',
            hideOnMobile: true,
            render: (sale) => (
                <span className="text-muted-foreground">{sale.warehouse?.name ?? '—'}</span>
            ),
        },
        {
            key: 'sale_date',
            header: 'Fecha',
            sortable: true,
            hideOnMobile: true,
            render: (sale) => (
                <span className="text-muted-foreground">
                    {new Date(sale.sale_date).toLocaleDateString('es-ES')}
                </span>
            ),
        },
        {
            key: 'total_amount',
            header: 'Total',
            sortable: true,
            className: 'text-right',
            render: (sale) => <span className="font-bold">{money(sale.total_amount)}</span>,
        },
        {
            key: 'payment_status',
            header: 'Pago',
            render: (sale) => <SalePaymentBadge status={sale.payment_status} />,
        },
        {
            key: 'inventory_summary',
            header: 'Stock',
            hideOnMobile: true,
            render: (sale) => <InventorySummary sale={sale} />,
        },
        {
            key: 'reservation_status',
            header: 'Reserva',
            render: (sale) => <ReservationBadge status={sale.reservation_status} />,
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            render: (sale) => (
                <div className="flex flex-col gap-1">
                    <SaleStatusBadge status={sale.status} />
                    {sale.inventory_processed_at && (
                        <span className="text-[10px] font-medium text-success">
                            Inventario actualizado
                        </span>
                    )}
                </div>
            ),
        },
    ];

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Ventas</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Cotizaciones, facturas, pagos e inventario
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/sales/create')}>
                        <Plus className="h-4 w-4" />
                        Nueva Venta
                    </Button>
                )}
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-5 gap-4">
                <Metric
                    icon={<DollarSign className="h-4 w-4" />}
                    label="Ventas del Mes"
                    value={stats ? money(stats.monthly_total) : '-'}
                />
                <Metric
                    icon={<ShoppingCart className="h-4 w-4" />}
                    label="Transacciones"
                    value={stats?.transactions ?? '-'}
                />
                <Metric
                    icon={<RefreshCcw className="h-4 w-4" />}
                    label="Devoluciones"
                    value={stats?.refunded ?? '-'}
                />
                <Metric
                    icon={<Receipt className="h-4 w-4" />}
                    label="Ticket Promedio"
                    value={stats ? money(stats.average_ticket) : '-'}
                />
                <Metric
                    icon={<DollarSign className="h-4 w-4" />}
                    label="Pagos Pendientes"
                    value={stats?.pending_payments ?? '-'}
                />
            </div>
            <div className="flex flex-wrap gap-2">
                {filters.map((filter) => (
                    <button
                        key={filter.value}
                        onClick={() => {
                            setStatus(filter.value);
                            setPage(1);
                        }}
                        className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${status === filter.value ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'}`}
                    >
                        {filter.label}
                    </button>
                ))}
            </div>
            <div className="flex items-center gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(value) => {
                            setSearch(value);
                            setPage(1);
                        }}
                        placeholder="Buscar factura o cliente..."
                    />
                </div>
                {selectedIds.length > 0 && (
                    <div className="flex items-center gap-2 text-sm">
                        <span className="font-semibold">{selectedIds.length}</span> seleccionadas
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
                data={sales}
                loading={isLoading}
                selectedIds={selectedIds}
                onSelectionChange={setSelectedIds}
                getRowId={(sale) => sale.id}
                sortBy={sortBy}
                sortDir={sortDir}
                onSort={handleSort}
                onRowClick={(sale) => setDrawerId(sale.id)}
                actions={(sale) => (
                    <div className="flex justify-end gap-1">
                        {canEdit && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => navigate(`/sales/${sale.id}/edit`)}
                            >
                                <Pencil className="h-4 w-4" />
                            </Button>
                        )}
                        {canDelete && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => setDeleteId(sale.id)}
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
            <SaleDrawer saleId={drawerId} onClose={() => setDrawerId(null)} canEdit={canEdit} />
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar venta"
                message="Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onCancel={() => setDeleteId(null)}
                onConfirm={() => deleteMutation.mutate()}
            />
        </div>
    );
}

function ReservationBadge({ status }: { status: SaleReservationStatus }) {
    const map: Record<
        SaleReservationStatus,
        { label: string; variant: 'default' | 'warning' | 'success' | 'destructive' }
    > = {
        unreserved: { label: 'Sin reservar', variant: 'default' },
        reserved: { label: 'Reservado', variant: 'warning' },
        processed: { label: 'Procesado', variant: 'success' },
        cancelled: { label: 'Cancelado', variant: 'destructive' },
    };
    const cfg = map[status];
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}

function InventorySummary({ sale }: { sale: Sale }) {
    const summary = sale.inventory_summary;
    return (
        <div className="text-xs leading-5 text-right">
            <p className="font-semibold">Físico {summary.physical_stock}</p>
            <p
                className={
                    summary.reserved_stock > 0
                        ? 'font-semibold text-warning'
                        : 'text-muted-foreground'
                }
            >
                Reservado {summary.reserved_stock}
            </p>
            <p className="text-success">Disponible {summary.available_stock}</p>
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
