import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import {
    fetchNotification,
    markNotificationRead,
    deleteNotification,
} from '@/lib/api/notifications';
import { ArrowLeft, CheckCheck, Trash2, ExternalLink } from 'lucide-react';

export default function NotificationShowPage() {
    useEffect(() => {
        document.title = 'Detalle de Notificación - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const { id } = useParams();
    const queryClient = useQueryClient();

    const { data: notification, isLoading } = useQuery({
        queryKey: ['notification', id],
        queryFn: () => fetchNotification(id!),
        enabled: !!id,
    });

    const markReadMutation = useMutation({
        mutationFn: markNotificationRead,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-stats'] });
            queryClient.invalidateQueries({ queryKey: ['notification-unread-count'] });
        },
    });

    const deleteMutation = useMutation({
        mutationFn: deleteNotification,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['notifications'] });
            queryClient.invalidateQueries({ queryKey: ['notification-stats'] });
            navigate('/notifications');
        },
    });

    if (isLoading) {
        return (
            <div className="space-y-4">
                <Skeleton className="h-8 w-64" />
                <Skeleton className="h-48 rounded-xl" />
                <Skeleton className="h-72 rounded-xl" />
            </div>
        );
    }

    if (!notification) return null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between gap-4">
                <div>
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() => navigate('/notifications')}
                        className="mb-2"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Volver
                    </Button>
                    <h1 className="text-2xl font-bold tracking-tight">Detalle de notificación</h1>
                    <p className="text-muted-foreground text-sm mt-1">{notification.title}</p>
                </div>
                <div className="flex items-center gap-2">
                    {!notification.is_read && (
                        <Button
                            variant="outline"
                            size="sm"
                            onClick={() => markReadMutation.mutate(notification.id)}
                        >
                            <CheckCheck className="h-4 w-4" />
                            Marcar como leída
                        </Button>
                    )}
                    <Button
                        variant="destructive"
                        size="sm"
                        onClick={() => deleteMutation.mutate(notification.id)}
                    >
                        <Trash2 className="h-4 w-4" />
                        Eliminar
                    </Button>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <Info label="Estado" value={notification.is_read ? 'Leída' : 'No leída'} />
                <Info
                    label="Fecha"
                    value={new Date(notification.created_at).toLocaleString('es-ES')}
                />
                <Info label="Categoría" value={notification.category.replaceAll('_', ' ')} />
                <Info label="Nivel" value={notification.level} />
                <Info label="Tipo" value={notification.type} />
                <Info
                    label="Leída el"
                    value={
                        notification.read_at
                            ? new Date(notification.read_at).toLocaleString('es-ES')
                            : '-'
                    }
                />
            </div>

            <div className="rounded-xl border border-border/50 bg-card p-5">
                <h2 className="text-sm font-semibold mb-4">Mensaje</h2>
                <p className="text-sm">{notification.message ?? 'Sin mensaje adicional.'}</p>
            </div>

            {notification.data && (
                <div className="rounded-xl border border-border/50 bg-card p-5">
                    <h2 className="text-sm font-semibold mb-3">Datos adicionales</h2>
                    <pre className="min-h-[200px] max-h-[400px] overflow-auto rounded-lg bg-muted/40 border border-border/40 p-4 text-xs">
                        {JSON.stringify(notification.data, null, 2)}
                    </pre>
                </div>
            )}

            {notification.action_url && (
                <div className="flex justify-end">
                    <Button
                        variant="outline"
                        onClick={() => navigate(toInternalPath(notification.action_url!))}
                    >
                        <ExternalLink className="h-4 w-4" />
                        Ir al registro relacionado
                    </Button>
                </div>
            )}
        </div>
    );
}

function toInternalPath(path: string): string {
    return path.startsWith('/') && !path.startsWith('//') ? path : '/notifications';
}

function Info({ label, value }: { label: string; value: string }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <p className="text-xs text-muted-foreground mb-1 uppercase tracking-wider">{label}</p>
            <p className="text-sm font-semibold break-words">{value}</p>
        </div>
    );
}
