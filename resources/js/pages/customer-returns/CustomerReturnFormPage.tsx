import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import ReturnItemsTable, {
    type ReturnItemForm,
    type SourceItem,
} from '@/components/returns/ReturnItemsTable';
import {
    createCustomerReturn,
    fetchCustomerReturn,
    updateCustomerReturn,
    type CustomerReturnFormData,
} from '@/lib/api/customerReturns';
import { fetchSales } from '@/lib/api/sales';
import { fetchWarehouseProducts } from '@/lib/api/warehouseProducts';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft } from 'lucide-react';

const schema = z.object({
    sale_id: z.string().min(1, 'La venta es requerida'),
    warehouse_id: z.string().min(1, 'El almacén es requerido'),
    status: z.string().min(1),
    reason: z.string().optional(),
    notes: z.string().optional(),
});
type Values = z.infer<typeof schema>;

export default function CustomerReturnFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    const [items, setItems] = useState<ReturnItemForm[]>([
        { source_item_id: '', product_id: '', quantity: 1, reason: '' },
    ]);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Devolución Cliente - InventoryPro'
            : 'Nueva Devolución Cliente - InventoryPro';
    }, [isEdit]);
    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<Values>({
        resolver: zodResolver(schema),
        defaultValues: { sale_id: '', warehouse_id: '', status: 'draft', reason: '', notes: '' },
    });
    const saleId = watch('sale_id');
    const warehouseId = watch('warehouse_id');
    const { data: returnsData } = useQuery({
        queryKey: ['customer-return', id],
        queryFn: () => fetchCustomerReturn(id!),
        enabled: isEdit,
    });
    const { data: salesData } = useQuery({
        queryKey: ['sales', { per_page: 300 }],
        queryFn: () => fetchSales({ per_page: 300, sort_by: 'sale_date', sort_dir: 'desc' }),
    });
    const selectedSale = salesData?.data.find((sale) => sale.id === saleId);
    const { data: stocksData } = useQuery({
        queryKey: ['warehouse-products', { warehouse_id: warehouseId, per_page: 500 }],
        queryFn: () => fetchWarehouseProducts({ warehouse_id: warehouseId, per_page: 500 }),
        enabled: Boolean(warehouseId),
    });
    const sourceItems: SourceItem[] = useMemo(
        () =>
            (selectedSale?.items ?? [])
                .filter((item) => item.product_id)
                .map((item) => ({
                    id: item.id!,
                    product_id: item.product_id,
                    product_name: item.product_name,
                    sku: item.sku,
                    quantity: item.quantity,
                    available: item.quantity,
                    stock:
                        stocksData?.data.find((stock) => stock.product_id === item.product_id)
                            ?.quantity ?? 0,
                })),
        [selectedSale, stocksData?.data],
    );
    useEffect(() => {
        if (!returnsData) return;
        reset({
            sale_id: returnsData.sale_id,
            warehouse_id: returnsData.warehouse_id,
            status: returnsData.status,
            reason: returnsData.reason ?? '',
            notes: returnsData.notes ?? '',
        });
        setItems(
            returnsData.items?.map((item) => ({
                source_item_id: item.sale_item_id,
                product_id: item.product_id,
                quantity: item.quantity,
                reason: item.reason ?? '',
            })) ?? [{ source_item_id: '', product_id: '', quantity: 1, reason: '' }],
        );
    }, [returnsData, reset]);
    const formError = useMemo(() => {
        const ids = items.map((item) => item.source_item_id).filter(Boolean);
        if (new Set(ids).size !== ids.length) return 'No se permiten productos repetidos.';
        for (const item of items) {
            const source = sourceItems.find((row) => row.id === item.source_item_id);
            if (!source) return 'Debes seleccionar productos.';
            if (item.quantity > source.available)
                return 'No se puede devolver más cantidad que la vendida.';
        }
        return null;
    }, [items, sourceItems]);
    const mutationOptions = {
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['customer-returns'] });
            queryClient.invalidateQueries({ queryKey: ['customer-return-stats'] });
            navigate('/customer-returns');
        },
        onError: (err: unknown) => setError(parseError(err, 'Error al guardar devolución')),
    };
    const createMutation = useMutation({ mutationFn: createCustomerReturn, ...mutationOptions });
    const updateMutation = useMutation({
        mutationFn: (data: CustomerReturnFormData) => updateCustomerReturn(id!, data),
        ...mutationOptions,
    });
    const onSubmit = (data: Values) => {
        setError(null);
        if (formError) {
            setError(formError);
            return;
        }
        const payload: CustomerReturnFormData = {
            ...data,
            reason: data.reason || null,
            notes: data.notes || null,
            items: items.map((item) => ({
                sale_item_id: item.source_item_id,
                product_id: item.product_id,
                quantity: item.quantity,
                reason: item.reason || null,
            })),
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };
    const isSaving = isSubmitting || createMutation.isPending || updateMutation.isPending;
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/customer-returns')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Devolución Cliente' : 'Nueva Devolución Cliente'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Registra retornos sobre ventas existentes
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Datos de la devolución</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div className="space-y-2">
                                <Label>Venta</Label>
                                <Select
                                    options={[
                                        { value: '', label: 'Seleccionar venta' },
                                        ...(salesData?.data ?? []).map((sale) => ({
                                            value: sale.id,
                                            label: sale.invoice_number,
                                        })),
                                    ]}
                                    {...register('sale_id')}
                                />
                                {errors.sale_id && (
                                    <p className="text-xs text-destructive">
                                        {errors.sale_id.message}
                                    </p>
                                )}
                            </div>
                            <div className="space-y-2">
                                <Label>Almacén</Label>
                                <Select
                                    options={[
                                        { value: '', label: 'Seleccionar almacén' },
                                        ...(selectedSale?.warehouse
                                            ? [
                                                  {
                                                      value: selectedSale.warehouse_id!,
                                                      label: selectedSale.warehouse.name,
                                                  },
                                              ]
                                            : []),
                                    ]}
                                    {...register('warehouse_id')}
                                />
                            </div>
                            <div className="space-y-2">
                                <Label>Estado</Label>
                                <Select
                                    options={[
                                        { value: 'draft', label: 'Borrador' },
                                        { value: 'approved', label: 'Aprobada' },
                                        { value: 'completed', label: 'Completada' },
                                        { value: 'cancelled', label: 'Cancelada' },
                                    ]}
                                    {...register('status')}
                                />
                            </div>
                        </div>
                        <ReturnItemsTable
                            items={items}
                            sourceItems={sourceItems}
                            onChange={setItems}
                        />
                        {formError && (
                            <p className="text-sm text-destructive font-medium">{formError}</p>
                        )}
                        <div className="space-y-2">
                            <Label>Motivo</Label>
                            <input
                                className="h-10 w-full rounded-lg border border-input bg-background px-3 text-sm"
                                {...register('reason')}
                            />
                        </div>
                        <div className="space-y-2">
                            <Label>Observaciones</Label>
                            <textarea
                                className="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                                rows={4}
                                {...register('notes')}
                            />
                        </div>
                        <div className="flex justify-end gap-3">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/customer-returns')}
                            >
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={isSaving || Boolean(formError)}>
                                {isSaving ? 'Guardando...' : 'Guardar'}
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}
