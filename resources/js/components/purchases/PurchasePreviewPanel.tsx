import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { fetchPurchase } from '@/lib/api/purchases';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { PurchaseStatusBadge, PaymentStatusBadge } from './PurchaseStatusBadge';
import { Eye, Pencil } from 'lucide-react';

interface PurchasePreviewPanelProps {
    purchaseId: string | null;
    onClose: () => void;
}

export default function PurchasePreviewPanel({ purchaseId, onClose }: PurchasePreviewPanelProps) {
    const navigate = useNavigate();

    const { data: order, isLoading } = useQuery({
        queryKey: ['purchase', purchaseId],
        queryFn: () => fetchPurchase(purchaseId!),
        enabled: !!purchaseId,
    });

    const formatCurrency = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const paymentMethodLabels: Record<string, string> = {
        bank_transfer: 'Transferencia',
        credit_card: 'Tarjeta',
        cash: 'Efectivo',
        supplier_credit: 'Crédito',
    };

    if (!purchaseId) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona una orden
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una orden para ver sus detalles
                    </p>
                </div>
            </div>
        );
    }

    if (isLoading) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-5">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-4 w-32" />
                <div className="grid grid-cols-2 gap-3">
                    <Skeleton className="h-16 rounded-lg" />
                    <Skeleton className="h-16 rounded-lg" />
                </div>
                <Skeleton className="h-4 w-24" />
                {Array.from({ length: 3 }).map((_, i) => (
                    <div key={i} className="flex justify-between">
                        <Skeleton className="h-4 w-32" />
                        <Skeleton className="h-4 w-20" />
                    </div>
                ))}
                <Skeleton className="h-10 w-full rounded-lg" />
            </div>
        );
    }

    if (!order) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                {/* Header */}
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{order.order_number}</h3>
                        <p className="text-sm text-muted-foreground font-medium">
                            {order.supplier?.company_name}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">✕</span>
                    </button>
                </div>

                {/* Date + Status */}
                <div className="grid grid-cols-2 gap-3">
                    <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
                        <p className="text-xs text-muted-foreground mb-1">Creada el</p>
                        <p className="text-sm font-semibold">
                            {new Date(order.order_date).toLocaleDateString('es-ES', {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric',
                            })}
                        </p>
                    </div>
                    <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
                        <p className="text-xs text-muted-foreground mb-1">Pago</p>
                        <p className="text-sm font-semibold">
                            {paymentMethodLabels[order.payment_method] ?? order.payment_method}
                        </p>
                    </div>
                    <div className="bg-muted/30 p-3 rounded-lg border border-border/30 col-span-2">
                        <p className="text-xs text-muted-foreground mb-1">Almacén destino</p>
                        <p className="text-sm font-semibold">{order.warehouse?.name ?? '—'}</p>
                    </div>
                </div>

                {/* Status badges */}
                <div className="flex gap-2">
                    <PurchaseStatusBadge status={order.status} />
                    <PaymentStatusBadge status={order.payment_status} />
                    {order.inventory_processed_at && (
                        <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                            Inventario actualizado
                        </span>
                    )}
                </div>

                <div className="rounded-lg border border-border/30 bg-muted/30 p-3 space-y-2">
                    <div className="flex justify-between text-xs text-muted-foreground">
                        <span>Progreso recepción</span>
                        <span>{order.received_percentage}%</span>
                    </div>
                    <div className="h-2 rounded-full bg-muted overflow-hidden">
                        <div
                            className="h-full rounded-full bg-primary"
                            style={{ width: `${Math.min(100, order.received_percentage)}%` }}
                        />
                    </div>
                    <div className="grid grid-cols-3 gap-2 text-center text-xs">
                        <div>
                            <p className="font-semibold">{order.total_ordered_quantity}</p>
                            <p className="text-muted-foreground">Solicitado</p>
                        </div>
                        <div>
                            <p className="font-semibold text-success">
                                {order.total_received_quantity}
                            </p>
                            <p className="text-muted-foreground">Recibido</p>
                        </div>
                        <div>
                            <p
                                className={
                                    order.total_pending_quantity > 0
                                        ? 'font-semibold text-warning'
                                        : 'font-semibold text-success'
                                }
                            >
                                {order.total_pending_quantity}
                            </p>
                            <p className="text-muted-foreground">Pendiente</p>
                        </div>
                    </div>
                </div>

                {/* Order Items */}
                <div>
                    <h4 className="text-xs font-semibold text-muted-foreground uppercase tracking-wider mb-3">
                        Productos
                    </h4>
                    <ul className="space-y-2">
                        {order.items?.map((item) => (
                            <li
                                key={item.id}
                                className="flex items-center justify-between p-2 rounded-lg hover:bg-muted/30 transition-colors"
                            >
                                <div className="min-w-0">
                                    <p className="text-sm font-medium truncate">
                                        {item.product_name}
                                    </p>
                                    {item.sku && (
                                        <p className="text-xs text-muted-foreground">
                                            SKU: {item.sku}
                                        </p>
                                    )}
                                </div>
                                <div className="text-right shrink-0 ml-4">
                                    <p className="text-sm font-semibold">
                                        {item.quantity} x {formatCurrency(item.unit_cost)}
                                    </p>
                                    <p className="text-xs text-muted-foreground">
                                        Rec. {item.received_quantity} · Pend.{' '}
                                        {item.pending_quantity}
                                    </p>
                                    <p className="text-xs text-primary font-medium">
                                        {formatCurrency(item.subtotal)}
                                    </p>
                                </div>
                            </li>
                        ))}
                    </ul>
                </div>

                {/* Totals */}
                <div className="border-t border-border/50 pt-4 space-y-2">
                    <div className="flex justify-between text-sm">
                        <span className="text-muted-foreground">Subtotal</span>
                        <span className="font-medium">{formatCurrency(order.subtotal)}</span>
                    </div>
                    {order.tax_percentage > 0 && (
                        <div className="flex justify-between text-sm">
                            <span className="text-muted-foreground">
                                IVA ({order.tax_percentage}%)
                            </span>
                            <span className="font-medium">{formatCurrency(order.tax_amount)}</span>
                        </div>
                    )}
                    {order.discount_percentage > 0 && (
                        <div className="flex justify-between text-sm">
                            <span className="text-muted-foreground">
                                Dto. ({order.discount_percentage}%)
                            </span>
                            <span className="font-medium text-destructive">
                                -{formatCurrency(order.discount_amount)}
                            </span>
                        </div>
                    )}
                    {order.shipping_cost > 0 && (
                        <div className="flex justify-between text-sm">
                            <span className="text-muted-foreground">Envío</span>
                            <span className="font-medium">
                                {formatCurrency(order.shipping_cost)}
                            </span>
                        </div>
                    )}
                    <div className="flex justify-between text-base font-bold pt-2 border-t border-border/50">
                        <span>Total</span>
                        <span className="text-primary">{formatCurrency(order.total_amount)}</span>
                    </div>
                </div>
            </div>

            {/* Actions */}
            <div className="p-4 border-t border-border/50 flex gap-2">
                <Button
                    className="flex-1"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/purchases/${order.id}`);
                    }}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
                <Button
                    className="flex-1"
                    onClick={() => {
                        onClose();
                        navigate(`/purchases/${order.id}/edit`);
                    }}
                >
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
        </div>
    );
}
