import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Plus, Trash2 } from 'lucide-react';
import type { StockCountItemForm } from '@/lib/api/stockCounts';
import type { WarehouseProduct } from '@/types';

interface Props {
    items: StockCountItemForm[];
    stocks: WarehouseProduct[];
    onChange: (items: StockCountItemForm[]) => void;
    error?: string | null;
    disabled?: boolean;
}

export default function StockCountItemsTable({ items, stocks, onChange, error, disabled }: Props) {
    const add = () =>
        onChange([...items, { warehouse_product_id: '', product_id: '', counted_quantity: 0 }]);
    const remove = (index: number) => {
        if (items.length > 1) onChange(items.filter((_, i) => i !== index));
    };
    const updateStock = (index: number, warehouseProductId: string) => {
        const stock = stocks.find((row) => row.id === warehouseProductId);
        onChange(
            items.map((item, i) =>
                i === index
                    ? {
                          ...item,
                          warehouse_product_id: warehouseProductId,
                          product_id: stock?.product_id ?? '',
                          counted_quantity: item.counted_quantity,
                      }
                    : item,
            ),
        );
    };
    const updateQuantity = (index: number, quantity: number) =>
        onChange(
            items.map((item, i) =>
                i === index ? { ...item, counted_quantity: Math.max(0, quantity) } : item,
            ),
        );
    const stockFor = (warehouseProductId: string) =>
        stocks.find((stock) => stock.id === warehouseProductId);

    return (
        <div className="space-y-3">
            <div className="flex items-center justify-between">
                <Label className="text-sm font-semibold">Productos contados</Label>
                {!disabled && (
                    <Button type="button" variant="outline" size="sm" onClick={add}>
                        <Plus className="h-3.5 w-3.5" />
                        Agregar
                    </Button>
                )}
            </div>
            <div className="space-y-2">
                <div className="hidden sm:grid sm:grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr_0.7fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                    <span>Producto</span>
                    <span className="text-right">Esperado</span>
                    <span className="text-right">Físico</span>
                    <span className="text-right">Diferencia</span>
                    <span className="text-right">Final</span>
                    <span />
                </div>
                {items.map((item, index) => {
                    const stock = stockFor(item.warehouse_product_id);
                    const expected = stock?.quantity ?? 0;
                    const difference = item.counted_quantity - expected;
                    const positive = difference > 0;
                    const negative = difference < 0;
                    return (
                        <div
                            key={index}
                            className="grid grid-cols-2 sm:grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr_0.7fr_auto] gap-2 sm:gap-3 p-3 rounded-lg bg-muted/20 border border-border/30 items-end animate-fade-in"
                        >
                            <div className="col-span-2 sm:col-span-1">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Producto
                                </Label>
                                <select
                                    disabled={disabled}
                                    value={item.warehouse_product_id}
                                    onChange={(event) => updateStock(index, event.target.value)}
                                    className="h-9 w-full rounded-lg border border-input bg-background px-3 text-sm disabled:opacity-60"
                                >
                                    <option value="">Seleccionar producto...</option>
                                    {stocks.map((row) => (
                                        <option key={row.id} value={row.id}>
                                            {row.product?.name ?? row.product_id}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <Stock label="Esperado" value={expected} />
                            <div>
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Físico
                                </Label>
                                <Input
                                    disabled={disabled}
                                    type="number"
                                    min={0}
                                    value={item.counted_quantity}
                                    onChange={(event) =>
                                        updateQuantity(index, parseInt(event.target.value) || 0)
                                    }
                                    className="text-right"
                                />
                            </div>
                            <div className="text-right">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Diferencia
                                </Label>
                                <span
                                    className={
                                        positive
                                            ? 'text-sm font-semibold text-success'
                                            : negative
                                              ? 'text-sm font-semibold text-destructive'
                                              : 'text-sm font-semibold'
                                    }
                                >
                                    {difference > 0 ? `+${difference}` : difference}
                                </span>
                                <p className="text-[10px] text-muted-foreground">
                                    {positive
                                        ? 'Incremento'
                                        : negative
                                          ? 'Descuento'
                                          : 'Sin ajuste'}
                                </p>
                            </div>
                            <Stock label="Final" value={item.counted_quantity} />
                            <div>
                                {!disabled && (
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => remove(index)}
                                        disabled={items.length === 1}
                                    >
                                        <Trash2 className="h-4 w-4 text-destructive" />
                                    </Button>
                                )}
                            </div>
                        </div>
                    );
                })}
            </div>
            {error && <p className="text-sm text-destructive font-medium">{error}</p>}
        </div>
    );
}
function Stock({ label, value }: { label: string; value: number }) {
    return (
        <div className="text-right">
            <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">{label}</Label>
            <span className="text-sm font-semibold">{value}</span>
        </div>
    );
}
