import { Badge } from '@/components/ui/badge';

type StatusStyle = {
    variant: 'success' | 'warning' | 'destructive' | 'secondary' | 'default' | 'info';
    label: string;
};

const purchaseStatusMap: Record<string, StatusStyle> = {
    draft: { variant: 'default', label: 'Borrador' },
    approved: { variant: 'info', label: 'Aprobada' },
    ordered: { variant: 'info', label: 'Ordenada' },
    sent: { variant: 'info', label: 'Enviado' },
    partial_received: { variant: 'warning', label: 'Parcial' },
    received: { variant: 'success', label: 'Recibido' },
    cancelled: { variant: 'destructive', label: 'Cancelado' },
};

const paymentStatusMap: Record<string, StatusStyle> = {
    draft: { variant: 'default', label: 'Borrador' },
    pending: { variant: 'warning', label: 'Pendiente' },
    paid: { variant: 'success', label: 'Pagado' },
    overdue: { variant: 'destructive', label: 'Vencido' },
};

export function PurchaseStatusBadge({ status }: { status: string }) {
    const cfg = purchaseStatusMap[status] ?? { variant: 'default' as const, label: status };
    return (
        <Badge variant={cfg.variant} size="sm">
            {cfg.label}
        </Badge>
    );
}

export function PaymentStatusBadge({ status }: { status: string }) {
    const cfg = paymentStatusMap[status] ?? { variant: 'default' as const, label: status };
    return (
        <Badge variant={cfg.variant} size="sm">
            {cfg.label}
        </Badge>
    );
}
