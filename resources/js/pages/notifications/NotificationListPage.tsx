import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import NotificationFilters from '@/components/notifications/NotificationFilters';
import NotificationStatsCards from '@/components/notifications/NotificationStatsCards';
import NotificationPreviewPanel from '@/components/notifications/NotificationPreviewPanel';
import NotificationTable from '@/components/notifications/NotificationTable';
import {
    fetchNotifications,
    fetchNotificationStats,
    markNotificationRead,
    bulkDeleteNotifications,
    deleteAllReadNotifications,
    notificationExportUrl,
} from '@/lib/api/notifications';
import { Download, Trash2, MailOpen } from 'lucide-react';

export default function NotificationListPage() {
    useEffect(() => {
        document.title = 'Notificaciones - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();

    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [categoryFilter, setCategoryFilter] = useState('');
    const [levelFilter, setLevelFilter] = useState('');
    const [isReadFilter, setIsReadFilter] = useState('');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [previewId, setPreviewId] = useState<string | null>(null);
    const [selectedIds, setSelectedIds] = useState<string[]>([]);
    const [confirmAction, setConfirmAction] = useState<'delete-read' | 'bulk-delete' | null>(null);

    const filters = {
        page,
        per_page: 15,
        search,
        category: categoryFilter,
        level: levelFilter,
        is_read: isReadFilter,
        date_from: dateFrom,
        date_to: dateTo,
        sort_by: sortBy,
        sort_dir: sortDir,
    };

    const { data: stats } = useQuery({
        queryKey: ['notification-stats'],
        queryFn: fetchNotificationStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['notifications', filters],
        queryFn: () => fetchNotifications(filters),
        placeholderData: (prev) => prev,
    });

    const markReadMutation = useMutation({
        mutationFn: markNotificationRead,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-stats'] });
            queryClient.invalidateQueries({ queryKey: ['notification-unread-count'] });
        },
    });

    const bulkDeleteMutation = useMutation({
        mutationFn: bulkDeleteNotifications,
        onSuccess: () => {
            setSelectedIds([]);
            setConfirmAction(null);
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-stats'] });
            queryClient.invalidateQueries({ queryKey: ['notification-unread-count'] });
        },
    });

    const deleteAllReadMutation = useMutation({
        mutationFn: deleteAllReadNotifications,
        onSuccess: () => {
            setConfirmAction(null);
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-stats'] });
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

    const resetPage = (callback: () => void) => {
        callback();
        setPage(1);
    };

    const notifications = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const deleting = deleteAllReadMutation.isPending || bulkDeleteMutation.isPending;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Notificaciones</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Gestiona las notificaciones del sistema
                    </p>
                </div>
                <div className="flex items-center gap-2">
                    <a href={notificationExportUrl('csv', filters)}>
                        <Button variant="outline" size="sm">
                            <Download className="h-4 w-4" />
                            CSV
                        </Button>
                    </a>
                    <a href={notificationExportUrl('excel', filters)}>
                        <Button variant="outline" size="sm">
                            <Download className="h-4 w-4" />
                            Excel
                        </Button>
                    </a>
                    <Button
                        variant="outline"
                        size="sm"
                        onClick={() => setConfirmAction('delete-read')}
                        disabled={deleteAllReadMutation.isPending}
                    >
                        <MailOpen className="h-4 w-4" />
                        Eliminar leídas
                    </Button>
                    {selectedIds.length > 0 && (
                        <Button
                            variant="destructive"
                            size="sm"
                            onClick={() => setConfirmAction('bulk-delete')}
                            disabled={bulkDeleteMutation.isPending}
                        >
                            <Trash2 className="h-4 w-4" />
                            Eliminar ({selectedIds.length})
                        </Button>
                    )}
                </div>
            </div>

            <NotificationStatsCards stats={stats} />

            <div className="grid grid-cols-1 xl:grid-cols-[1fr_400px] gap-6">
                <div className="space-y-6 min-w-0">
                    <NotificationFilters
                        category={categoryFilter}
                        level={levelFilter}
                        isRead={isReadFilter}
                        dateFrom={dateFrom}
                        dateTo={dateTo}
                        onCategoryChange={(value) => resetPage(() => setCategoryFilter(value))}
                        onLevelChange={(value) => resetPage(() => setLevelFilter(value))}
                        onIsReadChange={(value) => resetPage(() => setIsReadFilter(value))}
                        onDateFromChange={(value) => resetPage(() => setDateFrom(value))}
                        onDateToChange={(value) => resetPage(() => setDateTo(value))}
                    />

                    <div className="flex items-center gap-3">
                        <div className="flex-1 max-w-sm">
                            <SearchInput
                                value={search}
                                onChange={(value) => resetPage(() => setSearch(value))}
                                placeholder="Buscar notificaciones..."
                            />
                        </div>
                    </div>

                    <div className="flex-1 min-w-0">
                        <NotificationTable
                            notifications={notifications}
                            loading={isLoading}
                            selectedIds={selectedIds}
                            sortBy={sortBy}
                            sortDir={sortDir}
                            onSort={handleSort}
                            onPreview={setPreviewId}
                            onDetail={(id) => navigate(`/notifications/${id}`)}
                            onMarkRead={(id) => markReadMutation.mutate(id)}
                            onSelectionChange={setSelectedIds}
                        />
                        {pagination && (
                            <Pagination
                                currentPage={pagination.currentPage}
                                lastPage={pagination.lastPage}
                                total={pagination.total}
                                onPageChange={setPage}
                            />
                        )}
                    </div>
                </div>
                <div className="hidden xl:block shrink-0">
                    <NotificationPreviewPanel
                        notificationId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
            <ConfirmDialog
                open={confirmAction !== null}
                title={
                    confirmAction === 'delete-read'
                        ? 'Eliminar notificaciones leídas'
                        : 'Eliminar notificaciones seleccionadas'
                }
                message={
                    confirmAction === 'delete-read'
                        ? 'Esta acción eliminará todas las notificaciones leídas y no se puede deshacer.'
                        : `Esta acción eliminará ${selectedIds.length} notificaciones seleccionadas y no se puede deshacer.`
                }
                confirmLabel="Eliminar"
                loading={deleting}
                onCancel={() => setConfirmAction(null)}
                onConfirm={() => {
                    if (confirmAction === 'delete-read') deleteAllReadMutation.mutate();
                    if (confirmAction === 'bulk-delete') bulkDeleteMutation.mutate(selectedIds);
                }}
            />
        </div>
    );
}
