import { Badge } from '@/components/ui/badge';
import type { SystemSettingType } from '@/types';

const variants: Record<
    SystemSettingType,
    'default' | 'secondary' | 'success' | 'warning' | 'destructive' | 'info'
> = {
    string: 'secondary',
    integer: 'info',
    decimal: 'info',
    boolean: 'success',
    json: 'warning',
    date: 'default',
    time: 'default',
    email: 'secondary',
    url: 'secondary',
};

export default function SettingTypeBadge({ type }: { type: SystemSettingType }) {
    return (
        <Badge variant={variants[type] ?? 'secondary'} size="sm">
            {type}
        </Badge>
    );
}
