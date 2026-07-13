import { Badge } from '@/components/ui/badge';
import type { InventoryMovementType } from '@/types';

const labels: Record<InventoryMovementType, string> = {
    manual_entry: 'Entrada manual',
    manual_exit: 'Salida manual',
    adjustment: 'Ajuste',
    initial_stock: 'Stock inicial',
    purchase: 'Compra',
    sale: 'Venta',
    transfer_in: 'Transferencia entrada',
    transfer_out: 'Transferencia salida',
    return_customer: 'Devolución cliente',
    return_supplier: 'Devolución proveedor',
};

export default function MovementTypeBadge({ type }: { type: InventoryMovementType }) {
    const classes: Record<InventoryMovementType, string> = {
        manual_entry: 'bg-success-subtle text-success',
        manual_exit: 'bg-destructive-subtle text-destructive',
        adjustment: 'bg-warning-subtle text-warning',
        initial_stock: 'bg-success-subtle text-success',
        purchase: 'bg-info-subtle text-info',
        sale: 'bg-orange-100 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300',
        transfer_in: 'bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300',
        transfer_out: 'bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300',
        return_customer: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300',
        return_supplier: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-950/40 dark:text-cyan-300',
    };

    return (
        <Badge variant="secondary" className={classes[type]} size="sm" dot>
            {labels[type] ?? type}
        </Badge>
    );
}
