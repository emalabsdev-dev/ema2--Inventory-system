import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import ReturnStatusBadge from '@/components/returns/ReturnStatusBadge';
import { completeSupplierReturn, fetchSupplierReturn } from '@/lib/api/supplierReturns';
import { ArrowLeft, CheckCircle, Pencil } from 'lucide-react';

export default function SupplierReturnShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [completeOpen, setCompleteOpen] = useState(false);
    useEffect(() => {
        document.title = 'Detalle Devolución Proveedor - InventoryPro';
    }, []);
    const { data: row } = useQuery({
        queryKey: ['supplier-return', id],
        queryFn: () => fetchSupplierReturn(id!),
        enabled: !!id,
    });
    const mutation = useMutation({
        mutationFn: () => completeSupplierReturn(id!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['supplier-return', id] });
            queryClient.invalidateQueries({ queryKey: ['supplier-returns'] });
            setCompleteOpen(false);
        },
    });
    if (!row) return <div className="py-20 text-center text-muted-foreground">Cargando...</div>;
    return (
        <div className="max-w-5xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center justify-between">
                <div className="flex items-center gap-4">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={() => navigate('/supplier-returns')}
                    >
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold">{row.number}</h1>
                            <ReturnStatusBadge status={row.status} />
                        </div>
                        <p className="text-sm text-muted-foreground">
                            Compra {row.purchase_order?.order_number}
                        </p>
                    </div>
                </div>
                <div className="flex gap-2">
                    {row.status !== 'completed' && (
                        <Button variant="outline" onClick={() => setCompleteOpen(true)}>
                            <CheckCircle className="h-4 w-4" />
                            Completar
                        </Button>
                    )}
                    {row.status !== 'completed' && (
                        <Button onClick={() => navigate(`/supplier-returns/${row.id}/edit`)}>
                            <Pencil className="h-4 w-4" />
                            Editar
                        </Button>
                    )}
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Resumen</CardTitle>
                </CardHeader>
                <CardContent className="grid gap-3 sm:grid-cols-4">
                    <Box label="Almacén" value={row.warehouse?.name ?? '—'} />
                    <Box label="Cantidad" value={row.total_quantity} />
                    <Box label="Motivo" value={row.reason ?? '—'} />
                    <Box
                        label="Completada"
                        value={
                            row.completed_at
                                ? new Date(row.completed_at).toLocaleString('es-ES')
                                : 'No'
                        }
                    />
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle>Productos</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="space-y-2">
                        {row.items?.map((item) => (
                            <div
                                key={item.id}
                                className="flex justify-between rounded-lg border border-border/40 p-3"
                            >
                                <div>
                                    <p className="font-medium">
                                        {item.product?.name ??
                                            item.purchase_order_item?.product_name}
                                    </p>
                                    <p className="text-xs text-muted-foreground">
                                        {item.reason || 'Sin motivo específico'}
                                    </p>
                                </div>
                                <span className="font-semibold text-primary">{item.quantity}</span>
                            </div>
                        ))}
                    </div>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle>Movimientos generados</CardTitle>
                </CardHeader>
                <CardContent>
                    {row.movements?.length ? (
                        <div className="space-y-2">
                            {row.movements.map((movement) => (
                                <div
                                    key={movement.id}
                                    className="flex justify-between rounded-lg border border-border/40 p-3"
                                >
                                    <span>{movement.product?.name}</span>
                                    <span className="font-semibold text-destructive">
                                        -{movement.quantity}
                                    </span>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <p className="text-sm text-muted-foreground">Sin movimientos generados.</p>
                    )}
                </CardContent>
            </Card>
            <ConfirmDialog
                open={completeOpen}
                title="Completar devolución"
                message="Se descontará inventario y se generará movimiento return_supplier."
                variant="default"
                confirmLabel="Completar"
                loading={mutation.isPending}
                onConfirm={() => mutation.mutate()}
                onCancel={() => setCompleteOpen(false)}
            />
        </div>
    );
}
function Box({ label, value }: { label: string; value: string | number }) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="font-semibold">{value}</p>
        </div>
    );
}
