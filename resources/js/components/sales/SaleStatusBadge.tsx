import { Badge } from '@/components/ui/badge';
import type { PaymentStatus, SaleStatus } from '@/types';

const saleMap: Record<
    SaleStatus,
    { label: string; variant: 'default' | 'warning' | 'info' | 'success' | 'destructive' }
> = {
    draft: { label: 'Borrador', variant: 'default' },
    quote: { label: 'Cotización', variant: 'default' },
    pending: { label: 'Pendiente', variant: 'warning' },
    approved: { label: 'Aprobada', variant: 'info' },
    completed: { label: 'Completada', variant: 'success' },
    invoiced: { label: 'Facturada', variant: 'info' },
    paid: { label: 'Pagada', variant: 'success' },
    cancelled: { label: 'Cancelada', variant: 'destructive' },
    refunded: { label: 'Devuelta', variant: 'warning' },
};
const paymentMap: Record<
    PaymentStatus,
    { label: string; variant: 'default' | 'warning' | 'success' | 'destructive' }
> = {
    draft: { label: 'Borrador', variant: 'default' },
    pending: { label: 'Pendiente', variant: 'warning' },
    paid: { label: 'Pagado', variant: 'success' },
    overdue: { label: 'Vencido', variant: 'destructive' },
};
export function SaleStatusBadge({ status }: { status: SaleStatus }) {
    const cfg = saleMap[status] ?? saleMap.pending;
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
export function SalePaymentBadge({ status }: { status: PaymentStatus }) {
    const cfg = paymentMap[status] ?? paymentMap.pending;
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
