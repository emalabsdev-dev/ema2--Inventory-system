import { Badge } from '@/components/ui/badge';
import type { FinancialAccountStatus } from '@/types';

const labels: Record<FinancialAccountStatus, string> = {
    pending: 'Pendiente',
    partial: 'Parcial',
    paid: 'Pagada',
    overdue: 'Vencida',
    cancelled: 'Cancelada',
};
const variants: Record<
    FinancialAccountStatus,
    'default' | 'warning' | 'success' | 'destructive' | 'secondary'
> = {
    pending: 'warning',
    partial: 'default',
    paid: 'success',
    overdue: 'destructive',
    cancelled: 'secondary',
};

export default function FinanceStatusBadge({ status }: { status: FinancialAccountStatus }) {
    return (
        <Badge variant={variants[status]} size="sm" dot>
            {labels[status]}
        </Badge>
    );
}
