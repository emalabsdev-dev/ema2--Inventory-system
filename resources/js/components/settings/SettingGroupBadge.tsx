import { Badge } from '@/components/ui/badge';
import type { SystemSettingGroup } from '@/types';

export const settingGroupLabels: Record<SystemSettingGroup, string> = {
    company: 'Empresa',
    inventory: 'Inventario',
    purchases: 'Compras',
    sales: 'Ventas',
    transfers: 'Transferencias',
    notifications: 'Notificaciones',
    dashboard: 'Dashboard',
    reports: 'Reportes',
    audit: 'Auditoria',
    system: 'Sistema',
};

export default function SettingGroupBadge({ group }: { group: SystemSettingGroup }) {
    return (
        <Badge variant="outline" size="sm">
            {settingGroupLabels[group] ?? group}
        </Badge>
    );
}
