import { Badge } from '@/components/ui/badge';
import type { TransferStatus } from '@/types';

const map: Record<
    TransferStatus,
    { label: string; variant: 'default' | 'warning' | 'info' | 'success' | 'destructive' }
> = {
    draft: { label: 'Borrador', variant: 'default' },
    approved: { label: 'Aprobada', variant: 'info' },
    in_transit: { label: 'En tránsito', variant: 'warning' },
    completed: { label: 'Completada', variant: 'success' },
    cancelled: { label: 'Cancelada', variant: 'destructive' },
};

export default function TransferStatusBadge({ status }: { status: TransferStatus }) {
    const cfg = map[status] ?? map.draft;
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
