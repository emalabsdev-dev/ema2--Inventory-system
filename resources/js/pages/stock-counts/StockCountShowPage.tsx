import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Boxes, Calendar, CheckCircle, ClipboardList, Pencil, User, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import { adjustStockCount, fetchStockCount } from '@/lib/api/stockCounts';
import StockCountStatusBadge from '@/components/stock-counts/StockCountStatusBadge';
import { useAuthStore } from '@/stores/authStore';

export default function StockCountShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const user = useAuthStore((state) => state.user);
    const [adjustOpen, setAdjustOpen] = useState(false);
    useEffect(() => {
        document.title = 'Detalle de Conteo Físico - InventoryPro';
    }, []);
    const { data: stockCount, isLoading } = useQuery({
        queryKey: ['stock-count', id],
        queryFn: () => fetchStockCount(id!),
        enabled: !!id,
    });
    const canEdit = user?.permissions?.includes('stock-counts.edit');
    const canAdjust = user?.permissions?.includes('stock-counts.adjust');
    const adjustMutation = useMutation({
        mutationFn: () => adjustStockCount(id!),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['stock-count', id] });
            queryClient.invalidateQueries({ queryKey: ['stock-counts'] });
            queryClient.invalidateQueries({ queryKey: ['stock-count-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            queryClient.invalidateQueries({ queryKey: ['kardex'] });
            setAdjustOpen(false);
        },
    });
    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!stockCount)
        return (
            <div className="text-center py-20">
                <ClipboardList className="h-12 w-12 mx-auto text-muted-foreground/40" />
                <h2 className="mt-4 font-semibold">Conteo físico no encontrado</h2>
            </div>
        );
    const canModify = stockCount.status !== 'adjusted';
    return (
        <div className="max-w-5xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/stock-counts')}>
                        <ClipboardList className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex flex-wrap items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {stockCount.number}
                            </h1>
                            <StockCountStatusBadge status={stockCount.status} />
                            {stockCount.adjusted_at && (
                                <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                                    Inventario ajustado
                                </span>
                            )}
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">
                            {stockCount.warehouse?.name}
                        </p>
                    </div>
                </div>
                <div className="flex gap-2">
                    {canAdjust && canModify && stockCount.status !== 'cancelled' && (
                        <Button variant="outline" onClick={() => setAdjustOpen(true)}>
                            <CheckCircle className="h-4 w-4" />
                            Ajustar
                        </Button>
                    )}
                    {canEdit && canModify && (
                        <Button onClick={() => navigate(`/stock-counts/${stockCount.id}/edit`)}>
                            <Pencil className="h-4 w-4" />
                            Editar
                        </Button>
                    )}
                </div>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Información</CardTitle>
                    </CardHeader>
                    <CardContent className="grid gap-2">
                        <Info
                            icon={<Warehouse className="h-4 w-4" />}
                            label="Almacén"
                            value={stockCount.warehouse?.name}
                        />
                        <Info
                            icon={<User className="h-4 w-4" />}
                            label="Creado por"
                            value={stockCount.created_user?.name}
                        />
                        <Info
                            icon={<User className="h-4 w-4" />}
                            label="Aprobado por"
                            value={stockCount.approved_user?.name}
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Inicio"
                            value={
                                stockCount.started_at
                                    ? new Date(stockCount.started_at).toLocaleString('es-ES')
                                    : '—'
                            }
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Completado"
                            value={
                                stockCount.completed_at
                                    ? new Date(stockCount.completed_at).toLocaleString('es-ES')
                                    : '—'
                            }
                        />
                        <Info
                            icon={<Calendar className="h-4 w-4" />}
                            label="Ajustado"
                            value={
                                stockCount.adjusted_at
                                    ? new Date(stockCount.adjusted_at).toLocaleString('es-ES')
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
                        <Row
                            label="Productos"
                            value={String(stockCount.items?.length ?? stockCount.items_count ?? 0)}
                        />
                        <Row label="Stock esperado" value={String(stockCount.total_expected)} />
                        <Row label="Cantidad física" value={String(stockCount.total_counted)} />
                        <Row
                            label="Diferencia total"
                            value={
                                stockCount.total_difference > 0
                                    ? `+${stockCount.total_difference}`
                                    : String(stockCount.total_difference)
                            }
                        />
                        <Row
                            label="Movimientos generados"
                            value={String(stockCount.movements?.length ?? 0)}
                        />
                        {stockCount.notes && (
                            <p className="text-sm text-muted-foreground pt-2 border-t border-border/50">
                                {stockCount.notes}
                            </p>
                        )}
                    </CardContent>
                </Card>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Productos</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm">
                            <thead>
                                <tr className="border-b border-border/50 text-xs uppercase text-muted-foreground">
                                    <th className="py-3 text-left">Producto</th>
                                    <th className="py-3 text-right">Esperado</th>
                                    <th className="py-3 text-right">Contado</th>
                                    <th className="py-3 text-right">Diferencia</th>
                                    <th className="py-3 text-right">Stock final</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-border/50">
                                {stockCount.items?.map((item) => (
                                    <tr key={item.id}>
                                        <td className="py-3 font-medium">{item.product?.name}</td>
                                        <td className="py-3 text-right">
                                            {item.expected_quantity}
                                        </td>
                                        <td className="py-3 text-right">{item.counted_quantity}</td>
                                        <td
                                            className={
                                                item.difference > 0
                                                    ? 'py-3 text-right font-semibold text-success'
                                                    : item.difference < 0
                                                      ? 'py-3 text-right font-semibold text-destructive'
                                                      : 'py-3 text-right font-semibold'
                                            }
                                        >
                                            {item.difference > 0
                                                ? `+${item.difference}`
                                                : item.difference}
                                        </td>
                                        <td className="py-3 text-right font-semibold">
                                            {item.counted_quantity}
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
                    {stockCount.movements && stockCount.movements.length > 0 ? (
                        <div className="space-y-2">
                            {stockCount.movements.map((movement) => (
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
                                    <span
                                        className={
                                            movement.quantity > 0
                                                ? 'font-semibold text-success'
                                                : 'font-semibold text-destructive'
                                        }
                                    >
                                        {movement.quantity > 0
                                            ? `+${movement.quantity}`
                                            : movement.quantity}
                                    </span>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <div className="text-sm text-muted-foreground flex items-center gap-2">
                            <Boxes className="h-4 w-4" />
                            No hay movimientos generados todavía.
                        </div>
                    )}
                </CardContent>
            </Card>
            <ConfirmDialog
                open={adjustOpen}
                title="Ajustar inventario"
                message="Se actualizará warehouse_products y se crearán movimientos de ajuste. Esta acción no puede repetirse."
                confirmLabel="Ajustar"
                variant="default"
                loading={adjustMutation.isPending}
                onConfirm={() => adjustMutation.mutate()}
                onCancel={() => setAdjustOpen(false)}
            />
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
