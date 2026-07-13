import { useEffect, useMemo, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { PurchaseOrder, PurchaseOrderItem } from '@/types';

interface Props {
    open: boolean;
    order: PurchaseOrder;
    loading?: boolean;
    onCancel: () => void;
    onConfirm: (
        items: Array<{ purchase_order_item_id: string; received_quantity: number }>,
    ) => void;
}

export default function PurchaseReceiveDialog({
    open,
    order,
    loading,
    onCancel,
    onConfirm,
}: Props) {
    const pendingItems = useMemo(
        () => (order.items ?? []).filter((item) => item.pending_quantity > 0),
        [order.items],
    );
    const [quantities, setQuantities] = useState<Record<string, number>>({});

    useEffect(() => {
        if (!open) return;
        setQuantities(Object.fromEntries(pendingItems.map((item) => [item.id!, 0])));
    }, [open, pendingItems]);

    if (!open) return null;

    const selected = pendingItems
        .map((item) => ({
            purchase_order_item_id: item.id!,
            received_quantity: quantities[item.id!] ?? 0,
        }))
        .filter((item) => item.received_quantity > 0);
    const error = validate(pendingItems, quantities);

    return (
        <div className="fixed inset-0 z-50 animate-fade-in">
            <div className="fixed inset-0 bg-black/40 backdrop-blur-sm" onClick={onCancel} />
            <div className="fixed inset-0 flex items-center justify-center p-4">
                <div
                    role="dialog"
                    aria-modal="true"
                    className="relative w-full max-w-2xl rounded-2xl border border-border/50 bg-card p-6 shadow-2xl animate-scale-in"
                >
                    <div className="mb-5">
                        <h2 className="text-lg font-semibold">Registrar recepción</h2>
                        <p className="text-sm text-muted-foreground mt-1">
                            Recibe únicamente las cantidades entregadas para {order.order_number}.
                        </p>
                    </div>
                    <div className="space-y-3 max-h-[55vh] overflow-y-auto">
                        <div className="hidden sm:grid sm:grid-cols-[1.4fr_0.6fr_0.6fr_0.7fr] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                            <span>Producto</span>
                            <span className="text-right">Solicitado</span>
                            <span className="text-right">Pendiente</span>
                            <span className="text-right">Recibir</span>
                        </div>
                        {pendingItems.map((item) => (
                            <div
                                key={item.id}
                                className="grid grid-cols-2 sm:grid-cols-[1.4fr_0.6fr_0.6fr_0.7fr] gap-3 rounded-lg border border-border/30 bg-muted/20 p-3 items-center"
                            >
                                <div className="col-span-2 sm:col-span-1">
                                    <p className="text-sm font-medium">{item.product_name}</p>
                                    <p className="text-xs text-muted-foreground">
                                        SKU: {item.sku || '—'} · Recibido {item.received_quantity}
                                    </p>
                                </div>
                                <Number label="Solicitado" value={item.quantity} />
                                <Number label="Pendiente" value={item.pending_quantity} />
                                <div>
                                    <p className="text-xs text-muted-foreground sm:hidden">
                                        Recibir
                                    </p>
                                    <Input
                                        type="number"
                                        min={0}
                                        max={item.pending_quantity}
                                        value={quantities[item.id!] ?? 0}
                                        onChange={(event) =>
                                            setQuantities((current) => ({
                                                ...current,
                                                [item.id!]: Math.max(
                                                    0,
                                                    parseInt(event.target.value) || 0,
                                                ),
                                            }))
                                        }
                                        className="text-right"
                                    />
                                </div>
                            </div>
                        ))}
                    </div>
                    {pendingItems.length === 0 && (
                        <p className="rounded-lg bg-muted/30 p-4 text-sm text-muted-foreground">
                            No hay cantidades pendientes por recibir.
                        </p>
                    )}
                    {error && <p className="mt-3 text-sm font-medium text-destructive">{error}</p>}
                    <div className="mt-6 flex justify-end gap-3">
                        <Button variant="outline" onClick={onCancel} disabled={loading}>
                            Cancelar
                        </Button>
                        <Button
                            onClick={() => onConfirm(selected)}
                            disabled={loading || Boolean(error) || selected.length === 0}
                        >
                            {loading ? 'Registrando...' : 'Registrar recepción'}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}

function Number({ label, value }: { label: string; value: number }) {
    return (
        <div className="text-right">
            <p className="text-xs text-muted-foreground sm:hidden">{label}</p>
            <p className="text-sm font-semibold">{value}</p>
        </div>
    );
}

function validate(items: PurchaseOrderItem[], quantities: Record<string, number>): string | null {
    for (const item of items) {
        const quantity = quantities[item.id!] ?? 0;
        if (quantity < 0) return 'No se permiten cantidades negativas.';
        if (quantity > item.pending_quantity)
            return 'No se puede recibir más cantidad que la pendiente.';
    }

    return null;
}
