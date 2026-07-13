import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import {
    PurchaseStatusBadge,
    PaymentStatusBadge,
} from '@/components/purchases/PurchaseStatusBadge';
import PurchaseSummaryCard from '@/components/purchases/PurchaseSummaryCard';
import PurchaseTimeline from '@/components/purchases/PurchaseTimeline';
import PurchaseReceiveDialog from '@/components/purchases/PurchaseReceiveDialog';
import { fetchPurchase, receivePurchase, type PurchaseReceiveData } from '@/lib/api/purchases';
import {
    ArrowLeft,
    Pencil,
    Building2,
    Calendar,
    DollarSign,
    FileText,
    Package,
    Hash,
    Truck,
    Download,
} from 'lucide-react';

function InfoRow({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | null;
}) {
    return (
        <div className="flex items-start gap-3 p-3 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex items-center justify-center w-9 h-9 rounded-lg bg-muted text-muted-foreground shrink-0">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium mt-0.5">{value || '—'}</p>
            </div>
        </div>
    );
}

const paymentMethodLabels: Record<string, string> = {
    bank_transfer: 'Transferencia Bancaria',
    credit_card: 'Tarjeta de Crédito',
    cash: 'Efectivo',
    supplier_credit: 'Crédito Proveedor',
};

export default function PurchaseShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [receiveOpen, setReceiveOpen] = useState(false);
    useEffect(() => {
        document.title = 'Detalle de Orden de Compra - InventoryPro';
    }, []);

    const { data: order, isLoading } = useQuery({
        queryKey: ['purchase', id],
        queryFn: () => fetchPurchase(id!),
        enabled: !!id,
    });

    const formatCurrency = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const receiveMutation = useMutation({
        mutationFn: (data: PurchaseReceiveData) => receivePurchase(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['purchase', id] });
            queryClient.invalidateQueries({ queryKey: ['purchases'] });
            queryClient.invalidateQueries({ queryKey: ['purchase-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            setReceiveOpen(false);
        },
    });

    if (isLoading) {
        return (
            <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
                <div className="flex items-center gap-4">
                    <Skeleton className="h-9 w-9 rounded-lg" />
                    <div>
                        <Skeleton className="h-6 w-48" />
                        <Skeleton className="h-4 w-32 mt-1" />
                    </div>
                </div>
                <Card>
                    <CardHeader>
                        <Skeleton className="h-5 w-32" />
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                            {Array.from({ length: 6 }).map((_, i) => (
                                <div key={i} className="flex items-center gap-3 p-3">
                                    <Skeleton variant="circular" className="h-9 w-9" />
                                    <div className="space-y-1">
                                        <Skeleton className="h-3 w-16" />
                                        <Skeleton className="h-4 w-32" />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        );
    }

    if (!order) {
        return (
            <div className="max-w-4xl mx-auto text-center py-20">
                <Package className="h-12 w-12 mx-auto text-muted-foreground/40 mb-4" />
                <h2 className="text-lg font-semibold">Orden no encontrada</h2>
                <p className="text-sm text-muted-foreground mt-1">
                    La orden de compra que buscas no existe o fue eliminada.
                </p>
                <Button variant="outline" className="mt-4" onClick={() => navigate('/purchases')}>
                    Volver a Compras
                </Button>
            </div>
        );
    }

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/purchases')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {order.order_number}
                            </h1>
                            <PurchaseStatusBadge status={order.status} />
                            <PaymentStatusBadge status={order.payment_status} />
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">
                            {order.supplier?.company_name}
                        </p>
                    </div>
                </div>
                <div className="flex gap-2">
                    {order.total_pending_quantity > 0 && order.status !== 'cancelled' && (
                        <Button variant="outline" onClick={() => setReceiveOpen(true)}>
                            <Download className="h-4 w-4" />
                            Registrar recepción
                        </Button>
                    )}
                    <Button onClick={() => navigate(`/purchases/${order.id}/edit`)}>
                        <Pencil className="h-4 w-4" />
                        Editar
                    </Button>
                </div>
            </div>

            <PurchaseSummaryCard order={order} />

            <Card>
                <CardHeader>
                    <CardTitle>Progreso de Recepción</CardTitle>
                </CardHeader>
                <CardContent className="space-y-3">
                    <div className="h-3 rounded-full bg-muted overflow-hidden">
                        <div
                            className="h-full rounded-full bg-primary"
                            style={{ width: `${Math.min(100, order.received_percentage)}%` }}
                        />
                    </div>
                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                        <Metric label="Solicitado" value={order.total_ordered_quantity} />
                        <Metric label="Recibido" value={order.total_received_quantity} success />
                        <Metric
                            label="Pendiente"
                            value={order.total_pending_quantity}
                            warning={order.total_pending_quantity > 0}
                        />
                        <Metric label="Avance" value={`${order.received_percentage}%`} />
                    </div>
                </CardContent>
            </Card>

            <div className="grid gap-6 lg:grid-cols-2">
                {/* Info */}
                <Card>
                    <CardHeader>
                        <CardTitle>Información General</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 gap-1">
                            <InfoRow
                                icon={<Building2 className="h-4 w-4" />}
                                label="Proveedor"
                                value={order.supplier?.company_name ?? '—'}
                            />
                            <InfoRow
                                icon={<Truck className="h-4 w-4" />}
                                label="Almacén destino"
                                value={order.warehouse?.name ?? '—'}
                            />
                            <InfoRow
                                icon={<Hash className="h-4 w-4" />}
                                label="N° de Orden"
                                value={order.order_number}
                            />
                            <InfoRow
                                icon={<Calendar className="h-4 w-4" />}
                                label="Fecha de Orden"
                                value={new Date(order.order_date).toLocaleDateString('es-ES', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                })}
                            />
                            {order.expected_date && (
                                <InfoRow
                                    icon={<Calendar className="h-4 w-4" />}
                                    label="Fecha Estimada"
                                    value={new Date(order.expected_date).toLocaleDateString(
                                        'es-ES',
                                        { year: 'numeric', month: 'long', day: 'numeric' },
                                    )}
                                />
                            )}
                            <InfoRow
                                icon={<DollarSign className="h-4 w-4" />}
                                label="Moneda"
                                value={order.currency}
                            />
                            <InfoRow
                                icon={<DollarSign className="h-4 w-4" />}
                                label="Método de Pago"
                                value={
                                    paymentMethodLabels[order.payment_method] ??
                                    order.payment_method
                                }
                            />
                            <InfoRow
                                icon={<Calendar className="h-4 w-4" />}
                                label="Inventario actualizado"
                                value={
                                    order.inventory_processed_at
                                        ? new Date(order.inventory_processed_at).toLocaleString(
                                              'es-ES',
                                          )
                                        : 'No'
                                }
                            />
                        </div>
                    </CardContent>
                </Card>

                {/* Totals */}
                <Card>
                    <CardHeader>
                        <CardTitle>Totales</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            <div className="flex justify-between text-sm">
                                <span className="text-muted-foreground">Subtotal</span>
                                <span className="font-medium">
                                    {formatCurrency(order.subtotal)}
                                </span>
                            </div>
                            {order.tax_percentage > 0 && (
                                <div className="flex justify-between text-sm">
                                    <span className="text-muted-foreground">
                                        IVA ({order.tax_percentage}%)
                                    </span>
                                    <span className="font-medium">
                                        {formatCurrency(order.tax_amount)}
                                    </span>
                                </div>
                            )}
                            {order.discount_percentage > 0 && (
                                <div className="flex justify-between text-sm">
                                    <span className="text-muted-foreground">
                                        Descuento ({order.discount_percentage}%)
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
                            <div className="flex justify-between text-base font-bold pt-3 border-t border-border/50">
                                <span>Total</span>
                                <span className="text-primary">
                                    {formatCurrency(order.total_amount)}
                                </span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Historial</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <PurchaseTimeline order={order} />
                    </CardContent>
                </Card>
            </div>

            {/* Items */}
            <Card>
                <CardHeader>
                    <CardTitle>
                        <div className="flex items-center gap-2">
                            <Truck className="h-4 w-4 text-muted-foreground" />
                            Productos ({order.items?.length ?? 0})
                        </div>
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-border/50">
                                    <th className="text-left py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Producto
                                    </th>
                                    <th className="text-left py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        SKU
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Solicitado
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Recibido
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Pendiente
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        %
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Costo Unit.
                                    </th>
                                    <th className="text-right py-2 px-3 text-xs font-semibold text-muted-foreground">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-border/50">
                                {order.items?.map((item) => (
                                    <tr
                                        key={item.id}
                                        className="hover:bg-muted/20 transition-colors"
                                    >
                                        <td className="py-2.5 px-3 font-medium">
                                            {item.product_name}
                                        </td>
                                        <td className="py-2.5 px-3 text-muted-foreground">
                                            {item.sku || '—'}
                                        </td>
                                        <td className="py-2.5 px-3 text-right">{item.quantity}</td>
                                        <td className="py-2.5 px-3 text-right font-semibold text-success">
                                            {item.received_quantity}
                                        </td>
                                        <td
                                            className={
                                                item.pending_quantity > 0
                                                    ? 'py-2.5 px-3 text-right font-semibold text-warning'
                                                    : 'py-2.5 px-3 text-right font-semibold text-success'
                                            }
                                        >
                                            {item.pending_quantity}
                                        </td>
                                        <td className="py-2.5 px-3 text-right">
                                            {item.received_percentage}%
                                        </td>
                                        <td className="py-2.5 px-3 text-right">
                                            {formatCurrency(item.unit_cost)}
                                        </td>
                                        <td className="py-2.5 px-3 text-right font-medium">
                                            {formatCurrency(item.subtotal)}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Movimientos generados</CardTitle>
                </CardHeader>
                <CardContent>
                    {order.movements && order.movements.length > 0 ? (
                        <div className="space-y-2">
                            {order.movements.map((movement) => (
                                <div
                                    key={movement.id}
                                    className="flex items-center justify-between rounded-lg border border-border/40 p-3"
                                >
                                    <div>
                                        <p className="text-sm font-medium">
                                            {movement.product?.name}
                                        </p>
                                        <p className="text-xs text-muted-foreground">
                                            {movement.stock_before} → {movement.stock_after}
                                        </p>
                                    </div>
                                    <span className="font-semibold text-success">
                                        +{movement.quantity}
                                    </span>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <p className="text-sm text-muted-foreground">
                            No hay movimientos de recepción todavía.
                        </p>
                    )}
                </CardContent>
            </Card>

            {/* Notes */}
            {order.notes && (
                <Card>
                    <CardHeader>
                        <CardTitle>
                            <div className="flex items-center gap-2">
                                <FileText className="h-4 w-4 text-muted-foreground" />
                                Observaciones
                            </div>
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p className="text-sm whitespace-pre-wrap text-muted-foreground">
                            {order.notes}
                        </p>
                    </CardContent>
                </Card>
            )}

            <PurchaseReceiveDialog
                open={receiveOpen}
                order={order}
                loading={receiveMutation.isPending}
                onCancel={() => setReceiveOpen(false)}
                onConfirm={(items) => receiveMutation.mutate({ items })}
            />
        </div>
    );
}

function Metric({
    label,
    value,
    success,
    warning,
}: {
    label: string;
    value: string | number;
    success?: boolean;
    warning?: boolean;
}) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p
                className={
                    success
                        ? 'text-lg font-bold text-success'
                        : warning
                          ? 'text-lg font-bold text-warning'
                          : 'text-lg font-bold'
                }
            >
                {value}
            </p>
        </div>
    );
}
