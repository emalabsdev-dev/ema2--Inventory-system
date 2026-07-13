import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import StockCountItemsTable from '@/components/stock-counts/StockCountItemsTable';
import {
    createStockCount,
    fetchStockCount,
    updateStockCount,
    type StockCountFormData,
    type StockCountItemForm,
} from '@/lib/api/stockCounts';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchWarehouseProducts } from '@/lib/api/warehouseProducts';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';
import { ArrowLeft, ClipboardList } from 'lucide-react';

const schema = z.object({
    warehouse_id: z.string().min(1, 'El almacén es requerido'),
    status: z.string().min(1),
    notes: z.string().optional(),
});
type Values = z.infer<typeof schema>;

export default function StockCountFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    const [items, setItems] = useState<StockCountItemForm[]>([
        { warehouse_product_id: '', product_id: '', counted_quantity: 0 },
    ]);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Conteo Físico - InventoryPro'
            : 'Nuevo Conteo Físico - InventoryPro';
    }, [isEdit]);
    const { data: stockCount } = useQuery({
        queryKey: ['stock-count', id],
        queryFn: () => fetchStockCount(id!),
        enabled: isEdit,
    });
    const { data: warehousesData } = useQuery({
        queryKey: ['warehouses', { per_page: 200, status: 'active' }],
        queryFn: () =>
            fetchWarehouses({ per_page: 200, status: 'active', sort_by: 'name', sort_dir: 'asc' }),
    });
    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<Values>({
        resolver: zodResolver(schema),
        defaultValues: { warehouse_id: '', status: 'draft', notes: '' },
    });
    const warehouseId = watch('warehouse_id');
    const { data: stocksData } = useQuery({
        queryKey: ['warehouse-products', { warehouse_id: warehouseId, per_page: 500 }],
        queryFn: () => fetchWarehouseProducts({ warehouse_id: warehouseId, per_page: 500 }),
        enabled: Boolean(warehouseId),
    });
    const stocks = useMemo(() => stocksData?.data ?? [], [stocksData?.data]);
    const warehouses = warehousesData?.data ?? [];
    const isAdjusted = stockCount?.status === 'adjusted';
    useEffect(() => {
        if (!stockCount) return;
        reset({
            warehouse_id: stockCount.warehouse_id,
            status: stockCount.status,
            notes: stockCount.notes ?? '',
        });
        setItems(
            stockCount.items?.map((item) => ({
                warehouse_product_id: item.warehouse_product_id,
                product_id: item.product_id,
                counted_quantity: item.counted_quantity,
            })) ?? [{ warehouse_product_id: '', product_id: '', counted_quantity: 0 }],
        );
    }, [stockCount, reset]);
    const stockError = useMemo(() => {
        const ids = items.map((item) => item.warehouse_product_id).filter(Boolean);
        const productIds = items.map((item) => item.product_id).filter(Boolean);
        if (items.length === 0) return 'No se permiten conteos vacíos.';
        if (new Set(ids).size !== ids.length || new Set(productIds).size !== productIds.length)
            return 'No se permiten productos repetidos.';
        for (const item of items) {
            if (!item.warehouse_product_id || !item.product_id)
                return 'Debes seleccionar productos.';
            if (item.counted_quantity < 0) return 'Las cantidades no pueden ser negativas.';
            const stock = stocks.find((row) => row.id === item.warehouse_product_id);
            if (!stock || stock.product_id !== item.product_id)
                return 'El producto seleccionado no existe en el almacén.';
        }
        return null;
    }, [items, stocks]);
    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['stock-counts'] });
        queryClient.invalidateQueries({ queryKey: ['stock-count', id] });
        queryClient.invalidateQueries({ queryKey: ['stock-count-stats'] });
    };
    const createMutation = useMutation({
        mutationFn: createStockCount,
        onSuccess: () => {
            invalidate();
            toast({ variant: 'success', title: 'Conteo físico creado' });
            navigate('/stock-counts');
        },
        onError: (err) => setError(parseError(err, 'Error al crear conteo físico')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: StockCountFormData) => updateStockCount(id!, data),
        onSuccess: () => {
            invalidate();
            toast({ variant: 'success', title: 'Conteo físico actualizado' });
            navigate('/stock-counts');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar conteo físico')),
    });
    const onSubmit = (data: Values) => {
        setError(null);
        if (isAdjusted) {
            setError('Un conteo ajustado no puede editarse.');
            return;
        }
        if (stockError) {
            setError(stockError);
            return;
        }
        const payload: StockCountFormData = { ...data, notes: data.notes || null, items };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };
    const isSaving = isSubmitting || createMutation.isPending || updateMutation.isPending;
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/stock-counts')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Conteo Físico' : 'Nuevo Conteo Físico'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Inventario físico completo por almacén
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <ClipboardList className="h-5 w-5" />
                        {isEdit ? 'Editar' : 'Crear'} Conteo
                    </CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div className="space-y-2">
                                <Label>Almacén</Label>
                                <Select
                                    disabled={isAdjusted}
                                    options={[
                                        { value: '', label: 'Seleccionar almacén' },
                                        ...warehouses.map((warehouse) => ({
                                            value: warehouse.id,
                                            label: warehouse.name,
                                        })),
                                    ]}
                                    {...register('warehouse_id')}
                                />
                                {errors.warehouse_id && (
                                    <p className="text-xs text-destructive font-medium">
                                        {errors.warehouse_id.message}
                                    </p>
                                )}
                            </div>
                            <div className="space-y-2">
                                <Label>Estado</Label>
                                <Select
                                    disabled={isAdjusted}
                                    options={[
                                        { value: 'draft', label: 'Borrador' },
                                        { value: 'counting', label: 'En conteo' },
                                        { value: 'completed', label: 'Completado' },
                                        { value: 'cancelled', label: 'Cancelado' },
                                    ]}
                                    {...register('status')}
                                />
                            </div>
                        </div>
                        <StockCountItemsTable
                            items={items}
                            stocks={stocks}
                            onChange={setItems}
                            error={stockError}
                            disabled={isAdjusted || !warehouseId}
                        />
                        <div className="space-y-2">
                            <Label>Notas</Label>
                            <textarea
                                disabled={isAdjusted}
                                {...register('notes')}
                                rows={4}
                                className="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm disabled:opacity-60"
                                placeholder="Observaciones del conteo físico"
                            />
                        </div>
                        <div className="flex justify-end gap-3">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/stock-counts')}
                            >
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={isSaving || isAdjusted}>
                                {isSaving ? 'Guardando...' : 'Guardar'}
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}
