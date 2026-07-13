import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { fetchAuditLog } from '@/lib/api/auditLogs';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import AuditActionBadge from './AuditActionBadge';
import { Eye } from 'lucide-react';

export default function AuditLogPreviewPanel({
    auditLogId,
    onClose,
}: {
    auditLogId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: log, isLoading } = useQuery({
        queryKey: ['audit-log', auditLogId],
        queryFn: () => fetchAuditLog(auditLogId!),
        enabled: !!auditLogId,
    });

    if (!auditLogId) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un evento
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en un registro para ver la trazabilidad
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

    if (!log) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{log.module}</h3>
                        <p className="text-sm text-muted-foreground">
                            {log.user?.email ?? 'Sistema'}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <AuditActionBadge action={log.action} />
                <div className="grid grid-cols-2 gap-3">
                    <Info label="Fecha" value={new Date(log.created_at).toLocaleString('es-ES')} />
                    <Info label="IP" value={log.ip_address ?? '-'} />
                    <Info label="Método" value={log.method ?? '-'} />
                    <Info label="Modelo" value={log.model_type?.split('\\').pop() ?? '-'} />
                </div>
                <div>
                    <h4 className="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-2">
                        Descripción
                    </h4>
                    <p className="text-sm">{log.description ?? log.event}</p>
                </div>
                <JsonBlock
                    title="Cambios"
                    value={{ old_values: log.old_values, new_values: log.new_values }}
                />
            </div>
            <div className="p-4 border-t border-border/50">
                <Button
                    className="w-full"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/audit-logs/${log.id}`);
                    }}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
            </div>
        </div>
    );
}

function Info({ label, value }: { label: string; value: string }) {
    return (
        <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
            <p className="text-xs text-muted-foreground mb-1">{label}</p>
            <p className="text-sm font-semibold truncate">{value}</p>
        </div>
    );
}

function JsonBlock({ title, value }: { title: string; value: unknown }) {
    return (
        <div>
            <h4 className="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-2">
                {title}
            </h4>
            <pre className="max-h-52 overflow-auto rounded-lg bg-muted/40 border border-border/40 p-3 text-xs">
                {JSON.stringify(value, null, 2)}
            </pre>
        </div>
    );
}
