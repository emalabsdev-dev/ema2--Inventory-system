import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Plus, Trash2 } from 'lucide-react';

export interface ReturnItemForm {
    source_item_id: string;
    product_id: string;
    quantity: number;
    reason?: string | null;
}
export interface SourceItem {
    id: string;
    product_id?: string | null;
    product_name: string;
    sku?: string | null;
    quantity: number;
    available: number;
    stock?: number;
}

export default function ReturnItemsTable({
    items,
    sourceItems,
    onChange,
    disabled,
}: {
    items: ReturnItemForm[];
    sourceItems: SourceItem[];
    onChange: (items: ReturnItemForm[]) => void;
    disabled?: boolean;
}) {
    const add = () =>
        onChange([...items, { source_item_id: '', product_id: '', quantity: 1, reason: '' }]);
    const remove = (index: number) => {
        if (items.length > 1) onChange(items.filter((_, i) => i !== index));
    };
    const update = (index: number, patch: Partial<ReturnItemForm>) =>
        onChange(items.map((item, i) => (i === index ? { ...item, ...patch } : item)));
    return (
        <div className="space-y-3">
            <div className="flex items-center justify-between">
                <Label className="text-sm font-semibold">Productos</Label>
                {!disabled && (
                    <Button type="button" variant="outline" size="sm" onClick={add}>
                        <Plus className="h-3.5 w-3.5" />
                        Agregar
                    </Button>
                )}
            </div>
            <div className="space-y-2">
                <div className="hidden sm:grid sm:grid-cols-[1.4fr_0.6fr_0.6fr_0.6fr_0.8fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                    <span>Producto</span>
                    <span className="text-right">Original</span>
                    <span className="text-right">Disponible</span>
                    <span className="text-right">Stock</span>
                    <span className="text-right">Devolver</span>
                    <span />
                </div>
                {items.map((item, index) => {
                    const source = sourceItems.find((row) => row.id === item.source_item_id);
                    const invalid = source && item.quantity > source.available;
                    return (
                        <div
                            key={index}
                            className="grid grid-cols-2 sm:grid-cols-[1.4fr_0.6fr_0.6fr_0.6fr_0.8fr_auto] gap-2 sm:gap-3 p-3 rounded-lg bg-muted/20 border border-border/30 items-end"
                        >
                            <div className="col-span-2 sm:col-span-1">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Producto
                                </Label>
                                <select
                                    disabled={disabled}
                                    value={item.source_item_id}
                                    onChange={(event) => {
                                        const selected = sourceItems.find(
                                            (row) => row.id === event.target.value,
                                        );
                                        update(index, {
                                            source_item_id: event.target.value,
                                            product_id: selected?.product_id ?? '',
                                            quantity: 1,
                                        });
                                    }}
                                    className="h-9 w-full rounded-lg border border-input bg-background px-3 text-sm"
                                >
                                    <option value="">Seleccionar producto...</option>
                                    {sourceItems.map((row) => (
                                        <option key={row.id} value={row.id}>
                                            {row.product_name}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <Number label="Original" value={source?.quantity ?? 0} />
                            <Number
                                label="Disponible"
                                value={source?.available ?? 0}
                                danger={Boolean(invalid)}
                            />
                            <Number label="Stock" value={source?.stock ?? 0} />
                            <div>
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Devolver
                                </Label>
                                <Input
                                    disabled={disabled}
                                    type="number"
                                    min={1}
                                    max={source?.available ?? 1}
                                    value={item.quantity}
                                    onChange={(event) =>
                                        update(index, {
                                            quantity: Math.max(
                                                1,
                                                parseInt(event.target.value) || 1,
                                            ),
                                        })
                                    }
                                    className="text-right"
                                />
                                {invalid && (
                                    <p className="text-[10px] text-destructive font-medium">
                                        Cantidad inválida
                                    </p>
                                )}
                            </div>
                            <div>
                                {!disabled && (
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        disabled={items.length === 1}
                                        onClick={() => remove(index)}
                                    >
                                        <Trash2 className="h-4 w-4 text-destructive" />
                                    </Button>
                                )}
                            </div>
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
function Number({ label, value, danger }: { label: string; value: number; danger?: boolean }) {
    return (
        <div className="text-right">
            <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">{label}</Label>
            <span
                className={
                    danger ? 'text-sm font-semibold text-destructive' : 'text-sm font-semibold'
                }
            >
                {value}
            </span>
        </div>
    );
}
