import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Plus, Trash2 } from 'lucide-react';
import type { TransferItemForm } from '@/lib/api/transfers';
import type { Product, WarehouseProduct } from '@/types';

interface Props {
    items: TransferItemForm[];
    products: Product[];
    originStocks: WarehouseProduct[];
    destinationStocks: WarehouseProduct[];
    onChange: (items: TransferItemForm[]) => void;
    error?: string | null;
}

export default function TransferItemsTable({
    items,
    products,
    originStocks,
    destinationStocks,
    onChange,
    error,
}: Props) {
    const add = () => onChange([...items, { product_id: '', quantity: 1 }]);
    const remove = (index: number) => {
        if (items.length > 1) onChange(items.filter((_, i) => i !== index));
    };
    const update = (index: number, field: keyof TransferItemForm, value: string | number) =>
        onChange(items.map((item, i) => (i === index ? { ...item, [field]: value } : item)));
    const originFor = (productId: string) =>
        originStocks.find((stock) => stock.product_id === productId);
    const destinationFor = (productId: string) =>
        destinationStocks.find((stock) => stock.product_id === productId);

    return (
        <div className="space-y-3">
            <div className="flex items-center justify-between">
                <Label className="text-sm font-semibold">Productos</Label>
                <Button type="button" variant="outline" size="sm" onClick={add}>
                    <Plus className="h-3.5 w-3.5" />
                    Agregar
                </Button>
            </div>
            <div className="space-y-2">
                <div className="hidden sm:grid sm:grid-cols-[1.3fr_0.7fr_0.8fr_0.8fr_0.8fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                    <span>Producto</span>
                    <span className="text-right">Cantidad</span>
                    <span className="text-right">Origen</span>
                    <span className="text-right">Destino</span>
                    <span className="text-right">Resultado</span>
                    <span />
                </div>
                {items.map((item, index) => {
                    const origin = originFor(item.product_id);
                    const destination = destinationFor(item.product_id);
                    const originAvailable = origin?.available_quantity ?? 0;
                    const destinationAvailable = destination?.available_quantity ?? 0;
                    const originAfter = originAvailable - item.quantity;
                    const destinationAfter = destinationAvailable + item.quantity;
                    const invalid = item.product_id && originAfter < 0;
                    return (
                        <div
                            key={index}
                            className="grid grid-cols-2 sm:grid-cols-[1.3fr_0.7fr_0.8fr_0.8fr_0.8fr_auto] gap-2 sm:gap-3 p-3 rounded-lg bg-muted/20 border border-border/30 items-end animate-fade-in"
                        >
                            <div className="col-span-2 sm:col-span-1">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Producto
                                </Label>
                                <select
                                    value={item.product_id}
                                    onChange={(event) =>
                                        update(index, 'product_id', event.target.value)
                                    }
                                    className="h-9 w-full rounded-lg border border-input bg-background px-3 text-sm"
                                >
                                    <option value="">Seleccionar producto...</option>
                                    {products.map((product) => (
                                        <option key={product.id} value={product.id}>
                                            {product.name}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Cantidad
                                </Label>
                                <Input
                                    type="number"
                                    min={1}
                                    value={item.quantity}
                                    onChange={(event) =>
                                        update(
                                            index,
                                            'quantity',
                                            Math.max(1, parseInt(event.target.value) || 1),
                                        )
                                    }
                                    className="h-9 text-right"
                                />
                            </div>
                            <Stock
                                label="Origen"
                                value={originAvailable}
                                danger={Boolean(invalid)}
                            />
                            <Stock label="Destino" value={destinationAvailable} />
                            <div className="text-right text-xs leading-5">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Resultado
                                </Label>
                                <p
                                    className={
                                        originAfter < 0
                                            ? 'font-semibold text-destructive'
                                            : 'font-semibold'
                                    }
                                >
                                    O: {originAfter}
                                </p>
                                <p className="text-success">D: {destinationAfter}</p>
                            </div>
                            <div className="flex h-9 items-center justify-end">
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-sm"
                                    disabled={items.length <= 1}
                                    onClick={() => remove(index)}
                                >
                                    <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                </Button>
                            </div>
                        </div>
                    );
                })}
            </div>
            {error && <p className="text-xs text-destructive font-medium">{error}</p>}
        </div>
    );
}

function Stock({ label, value, danger }: { label: string; value: number; danger?: boolean }) {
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
