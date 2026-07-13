import { useEffect, useState, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Select } from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import ErrorAlert from '@/components/shared/ErrorAlert';
import PurchaseItemsTable from '@/components/purchases/PurchaseItemsTable';
import PurchaseTotals from '@/components/purchases/PurchaseTotals';
import {
    fetchPurchase,
    createPurchase,
    updatePurchase,
    type PurchaseFormData,
    type PurchaseItemForm,
} from '@/lib/api/purchases';
import { fetchSuppliers } from '@/lib/api/suppliers';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchProducts } from '@/lib/api/products';
import { parseError } from '@/lib/errorParser';
import {
    ArrowLeft,
    Building2,
    Calendar,
    FileText,
    Truck,
    Percent,
    DollarSign,
    Warehouse,
} from 'lucide-react';
import { toast } from '@/components/ui/toast';

const purchaseSchema = z.object({
    supplier_id: z.string().min(1, 'El proveedor es requerido'),
    warehouse_id: z.string().optional(),
    order_date: z.string().min(1, 'La fecha es requerida'),
    expected_date: z.string().optional(),
    currency: z.string().min(1),
    payment_method: z.string().min(1, 'El método de pago es requerido'),
    payment_status: z.string().min(1),
    status: z.string().min(1),
    notes: z.string().optional(),
    tax_percentage: z.coerce.number().min(0).max(100),
    discount_percentage: z.coerce.number().min(0).max(100),
    shipping_cost: z.coerce.number().min(0),
});

type PurchaseFormInput = z.input<typeof purchaseSchema>;
type PurchaseFormValues = z.output<typeof purchaseSchema>;

