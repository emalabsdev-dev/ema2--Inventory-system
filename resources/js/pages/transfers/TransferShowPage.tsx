import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ArrowLeft, ArrowRight, Boxes, Calendar, Pencil, User, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchTransfer } from '@/lib/api/transfers';
import TransferStatusBadge from '@/components/transfers/TransferStatusBadge';

export default function TransferShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle de Transferencia - InventoryPro';
    }, []);
    const { data: transfer, isLoading } = useQuery({
        queryKey: ['transfer', id],
        queryFn: () => fetchTransfer(id!),
        enabled: !!id,
    });
    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!transfer)
        return (
            <div className="text-center py-20">
                <Boxes className="h-12 w-12 mx-auto text-muted-foreground/40" />
                <h2 className="mt-4 font-semibold">Transferencia no encontrada</h2>
            </div>
        );
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/transfers')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex flex-wrap items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {transfer.transfer_number}
                            </h1>
                            <TransferStatusBadge status={transfer.status} />
                            {transfer.inventory_processed_at && (
                                <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                                    Inventario actualizado
                                </span>
                            )}
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">
                            {transfer.origin_warehouse?.name} →{' '}
                            {transfer.destination_warehouse?.name}
                        </p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/transfers/${transfer.id}/edit`)}>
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
                            icon={<Warehouse className="h-4 w-4" />}
                            label="Origen"
                            value={transfer.origin_warehouse?.name}
                        />
                        <Info
                            icon={<ArrowRight className="h-4 w-4" />}
                            label="Destino"
                            value={transfer.destination_warehouse?.name}
                        />
                        <Info
                            icon={<User className="h-4 w-4" />}
                            label="Solicitado por"
                            value={transfer.requested_user?.name}
                        />
                        <Info
                            icon={<User className="h-4 w-4" />}
                            label="Aprobado por"
                            value={transfer.approved_user?.name}
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Transferido"
                            value={
                                transfer.transferred_at
                                    ? new Date(transfer.transferred_at).toLocaleString('es-ES')
                                    : '—'
                            }
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Recibido"
                            value={
                                transfer.received_at
                                    ? new Date(transfer.received_at).toLocaleString('es-ES')
                                    : '—'
                            }
                        />
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Resumen</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        <Row label="Productos" value={String(transfer.items?.length ?? 0)} />
                        <Row label="Cantidad total" value={String(transfer.total_quantity)} />
                        <Row
                            label="Movimientos"
                            value={
                                transfer.inventory_processed_at
                                    ? 'transfer_out + transfer_in'
                                    : 'Pendientes'
                            }
                        />
                        <div className="rounded-lg bg-muted/30 border border-border/40 p-3 text-sm text-muted-foreground">
                            {transfer.notes || 'Sin notas'}
                        </div>
                    </CardContent>
                </Card>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Productos</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="space-y-2">
                        {transfer.items?.map((item) => (
                            <div
                                key={item.id}
                                className="flex items-center justify-between rounded-lg border border-border/40 bg-muted/20 p-3"
                            >
                                <div>
                                    <p className="font-medium">{item.product?.name}</p>
                                    <p className="text-xs text-muted-foreground">
                                        SKU: {item.product?.sku || '—'}
                                    </p>
                                </div>
                                <span className="font-semibold text-primary">{item.quantity}</span>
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
function Row({ label, value }: { label: string; value: string }) {
    return (
        <div className="flex justify-between text-sm">
            <span className="text-muted-foreground">{label}</span>
            <span className="font-medium">{value}</span>
        </div>
    );
}
