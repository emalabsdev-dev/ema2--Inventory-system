import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { DashboardStats } from '@/types';

export default function DashboardNotificationsCard({ stats }: { stats?: DashboardStats }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Notificaciones</CardTitle>
            </CardHeader>
            <CardContent className="grid grid-cols-2 gap-3">
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Total</p>
                    <p className="text-2xl font-semibold">{stats?.notifications.total ?? 0}</p>
                </div>
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">No leídas</p>
                    <p className="text-2xl font-semibold text-destructive">
                        {stats?.notifications.unread ?? 0}
                    </p>
                </div>
            </CardContent>
        </Card>
    );
}
