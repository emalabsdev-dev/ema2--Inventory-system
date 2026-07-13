import { Card, CardContent } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import type { DashboardStats } from '@/types';
import {
    AlertTriangle,
    Bell,
    Boxes,
    ClipboardCheck,
    CreditCard,
    DollarSign,
    Package,
    ShoppingCart,
    Truck,
    Users,
} from 'lucide-react';

const formatCurrency = (value: number) =>
    '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

function StatCard({
    label,
    value,
    icon: Icon,
    tone = 'primary',
}: {
    label: string;
    value: string | number;
    icon: typeof Package;
    tone?: string;
}) {
    return (
        <Card className="overflow-hidden">
            <CardContent className="p-4">
                <div className="flex items-center justify-between gap-3">
                    <div>
                        <p className="text-xs font-medium uppercase tracking-wide text-muted-foreground">
                            {label}
                        </p>
                        <p className="mt-1 text-2xl font-semibold tracking-tight">{value}</p>
                    </div>
                    <div
                        className={`flex h-10 w-10 items-center justify-center rounded-xl bg-${tone}/10 text-${tone}`}
                    >
                        <Icon className="h-5 w-5" />
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}

export default function DashboardStatsCards({
    stats,
    loading,
}: {
    stats?: DashboardStats;
    loading: boolean;
}) {
    if (loading || !stats) {
        return (
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                {Array.from({ length: 10 }).map((_, index) => (
                    <Skeleton key={index} className="h-28" />
                ))}
            </div>
        );
    }

    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <StatCard
                label="Valor inventario"
                value={formatCurrency(stats.inventory.total_value ?? 0)}
                icon={Boxes}
            />
            <StatCard label="Productos" value={stats.inventory.products ?? 0} icon={Package} />
            <StatCard
                label="Ventas mes"
                value={formatCurrency(stats.sales.month ?? 0)}
                icon={DollarSign}
            />
            <StatCard
                label="Compras mes"
                value={formatCurrency(stats.purchases.month ?? 0)}
                icon={ShoppingCart}
            />
            <StatCard
                label="Stock bajo"
                value={stats.inventory.low_stock ?? 0}
                icon={AlertTriangle}
            />
            <StatCard
                label="Agotados"
                value={stats.inventory.out_of_stock ?? 0}
                icon={AlertTriangle}
            />
            <StatCard label="Transferencias" value={stats.transfers.in_transit ?? 0} icon={Truck} />
            <StatCard
                label="Conteos abiertos"
                value={stats.stock_counts.open ?? 0}
                icon={ClipboardCheck}
            />
            <StatCard
                label="CxC / CxP"
                value={`${stats.financial.pending_receivable ?? 0}/${stats.financial.pending_payable ?? 0}`}
                icon={CreditCard}
            />
            <StatCard label="Usuarios activos" value={stats.users.active ?? 0} icon={Users} />
            <StatCard label="No leídas" value={stats.notifications.unread ?? 0} icon={Bell} />
            <StatCard
                label="Auditoría crítica"
                value={stats.audit.critical_events ?? 0}
                icon={AlertTriangle}
            />
        </div>
    );
}
