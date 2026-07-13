import { Badge } from '@/components/ui/badge';

const statusConfig: Record<
    string,
    {
        variant: 'success' | 'warning' | 'destructive' | 'info' | 'default' | 'secondary';
        label: string;
    }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    suspended: { variant: 'destructive', label: 'Suspendido' },
    low_stock: { variant: 'warning', label: 'Bajo Stock' },
    banned: { variant: 'destructive', label: 'Baneado' },
    completed: { variant: 'success', label: 'Completado' },
    pending: { variant: 'warning', label: 'Pendiente' },
    cancelled: { variant: 'destructive', label: 'Cancelado' },
    refunded: { variant: 'info', label: 'Reembolsado' },
    vip: { variant: 'info', label: 'VIP' },
};

interface StatusBadgeProps {
    status: string;
    dot?: boolean;
}

export default function StatusBadge({ status, dot = true }: StatusBadgeProps) {
    const config = statusConfig[status] || { variant: 'secondary' as const, label: status };
    return (
        <Badge variant={config.variant} size="sm" dot={dot}>
            {config.label}
        </Badge>
    );
}
