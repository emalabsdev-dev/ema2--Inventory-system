import { Boxes, CheckCircle, ClipboardList, Sigma, XCircle } from 'lucide-react';
import type { StockCountStats } from '@/lib/api/stockCounts';

export default function StockCountSummaryCard({ stats }: { stats?: StockCountStats }) {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-5 gap-4">
            <Metric
                icon={<ClipboardList className="h-4 w-4" />}
                label="Abiertos"
                value={stats?.open ?? '-'}
            />
            <Metric
                icon={<CheckCircle className="h-4 w-4" />}
                label="Ajustados"
                value={stats?.adjusted ?? '-'}
            />
            <Metric
                icon={<XCircle className="h-4 w-4" />}
                label="Cancelados"
                value={stats?.cancelled ?? '-'}
            />
            <Metric
                icon={<Sigma className="h-4 w-4" />}
                label="Diferencia"
                value={stats?.total_difference ?? '-'}
            />
            <Metric
                icon={<Boxes className="h-4 w-4" />}
                label="Último"
                value={stats?.last_stock_count?.number ?? '-'}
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
