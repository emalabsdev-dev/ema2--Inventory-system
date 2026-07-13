import { ArrowRight, Boxes, CheckCircle, Clock, Warehouse } from 'lucide-react';
import type { TransferStats } from '@/lib/api/transfers';

export default function TransferSummaryCard({ stats }: { stats?: TransferStats }) {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-5 gap-4">
            <Metric
                icon={<Clock className="h-4 w-4" />}
                label="Pendientes"
                value={stats?.pending ?? '-'}
            />
            <Metric
                icon={<CheckCircle className="h-4 w-4" />}
                label="Completadas"
                value={stats?.completed ?? '-'}
            />
            <Metric
                icon={<Boxes className="h-4 w-4" />}
                label="Productos"
                value={stats?.products_transferred ?? '-'}
            />
            <Metric
                icon={<Warehouse className="h-4 w-4" />}
                label="Almacenes"
                value={stats?.warehouses_used ?? '-'}
            />
            <Metric
                icon={<ArrowRight className="h-4 w-4" />}
                label="Última"
                value={stats?.last_transfer?.transfer_number ?? '-'}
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
            <div className="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                {icon}
            </div>
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-0.5">{value}</p>
        </div>
    );
}
