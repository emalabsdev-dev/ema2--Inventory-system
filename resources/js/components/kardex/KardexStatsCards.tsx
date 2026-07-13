import { Activity, ArrowDown, ArrowUp, Boxes, Clock, Warehouse } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import type { KardexStats } from '@/lib/api/kardex';

export default function KardexStatsCards({ stats }: { stats?: KardexStats }) {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-6 gap-4">
            <Metric
                icon={<Activity className="h-4 w-4" />}
                label="Movimientos"
                value={stats?.total_movements ?? '-'}
            />
            <Metric
                icon={<ArrowUp className="h-4 w-4" />}
                label="Entradas"
                value={stats?.entries ?? '-'}
            />
            <Metric
                icon={<ArrowDown className="h-4 w-4" />}
                label="Salidas"
                value={stats?.exits ?? '-'}
            />
            <Metric
                icon={<Boxes className="h-4 w-4" />}
                label="Productos"
                value={stats?.affected_products ?? '-'}
            />
            <Metric
                icon={<Warehouse className="h-4 w-4" />}
                label="Almacenes"
                value={stats?.used_warehouses ?? '-'}
            />
            <Metric
                icon={<Clock className="h-4 w-4" />}
                label="Último"
                value={
                    stats?.last_movement
                        ? new Date(stats.last_movement.created_at).toLocaleDateString('es-ES')
                        : '-'
                }
            />
        </div>
    );
}

function Metric({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | number;
}) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="flex items-center justify-between mb-3">
                <div className="p-2 rounded-lg bg-primary/10 text-primary">{icon}</div>
                <Badge variant="info" size="sm">
                    Kardex
                </Badge>
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
