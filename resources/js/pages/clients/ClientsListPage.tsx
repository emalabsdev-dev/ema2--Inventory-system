import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import ClientDrawer from '@/components/clients/ClientDrawer';
import {
    fetchClients,
    deleteClient,
    bulkDeleteClients,
    fetchClientStats,
    exportClientsCsv,
} from '@/lib/api/clients';
import { useAuthStore } from '@/stores/authStore';
import type { Client } from '@/types';
import { Plus, Pencil, Trash2, Eye, Download, Users, Bolt, UserPlus } from 'lucide-react';
import { toast } from '@/components/ui/toast';

const statusConfig: Record<
    string,
    { variant: 'success' | 'secondary' | 'warning' | 'default'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    vip: { variant: 'secondary', label: 'VIP' },
    pending: { variant: 'default', label: 'Pendiente' },
};

const quickFilters = [
    { label: 'Todos', value: '' },
    { label: 'Activos', value: 'active' },
    { label: 'VIP', value: 'vip' },
    { label: 'Inactivos', value: 'inactive' },
    { label: 'Pendientes', value: 'pending' },
];

export default function ClientsListPage() {
    useEffect(() => {
        document.title = 'Clientes - InventoryPro';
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
    const [bulkDeleteOpen, setBulkDeleteOpen] = useState(false);
    const [drawerId, setDrawerId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('clients.create');
    const canEdit = user?.permissions?.includes('clients.edit');
    const canDelete = user?.permissions?.includes('clients.delete');

    const { data: stats } = useQuery({
        queryKey: ['client-stats'],
        queryFn: fetchClientStats,
    });

    const { data, isLoading } = useQuery({
        queryKey: [
            'clients',
            { page, search, status: statusFilter, sort_by: sortBy, sort_dir: sortDir },
        ],
        queryFn: () =>
            fetchClients({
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
        mutationFn: () => deleteClient(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['clients'] });
            queryClient.invalidateQueries({ queryKey: ['client-stats'] });
            setDeleteId(null);
        },
    });

    const bulkDeleteMutation = useMutation({
        mutationFn: () => bulkDeleteClients(selectedIds),
        onSuccess: (count) => {
            toast({ variant: 'success', title: `${count} cliente(s) eliminado(s)` });
            queryClient.invalidateQueries({ queryKey: ['clients'] });
            queryClient.invalidateQueries({ queryKey: ['client-stats'] });
            setSelectedIds([]);
            setBulkDeleteOpen(false);
        },
        onError: () => {
            toast({ variant: 'error', title: 'Error al eliminar clientes' });
            setBulkDeleteOpen(false);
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

    const handleExport = useCallback(async () => {
        try {
            const csv = await exportClientsCsv(statusFilter || undefined);
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `clientes_${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
            URL.revokeObjectURL(url);
        } catch {
            toast({ variant: 'error', title: 'Error al exportar' });
        }
    }, [statusFilter]);

    const clients = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    const columns: Column<Client>[] = [
        {
            key: 'full_name',
            header: 'Nombre',
            sortable: true,
            render: (client) => (
                <div className="flex items-center gap-3">
                    <div className="flex items-center justify-center w-8 h-8 rounded-full bg-primary/10 text-primary text-xs font-semibold shrink-0">
                        {client.full_name.charAt(0).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <p className="font-medium text-sm truncate">{client.full_name}</p>
                        <p className="text-xs text-muted-foreground truncate">
                            {client.company || client.email}
                        </p>
                    </div>
                </div>
            ),
        },
        {
            key: 'email',
            header: 'Email',
            sortable: true,
            hideOnMobile: true,
            render: (client) => (
                <span className="text-sm text-muted-foreground">{client.email}</span>
            ),
        },
        {
            key: 'document_number',
            header: 'Documento',
            hideOnMobile: true,
            render: (client) => (
                <span className="text-sm text-muted-foreground">
                    {client.document_number
                        ? `${client.document_type || ''} ${client.document_number}`
                        : '—'}
                </span>
            ),
        },
        {
            key: 'total_spent',
            header: 'Gastado',
            sortable: true,
            hideOnMobile: true,
            className: 'text-right',
            render: (client) => (
                <span className="text-sm font-medium">
                    $
                    {client.total_spent.toLocaleString('es-ES', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    })}
                </span>
            ),
        },
        {
            key: 'status',
            header: 'Estado',
            sortable: true,
            className: 'text-center',
            render: (client) => {
                const sc = statusConfig[client.status] || {
                    variant: 'default' as const,
                    label: client.status,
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
                    <h1 className="text-2xl font-bold tracking-tight">Clientes</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona tus clientes y sus actividades
                    </p>
                </div>
                <div className="flex items-center gap-2">
                    <Button variant="outline" onClick={handleExport}>
                        <Download className="h-4 w-4" />
                        Exportar
                    </Button>
                    {canCreate && (
                        <Button onClick={() => navigate('/customers/create')}>
                            <Plus className="h-4 w-4" />
                            Nuevo Cliente
                        </Button>
                    )}
                </div>
            </div>

            {/* KPI Cards */}
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-primary/10 text-primary">
                            <Users className="h-4 w-4" />
                        </div>
                        {stats && (
                            <Badge variant="success" size="sm">
                                +{stats.active} activos
                            </Badge>
                        )}
                    </div>
                    <p className="text-sm text-muted-foreground">Total Clientes</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.total ?? '-'}</p>
                </div>
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <div className="flex items-center justify-between mb-3">
                        <div className="p-2 rounded-lg bg-secondary/10 text-secondary">
                            <Bolt className="h-4 w-4" />
                        </div>
                        {stats && (
                            <Badge variant="secondary" size="sm">
                                Activos
                            </Badge>
                        )}
                    </div>
                    <p className="text-sm text-muted-foreground">Clientes Activos</p>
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
                    <p className="text-sm text-muted-foreground">Nuevos (Esta Semana)</p>
                    <p className="text-2xl font-bold mt-0.5">{stats?.new_this_week ?? '-'}</p>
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
                        placeholder="Buscar clientes..."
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
                                onClick={() => setBulkDeleteOpen(true)}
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
                data={clients}
                loading={isLoading}
                emptyTitle="Sin clientes"
                emptyDescription="No se encontraron clientes. Crea uno nuevo para empezar."
                selectedIds={selectedIds}
                onSelectionChange={setSelectedIds}
                getRowId={(c) => c.id}
                sortBy={sortBy}
                sortDir={sortDir}
                onSort={handleSort}
                onRowClick={(c) => setDrawerId(c.id)}
                actions={(client) => (
                    <div className="flex justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            onClick={(e) => {
                                e.stopPropagation();
                                setDrawerId(client.id);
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
                                    navigate(`/customers/${client.id}/edit`);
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
                                    setDeleteId(client.id);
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
                open={deleteId !== null}
                title="Eliminar Cliente"
                message="¿Estás seguro de eliminar este cliente? Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />

            {/* Bulk Delete Confirm */}
            <ConfirmDialog
                open={bulkDeleteOpen}
                title="Eliminar Varios Clientes"
                message={`¿Estás seguro de eliminar ${selectedIds.length} cliente(s)? Esta acción no se puede deshacer.`}
                confirmLabel="Eliminar todo"
                loading={bulkDeleteMutation.isPending}
                variant="destructive"
                onConfirm={() => bulkDeleteMutation.mutate()}
                onCancel={() => setBulkDeleteOpen(false)}
            />

            {/* Quick View Drawer */}
            <ClientDrawer
                clientId={drawerId}
                onClose={() => setDrawerId(null)}
                onEdit={(id) => navigate(`/customers/${id}/edit`)}
            />
        </div>
    );
}
