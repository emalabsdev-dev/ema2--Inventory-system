import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import AuditActionBadge from '@/components/audit-logs/AuditActionBadge';
import { fetchAuditLog } from '@/lib/api/auditLogs';
import { ArrowLeft } from 'lucide-react';

export default function AuditLogShowPage() {
    useEffect(() => {
        document.title = 'Detalle de Auditoría - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const { id } = useParams();
    const { data: log, isLoading } = useQuery({
        queryKey: ['audit-log', id],
        queryFn: () => fetchAuditLog(id!),
        enabled: !!id,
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

    if (!log) return null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between gap-4">
                <div>
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() => navigate('/audit-logs')}
                        className="mb-2"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Volver
                    </Button>
                    <h1 className="text-2xl font-bold tracking-tight">Detalle de auditoría</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        {log.description ?? log.event}
                    </p>
                </div>
                <AuditActionBadge action={log.action} />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <Info
                    label="Usuario"
                    value={log.user ? `${log.user.name} (${log.user.email})` : 'Sistema'}
                />
                <Info
                    label="Fecha y hora"
                    value={new Date(log.created_at).toLocaleString('es-ES')}
                />
                <Info label="Módulo" value={log.module.replaceAll('_', ' ')} />
                <Info label="Modelo" value={log.model_type ?? '-'} />
                <Info label="ID registro" value={log.model_id ?? '-'} />
                <Info label="IP" value={log.ip_address ?? '-'} />
                <Info label="Método" value={log.method ?? '-'} />
                <Info label="URL" value={log.url ?? '-'} />
                <Info label="Navegador" value={log.user_agent ?? '-'} />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <JsonViewer title="Valores anteriores" value={log.old_values} />
                <JsonViewer title="Valores nuevos" value={log.new_values} />
            </div>
        </div>
    );
}

function Info({ label, value }: { label: string; value: string }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <p className="text-xs text-muted-foreground mb-1 uppercase tracking-wider">{label}</p>
            <p className="text-sm font-semibold break-words">{value}</p>
        </div>
    );
}

function JsonViewer({ title, value }: { title: string; value: unknown }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <h2 className="text-sm font-semibold mb-3">{title}</h2>
            <pre className="min-h-[280px] max-h-[520px] overflow-auto rounded-lg bg-muted/40 border border-border/40 p-4 text-xs">
                {JSON.stringify(value ?? {}, null, 2)}
            </pre>
        </div>
    );
}
