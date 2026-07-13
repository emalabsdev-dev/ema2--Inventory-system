import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import StatusBadge from '@/components/shared/StatusBadge';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import EmptyState from '@/components/shared/EmptyState';
import { fetchUsers, deleteUser } from '@/lib/api/users';
import { useAuthStore } from '@/stores/authStore';
import { Plus, Pencil, Trash2, Eye, Loader2 } from 'lucide-react';

export default function UsersListPage() {
    useEffect(() => {
        document.title = 'Usuarios - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [deleteId, setDeleteId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('users.create');
    const canEdit = user?.permissions?.includes('users.edit');
    const canDelete = user?.permissions?.includes('users.delete');

    const { data, isLoading } = useQuery({
        queryKey: ['users', { page, search, status: statusFilter }],
        queryFn: () =>
            fetchUsers({
                page,
                per_page: 15,
                search,
                status: statusFilter,
                sort_by: 'created_at',
                sort_dir: 'desc',
            }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () => deleteUser(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['users'] });
            setDeleteId(null);
        },
    });

    const users = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Usuarios</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona los usuarios del sistema
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/users/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Usuario
                    </Button>
                )}
            </div>

            <div className="flex gap-3">
                <div className="flex-1 max-w-sm">
                    <SearchInput
                        value={search}
                        onChange={(v) => {
                            setSearch(v);
                            setPage(1);
                        }}
                        placeholder="Buscar por nombre o email..."
                    />
                </div>
                <select
                    className="flex h-9 rounded-lg border border-input bg-background px-3 py-2 text-sm transition-all hover:border-foreground/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    value={statusFilter}
                    onChange={(e) => {
                        setStatusFilter(e.target.value);
                        setPage(1);
                    }}
                >
                    <option value="">Todos los estados</option>
                    <option value="active">Activo</option>
                    <option value="inactive">Inactivo</option>
                    <option value="suspended">Suspendido</option>
                </select>
            </div>

            <div className="rounded-xl border border-border/50 bg-card overflow-hidden">
                <table className="w-full">
                    <thead>
                        <tr className="border-b border-border/50 bg-muted/30">
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Nombre
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Email
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Estado
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Roles
                            </th>
                            <th className="text-right px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-border/50">
                        {isLoading && (
                            <tr>
                                <td colSpan={5} className="p-12 text-center">
                                    <Loader2 className="h-6 w-6 animate-spin mx-auto text-muted-foreground" />
                                </td>
                            </tr>
                        )}
                        {!isLoading && users.length === 0 && (
                            <tr>
                                <td colSpan={5}>
                                    <EmptyState
                                        title="Sin usuarios"
                                        description="No se encontraron usuarios con los filtros actuales."
                                    />
                                </td>
                            </tr>
                        )}
                        {users.map((u) => (
                            <tr key={u.id} className="hover:bg-muted/20 transition-colors">
                                <td className="px-4 py-3">
                                    <button
                                        onClick={() => navigate(`/users/${u.id}`)}
                                        className="flex items-center gap-3"
                                    >
                                        <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-primary/10 text-primary text-xs font-semibold">
                                            {u.name.charAt(0).toUpperCase()}
                                        </div>
                                        <span className="font-medium text-sm hover:underline">
                                            {u.name}
                                        </span>
                                    </button>
                                </td>
                                <td className="px-4 py-3 text-sm text-muted-foreground">
                                    {u.email}
                                </td>
                                <td className="px-4 py-3">
                                    <StatusBadge status={u.status} />
                                </td>
                                <td className="px-4 py-3">
                                    <div className="flex flex-wrap gap-1">
                                        {u.roles.map((r) => (
                                            <Badge key={r.id} variant="secondary" size="sm">
                                                {r.name}
                                            </Badge>
                                        ))}
                                    </div>
                                </td>
                                <td className="px-4 py-3 text-right">
                                    <div className="flex justify-end gap-1">
                                        <Button
                                            variant="ghost"
                                            size="icon-sm"
                                            onClick={() => navigate(`/users/${u.id}`)}
                                        >
                                            <Eye className="h-3.5 w-3.5" />
                                        </Button>
                                        {canEdit && (
                                            <Button
                                                variant="ghost"
                                                size="icon-sm"
                                                onClick={() => navigate(`/users/${u.id}/edit`)}
                                            >
                                                <Pencil className="h-3.5 w-3.5" />
                                            </Button>
                                        )}
                                        {canDelete && (
                                            <Button
                                                variant="ghost"
                                                size="icon-sm"
                                                onClick={() => setDeleteId(u.id)}
                                            >
                                                <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                            </Button>
                                        )}
                                    </div>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {pagination && (
                <Pagination
                    currentPage={pagination.currentPage}
                    lastPage={pagination.lastPage}
                    total={pagination.total}
                    onPageChange={setPage}
                />
            )}

            <ConfirmDialog
                open={deleteId !== null}
                title="Eliminar Usuario"
                message="¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
        </div>
    );
}