export default function PurchaseFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Orden de Compra - InventoryPro'
            : 'Nueva Orden de Compra - InventoryPro';
    }, [isEdit]);
    const [error, setError] = useState<string | null>(null);

    const { data: suppliersData } = useQuery({
        queryKey: ['suppliers', { per_page: 200 }],
        queryFn: () => fetchSuppliers({ per_page: 200 }),
    });

    const suppliers = suppliersData?.data ?? [];

    const { data: warehousesData } = useQuery({
        queryKey: ['warehouses', { per_page: 200, status: 'active' }],
        queryFn: () =>
            fetchWarehouses({ per_page: 200, status: 'active', sort_by: 'name', sort_dir: 'asc' }),
    });

    const { data: productsData } = useQuery({
        queryKey: ['products', { per_page: 300 }],
        queryFn: () => fetchProducts({ per_page: 300, sort_by: 'name', sort_dir: 'asc' }),
    });

    const warehouses = warehousesData?.data ?? [];
    const products = productsData?.data ?? [];

    const { data: order } = useQuery({
        queryKey: ['purchase', id],
        queryFn: () => fetchPurchase(id!),
        enabled: isEdit,
    });

    const [items, setItems] = useState<PurchaseItemForm[]>([]);

    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<PurchaseFormInput, unknown, PurchaseFormValues>({
        resolver: zodResolver(purchaseSchema),
        defaultValues: {
            supplier_id: '',
            warehouse_id: '',
            order_date: new Date().toISOString().split('T')[0],
            expected_date: '',
            currency: 'USD',
            payment_method: 'bank_transfer',
            payment_status: 'draft',
            status: 'draft',
            notes: '',
            tax_percentage: 0,
            discount_percentage: 0,
            shipping_cost: 0,
        },
    });

    const taxPct = Number(watch('tax_percentage') || 0);
    const discountPct = Number(watch('discount_percentage') || 0);
    const shippingCost = Number(watch('shipping_cost') || 0);

    const { subtotal, taxAmount, discountAmount, total } = useMemo(() => {
        const sub = items.reduce((sum, item) => sum + item.quantity * item.unit_cost, 0);
        const tax = sub * (taxPct / 100);
        const disc = sub * (discountPct / 100);
        return {
            subtotal: sub,
            taxAmount: tax,
            discountAmount: disc,
            total: sub + tax - disc + shippingCost,
        };
    }, [items, taxPct, discountPct, shippingCost]);

    useEffect(() => {
        if (order) {
            reset({
                supplier_id: order.supplier_id,
                warehouse_id: order.warehouse_id ?? '',
                order_date: order.order_date,
                expected_date: order.expected_date ?? '',
                currency: order.currency,
                payment_method: order.payment_method,
                payment_status: order.payment_status,
                status: order.status,
                notes: order.notes ?? '',
                tax_percentage: order.tax_percentage,
                discount_percentage: order.discount_percentage,
                shipping_cost: order.shipping_cost,
            });
            setItems(
                order.items?.map((i) => ({
                    product_id: i.product_id ?? null,
                    product_name: i.product_name,
                    sku: i.sku ?? '',
                    quantity: i.quantity,
                    unit_cost: i.unit_cost,
                })) ?? [],
            );
        } else if (!isEdit) {
            setItems([{ product_id: null, product_name: '', sku: '', quantity: 1, unit_cost: 0 }]);
        }
    }, [order, reset, isEdit]);

    const createMutation = useMutation({
        mutationFn: (data: PurchaseFormData) => createPurchase(data),
        onSuccess: (purchase) => {
            queryClient.invalidateQueries({ queryKey: ['purchases'] });
            queryClient.invalidateQueries({ queryKey: ['purchase-stats'] });
            toast({
                variant: 'success',
                title: purchase.inventory_processed_at
                    ? 'Orden creada e inventario actualizado'
                    : 'Orden de compra creada exitosamente',
            });
            navigate('/purchases');
        },
        onError: (err) => setError(parseError(err, 'Error al crear orden')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<PurchaseFormData>) => updatePurchase(id!, data),
        onSuccess: (purchase) => {
            queryClient.invalidateQueries({ queryKey: ['purchases'] });
            queryClient.invalidateQueries({ queryKey: ['purchase', id] });
            queryClient.invalidateQueries({ queryKey: ['purchase-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            toast({
                variant: 'success',
                title: purchase.inventory_processed_at
                    ? 'Orden recibida e inventario actualizado'
                    : 'Orden actualizada exitosamente',
            });
            navigate('/purchases');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar orden')),
    });

    const onSubmit = async (data: PurchaseFormValues) => {
        setError(null);

        if (items.length === 0 || items.some((i) => !i.product_id)) {
            setError('Debes agregar al menos un producto del catálogo.');
            return;
        }

        if (['partial_received', 'received'].includes(data.status) && !data.warehouse_id) {
            setError('Debes seleccionar un almacén destino para recibir la compra.');
            return;
        }

        const payload: PurchaseFormData = {
            supplier_id: data.supplier_id,
            warehouse_id: data.warehouse_id || null,
            order_date: data.order_date,
            expected_date: data.expected_date || undefined,
            currency: data.currency,
            payment_method: data.payment_method,
            payment_status: data.payment_status,
            status: data.status,
            notes: data.notes || undefined,
            tax_percentage: taxPct,
            discount_percentage: discountPct,
            shipping_cost: shippingCost,
            items,
        };

        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/purchases')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Orden de Compra' : 'Nueva Orden de Compra'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos de la orden'
                            : 'Crea una nueva orden de compra'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Orden de Compra</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />

                        {/* Order Info */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Building2 className="h-4 w-4 text-muted-foreground" />
                                Información de la Orden
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="supplier_id">Proveedor *</Label>
                                    <div className="relative">
                                        <Building2 className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <select
                                            id="supplier_id"
                                            className="flex h-10 w-full rounded-lg border border-input bg-background px-3 py-2 pl-9 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                            {...register('supplier_id', {
                                                required: 'El proveedor es requerido',
                                            })}
                                        >
                                            <option value="">Seleccionar proveedor...</option>
                                            {suppliers.map((s) => (
                                                <option key={s.id} value={s.id}>
                                                    {s.company_name}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                    {errors.supplier_id && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.supplier_id.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="warehouse_id">Almacén Destino</Label>
                                    <div className="relative">
                                        <Warehouse className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <select
                                            id="warehouse_id"
                                            className="flex h-10 w-full rounded-lg border border-input bg-background px-3 py-2 pl-9 text-sm"
                                            {...register('warehouse_id')}
                                        >
                                            <option value="">Seleccionar almacén...</option>
                                            {warehouses.map((warehouse) => (
                                                <option key={warehouse.id} value={warehouse.id}>
                                                    {warehouse.name} ({warehouse.code})
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                    {errors.warehouse_id && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.warehouse_id.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="order_date">Fecha de Orden *</Label>
                                    <div className="relative">
                                        <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="order_date"
                                            type="date"
                                            className="pl-9"
                                            {...register('order_date', {
                                                required: 'La fecha es requerida',
                                            })}
                                        />
                                    </div>
                                    {errors.order_date && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.order_date.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="expected_date">Fecha Estimada</Label>
                                    <div className="relative">
                                        <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="expected_date"
                                            type="date"
                                            className="pl-9"
                                            {...register('expected_date')}
                                        />
                                    </div>
                                </div>
                            </div>
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                                <div className="space-y-2">
                                    <Label htmlFor="currency">Moneda</Label>
                                    <Select
                                        id="currency"
                                        options={[
                                            { value: 'USD', label: 'USD - Dólar' },
                                            { value: 'PEN', label: 'PEN - Sol' },
                                            { value: 'EUR', label: 'EUR - Euro' },
                                        ]}
                                        {...register('currency')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="payment_status">Estado de Pago</Label>
                                    <Select
                                        id="payment_status"
                                        options={[
                                            { value: 'draft', label: 'Borrador' },
                                            { value: 'pending', label: 'Pendiente' },
                                            { value: 'paid', label: 'Pagado' },
                                            { value: 'overdue', label: 'Vencido' },
                                        ]}
                                        {...register('payment_status')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="payment_method">Método de Pago</Label>
                                    <Select
                                        id="payment_method"
                                        options={[
                                            {
                                                value: 'bank_transfer',
                                                label: 'Transferencia Bancaria',
                                            },
                                            { value: 'credit_card', label: 'Tarjeta de Crédito' },
                                            { value: 'cash', label: 'Efectivo' },
                                            {
                                                value: 'supplier_credit',
                                                label: 'Crédito Proveedor',
                                            },
                                        ]}
                                        {...register('payment_method')}
                                    />
                                    {errors.payment_method && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.payment_method.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="status">Estado</Label>
                                    <Select
                                        id="status"
                                        options={[
                                            { value: 'draft', label: 'Borrador' },
                                            { value: 'approved', label: 'Aprobada' },
                                            { value: 'ordered', label: 'Ordenada' },
                                            { value: 'sent', label: 'Enviado' },
                                            {
                                                value: 'partial_received',
                                                label: 'Parcialmente recibida',
                                            },
                                            { value: 'received', label: 'Recibido' },
                                            { value: 'cancelled', label: 'Cancelado' },
                                        ]}
                                        {...register('status')}
                                    />
                                </div>
                            </div>
                        </div>

                        {/* Products */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Truck className="h-4 w-4 text-muted-foreground" />
                                Productos
                            </h3>
                            <PurchaseItemsTable
                                items={items}
                                onChange={setItems}
                                products={products}
                            />
                        </div>

                        {/* Totals */}
                        <div className="space-y-4">
                            <h3 className="text-sm font-semibold text-foreground flex items-center gap-2">
                                <DollarSign className="h-4 w-4 text-muted-foreground" />
                                Totales
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="tax_percentage">IVA (%)</Label>
                                    <div className="relative">
                                        <Percent className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="tax_percentage"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                            className="pl-9"
                                            {...register('tax_percentage')}
                                        />
                                    </div>
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="discount_percentage">Descuento (%)</Label>
                                    <div className="relative">
                                        <Percent className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="discount_percentage"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                            className="pl-9"
                                            {...register('discount_percentage')}
                                        />
                                    </div>
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="shipping_cost">Costo de Envío</Label>
                                    <div className="relative">
                                        <DollarSign className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="shipping_cost"
                                            type="number"
                                            min="0"
                                            step="0.01"
                                            className="pl-9"
                                            {...register('shipping_cost')}
                                        />
                                    </div>
                                </div>
                            </div>

                            <PurchaseTotals
                                subtotal={subtotal}
                                taxPercentage={taxPct}
                                taxAmount={taxAmount}
                                discountPercentage={discountPct}
                                discountAmount={discountAmount}
                                shippingCost={shippingCost}
                                total={total}
                            />
                        </div>

                        {/* Notes */}
                        <div className="space-y-2">
                            <Label htmlFor="notes">Observaciones</Label>
                            <div className="relative">
                                <FileText className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                <textarea
                                    id="notes"
                                    rows={3}
                                    className="flex w-full rounded-lg border border-input bg-background px-3 py-2 pl-9 text-sm ring-offset-background placeholder:text-muted-foreground/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 resize-none"
                                    {...register('notes')}
                                />
                            </div>
                        </div>

                        {/* Actions */}
                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear orden'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/purchases')}
                            >
                                Cancelar
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}
