import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import EmptyState from '@/components/shared/EmptyState';
import { fetchRoles, deleteRole } from '@/lib/api/roles';
import { useAuthStore } from '@/stores/authStore';
import { Plus, Pencil, Trash2, Loader2 } from 'lucide-react';

export default function RolesListPage() {
    useEffect(() => {
        document.title = 'Roles - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [deleteId, setDeleteId] = useState<number | null>(null);

    const canCreate = user?.permissions?.includes('roles.create');
    const canEdit = user?.permissions?.includes('roles.edit');
    const canDelete = user?.permissions?.includes('roles.delete');

    const { data, isLoading } = useQuery({
        queryKey: ['roles', { page, search }],
        queryFn: () => fetchRoles({ page, per_page: 15, search, sort_by: 'name', sort_dir: 'asc' }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () => deleteRole(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['roles'] });
            setDeleteId(null);
        },
    });

    const roles = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Roles</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona los roles y sus permisos
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/roles/create')}>
                        <Plus className="h-4 w-4" />
                        Nuevo Rol
                    </Button>
                )}
            </div>

            <div className="max-w-sm">
                <SearchInput
                    value={search}
                    onChange={(v) => {
                        setSearch(v);
                        setPage(1);
                    }}
                    placeholder="Buscar por nombre..."
                />
            </div>

            <div className="rounded-xl border border-border/50 bg-card overflow-hidden">
                <table className="w-full">
                    <thead>
                        <tr className="border-b border-border/50 bg-muted/30">
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Nombre
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Descripción
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Permisos
                            </th>
                            <th className="text-center px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Sistema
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
                        {!isLoading && roles.length === 0 && (
                            <tr>
                                <td colSpan={5}>
                                    <EmptyState
                                        title="Sin roles"
                                        description="No se encontraron roles."
                                    />
                                </td>
                            </tr>
                        )}
                        {roles.map((role) => (
                            <tr key={role.id} className="hover:bg-muted/20 transition-colors">
                                <td className="px-4 py-3 font-medium text-sm">{role.name}</td>
                                <td className="px-4 py-3 text-sm text-muted-foreground">
                                    {role.description || '—'}
                                </td>
                                <td className="px-4 py-3">
                                    <Badge variant="secondary" size="sm">
                                        {role.permissions?.length ?? 0} permisos
                                    </Badge>
                                </td>
                                <td className="px-4 py-3 text-center">
                                    {role.is_system ? (
                                        <Badge variant="info" size="sm" dot>
                                            Sistema
                                        </Badge>
                                    ) : (
                                        <span className="text-sm text-muted-foreground">—</span>
                                    )}
                                </td>
                                <td className="px-4 py-3 text-right">
                                    <div className="flex justify-end gap-1">
                                        {canEdit && (
                                            <Button
                                                variant="ghost"
                                                size="icon-sm"
                                                onClick={() => navigate(`/roles/${role.id}/edit`)}
                                            >
                                                <Pencil className="h-3.5 w-3.5" />
                                            </Button>
                                        )}
                                        {canDelete && !role.is_system && (
                                            <Button
                                                variant="ghost"
                                                size="icon-sm"
                                                onClick={() => setDeleteId(role.id)}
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
                title="Eliminar Rol"
                message="¿Estás seguro de eliminar este rol? Los usuarios con este rol perderán sus permisos asociados."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
        </div>
    );
}
