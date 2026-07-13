import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { SalePaymentBadge, SaleStatusBadge } from '@/components/sales/SaleStatusBadge';
import { fetchSale } from '@/lib/api/sales';
import { ArrowLeft, Calendar, DollarSign, Pencil, Receipt, User, Warehouse } from 'lucide-react';
import type { SaleReservationStatus } from '@/types';

export default function SaleShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle de Venta - InventoryPro';
    }, []);
    const { data: sale, isLoading } = useQuery({
        queryKey: ['sale', id],
        queryFn: () => fetchSale(id!),
        enabled: !!id,
    });
    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!sale)
        return (
            <div className="text-center py-20">
                <Receipt className="h-12 w-12 mx-auto text-muted-foreground/40" />
                <h2 className="mt-4 font-semibold">Venta no encontrada</h2>
            </div>
        );

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/sales')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex flex-wrap items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {sale.invoice_number}
                            </h1>
                            <SaleStatusBadge status={sale.status} />
                            <SalePaymentBadge status={sale.payment_status} />
                            <ReservationBadge status={sale.reservation_status} />
                            {sale.inventory_processed_at && (
                                <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                                    Inventario actualizado
                                </span>
                            )}
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">
                            {sale.client?.full_name || sale.client?.name || 'Cliente general'}
                        </p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/sales/${sale.id}/edit`)}>
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Información</CardTitle>
                    </CardHeader>
                    <CardContent className="grid gap-2">
                        <Info
                            icon={<User className="h-4 w-4" />}
                            label="Cliente"
                            value={sale.client?.full_name || sale.client?.name || 'Cliente general'}
                        />
                        <Info
                            icon={<Receipt className="h-4 w-4" />}
                            label="Factura"
                            value={sale.invoice_number}
                        />
                        <Info
                            icon={<Warehouse className="h-4 w-4" />}
                            label="Almacén"
                            value={sale.warehouse?.name ?? '—'}
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Fecha"
                            value={new Date(sale.sale_date).toLocaleDateString('es-ES')}
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Fecha entrega"
                            value={
                                sale.delivered_at
                                    ? new Date(sale.delivered_at).toLocaleDateString('es-ES')
                                    : '—'
                            }
                        />
                        <Info
                            icon={<DollarSign className="h-4 w-4" />}
                            label="Método"
                            value={sale.payment_method}
                        />
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Totales</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        <Row label="Subtotal" value={money(sale.subtotal)} />
                        <Row
                            label={`IVA (${sale.tax_percentage}%)`}
                            value={money(sale.tax_amount)}
                        />
                        <Row
                            label={`Descuento (${sale.discount_percentage}%)`}
                            value={`-${money(sale.discount_amount)}`}
                            danger
                        />
                        <div className="flex justify-between border-t border-border/50 pt-3 font-bold">
                            <span>Total</span>
                            <span className="text-primary">{money(sale.total_amount)}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Reserva e Inventario</CardTitle>
                </CardHeader>
                <CardContent className="grid gap-3 sm:grid-cols-4">
                    <InventoryBox
                        label="Stock físico"
                        value={sale.inventory_summary.physical_stock}
                    />
                    <InventoryBox
                        label="Stock reservado"
                        value={sale.inventory_summary.reserved_stock}
                        highlight={sale.inventory_summary.reserved_stock > 0}
                    />
                    <InventoryBox
                        label="Disponible"
                        value={sale.inventory_summary.available_stock}
                    />
                    <InventoryBox
                        label="Reservado en venta"
                        value={sale.inventory_summary.sale_reserved_quantity}
                        highlight={sale.reservation_status === 'reserved'}
                    />
                    <div className="sm:col-span-4 rounded-lg bg-muted/30 border border-border/30 p-3 text-sm text-muted-foreground">
                        Estado de reserva:{' '}
                        <span className="font-semibold text-foreground">
                            {sale.reservation_status === 'reserved'
                                ? 'Inventario reservado'
                                : sale.reservation_status === 'processed'
                                  ? 'Inventario descontado'
                                  : sale.reservation_status === 'cancelled'
                                    ? 'Reserva cancelada'
                                    : 'Sin reserva activa'}
                        </span>
                    </div>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle>Artículos ({sale.items?.length ?? 0})</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="space-y-2">
                        {sale.items?.map((item) => (
                            <div
                                key={item.id}
                                className="flex items-center justify-between rounded-lg border border-border/40 bg-muted/20 p-3"
                            >
                                <div>
                                    <p className="font-medium">{item.product_name}</p>
                                    <p className="text-xs text-muted-foreground">
                                        SKU: {item.sku || '—'} · {item.quantity} x{' '}
                                        {money(item.unit_price)}
                                    </p>
                                </div>
                                <span className="font-semibold text-primary">
                                    {money(item.subtotal)}
                                </span>
                            </div>
                        ))}
                    </div>
                </CardContent>
            </Card>
        </div>
    );
}

function Info({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value?: string | null;
}) {
    return (
        <div className="flex items-start gap-3 p-3 rounded-lg hover:bg-muted/30">
            <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium mt-0.5">{value || '—'}</p>
            </div>
        </div>
    );
}

function Row({ label, value, danger }: { label: string; value: string; danger?: boolean }) {
    return (
        <div className="flex justify-between text-sm">
            <span className="text-muted-foreground">{label}</span>
            <span className={danger ? 'font-medium text-destructive' : 'font-medium'}>{value}</span>
        </div>
    );
}

function InventoryBox({
    label,
    value,
    highlight,
}: {
    label: string;
    value: number;
    highlight?: boolean;
}) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className={highlight ? 'text-lg font-bold text-warning' : 'text-lg font-bold'}>
                {value}
            </p>
        </div>
    );
}

function ReservationBadge({ status }: { status: SaleReservationStatus }) {
    const map: Record<
        SaleReservationStatus,
        { label: string; variant: 'default' | 'warning' | 'success' | 'destructive' }
    > = {
        unreserved: { label: 'Sin reservar', variant: 'default' },
        reserved: { label: 'Reservado', variant: 'warning' },
        processed: { label: 'Procesado', variant: 'success' },
        cancelled: { label: 'Cancelado', variant: 'destructive' },
    };
    const cfg = map[status];
    return (
        <Badge variant={cfg.variant} size="sm" dot>
            {cfg.label}
        </Badge>
    );
}
