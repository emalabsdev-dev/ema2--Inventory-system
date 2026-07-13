import { Badge } from '@/components/ui/badge';

const labels: Record<string, string> = {
    created: 'Creado',
    updated: 'Editado',
    deleted: 'Eliminado',
    restored: 'Restaurado',
    login: 'Login',
    logout: 'Logout',
    password_changed: 'Contraseña',
};

export default function AuditActionBadge({ action }: { action: string }) {
    const variant =
        action === 'deleted'
            ? 'destructive'
            : action === 'created' || action === 'restored' || action === 'login'
              ? 'success'
              : action === 'updated' || action.includes('payment')
                ? 'warning'
                : 'secondary';

    return (
        <Badge variant={variant} dot>
            {labels[action] ?? action.replaceAll('_', ' ')}
        </Badge>
    );
}
