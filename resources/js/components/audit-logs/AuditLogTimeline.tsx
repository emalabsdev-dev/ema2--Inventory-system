import type { AuditLog } from '@/types';
import AuditActionBadge from './AuditActionBadge';

export default function AuditLogTimeline({ logs }: { logs: AuditLog[] }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <h3 className="text-sm font-semibold mb-4">Timeline reciente</h3>
            <div className="space-y-4">
                {logs.slice(0, 5).map((log) => (
                    <div key={log.id} className="flex gap-3">
                        <div className="mt-1 h-2 w-2 rounded-full bg-primary shrink-0" />
                        <div className="min-w-0 flex-1">
                            <div className="flex items-center gap-2">
                                <AuditActionBadge action={log.action} />
                                <span className="text-xs text-muted-foreground">{log.module}</span>
                            </div>
                            <p className="text-sm mt-1 truncate">{log.description ?? log.event}</p>
                            <p className="text-xs text-muted-foreground mt-0.5">
                                {new Date(log.created_at).toLocaleString('es-ES')}
                            </p>
                        </div>
                    </div>
                ))}
                {logs.length === 0 && (
                    <p className="text-sm text-muted-foreground">Sin eventos recientes.</p>
                )}
            </div>
        </div>
    );
}
