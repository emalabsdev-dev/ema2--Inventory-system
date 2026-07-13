import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { DashboardStats } from '@/types';

export default function DashboardAuditCard({ stats }: { stats?: DashboardStats }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Auditoría</CardTitle>
            </CardHeader>
            <CardContent className="grid grid-cols-2 gap-3">
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Eventos críticos</p>
                    <p className="text-2xl font-semibold text-destructive">
                        {stats?.audit.critical_events ?? 0}
                    </p>
                </div>
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Actividad hoy</p>
                    <p className="text-2xl font-semibold">{stats?.audit.recent_activity ?? 0}</p>
                </div>
            </CardContent>
        </Card>
    );
}
