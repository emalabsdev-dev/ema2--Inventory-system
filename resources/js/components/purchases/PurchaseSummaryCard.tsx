import { Card, CardContent } from '@/components/ui/card';
import { PurchaseStatusBadge, PaymentStatusBadge } from './PurchaseStatusBadge';
import type { PurchaseOrder } from '@/types';

export default function PurchaseSummaryCard({ order }: { order: PurchaseOrder }) {
    const total =
        '$' +
        order.total_amount.toLocaleString('es-ES', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

    return (
        <Card>
            <CardContent className="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p className="text-xs text-muted-foreground uppercase tracking-wider">
                        Resumen de Compra
                    </p>
                    <h2 className="text-xl font-bold mt-1">{order.order_number}</h2>
                    <p className="text-sm text-muted-foreground mt-0.5">
                        {order.supplier?.company_name ?? 'Proveedor sin asignar'}
                    </p>
                    <p className="text-xs text-muted-foreground mt-1">
                        Recibido {order.total_received_quantity} de {order.total_ordered_quantity} ·
                        Pendiente {order.total_pending_quantity}
                    </p>
                </div>
                <div className="flex flex-col items-start sm:items-end gap-2">
                    <span className="text-2xl font-bold text-primary">{total}</span>
                    <div className="flex gap-2">
                        <PurchaseStatusBadge status={order.status} />
                        <PaymentStatusBadge status={order.payment_status} />
                    </div>
                    <div className="w-40">
                        <div className="h-2 rounded-full bg-muted overflow-hidden">
                            <div
                                className="h-full rounded-full bg-primary"
                                style={{ width: `${Math.min(100, order.received_percentage)}%` }}
                            />
                        </div>
                        <p className="mt-1 text-right text-xs text-muted-foreground">
                            {order.received_percentage}% recibido
                        </p>
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}
