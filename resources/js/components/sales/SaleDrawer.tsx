import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchSale } from '@/lib/api/sales';
import { SalePaymentBadge, SaleStatusBadge } from './SaleStatusBadge';
import { Eye, Pencil, Receipt, X } from 'lucide-react';
import type { SaleReservationStatus } from '@/types';

export default function SaleDrawer({
    saleId,
    onClose,
    canEdit,
}: {
    saleId: string | null;
    onClose: () => void;
    canEdit?: boolean;
}) {
    const navigate = useNavigate();
    const { data: sale, isLoading } = useQuery({
        queryKey: ['sale', saleId],
        queryFn: () => fetchSale(saleId!),
        enabled: !!saleId,
    });
    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    if (!saleId) return null;

    return (
        <div className="fixed inset-0 z-50 animate-fade-in">
            <div className="absolute inset-0 bg-black/20 backdrop-blur-sm" onClick={onClose} />
            <aside className="absolute right-0 top-0 h-full w-full max-w-md bg-card border-l border-border shadow-2xl p-6 overflow-y-auto">
                <div className="flex items-center justify-between mb-6">
                    <h2 className="text-lg font-semibold">Vista rápida</h2>
                    <Button variant="ghost" size="icon-sm" onClick={onClose}>
                        <X className="h-4 w-4" />
                    </Button>
                </div>
                {isLoading || !sale ? (
                    <div className="space-y-4">
                        <Skeleton className="h-8 w-40" />
                        <Skeleton className="h-40 w-full" />
                    </div>
                ) : (
                    <div className="space-y-6">
                        <div className="flex items-start gap-4">
                            <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <Receipt className="h-6 w-6" />
                            </div>
                            <div>
                                <h3 className="text-xl font-bold">{sale.invoice_number}</h3>
                                <p className="text-sm text-muted-foreground">
                                    {sale.client?.full_name ||
                                        sale.client?.name ||
                                        'Cliente general'}
                                </p>
                                <div className="mt-2 flex flex-wrap gap-2">
                                    <SaleStatusBadge status={sale.status} />
                                    <SalePaymentBadge status={sale.payment_status} />
                                    <ReservationBadge status={sale.reservation_status} />
                                    {sale.inventory_processed_at && (
                                        <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                                            Inventario actualizado
                                        </span>
                                    )}
                                </div>
                            </div>
                        </div>
                        <div className="grid grid-cols-2 gap-3">
                            <Info
                                label="Fecha"
                                value={new Date(sale.sale_date).toLocaleDateString('es-ES')}
                            />
                            <Info
                                label="Entrega"
                                value={
                                    sale.delivered_at
                                        ? new Date(sale.delivered_at).toLocaleDateString('es-ES')
                                        : '—'
                                }
                            />
                            <Info label="Almacén" value={sale.warehouse?.name ?? '—'} />
                            <Info label="Total" value={money(sale.total_amount)} />
                            <Info label="Método" value={sale.payment_method} />
                            <Info
                                label="Estado reserva"
                                value={
                                    sale.reservation_status === 'reserved'
                                        ? 'Inventario reservado'
                                        : sale.reservation_status === 'processed'
                                          ? 'Inventario descontado'
                                          : sale.reservation_status === 'cancelled'
                                            ? 'Cancelado'
                                            : 'Sin reserva'
                                }
                            />
                        </div>
                        <StockSummary sale={sale} />
                        <ul className="space-y-2">
                            {sale.items?.slice(0, 4).map((item) => (
                                <li
                                    key={item.id}
                                    className="flex justify-between rounded-lg p-2 hover:bg-muted/30"
                                >
                                    <div>
                                        <p className="text-sm font-medium">{item.product_name}</p>
                                        <p className="text-xs text-muted-foreground">
                                            {item.quantity} x {money(item.unit_price)}
                                        </p>
                                    </div>
                                    <span className="text-sm font-semibold text-primary">
                                        {money(item.subtotal)}
                                    </span>
                                </li>
                            ))}
                        </ul>
                        <div className="flex gap-2">
                            <Button
                                variant="outline"
                                className="flex-1"
                                onClick={() => {
                                    onClose();
                                    navigate(`/sales/${sale.id}`);
                                }}
                            >
                                <Eye className="h-4 w-4" />
                                Detalle
                            </Button>
                            {canEdit && (
                                <Button
                                    className="flex-1"
                                    onClick={() => {
                                        onClose();
                                        navigate(`/sales/${sale.id}/edit`);
                                    }}
                                >
                                    <Pencil className="h-4 w-4" />
                                    Editar
                                </Button>
                            )}
                        </div>
                    </div>
                )}
            </aside>
        </div>
    );
}

function Info({ label, value }: { label: string; value?: string | number | null }) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="text-sm font-semibold mt-0.5">{value || '—'}</p>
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
function StockSummary({
    sale,
}: {
    sale: {
        reservation_status: SaleReservationStatus;
        inventory_summary: {
            physical_stock: number;
            reserved_stock: number;
            available_stock: number;
            sale_reserved_quantity: number;
        };
    };
}) {
    const summary = sale.inventory_summary;
    return (
        <div className="grid grid-cols-2 gap-2">
            <Info label="Stock físico" value={summary.physical_stock} />
            <Info label="Stock reservado" value={summary.reserved_stock} />
            <Info label="Disponible" value={summary.available_stock} />
            <Info
                label={
                    sale.reservation_status === 'processed'
                        ? 'Inventario descontado'
                        : 'Reservado venta'
                }
                value={summary.sale_reserved_quantity}
            />
        </div>
    );
}
