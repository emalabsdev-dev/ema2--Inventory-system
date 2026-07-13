import { Badge } from '@/components/ui/badge';
import type { ReturnStatus } from '@/types';

const map: Record<
    ReturnStatus,
    { label: string; variant: 'default' | 'info' | 'success' | 'destructive' }
> = {
    draft: { label: 'Borrador', variant: 'default' },
    approved: { label: 'Aprobada', variant: 'info' },
    completed: { label: 'Completada', variant: 'success' },
    cancelled: { label: 'Cancelada', variant: 'destructive' },
};

export default function ReturnStatusBadge({ status }: { status: ReturnStatus }) {
    const cfg = map[status] ?? map.draft;
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
