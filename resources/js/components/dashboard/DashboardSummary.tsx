import { Card, CardContent } from '@/components/ui/card';
import type { DashboardOverview } from '@/types';

export default function DashboardSummary({ dashboard }: { dashboard?: DashboardOverview }) {
    return (
        <Card className="bg-gradient-to-br from-primary/10 via-card to-card">
            <CardContent className="p-5">
                <p className="text-sm text-muted-foreground">Dashboard Ejecutivo</p>
                <h2 className="mt-1 text-2xl font-bold tracking-tight">
                    Centro de Analítica Empresarial
                </h2>
                <p className="mt-2 text-sm text-muted-foreground">
                    Última actualización:{' '}
                    {dashboard
                        ? new Date(dashboard.summary.generated_at).toLocaleString('es-ES')
                        : 'cargando...'}
                </p>
            </CardContent>
        </Card>
    );
}
