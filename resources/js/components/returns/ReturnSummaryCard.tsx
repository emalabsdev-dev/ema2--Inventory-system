import { CheckCircle, ClipboardList, Package, XCircle } from 'lucide-react';
import type { ReturnStats } from '@/lib/api/customerReturns';

export default function ReturnSummaryCard({ stats }: { stats?: ReturnStats }) {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <Metric
                icon={<ClipboardList className="h-4 w-4" />}
                label="Borrador"
                value={stats?.draft ?? '-'}
            />
            <Metric
                icon={<CheckCircle className="h-4 w-4" />}
                label="Completadas"
                value={stats?.completed ?? '-'}
            />
            <Metric
                icon={<XCircle className="h-4 w-4" />}
                label="Canceladas"
                value={stats?.cancelled ?? '-'}
            />
            <Metric
                icon={<Package className="h-4 w-4" />}
                label="Cantidad"
                value={stats?.quantity ?? '-'}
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
