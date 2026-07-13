import { Badge } from '@/components/ui/badge';
import type { WarehouseStatus } from '@/types';

const statusConfig: Record<WarehouseStatus, { variant: 'success' | 'warning'; label: string }> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
};

export default function WarehouseStatusBadge({ status }: { status: WarehouseStatus }) {
    const config = statusConfig[status] ?? { variant: 'warning' as const, label: status };

    return (
        <Badge variant={config.variant} size="sm" dot>
            {config.label}
        </Badge>
    );
}
