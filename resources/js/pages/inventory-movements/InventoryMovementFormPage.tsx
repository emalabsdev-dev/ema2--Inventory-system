import { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { ArrowLeft, Boxes, FileText } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchWarehouseProducts } from '@/lib/api/warehouseProducts';
import {
    createInventoryMovement,
    type InventoryMovementFormData,
} from '@/lib/api/inventoryMovements';
import { movementTypeOptions } from '@/components/inventory-movements/InventoryMovementFilters';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';
import type { InventoryMovementType } from '@/types';

const allowedTypes = movementTypeOptions.filter((option) =>
    ['manual_entry', 'manual_exit', 'adjustment', 'initial_stock'].includes(option.value),
);
const schema = z.object({
    warehouse_id: z.string().min(1, 'Selecciona un almacén'),
    product_id: z.string().min(1, 'Selecciona un producto'),
    movement_type: z.enum(['manual_entry', 'manual_exit', 'adjustment', 'initial_stock']),
    quantity: z.coerce
        .number()
        .int()
        .refine((value) => value !== 0, 'La cantidad no puede ser cero'),
    notes: z.string().optional().or(z.literal('')),
});
type FormInput = z.input<typeof schema>;
type FormData = z.output<typeof schema>;

export default function InventoryMovementFormPage() {
    useEffect(() => {
        document.title = 'Nuevo Movimiento - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    const {
        register,
        handleSubmit,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<FormInput, unknown, FormData>({
        resolver: zodResolver(schema),
        defaultValues: {
            warehouse_id: '',
            product_id: '',
            movement_type: 'manual_entry',
            quantity: 1,
            notes: '',
        },
    });
    const warehouseId = watch('warehouse_id');
    const productId = watch('product_id');
    const movementType = watch('movement_type');
    const quantity = Number(watch('quantity') || 0);
    const { data: products } = useQuery({
        queryKey: ['products-select'],
        queryFn: () => fetchProducts({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: warehouses } = useQuery({
        queryKey: ['warehouses-select'],
        queryFn: () =>
            fetchWarehouses({ per_page: 100, sort_by: 'name', sort_dir: 'asc', status: 'active' }),
    });
    const { data: stockData } = useQuery({
        queryKey: ['warehouse-product-current', warehouseId, productId],
        queryFn: () =>
            fetchWarehouseProducts({
                warehouse_id: warehouseId,
                product_id: productId,
                per_page: 1,
            }),
        enabled: Boolean(warehouseId && productId),
    });
    const currentStock = stockData?.data[0]?.quantity ?? 0;
    const hasBaseStock = Boolean(stockData?.data[0]);
    const resultingStock = useMemo(
        () => (movementType === 'manual_exit' ? currentStock - quantity : currentStock + quantity),
        [currentStock, movementType, quantity],
    );
    const invalidResult = hasBaseStock && resultingStock < 0;
    const createMutation = useMutation({
        mutationFn: (data: InventoryMovementFormData) => createInventoryMovement(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['inventory-movements'] });
            queryClient.invalidateQueries({ queryKey: ['inventory-movement-stats'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            toast({ variant: 'success', title: 'Movimiento registrado exitosamente' });
            navigate('/inventory-movements');
        },
        onError: (err) => setError(parseError(err, 'Error al registrar movimiento')),
    });
    const onSubmit = (data: FormData) => {
        setError(null);
        if (invalidResult) {
            setError('El movimiento no puede dejar stock negativo.');
            return;
        }
        createMutation.mutate({
            ...data,
            movement_type: data.movement_type as InventoryMovementType,
            notes: data.notes || null,
        });
    };

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button
                    variant="ghost"
                    size="icon"
                    onClick={() => navigate('/inventory-movements')}
                >
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Nuevo Movimiento</h1>
                    <p className="text-muted-foreground text-sm">
                        Registra un movimiento manual e inmutable sobre stock por almacén
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Movimiento Manual</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <Field label="Almacén" error={errors.warehouse_id?.message}>
                                <Select
                                    options={[
                                        { value: '', label: 'Selecciona almacén' },
                                        ...(warehouses?.data ?? []).map((warehouse) => ({
                                            value: warehouse.id,
                                            label: `${warehouse.name} (${warehouse.code})`,
                                        })),
                                    ]}
                                    error={!!errors.warehouse_id}
                                    {...register('warehouse_id')}
                                />
                            </Field>
                            <Field label="Producto" error={errors.product_id?.message}>
                                <Select
                                    options={[
                                        { value: '', label: 'Selecciona producto' },
                                        ...(products?.data ?? []).map((product) => ({
                                            value: product.id,
                                            label: `${product.name} (${product.sku})`,
                                        })),
                                    ]}
                                    error={!!errors.product_id}
                                    {...register('product_id')}
                                />
                            </Field>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <Field label="Tipo" error={errors.movement_type?.message}>
                                <Select
                                    options={allowedTypes}
                                    error={!!errors.movement_type}
                                    {...register('movement_type')}
                                />
                            </Field>
                            <Field label="Cantidad" error={errors.quantity?.message}>
                                <Input
                                    type="number"
                                    error={!!errors.quantity}
                                    {...register('quantity')}
                                />
                            </Field>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <StockCard
                                label="Stock actual"
                                value={hasBaseStock ? currentStock : '—'}
                            />
                            <StockCard
                                label="Stock resultante"
                                value={hasBaseStock ? resultingStock : '—'}
                                destructive={invalidResult}
                            />
                            <StockCard
                                label="Reservado"
                                value={stockData?.data[0]?.reserved_quantity ?? '—'}
                            />
                        </div>
                        {warehouseId && productId && !hasBaseStock && (
                            <div className="rounded-lg border border-warning/20 bg-warning-subtle p-4 text-sm text-warning">
                                Este producto no tiene stock base en el almacén seleccionado.
                                Primero crea el registro en Stock por Almacén.
                            </div>
                        )}
                        <Field label="Notas" error={errors.notes?.message}>
                            <div className="relative">
                                <FileText className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    className="pl-9"
                                    error={!!errors.notes}
                                    {...register('notes')}
                                />
                            </div>
                        </Field>
                        <div className="rounded-lg border border-info/20 bg-info-subtle p-4 text-sm text-info">
                            <div className="flex items-center gap-2 font-medium">
                                <Boxes className="h-4 w-4" />
                                Los movimientos son inmutables.
                            </div>
                            <p className="mt-1 opacity-80">
                                Para corregir un error se deberá crear otro movimiento
                                compensatorio.
                            </p>
                        </div>
                        <div className="flex gap-3 pt-2">
                            <Button
                                type="submit"
                                disabled={!hasBaseStock || invalidResult}
                                loading={isSubmitting || createMutation.isPending}
                            >
                                Registrar movimiento
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/inventory-movements')}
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
            {children}
            {error && <p className="text-xs text-destructive font-medium">{error}</p>}
        </div>
    );
}
function StockCard({
    label,
    value,
    destructive,
}: {
    label: string;
    value: string | number;
    destructive?: boolean;
}) {
    return (
        <div
            className={`rounded-lg border p-4 ${destructive ? 'border-destructive/30 bg-destructive-subtle text-destructive' : 'border-border/50 bg-muted/20'}`}
        >
            <p className="text-sm text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-1">{value}</p>
        </div>
    );
}
