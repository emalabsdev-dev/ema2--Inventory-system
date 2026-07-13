import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { fetchNotification } from '@/lib/api/notifications';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { Eye, Bell } from 'lucide-react';

export default function NotificationPreviewPanel({
    notificationId,
    onClose,
}: {
    notificationId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: notification, isLoading } = useQuery({
        queryKey: ['notification', notificationId],
        queryFn: () => fetchNotification(notificationId!),
        enabled: !!notificationId,
    });

    if (!notificationId) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <Bell className="h-8 w-8 text-muted-foreground/40 mx-auto mb-3" />
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona una notificación
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en un registro para ver el detalle
                    </p>
                </div>
            </div>
        );
    }

    if (isLoading) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-4">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-4 w-56" />
                <Skeleton className="h-24 rounded-lg" />
                <Skeleton className="h-10 w-full rounded-lg" />
            </div>
        );
    }

    if (!notification) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{notification.title}</h3>
                        <p className="text-sm text-muted-foreground">
                            {notification.category} · {notification.level}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>

                <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-muted">
                    {notification.is_read ? 'Leída' : 'No leída'}
                    {notification.is_read && notification.read_at && (
                        <span className="text-muted-foreground">
                            · {new Date(notification.read_at).toLocaleString('es-ES')}
                        </span>
                    )}
                </div>

                {notification.message && (
                    <div>
                        <h4 className="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-2">
                            Mensaje
                        </h4>
                        <p className="text-sm">{notification.message}</p>
                    </div>
                )}

                <div className="grid grid-cols-2 gap-3">
                    <Info label="Categoría" value={notification.category} />
                    <Info label="Nivel" value={notification.level} />
                    <Info label="Tipo" value={notification.type} />
                    <Info
                        label="Creada"
                        value={new Date(notification.created_at).toLocaleString('es-ES')}
                    />
                </div>

                {notification.data && (
                    <div>
                        <h4 className="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-2">
                            Datos
                        </h4>
                        <pre className="max-h-52 overflow-auto rounded-lg bg-muted/40 border border-border/40 p-3 text-xs">
                            {JSON.stringify(notification.data, null, 2)}
                        </pre>
                    </div>
                )}
            </div>

            <div className="p-4 border-t border-border/50 space-y-2">
                {notification.action_url && (
                    <Button
                        className="w-full"
                        variant="outline"
                        onClick={() => {
                            onClose();
                            navigate(toInternalPath(notification.action_url!));
                        }}
                    >
                        <Eye className="h-4 w-4" />
                        Ir al registro
                    </Button>
                )}
                <Button
                    className="w-full"
                    variant="ghost"
                    onClick={() => {
                        onClose();
                        navigate(`/notifications/${notification.id}`);
                    }}
                >
                    Ver detalle completo
                </Button>
            </div>
        </div>
    );
}

function toInternalPath(path: string): string {
    return path.startsWith('/') && !path.startsWith('//') ? path : '/notifications';
}

function Info({ label, value }: { label: string; value: string }) {
    return (
        <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
            <p className="text-xs text-muted-foreground mb-1">{label}</p>
            <p className="text-sm font-semibold truncate">{value}</p>
        </div>
    );
}
