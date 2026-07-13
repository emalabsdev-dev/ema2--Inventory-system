import { Badge } from '@/components/ui/badge';

const labels: Record<string, string> = {
    success: 'Éxito',
    info: 'Información',
    warning: 'Advertencia',
    danger: 'Peligro',
};

export default function NotificationLevelBadge({ level }: { level: string }) {
    const variant =
        level === 'danger'
            ? ('destructive' as const)
            : level === 'warning'
              ? ('warning' as const)
              : level === 'success'
                ? ('success' as const)
                : ('secondary' as const);

    return (
        <Badge variant={variant} dot>
            {labels[level] ?? level}
        </Badge>
    );
}
