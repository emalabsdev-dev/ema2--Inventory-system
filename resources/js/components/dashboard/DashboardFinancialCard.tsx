import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { DashboardStats } from '@/types';

export default function DashboardFinancialCard({ stats }: { stats?: DashboardStats }) {
    const financial = stats?.financial;
    return (
        <Card>
            <CardHeader>
                <CardTitle>Finanzas</CardTitle>
            </CardHeader>
            <CardContent className="grid gap-3 sm:grid-cols-2">
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Cuentas por cobrar</p>
                    <p className="text-xl font-semibold">
                        ${(financial?.accounts_receivable ?? 0).toLocaleString('es-ES')}
                    </p>
                </div>
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Cuentas por pagar</p>
                    <p className="text-xl font-semibold">
                        ${(financial?.accounts_payable ?? 0).toLocaleString('es-ES')}
                    </p>
                </div>
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Vencidas</p>
                    <p className="text-xl font-semibold">
                        {(financial?.overdue_receivable ?? 0) + (financial?.overdue_payable ?? 0)}
                    </p>
                </div>
                <div className="rounded-lg bg-muted/30 p-3">
                    <p className="text-xs text-muted-foreground">Pendientes</p>
                    <p className="text-xl font-semibold">
                        {(financial?.pending_receivable ?? 0) + (financial?.pending_payable ?? 0)}
                    </p>
                </div>
            </CardContent>
        </Card>
    );
}
