import { Badge } from '@/components/ui/badge';

export default function WarehouseStockBadge({
    available,
    minimum,
}: {
    available: number;
    minimum: number;
}) {
    if (available <= 0)
        return (
            <Badge variant="destructive" size="sm" dot>
                Sin stock
            </Badge>
        );
    if (available <= minimum)
        return (
            <Badge variant="warning" size="sm" dot>
                Stock bajo
            </Badge>
        );
    return (
        <Badge variant="success" size="sm" dot>
            Disponible
        </Badge>
    );
}
