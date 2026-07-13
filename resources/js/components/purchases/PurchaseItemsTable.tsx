import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Trash2, Plus } from 'lucide-react';
import type { PurchaseItemForm } from '@/lib/api/purchases';
import type { Product } from '@/types';

interface PurchaseItemsTableProps {
    items: PurchaseItemForm[];
    onChange: (items: PurchaseItemForm[]) => void;
    products?: Product[];
    errors?: Record<string, string>;
}

export default function PurchaseItemsTable({
    items,
    onChange,
    products = [],
    errors,
}: PurchaseItemsTableProps) {
    const addItem = () => {
        onChange([
            ...items,
            { product_id: null, product_name: '', sku: '', quantity: 1, unit_cost: 0 },
        ]);
    };

    const removeItem = (index: number) => {
        if (items.length <= 1) return;
        onChange(items.filter((_, i) => i !== index));
    };

    const updateItem = (index: number, field: keyof PurchaseItemForm, value: string | number) => {
        const updated = items.map((item, i) => {
            if (i !== index) return item;
            const newItem = { ...item, [field]: value };
            if (field === 'quantity' || field === 'unit_cost') {
                newItem.product_name = item.product_name;
            }
            return newItem;
        });
        onChange(updated);
    };

    const selectProduct = (index: number, productId: string) => {
        const product = products.find((item) => item.id === productId);
        const updated = items.map((item, i) =>
            i === index
                ? {
                      ...item,
                      product_id: product?.id ?? null,
                      product_name: product?.name ?? '',
                      sku: product?.sku ?? '',
                      unit_cost: product?.cost ?? item.unit_cost,
                  }
                : item,
        );
        onChange(updated);
    };

    const formatCurrency = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    return (
        <div className="space-y-3">
            <div className="flex items-center justify-between">
                <Label className="text-sm font-semibold">Productos</Label>
                <Button type="button" variant="outline" size="sm" onClick={addItem}>
                    <Plus className="h-3.5 w-3.5" />
                    Agregar
                </Button>
            </div>

            {items.length === 0 && (
                <div className="text-center py-8 text-sm text-muted-foreground border border-dashed border-border/50 rounded-lg">
                    Agrega al menos un producto a la orden
                </div>
            )}

            {items.length > 0 && (
                <div className="space-y-2">
                    {/* Header - hidden on mobile */}
                    <div className="hidden sm:grid sm:grid-cols-[1.3fr_0.7fr_0.7fr_0.8fr_0.8fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                        <span>Producto</span>
                        <span>SKU</span>
                        <span className="text-right">Cantidad</span>
                        <span className="text-right">Costo Unit.</span>
                        <span className="text-right">Subtotal</span>
                        <span className="w-8" />
                    </div>

                    {items.map((item, index) => {
                        const subtotal = item.quantity * item.unit_cost;
                        return (
                            <div
                                key={index}
                                className="grid grid-cols-2 sm:grid-cols-[1.3fr_0.7fr_0.7fr_0.8fr_0.8fr_auto] gap-2 sm:gap-3 p-3 rounded-lg bg-muted/20 border border-border/30 items-end animate-fade-in"
                            >
                                <div className="col-span-2 sm:col-span-1">
                                    <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                        Producto
                                    </Label>
                                    <select
                                        value={item.product_id ?? ''}
                                        onChange={(e) => selectProduct(index, e.target.value)}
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
                                        SKU
                                    </Label>
                                    <Input
                                        value={item.sku ?? ''}
                                        onChange={(e) => updateItem(index, 'sku', e.target.value)}
                                        placeholder="SKU"
                                        className="h-9 text-sm"
                                    />
                                </div>
                                <div>
                                    <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                        Cantidad
                                    </Label>
                                    <Input
                                        type="number"
                                        min={1}
                                        value={item.quantity}
                                        onChange={(e) =>
                                            updateItem(
                                                index,
                                                'quantity',
                                                Math.max(1, parseInt(e.target.value) || 1),
                                            )
                                        }
                                        className="h-9 text-sm text-right"
                                    />
                                </div>
                                <div>
                                    <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                        Costo Unit.
                                    </Label>
                                    <Input
                                        type="number"
                                        min={0}
                                        step="0.01"
                                        value={item.unit_cost}
                                        onChange={(e) =>
                                            updateItem(
                                                index,
                                                'unit_cost',
                                                parseFloat(e.target.value) || 0,
                                            )
                                        }
                                        className="h-9 text-sm text-right"
                                    />
                                </div>
                                <div className="flex items-center justify-end h-9">
                                    <span className="text-sm font-semibold">
                                        {formatCurrency(subtotal)}
                                    </span>
                                </div>
                                <div className="flex items-center justify-end h-9">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        onClick={() => removeItem(index)}
                                        disabled={items.length <= 1}
                                    >
                                        <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                    </Button>
                                </div>
                            </div>
                        );
                    })}
                </div>
            )}

            {errors?.items && (
                <p className="text-xs text-destructive font-medium">{errors.items}</p>
            )}
        </div>
    );
}
