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
import TransferItemsTable from '@/components/transfers/TransferItemsTable';
import {
    createTransfer,
    fetchTransfer,
    updateTransfer,
    type TransferFormData,
    type TransferItemForm,
} from '@/lib/api/transfers';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchWarehouseProducts } from '@/lib/api/warehouseProducts';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';
import { ArrowLeft, Warehouse } from 'lucide-react';

const schema = z
    .object({
        origin_warehouse_id: z.string().min(1, 'El almacén origen es requerido'),
        destination_warehouse_id: z.string().min(1, 'El almacén destino es requerido'),
        status: z.string().min(1),
        notes: z.string().optional(),
    })
    .refine((data) => data.origin_warehouse_id !== data.destination_warehouse_id, {
        message: 'El origen y destino deben ser diferentes.',
        path: ['destination_warehouse_id'],
    });
type Values = z.infer<typeof schema>;

export default function TransferFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    const [items, setItems] = useState<TransferItemForm[]>([{ product_id: '', quantity: 1 }]);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Transferencia - InventoryPro'
            : 'Nueva Transferencia - InventoryPro';
    }, [isEdit]);
    const { data: transfer } = useQuery({
        queryKey: ['transfer', id],
        queryFn: () => fetchTransfer(id!),
        enabled: isEdit,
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
    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<Values>({
        resolver: zodResolver(schema),
        defaultValues: {
            origin_warehouse_id: '',
            destination_warehouse_id: '',
            status: 'draft',
            notes: '',
        },
    });
    const originWarehouseId = watch('origin_warehouse_id');
    const destinationWarehouseId = watch('destination_warehouse_id');
    const { data: originStocksData } = useQuery({
        queryKey: ['warehouse-products', { warehouse_id: originWarehouseId, per_page: 500 }],
        queryFn: () => fetchWarehouseProducts({ warehouse_id: originWarehouseId, per_page: 500 }),
        enabled: Boolean(originWarehouseId),
    });
    const { data: destinationStocksData } = useQuery({
        queryKey: ['warehouse-products', { warehouse_id: destinationWarehouseId, per_page: 500 }],
        queryFn: () =>
            fetchWarehouseProducts({ warehouse_id: destinationWarehouseId, per_page: 500 }),
        enabled: Boolean(destinationWarehouseId),
    });
    const originStocks = useMemo(() => originStocksData?.data ?? [], [originStocksData?.data]);
    const destinationStocks = useMemo(
        () => destinationStocksData?.data ?? [],
        [destinationStocksData?.data],
    );
    const products = productsData?.data ?? [];
    const warehouses = warehousesData?.data ?? [];
    useEffect(() => {
        if (!transfer) return;
        reset({
            origin_warehouse_id: transfer.origin_warehouse_id,
            destination_warehouse_id: transfer.destination_warehouse_id,
            status: transfer.status,
            notes: transfer.notes ?? '',
        });
        setItems(
            transfer.items?.map((item) => ({
                product_id: item.product_id,
                quantity: item.quantity,
            })) ?? [{ product_id: '', quantity: 1 }],
        );
    }, [transfer, reset]);
    const stockError = useMemo(() => {
        const ids = items.map((item) => item.product_id).filter(Boolean);
        if (new Set(ids).size !== ids.length) return 'No se permiten productos repetidos.';
        for (const item of items) {
            if (!item.product_id) return 'Debes seleccionar productos.';
            const stock = originStocks.find((row) => row.product_id === item.product_id);
            if (!stock || item.quantity > stock.available_quantity)
                return 'No existe stock suficiente para completar la transferencia.';
        }
        return null;
    }, [items, originStocks]);
    const createMutation = useMutation({
        mutationFn: createTransfer,
        onSuccess: (created) => {
            queryClient.invalidateQueries({ queryKey: ['transfers'] });
            queryClient.invalidateQueries({ queryKey: ['transfer-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            toast({
                variant: 'success',
                title: created.inventory_processed_at
                    ? 'Transferencia creada e inventario actualizado'
                    : 'Transferencia creada',
            });
            navigate('/transfers');
        },
        onError: (err) => setError(parseError(err, 'Error al crear transferencia')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: TransferFormData) => updateTransfer(id!, data),
        onSuccess: (updated) => {
            queryClient.invalidateQueries({ queryKey: ['transfers'] });
            queryClient.invalidateQueries({ queryKey: ['transfer', id] });
            queryClient.invalidateQueries({ queryKey: ['transfer-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            toast({
                variant: 'success',
                title: updated.inventory_processed_at
                    ? 'Transferencia completada e inventario actualizado'
                    : 'Transferencia actualizada',
            });
            navigate('/transfers');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar transferencia')),
    });
    const onSubmit = (data: Values) => {
        setError(null);
        if (stockError) {
            setError(stockError);
            return;
        }
        const payload: TransferFormData = { ...data, notes: data.notes || null, items };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };
    const isSaving = isSubmitting || createMutation.isPending || updateMutation.isPending;
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/transfers')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Transferencia' : 'Nueva Transferencia'}
                    </h1>
                    <p className="text-muted-foreground text-sm">Traslada stock entre almacenes</p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Transferencia</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div className="space-y-2">
                                <Label>Almacén origen</Label>
                                <Select
                                    options={[
                                        { value: '', label: 'Seleccionar origen' },
                                        ...warehouses.map((warehouse) => ({
                                            value: warehouse.id,
                                            label: warehouse.name,
                                        })),
                                    ]}
                                    {...register('origin_warehouse_id')}
                                />
                                {errors.origin_warehouse_id && (
                                    <p className="text-xs text-destructive font-medium">
                                        {errors.origin_warehouse_id.message}
                                    </p>
                                )}
                            </div>
                            <div className="space-y-2">
                                <Label>Almacén destino</Label>
                                <Select
                                    options={[
                                        { value: '', label: 'Seleccionar destino' },
                                        ...warehouses.map((warehouse) => ({
                                            value: warehouse.id,
                                            label: warehouse.name,
                                        })),
                                    ]}
                                    {...register('destination_warehouse_id')}
                                />
                                {errors.destination_warehouse_id && (
                                    <p className="text-xs text-destructive font-medium">
                                        {errors.destination_warehouse_id.message}
                                    </p>
                                )}
                            </div>
                            <div className="space-y-2">
                                <Label>Estado</Label>
                                <Select
                                    options={[
                                        { value: 'draft', label: 'Borrador' },
                                        { value: 'approved', label: 'Aprobada' },
                                        { value: 'in_transit', label: 'En tránsito' },
                                        { value: 'completed', label: 'Completada' },
                                        { value: 'cancelled', label: 'Cancelada' },
                                    ]}
                                    {...register('status')}
                                />
                            </div>
                        </div>
                        <TransferItemsTable
                            items={items}
                            products={products}
                            originStocks={originStocks}
                            destinationStocks={destinationStocks}
                            onChange={setItems}
                            error={stockError}
                        />
                        <div className="space-y-2">
                            <Label>Notas</Label>
                            <textarea
                                {...register('notes')}
                                className="min-h-[90px] w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div className="flex justify-end gap-3 pt-4 border-t border-border/50">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/transfers')}
                            >
                                Cancelar
                            </Button>
                            <Button type="submit" disabled={isSaving || Boolean(stockError)}>
                                <Warehouse className="h-4 w-4" />
                                {isSaving ? 'Guardando...' : 'Guardar Transferencia'}
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}
