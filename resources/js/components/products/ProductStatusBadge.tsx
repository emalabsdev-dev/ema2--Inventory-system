import { Badge } from '@/components/ui/badge';
import type { ProductStatus } from '@/types';

const labels: Record<
    ProductStatus,
    { label: string; variant: 'success' | 'warning' | 'destructive' | 'secondary' }
> = {
    active: { label: 'Activo', variant: 'success' },
    inactive: { label: 'Inactivo', variant: 'secondary' },
    low_stock: { label: 'Stock Bajo', variant: 'warning' },
    out_of_stock: { label: 'Sin Stock', variant: 'destructive' },
};

export default function ProductStatusBadge({ status }: { status: ProductStatus }) {
    const config = labels[status] ?? labels.inactive;
    return (
        <Badge variant={config.variant} size="sm" dot>
            {config.label}
        </Badge>
    );
}
