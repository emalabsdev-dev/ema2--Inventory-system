import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import SaleItemsTable from '@/components/sales/SaleItemsTable';
import { toast } from '@/components/ui/toast';
import { fetchClients } from '@/lib/api/clients';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchWarehouseProducts } from '@/lib/api/warehouseProducts';
import {
    createSale,
    fetchSale,
    updateSale,
    type SaleFormData,
    type SaleItemForm,
} from '@/lib/api/sales';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft, Calendar, DollarSign, FileText, Percent, User, Warehouse } from 'lucide-react';

const schema = z.object({
    client_id: z.string().optional(),
    warehouse_id: z.string().optional(),
    sale_date: z.string().min(1, 'La fecha es requerida'),
    due_date: z.string().optional(),
    currency: z.string().min(1),
    payment_method: z.string().min(1),
    payment_status: z.string().min(1),
    status: z.string().min(1),
    notes: z.string().optional(),
    tax_percentage: z.coerce.number().min(0).max(100),
    discount_percentage: z.coerce.number().min(0).max(100),
});

type ValuesInput = z.input<typeof schema>;
type Values = z.output<typeof schema>;

export default function SaleFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    const [items, setItems] = useState<SaleItemForm[]>([
        { product_id: null, product_name: '', sku: '', quantity: 1, unit_price: 0 },
    ]);

    useEffect(() => {
        document.title = isEdit ? 'Editar Venta - InventoryPro' : 'Nueva Venta - InventoryPro';
    }, [isEdit]);

    const { data: clientsData } = useQuery({
        queryKey: ['clients', { per_page: 300 }],
        queryFn: () => fetchClients({ per_page: 300 }),
    });
    const { data: warehousesData } = useQuery({
        queryKey: ['warehouses', { per_page: 200, status: 'active' }],
        queryFn: () =>
            fetchWarehouses({ per_page: 200, status: 'active', sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: productsData } = useQuery({
        queryKey: ['products', { per_page: 300 }],
        queryFn: () => fetchProducts({ per_page: 300, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: sale } = useQuery({
        queryKey: ['sale', id],
        queryFn: () => fetchSale(id!),
        enabled: isEdit,
    });

    const clients = clientsData?.data ?? [];
    const warehouses = warehousesData?.data ?? [];
    const products = productsData?.data ?? [];

    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<ValuesInput, unknown, Values>({
        resolver: zodResolver(schema),
        defaultValues: {
            client_id: '',
            warehouse_id: '',
            sale_date: new Date().toISOString().split('T')[0],
            due_date: '',
            currency: 'USD',
            payment_method: 'cash',
            payment_status: 'pending',
            status: 'pending',
            notes: '',
            tax_percentage: 18,
            discount_percentage: 0,
        },
    });

    const warehouseId = watch('warehouse_id');
    const taxPct = Number(watch('tax_percentage') || 0);
    const discountPct = Number(watch('discount_percentage') || 0);
    const status = watch('status');

    const { data: stocksData } = useQuery({
        queryKey: ['warehouse-products', { warehouse_id: warehouseId, per_page: 500 }],
        queryFn: () => fetchWarehouseProducts({ warehouse_id: warehouseId, per_page: 500 }),
        enabled: Boolean(warehouseId),
    });

    const stocks = useMemo(() => stocksData?.data ?? [], [stocksData?.data]);

    useEffect(() => {
        if (!sale) return;
        reset({
            client_id: sale.client_id ?? '',
            warehouse_id: sale.warehouse_id ?? '',
            sale_date: sale.sale_date,
            due_date: sale.due_date ?? '',
            currency: sale.currency,
            payment_method: sale.payment_method,
            payment_status: sale.payment_status,
            status: sale.status,
            notes: sale.notes ?? '',
            tax_percentage: sale.tax_percentage,
            discount_percentage: sale.discount_percentage,
        });
        setItems(
            sale.items?.map((item) => ({
                product_id: item.product_id ?? null,
                product_name: item.product_name,
                sku: item.sku ?? '',
                quantity: item.quantity,
                unit_price: item.unit_price,
            })) ?? [{ product_id: null, product_name: '', sku: '', quantity: 1, unit_price: 0 }],
        );
    }, [sale, reset]);

    const totals = useMemo(() => {
        const subtotal = items.reduce((sum, item) => sum + item.quantity * item.unit_price, 0);
        const tax = subtotal * (taxPct / 100);
        const discount = subtotal * (discountPct / 100);
        return { subtotal, tax, discount, total: subtotal + tax - discount };
    }, [items, taxPct, discountPct]);

    const stockError = useMemo(() => {
        const needsStock = ['pending', 'approved', 'completed'].includes(status);
        if (!needsStock) return null;
        if (!warehouseId) return 'Debes seleccionar un almacén para reservar o completar la venta.';
        const totalsByProduct = items.reduce<Record<string, number>>((acc, item) => {
            if (item.product_id) acc[item.product_id] = (acc[item.product_id] ?? 0) + item.quantity;
            return acc;
        }, {});

        const reservationOffsets =
            sale?.reservation_status === 'reserved'
                ? (sale.items ?? []).reduce<Record<string, number>>((acc, item) => {
                      if (item.product_id)
                          acc[item.product_id] = (acc[item.product_id] ?? 0) + item.quantity;
                      return acc;
                  }, {})
                : {};

        for (const [productId, quantity] of Object.entries(totalsByProduct)) {
            const stock = stocks.find((item) => item.product_id === productId);
            const available =
                (stock?.available_quantity ?? 0) + (reservationOffsets[productId] ?? 0);
            if (!stock || quantity > available)
                return 'No existe stock suficiente para reservar o completar la venta.';
        }

        return null;
    }, [items, sale, status, stocks, warehouseId]);

    const reservationOffsets = useMemo(
        () =>
            sale?.reservation_status === 'reserved'
                ? (sale.items ?? []).reduce<Record<string, number>>((acc, item) => {
                      if (item.product_id)
                          acc[item.product_id] = (acc[item.product_id] ?? 0) + item.quantity;
                      return acc;
                  }, {})
                : {},
        [sale],
    );

    const createMutation = useMutation({
        mutationFn: createSale,
        onSuccess: (created) => {
            queryClient.invalidateQueries({ queryKey: ['sales'] });
            queryClient.invalidateQueries({ queryKey: ['sale-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            toast({
                variant: 'success',
                title: created.inventory_processed_at
                    ? 'Venta creada e inventario actualizado'
                    : 'Venta creada exitosamente',
            });
            navigate('/sales');
        },
        onError: (err) => setError(parseError(err, 'Error al crear venta')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: SaleFormData) => updateSale(id!, data),
        onSuccess: (updated) => {
            queryClient.invalidateQueries({ queryKey: ['sales'] });
            queryClient.invalidateQueries({ queryKey: ['sale', id] });
            queryClient.invalidateQueries({ queryKey: ['sale-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            toast({
                variant: 'success',
                title: updated.inventory_processed_at
                    ? 'Venta actualizada e inventario actualizado'
                    : 'Venta actualizada exitosamente',
            });
            navigate('/sales');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar venta')),
    });

    const onSubmit = (data: Values) => {
        setError(null);
        if (items.length === 0 || items.some((item) => !item.product_id)) {
            setError('Debes agregar al menos un producto del catálogo.');
            return;
        }
        if (stockError) {
            setError(stockError);
            return;
        }

        const payload: SaleFormData = {
            ...data,
            client_id: data.client_id || null,
            warehouse_id: data.warehouse_id || null,
            due_date: data.due_date || null,
            notes: data.notes || null,
            tax_percentage: taxPct,
            discount_percentage: discountPct,
            items,
        };

        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const isSaving = isSubmitting || createMutation.isPending || updateMutation.isPending;
    const disableSave = isSaving || Boolean(stockError);

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/sales')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Venta' : 'Nueva Venta'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Cotización, factura, pagos, descuentos e inventario
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Venta</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        {stockError && (
                            <ErrorAlert message={stockError} onClose={() => undefined} />
                        )}

                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <User className="h-4 w-4 text-muted-foreground" />
                                Información de la Venta
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div className="space-y-2">
                                    <Label>Cliente</Label>
                                    <Select
                                        options={[
                                            { value: '', label: 'Cliente general' },
                                            ...clients.map((client) => ({
                                                value: client.id,
                                                label: client.full_name || client.name,
                                            })),
                                        ]}
                                        {...register('client_id')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label>Almacén</Label>
                                    <Select
                                        options={[
                                            { value: '', label: 'Seleccionar almacén' },
                                            ...warehouses.map((warehouse) => ({
                                                value: warehouse.id,
                                                label: warehouse.name,
                                            })),
                                        ]}
                                        {...register('warehouse_id')}
                                    />
                                </div>
                                <Field label="Fecha" error={errors.sale_date?.message}>
                                    <Input
                                        type="date"
                                        className="pl-9"
                                        {...register('sale_date')}
                                    />
                                    <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <Field label="Vencimiento">
                                    <Input type="date" className="pl-9" {...register('due_date')} />
                                    <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <div className="space-y-2">
                                    <Label>Estado</Label>
                                    <Select
                                        options={[
                                            { value: 'draft', label: 'Borrador' },
                                            { value: 'quote', label: 'Cotización' },
                                            { value: 'pending', label: 'Pendiente' },
                                            { value: 'approved', label: 'Aprobada' },
                                            { value: 'completed', label: 'Completada' },
                                            { value: 'invoiced', label: 'Facturada' },
                                            { value: 'paid', label: 'Pagada' },
                                            { value: 'cancelled', label: 'Cancelada' },
                                            { value: 'refunded', label: 'Devuelta' },
                                        ]}
                                        {...register('status')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label>Pago</Label>
                                    <Select
                                        options={[
                                            { value: 'pending', label: 'Pendiente' },
                                            { value: 'paid', label: 'Pagado' },
                                            { value: 'overdue', label: 'Vencido' },
                                            { value: 'draft', label: 'Borrador' },
                                        ]}
                                        {...register('payment_status')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label>Método</Label>
                                    <Select
                                        options={[
                                            { value: 'cash', label: 'Efectivo' },
                                            { value: 'credit_card', label: 'Tarjeta' },
                                            { value: 'bank_transfer', label: 'Transferencia' },
                                        ]}
                                        {...register('payment_method')}
                                    />
                                </div>
                                <Field label="Moneda">
                                    <Input
                                        className="pl-9"
                                        maxLength={3}
                                        {...register('currency')}
                                    />
                                    <DollarSign className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                            </div>
                        </div>

                        <SaleItemsTable
                            items={items}
                            onChange={setItems}
                            products={products}
                            stocks={stocks}
                            warehouseId={warehouseId}
                            reservationOffsets={reservationOffsets}
                            errors={{ items: stockError ?? '' }}
                        />

                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Percent className="h-4 w-4 text-muted-foreground" />
                                Impuestos y Descuentos
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <Field label="IVA %">
                                    <Input
                                        type="number"
                                        min={0}
                                        max={100}
                                        step="0.01"
                                        {...register('tax_percentage')}
                                    />
                                </Field>
                                <Field label="Descuento %">
                                    <Input
                                        type="number"
                                        min={0}
                                        max={100}
                                        step="0.01"
                                        {...register('discount_percentage')}
                                    />
                                </Field>
                            </div>
                        </div>

                        <div className="space-y-2">
                            <Label>Notas</Label>
                            <div className="relative">
                                <FileText className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                <textarea
                                    {...register('notes')}
                                    className="min-h-[90px] w-full rounded-lg border border-input bg-background px-3 py-2 pl-9 text-sm"
                                />
                            </div>
                        </div>

                        <div className="rounded-lg bg-muted/30 border border-border/50 p-4 space-y-2">
                            <Row label="Subtotal" value={money(totals.subtotal)} />
                            <Row label={`IVA (${taxPct}%)`} value={money(totals.tax)} />
                            <Row
                                label={`Descuento (${discountPct}%)`}
                                value={`-${money(totals.discount)}`}
                                danger
                            />
                            <div className="flex justify-between border-t border-border/50 pt-3 font-bold">
                                <span>Total</span>
                                <span className="text-primary">{money(totals.total)}</span>
                            </div>
                        </div>

                        <div className="flex justify-end gap-3 pt-4 border-t border-border/50">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/sales')}
                            >
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={disableSave}>
                                <Warehouse className="h-4 w-4" />
                                {isSaving
                                    ? 'Guardando...'
                                    : isEdit
                                      ? 'Actualizar Venta'
                                      : 'Crear Venta'}
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}

function Field({
    label,
    error,
    children,
}: {
    label: string;
    error?: string;
    children: React.ReactNode;
}) {
    return (
        <div className="space-y-2">
            <Label>{label}</Label>
            <div className="relative">{children}</div>
            {error && <p className="text-xs text-destructive font-medium">{error}</p>}
        </div>
    );
}

function Row({ label, value, danger }: { label: string; value: string; danger?: boolean }) {
    return (
        <div className="flex justify-between text-sm">
            <span className="text-muted-foreground">{label}</span>
            <span className={danger ? 'font-medium text-destructive' : 'font-medium'}>{value}</span>
        </div>
    );
}
