import { useEffect, useRef } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import {
    fetchNotifications,
    markNotificationRead,
    markAllNotificationsRead,
} from '@/lib/api/notifications';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';
import { Bell, CheckCheck, ExternalLink } from 'lucide-react';
import type { AppNotification } from '@/types';

function NotificationItem({
    notification,
    onRead,
}: {
    notification: AppNotification;
    onRead: (id: string) => void;
}) {
    const navigate = useNavigate();
    const variant =
        notification.level === 'danger'
            ? ('destructive' as const)
            : notification.level === 'warning'
              ? ('warning' as const)
              : notification.level === 'success'
                ? ('success' as const)
                : ('secondary' as const);

    return (
        <div
            className={`flex gap-3 p-3 rounded-lg transition-colors cursor-pointer hover:bg-accent/50 ${!notification.is_read ? 'bg-accent/20 border-l-2 border-primary' : ''}`}
            onClick={() => {
                if (!notification.is_read) {
                    onRead(notification.id);
                }
                if (notification.action_url) {
                    navigate(toInternalPath(notification.action_url));
                }
            }}
        >
            <div className="mt-0.5 shrink-0">
                {notification.icon === 'alert-triangle' ? (
                    <span className="text-amber-500 text-lg">⚠</span>
                ) : notification.icon === 'shopping-cart' ? (
                    <span className="text-blue-500 text-lg">🛒</span>
                ) : notification.icon === 'check-circle' ? (
                    <span className="text-green-500 text-lg">✓</span>
                ) : notification.icon === 'shield' ? (
                    <span className="text-purple-500 text-lg">🛡</span>
                ) : (
                    <Bell className="h-5 w-5 text-muted-foreground" />
                )}
            </div>
            <div className="flex-1 min-w-0">
                <div className="flex items-center gap-2">
                    <p
                        className={`text-sm truncate ${!notification.is_read ? 'font-semibold' : ''}`}
                    >
                        {notification.title}
                    </p>
                    {!notification.is_read && (
                        <span className="h-2 w-2 rounded-full bg-primary shrink-0" />
                    )}
                </div>
                {notification.message && (
                    <p className="text-xs text-muted-foreground mt-0.5 line-clamp-2">
                        {notification.message}
                    </p>
                )}
                <div className="flex items-center gap-2 mt-1">
                    <Badge variant={variant} className="text-[10px] px-1.5 py-0">
                        {notification.category}
                    </Badge>
                    <span className="text-[10px] text-muted-foreground">
                        {new Date(notification.created_at).toLocaleString('es-ES')}
                    </span>
                </div>
            </div>
        </div>
    );
}

function toInternalPath(path: string): string {
    return path.startsWith('/') && !path.startsWith('//') ? path : '/notifications';
}

export default function NotificationDropdown({ onClose }: { onClose: () => void }) {
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const ref = useRef<HTMLDivElement>(null);

    const { data, isLoading } = useQuery({
        queryKey: ['notifications', 'dropdown'],
        queryFn: () =>
            fetchNotifications({ per_page: 10, sort_by: 'created_at', sort_dir: 'desc' }),
        staleTime: 15_000,
    });

    const markReadMutation = useMutation({
        mutationFn: markNotificationRead,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-unread-count'] });
        },
    });

    const markAllReadMutation = useMutation({
        mutationFn: markAllNotificationsRead,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-unread-count'] });
        },
    });

    useEffect(() => {
        const handler = (e: MouseEvent) => {
            if (ref.current && !ref.current.contains(e.target as Node)) {
                onClose();
            }
        };
        document.addEventListener('mousedown', handler);
        return () => document.removeEventListener('mousedown', handler);
    }, [onClose]);

    const notifications = data?.data ?? [];

    return (
        <div
            ref={ref}
            className="absolute right-0 top-full mt-2 w-[400px] bg-card border border-border/50 rounded-xl shadow-xl z-50 overflow-hidden"
        >
            <div className="flex items-center justify-between p-4 border-b border-border/50">
                <h3 className="font-semibold text-sm">Notificaciones</h3>
                <div className="flex items-center gap-1">
                    {notifications.some((n) => !n.is_read) && (
                        <button
                            onClick={() => markAllReadMutation.mutate()}
                            className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground hover:text-foreground transition-colors"
                            title="Marcar todas como leídas"
                        >
                            <CheckCheck className="h-4 w-4" />
                        </button>
                    )}
                    <button
                        onClick={() => {
                            onClose();
                            navigate('/notifications');
                        }}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground hover:text-foreground transition-colors"
                        title="Ver todas"
                    >
                        <ExternalLink className="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div className="max-h-[480px] overflow-y-auto p-2 space-y-1">
                {isLoading ? (
                    Array.from({ length: 5 }).map((_, i) => (
                        <div key={i} className="p-3 space-y-2">
                            <Skeleton className="h-4 w-3/4" />
                            <Skeleton className="h-3 w-full" />
                            <Skeleton className="h-3 w-1/4" />
                        </div>
                    ))
                ) : notifications.length === 0 ? (
                    <div className="flex flex-col items-center justify-center py-12 text-center">
                        <Bell className="h-10 w-10 text-muted-foreground/40 mb-3" />
                        <p className="text-sm font-medium text-muted-foreground">
                            Sin notificaciones
                        </p>
                        <p className="text-xs text-muted-foreground/60 mt-1">
                            No tienes notificaciones pendientes.
                        </p>
                    </div>
                ) : (
                    notifications.map((notification) => (
                        <NotificationItem
                            key={notification.id}
                            notification={notification}
                            onRead={(id) => markReadMutation.mutate(id)}
                        />
                    ))
                )}
            </div>

            <div className="p-3 border-t border-border/50">
                <button
                    onClick={() => {
                        onClose();
                        navigate('/notifications');
                    }}
                    className="w-full text-sm text-center text-muted-foreground hover:text-foreground transition-colors py-1.5 rounded-lg hover:bg-accent"
                >
                    Ver todas las notificaciones
                </button>
            </div>
        </div>
    );
}
