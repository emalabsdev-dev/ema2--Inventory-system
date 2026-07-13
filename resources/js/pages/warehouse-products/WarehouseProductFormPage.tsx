import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { ArrowLeft, Boxes, Package } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import {
    createWarehouseProduct,
    fetchWarehouseProduct,
    updateWarehouseProduct,
    type WarehouseProductFormData,
} from '@/lib/api/warehouseProducts';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';

const schema = z
    .object({
        warehouse_id: z.string().min(1, 'Selecciona un almacén'),
        product_id: z.string().min(1, 'Selecciona un producto'),
        quantity: z.coerce.number().int().min(0),
        reserved_quantity: z.coerce.number().int().min(0),
        minimum_stock: z.coerce.number().int().min(0),
        maximum_stock: z.coerce.number().int().min(0),
    })
    .refine((data) => data.reserved_quantity <= data.quantity, {
        path: ['reserved_quantity'],
        message: 'La cantidad reservada no puede superar la cantidad total',
    });
type FormInput = z.input<typeof schema>;
type FormData = z.output<typeof schema>;

export default function WarehouseProductFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Stock por Almacén - InventoryPro'
            : 'Nuevo Stock por Almacén - InventoryPro';
    }, [isEdit]);
    const { data: stock } = useQuery({
        queryKey: ['warehouse-product', id],
        queryFn: () => fetchWarehouseProduct(id!),
        enabled: isEdit,
    });
    const { data: products } = useQuery({
        queryKey: ['products-select'],
        queryFn: () => fetchProducts({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: warehouses } = useQuery({
        queryKey: ['warehouses-select'],
        queryFn: () =>
            fetchWarehouses({ per_page: 100, sort_by: 'name', sort_dir: 'asc', status: 'active' }),
    });
    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<FormInput, unknown, FormData>({
        resolver: zodResolver(schema),
        defaultValues: {
            warehouse_id: '',
            product_id: '',
            quantity: 0,
            reserved_quantity: 0,
            minimum_stock: 0,
            maximum_stock: 0,
        },
    });
    const quantity = watch('quantity');
    const reserved = watch('reserved_quantity');

    useEffect(() => {
        if (stock)
            reset({
                warehouse_id: stock.warehouse_id,
                product_id: stock.product_id,
                quantity: stock.quantity,
                reserved_quantity: stock.reserved_quantity,
                minimum_stock: stock.minimum_stock,
                maximum_stock: stock.maximum_stock,
            });
    }, [stock, reset]);
    const createMutation = useMutation({
        mutationFn: (data: WarehouseProductFormData) => createWarehouseProduct(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-product-stats'] });
            toast({ variant: 'success', title: 'Stock por almacén creado exitosamente' });
            navigate('/warehouse-products');
        },
        onError: (err) => setError(parseError(err, 'Error al crear stock por almacén')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: Partial<WarehouseProductFormData>) => updateWarehouseProduct(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['warehouse-products'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-product', id] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-product-stats'] });
            toast({ variant: 'success', title: 'Stock por almacén actualizado exitosamente' });
            navigate('/warehouse-products');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar stock por almacén')),
    });
    const onSubmit = (data: FormData) => {
        setError(null);
        if (isEdit) updateMutation.mutate(data);
        else createMutation.mutate(data);
    };

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/warehouse-products')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Stock por Almacén' : 'Nuevo Stock por Almacén'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Asigna un producto a un almacén sin modificar inventario operativo
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} registro</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <Field label="Almacén *" error={errors.warehouse_id?.message}>
                                <Select
                                    disabled={isEdit}
                                    options={[
                                        { value: '', label: 'Selecciona un almacén' },
                                        ...(warehouses?.data ?? []).map((warehouse) => ({
                                            value: warehouse.id,
                                            label: `${warehouse.name} (${warehouse.code})`,
                                        })),
                                    ]}
                                    error={!!errors.warehouse_id}
                                    {...register('warehouse_id')}
                                />
                            </Field>
                            <Field label="Producto *" error={errors.product_id?.message}>
                                <Select
                                    disabled={isEdit}
                                    options={[
                                        { value: '', label: 'Selecciona un producto' },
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
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <NumberField
                                label="Cantidad"
                                error={errors.quantity?.message}
                                register={register('quantity')}
                            />
                            <NumberField
                                label="Reservado"
                                error={errors.reserved_quantity?.message}
                                register={register('reserved_quantity')}
                            />
                            <div className="rounded-lg border border-border/50 bg-muted/20 p-4">
                                <p className="text-sm text-muted-foreground">Disponible</p>
                                <p className="text-2xl font-bold mt-1">
                                    {Math.max(0, Number(quantity || 0) - Number(reserved || 0))}
                                </p>
                            </div>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <NumberField
                                label="Stock mínimo"
                                error={errors.minimum_stock?.message}
                                register={register('minimum_stock')}
                            />
                            <NumberField
                                label="Stock máximo"
                                error={errors.maximum_stock?.message}
                                register={register('maximum_stock')}
                            />
                        </div>
                        <div className="rounded-lg border border-info/20 bg-info-subtle p-4 text-sm text-info">
                            <div className="flex items-center gap-2 font-medium">
                                <Boxes className="h-4 w-4" />
                                Esta fase solo almacena stock por almacén.
                            </div>
                            <p className="mt-1 opacity-80">
                                No se actualiza automáticamente el stock legacy del producto ni se
                                generan movimientos.
                            </p>
                        </div>
                        <div className="flex gap-3 pt-2">
                            <Button
                                type="submit"
                                loading={
                                    isSubmitting ||
                                    createMutation.isPending ||
                                    updateMutation.isPending
                                }
                            >
                                {isEdit ? 'Guardar cambios' : 'Crear registro'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/warehouse-products')}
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
function NumberField({
    label,
    error,
    register,
}: {
    label: string;
    error?: string;
    register: ReturnType<typeof useForm<FormInput>>['register'] extends (
        ...args: never[]
    ) => infer R
        ? R
        : never;
}) {
    return (
        <Field label={label} error={error}>
            <div className="relative">
                <Package className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                <Input type="number" min="0" className="pl-9" error={!!error} {...register} />
            </div>
        </Field>
    );
}
