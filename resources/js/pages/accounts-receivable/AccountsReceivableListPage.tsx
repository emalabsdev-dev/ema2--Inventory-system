import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import FinanceStatusBadge from '@/components/finance/FinanceStatusBadge';
import PaymentDialog from '@/components/finance/PaymentDialog';
import {
    bulkDeleteAccountsReceivable,
    deleteAccountsReceivable,
    fetchAccountsReceivable,
    fetchAccountsReceivableStats,
    payAccountsReceivable,
} from '@/lib/api/accountsReceivable';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';
import type { AccountsReceivable } from '@/types';
import { CreditCard, DollarSign, Plus, Trash2 } from 'lucide-react';

const filters = [
    { label: 'Todas', value: '' },
    { label: 'Pendientes', value: 'pending' },
    { label: 'Parciales', value: 'partial' },
    { label: 'Pagadas', value: 'paid' },
    { label: 'Vencidas', value: 'overdue' },
    { label: 'Canceladas', value: 'cancelled' },
];

export default function AccountsReceivableListPage() {
    useEffect(() => {
        document.title = 'Cuentas por Cobrar - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [deleteId, setDeleteId] = useState<string | null>(null);
    const [payAccount, setPayAccount] = useState<AccountsReceivable | null>(null);
    const canCreate = user?.permissions?.includes('accounts-receivable.create');
    const canDelete = user?.permissions?.includes('accounts-receivable.delete');
    const canPay = user?.permissions?.includes('accounts-receivable.pay');
    const { data: stats } = useQuery({
        queryKey: ['accounts-receivable-stats'],
        queryFn: fetchAccountsReceivableStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['accounts-receivable', { page, search, status }],
        queryFn: () => fetchAccountsReceivable({ page, per_page: 15, search, status }),
        placeholderData: (prev) => prev,
    });
    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['accounts-receivable'] });
        queryClient.invalidateQueries({ queryKey: ['accounts-receivable-stats'] });
    };
    const deleteMutation = useMutation({
        mutationFn: () =>
            deleteId === '__bulk__'
                ? bulkDeleteAccountsReceivable(selectedIds)
                : deleteAccountsReceivable(deleteId!),
        onSuccess: () => {
            invalidate();
            setDeleteId(null);
            setSelectedIds([]);
            toast({ variant: 'success', title: 'Cuenta eliminada' });
        },
    });
    const payMutation = useMutation({
        mutationFn: (payload: Parameters<typeof payAccountsReceivable>[1]) =>
            payAccountsReceivable(payAccount!.id, payload),
        onSuccess: () => {
            invalidate();
            setPayAccount(null);
            toast({ variant: 'success', title: 'Pago registrado' });
        },
    });
    const rows = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const columns: Column<AccountsReceivable>[] = [
        {
            key: 'sale',
            header: 'Venta',
            render: (row) => (
                <span className="font-semibold text-primary">
                    {row.sale?.invoice_number ?? row.sale_id}
                </span>
            ),
        },
        {
            key: 'client',
            header: 'Cliente',
            render: (row) => row.client?.full_name || row.client?.name || 'Cliente general',
        },
        {
            key: 'due_at',
            header: 'Vence',
            hideOnMobile: true,
            render: (row) => (row.due_at ? date(row.due_at) : '—'),
        },
        {
            key: 'total_amount',
            header: 'Total',
            className: 'text-right',
            render: (row) => money(row.total_amount),
        },
        {
            key: 'pending_amount',
            header: 'Saldo',
            className: 'text-right font-bold',
            render: (row) => money(row.pending_amount),
        },
        {
            key: 'status',
            header: 'Estado',
            render: (row) => <FinanceStatusBadge status={row.status} />,
        },
    ];
    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Cuentas por Cobrar</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Saldos, vencimientos y pagos de clientes
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/accounts-receivable/create')}>
                        <Plus className="h-4 w-4" />
                        Nueva CxC
                    </Button>
                )}
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <Metric
                    label="Total por cobrar"
                    value={stats ? money(stats.total_receivable) : '-'}
                />
                <Metric
                    label="Cobrado este mes"
                    value={stats ? money(stats.collected_month) : '-'}
                />
                <Metric label="Facturas vencidas" value={stats?.overdue ?? '-'} />
            </div>
            <div className="flex flex-wrap gap-2">
                {filters.map((filter) => (
                    <button
                        key={filter.value}
                        onClick={() => {
                            setStatus(filter.value);
                            setPage(1);
                        }}
                        className={`px-3 py-1.5 rounded-full text-xs font-semibold ${status === filter.value ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-accent hover:text-foreground'}`}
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
                        placeholder="Buscar venta o cliente..."
                    />
                </div>
                {selectedIds.length > 0 && canDelete && (
                    <Button variant="outline" size="sm" onClick={() => setDeleteId('__bulk__')}>
                        <Trash2 className="h-4 w-4" />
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
                onRowClick={(row) => navigate(`/accounts-receivable/${row.id}`)}
                actions={(row) => (
                    <div className="flex justify-end gap-1">
                        {canPay && row.pending_amount > 0 && row.status !== 'cancelled' && (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                onClick={() => setPayAccount(row)}
                            >
                                <CreditCard className="h-4 w-4" />
                            </Button>
                        )}
                        {canDelete && (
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
            <PaymentDialog
                open={!!payAccount}
                pendingAmount={payAccount?.pending_amount ?? 0}
                loading={payMutation.isPending}
                onCancel={() => setPayAccount(null)}
                onConfirm={(payload) => payMutation.mutate(payload)}
            />
            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar cuenta"
                message="Solo se eliminarán cuentas sin pagos."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onCancel={() => setDeleteId(null)}
                onConfirm={() => deleteMutation.mutate()}
            />
        </div>
    );
}

function Metric({ label, value }: { label: string; value: string | number }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <DollarSign className="h-4 w-4" />
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
function money(value: number) {
    return (
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
    );
}
function date(value: string) {
    return new Date(value).toLocaleDateString('es-ES');
}
