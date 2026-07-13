import { Badge } from '@/components/ui/badge';
import type { StockCountStatus } from '@/types';

const map: Record<
    StockCountStatus,
    { label: string; variant: 'default' | 'warning' | 'info' | 'success' | 'destructive' }
> = {
    draft: { label: 'Borrador', variant: 'default' },
    counting: { label: 'En conteo', variant: 'info' },
    completed: { label: 'Completado', variant: 'warning' },
    adjusted: { label: 'Ajustado', variant: 'success' },
    cancelled: { label: 'Cancelado', variant: 'destructive' },
};

export default function StockCountStatusBadge({ status }: { status: StockCountStatus }) {
    const cfg = map[status] ?? map.draft;
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
