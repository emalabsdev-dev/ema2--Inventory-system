import { Badge } from '@/components/ui/badge';

export default function WarehouseAvailabilityBadge({
    reserved,
    available,
}: {
    reserved: number;
    available: number;
}) {
    if (reserved > 0)
        return (
            <Badge variant="info" size="sm">
                {available} disp. / {reserved} res.
            </Badge>
        );
    return (
        <Badge variant="secondary" size="sm">
            {available} disponibles
        </Badge>
    );
}
