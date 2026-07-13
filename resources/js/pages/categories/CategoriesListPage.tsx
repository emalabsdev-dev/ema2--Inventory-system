import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import EmptyState from '@/components/shared/EmptyState';
import { fetchCategories, deleteCategory } from '@/lib/api/categories';
import { useAuthStore } from '@/stores/authStore';
import { Plus, Pencil, Trash2, Loader2, Package } from 'lucide-react';

const statusConfig: Record<
    string,
    { variant: 'success' | 'warning' | 'destructive'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    low_stock: { variant: 'warning', label: 'Bajo Stock' },
    inactive: { variant: 'destructive', label: 'Inactivo' },
};

export default function CategoriesListPage() {
    useEffect(() => {
        document.title = 'Categorías - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [deleteId, setDeleteId] = useState<string | null>(null);

    const canCreate = user?.permissions?.includes('categories.create');
    const canEdit = user?.permissions?.includes('categories.edit');
    const canDelete = user?.permissions?.includes('categories.delete');

    const { data, isLoading } = useQuery({
        queryKey: ['categories', { page, search, status: statusFilter }],
        queryFn: () =>
            fetchCategories({
                page,
                per_page: 15,
                search,
                status: statusFilter,
                sort_by: 'name',
                sort_dir: 'asc',
            }),
        placeholderData: (prev) => prev,
    });

    const deleteMutation = useMutation({
        mutationFn: () => deleteCategory(deleteId!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            setDeleteId(null);
        },
    });

    const categories = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Categorías</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona las categorías de productos
                    </p>
                </div>
                {canCreate && (
                    <Button onClick={() => navigate('/categories/create')}>
                        <Plus className="h-4 w-4" />
                        Nueva Categoría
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
                        placeholder="Buscar categorías..."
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
                    <option value="low_stock">Bajo Stock</option>
                    <option value="inactive">Inactivo</option>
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
                                Responsable
                            </th>
                            <th className="text-left px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Estado
                            </th>
                            <th className="text-right px-4 py-3 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-border/50">
                        {isLoading && (
                            <tr>
                                <td colSpan={4} className="p-12 text-center">
                                    <Loader2 className="h-6 w-6 animate-spin mx-auto text-muted-foreground" />
                                </td>
                            </tr>
                        )}
                        {!isLoading && categories.length === 0 && (
                            <tr>
                                <td colSpan={4}>
                                    <EmptyState
                                        title="Sin categorías"
                                        description="No se encontraron categorías."
                                    />
                                </td>
                            </tr>
                        )}
                        {categories.map((cat) => {
                            const sc = statusConfig[cat.status] || {
                                variant: 'secondary' as const,
                                label: cat.status,
                            };
                            return (
                                <tr key={cat.id} className="hover:bg-muted/20 transition-colors">
                                    <td className="px-4 py-3">
                                        <div className="flex items-center gap-3">
                                            <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-primary/10 text-primary">
                                                <Package className="h-4 w-4" />
                                            </div>
                                            <div>
                                                <p className="font-medium text-sm">{cat.name}</p>
                                                {cat.description && (
                                                    <p className="text-xs text-muted-foreground">
                                                        {cat.description}
                                                    </p>
                                                )}
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-4 py-3 text-sm text-muted-foreground">
                                        {cat.responsible || '—'}
                                    </td>
                                    <td className="px-4 py-3">
                                        <Badge variant={sc.variant} size="sm" dot>
                                            {sc.label}
                                        </Badge>
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <div className="flex justify-end gap-1">
                                            {canEdit && (
                                                <Button
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    onClick={() =>
                                                        navigate(`/categories/${cat.id}/edit`)
                                                    }
                                                >
                                                    <Pencil className="h-3.5 w-3.5" />
                                                </Button>
                                            )}
                                            {canDelete && (
                                                <Button
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    onClick={() => setDeleteId(cat.id)}
                                                >
                                                    <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                                </Button>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            );
                        })}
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
                title="Eliminar Categoría"
                message="¿Estás seguro de eliminar esta categoría? Los productos asociados podrían verse afectados."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onConfirm={() => deleteMutation.mutate()}
                onCancel={() => setDeleteId(null)}
            />
        </div>
    );
}
