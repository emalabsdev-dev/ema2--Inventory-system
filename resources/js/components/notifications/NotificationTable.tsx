import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import NotificationLevelBadge from '@/components/notifications/NotificationLevelBadge';
import type { AppNotification } from '@/types';
import { CheckCheck } from 'lucide-react';

interface NotificationTableProps {
    notifications: AppNotification[];
    loading: boolean;
    selectedIds: string[];
    sortBy: string;
    sortDir: 'asc' | 'desc';
    onSort: (key: string) => void;
    onPreview: (id: string) => void;
    onDetail: (id: string) => void;
    onMarkRead: (id: string) => void;
    onSelectionChange: (ids: string[]) => void;
}

export default function NotificationTable({
    notifications,
    loading,
    selectedIds,
    sortBy,
    sortDir,
    onSort,
    onPreview,
    onDetail,
    onMarkRead,
    onSelectionChange,
}: NotificationTableProps) {
    const columns: Column<AppNotification>[] = [
        {
            key: 'is_read',
            header: '',
            width: 40,
            render: (notification) =>
                !notification.is_read ? (
                    <span className="h-2 w-2 rounded-full bg-primary block" title="No leída" />
                ) : null,
        },
        {
            key: 'title',
            header: 'Título',
            sortable: true,
            render: (notification) => (
                <div>
                    <p className={`text-sm ${!notification.is_read ? 'font-semibold' : ''}`}>
                        {notification.title}
                    </p>
                    {notification.message && (
                        <p className="text-xs text-muted-foreground truncate max-w-[300px]">
                            {notification.message}
                        </p>
                    )}
                </div>
            ),
        },
        {
            key: 'category',
            header: 'Categoría',
            sortable: true,
            render: (notification) => (
                <span className="text-sm capitalize">
                    {notification.category.replaceAll('_', ' ')}
                </span>
            ),
        },
        {
            key: 'level',
            header: 'Nivel',
            sortable: true,
            render: (notification) => <NotificationLevelBadge level={notification.level} />,
        },
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            render: (notification) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(notification.created_at).toLocaleString('es-ES')}
                </span>
            ),
        },
    ];

    return (
        <DataTable
            columns={columns}
            data={notifications}
            loading={loading}
            emptyTitle="Sin notificaciones"
            emptyDescription="Las notificaciones aparecerán cuando ocurran eventos en el sistema."
            getRowId={(notification) => notification.id}
            sortBy={sortBy}
            sortDir={sortDir}
            onSort={onSort}
            onRowClick={(notification) => onPreview(notification.id)}
            rows={8}
            selectedIds={selectedIds}
            onSelectionChange={onSelectionChange}
            actions={(notification) => (
                <div className="flex items-center gap-1">
                    {!notification.is_read && (
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                onMarkRead(notification.id);
                            }}
                        >
                            <CheckCheck className="h-4 w-4" />
                        </Button>
                    )}
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={(event) => {
                            event.stopPropagation();
                            onDetail(notification.id);
                        }}
                    >
                        Detalle
                    </Button>
                </div>
            )}
        />
    );
}
