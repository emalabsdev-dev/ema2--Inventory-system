import { Badge } from '@/components/ui/badge';

export default function StockChangeBadge({ entry, exit }: { entry: number; exit: number }) {
    if (entry > 0)
        return (
            <Badge variant="success" size="sm">
                +{entry}
            </Badge>
        );
    if (exit > 0)
        return (
            <Badge variant="destructive" size="sm">
                -{exit}
            </Badge>
        );
    return (
        <Badge variant="warning" size="sm">
            0
        </Badge>
    );
}
