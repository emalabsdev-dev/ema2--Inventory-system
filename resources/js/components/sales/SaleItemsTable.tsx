import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Plus, Trash2 } from 'lucide-react';
import type { SaleItemForm } from '@/lib/api/sales';
import type { Product, WarehouseProduct } from '@/types';

interface SaleItemsTableProps {
    items: SaleItemForm[];
    onChange: (items: SaleItemForm[]) => void;
    products?: Product[];
    stocks?: WarehouseProduct[];
    warehouseId?: string;
    reservationOffsets?: Record<string, number>;
    errors?: Record<string, string>;
}

export default function SaleItemsTable({
    items,
    onChange,
    products = [],
    stocks = [],
    warehouseId,
    reservationOffsets = {},
    errors,
}: SaleItemsTableProps) {
    const addItem = () =>
        onChange([
            ...items,
            { product_id: null, product_name: '', sku: '', quantity: 1, unit_price: 0 },
        ]);
    const removeItem = (index: number) => {
        if (items.length > 1) onChange(items.filter((_, i) => i !== index));
    };
    const updateItem = (index: number, field: keyof SaleItemForm, value: string | number | null) =>
        onChange(items.map((item, i) => (i === index ? { ...item, [field]: value } : item)));

    const selectProduct = (index: number, productId: string) => {
        const product = products.find((item) => item.id === productId);
        onChange(
            items.map((item, i) =>
                i === index
                    ? {
                          ...item,
                          product_id: product?.id ?? null,
                          product_name: product?.name ?? '',
                          sku: product?.sku ?? '',
                          unit_price: product?.price ?? item.unit_price,
                      }
                    : item,
            ),
        );
    };

    const stockFor = (productId?: string | null) =>
        stocks.find((stock) => stock.product_id === productId);
    const money = (value: number) =>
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

            <div className="space-y-2">
                <div className="hidden sm:grid sm:grid-cols-[1.2fr_0.6fr_0.55fr_0.65fr_0.75fr_0.75fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                    <span>Producto</span>
                    <span>SKU</span>
                    <span className="text-right">Cantidad</span>
                    <span className="text-right">Precio</span>
                    <span className="text-right">Inventario</span>
                    <span className="text-right">Subtotal</span>
                    <span />
                </div>

                {items.map((item, index) => {
                    const stock = stockFor(item.product_id);
                    const total = stock?.quantity ?? 0;
                    const available =
                        (stock?.available_quantity ?? 0) +
                        (item.product_id ? (reservationOffsets[item.product_id] ?? 0) : 0);
                    const reserved = stock?.reserved_quantity ?? 0;
                    const finalAvailable = available - item.quantity;
                    const exceedsStock = Boolean(
                        warehouseId && item.product_id && finalAvailable < 0,
                    );

                    return (
                        <div
                            key={index}
                            className="grid grid-cols-2 sm:grid-cols-[1.2fr_0.6fr_0.55fr_0.65fr_0.75fr_0.75fr_auto] gap-2 sm:gap-3 p-3 rounded-lg bg-muted/20 border border-border/30 items-end animate-fade-in"
                        >
                            <div className="col-span-2 sm:col-span-1">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Producto
                                </Label>
                                <select
                                    value={item.product_id ?? ''}
                                    onChange={(event) => selectProduct(index, event.target.value)}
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
                                    onChange={(event) =>
                                        updateItem(index, 'sku', event.target.value)
                                    }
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
                                    onChange={(event) =>
                                        updateItem(
                                            index,
                                            'quantity',
                                            Math.max(1, parseInt(event.target.value) || 1),
                                        )
                                    }
                                    className="h-9 text-sm text-right"
                                />
                            </div>
                            <div>
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Precio
                                </Label>
                                <Input
                                    type="number"
                                    min={0}
                                    step="0.01"
                                    value={item.unit_price}
                                    onChange={(event) =>
                                        updateItem(
                                            index,
                                            'unit_price',
                                            parseFloat(event.target.value) || 0,
                                        )
                                    }
                                    className="h-9 text-sm text-right"
                                />
                            </div>
                            <div className="text-right text-xs leading-5">
                                <Label className="text-xs text-muted-foreground sm:hidden mb-1 block">
                                    Inventario
                                </Label>
                                <p className="font-semibold">Físico {total}</p>
                                <p
                                    className={
                                        reserved > 0
                                            ? 'font-semibold text-warning'
                                            : 'text-muted-foreground'
                                    }
                                >
                                    Reservado {reserved}
                                </p>
                                <p
                                    className={
                                        exceedsStock
                                            ? 'font-semibold text-destructive'
                                            : 'text-success'
                                    }
                                >
                                    Disponible {available}
                                </p>
                                <p
                                    className={
                                        finalAvailable < 0
                                            ? 'font-semibold text-destructive'
                                            : 'text-success'
                                    }
                                >
                                    Después {finalAvailable}
                                </p>
                            </div>
                            <div className="h-9 flex items-center justify-end font-semibold text-sm">
                                {money(item.quantity * item.unit_price)}
                            </div>
                            <div className="flex h-9 items-center justify-end">
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-sm"
                                    disabled={items.length <= 1}
                                    onClick={() => removeItem(index)}
                                >
                                    <Trash2 className="h-3.5 w-3.5 text-destructive" />
                                </Button>
                            </div>
                        </div>
                    );
                })}
            </div>

            {errors?.items && (
                <p className="text-xs text-destructive font-medium">{errors.items}</p>
            )}
            {!warehouseId && (
                <p className="text-xs text-muted-foreground">
                    Selecciona un almacén para ver stock disponible, reservado y disponible final.
                </p>
            )}
        </div>
    );
}
