import { useEffect, useState } from 'react';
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
import { toast } from '@/components/ui/toast';
import { fetchCategories } from '@/lib/api/categories';
import {
    createProduct,
    fetchProduct,
    updateProduct,
    type ProductFormData,
} from '@/lib/api/products';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft, Barcode, Boxes, DollarSign, FileText, Image, Package, Tag } from 'lucide-react';

const schema = z.object({
    sku: z.string().min(1, 'El SKU es requerido'),
    barcode: z.string().optional(),
    name: z.string().min(1, 'El nombre es requerido'),
    description: z.string().optional(),
    image_path: z.string().optional(),
    brand: z.string().optional(),
    category_id: z.string().optional(),
    unit: z.string().min(1, 'La unidad es requerida'),
    cost: z.coerce.number().min(0),
    price: z.coerce.number().min(0),
    tax_rate: z.coerce.number().min(0).max(100),
    stock_min: z.coerce.number().int().min(0),
    stock_max: z.coerce.number().int().min(0),
    current_stock: z.coerce.number().int().min(0),
    status: z.string().min(1),
});

type ProductFormInput = z.input<typeof schema>;
type ProductFormValues = z.output<typeof schema>;

export default function ProductFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Producto - InventoryPro'
            : 'Nuevo Producto - InventoryPro';
    }, [isEdit]);

    const { data: product } = useQuery({
        queryKey: ['product', id],
        queryFn: () => fetchProduct(id!),
        enabled: isEdit,
    });
    const { data: categoriesData } = useQuery({
        queryKey: ['categories', { per_page: 200 }],
        queryFn: () => fetchCategories({ per_page: 200 }),
    });
    const categories = categoriesData?.data ?? [];

    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<ProductFormInput, unknown, ProductFormValues>({
        resolver: zodResolver(schema),
        defaultValues: {
            sku: '',
            barcode: '',
            name: '',
            description: '',
            image_path: '',
            brand: '',
            category_id: '',
            unit: 'unit',
            cost: 0,
            price: 0,
            tax_rate: 0,
            stock_min: 0,
            stock_max: 0,
            current_stock: 0,
            status: 'active',
        },
    });

    useEffect(() => {
        if (product) {
            reset({
                sku: product.sku,
                barcode: product.barcode ?? '',
                name: product.name,
                description: product.description ?? '',
                image_path: product.image_path ?? '',
                brand: product.brand ?? '',
                category_id: product.category_id ?? '',
                unit: product.unit,
                cost: product.cost,
                price: product.price,
                tax_rate: product.tax_rate,
                stock_min: product.stock_min,
                stock_max: product.stock_max,
                current_stock: product.current_stock,
                status: product.status,
            });
        }
    }, [product, reset]);

    const watchedPrice = Number(watch('price') || 0);
    const watchedCost = Number(watch('cost') || 0);
    const margin = watchedPrice > 0 ? ((watchedPrice - watchedCost) / watchedPrice) * 100 : 0;

    const createMutation = useMutation({
        mutationFn: createProduct,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['products'] });
            queryClient.invalidateQueries({ queryKey: ['product-stats'] });
            toast({ variant: 'success', title: 'Producto creado exitosamente' });
            navigate('/products');
        },
        onError: (err) => setError(parseError(err, 'Error al crear producto')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: ProductFormData) => updateProduct(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['products'] });
            queryClient.invalidateQueries({ queryKey: ['product', id] });
            toast({ variant: 'success', title: 'Producto actualizado exitosamente' });
            navigate('/products');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar producto')),
    });

    const onSubmit = (data: ProductFormValues) => {
        setError(null);
        const payload: ProductFormData = {
            ...data,
            barcode: data.barcode || null,
            description: data.description || null,
            image_path: data.image_path || null,
            brand: data.brand || null,
            category_id: data.category_id || null,
            variants: [],
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/products')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Producto' : 'Nuevo Producto'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Catálogo, precios, impuestos y stock
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Producto</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <Section title="Información General" icon={<Package className="h-4 w-4" />}>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <Field label="Nombre *" error={errors.name?.message}>
                                    <Input className="pl-9" {...register('name')} />
                                    <Package className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <Field label="SKU *" error={errors.sku?.message}>
                                    <Input className="pl-9" {...register('sku')} />
                                    <Tag className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <Field label="Código de barras">
                                    <Input className="pl-9" {...register('barcode')} />
                                    <Barcode className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <Field label="Marca">
                                    <Input className="pl-9" {...register('brand')} />
                                    <Boxes className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <div className="space-y-2">
                                    <Label>Categoría</Label>
                                    <Select
                                        options={[
                                            { value: '', label: 'Sin categoría' },
                                            ...categories.map((c) => ({
                                                value: c.id,
                                                label: c.name,
                                            })),
                                        ]}
                                        {...register('category_id')}
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label>Estado</Label>
                                    <Select
                                        options={[
                                            { value: 'active', label: 'Activo' },
                                            { value: 'inactive', label: 'Inactivo' },
                                            { value: 'low_stock', label: 'Stock Bajo' },
                                            { value: 'out_of_stock', label: 'Sin Stock' },
                                        ]}
                                        {...register('status')}
                                    />
                                </div>
                            </div>
                        </Section>
                        <Section title="Precio y Stock" icon={<DollarSign className="h-4 w-4" />}>
                            <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                <Field label="Unidad">
                                    <Input {...register('unit')} />
                                </Field>
                                <Field label="Costo">
                                    <Input type="number" step="0.01" {...register('cost')} />
                                </Field>
                                <Field label="Precio">
                                    <Input type="number" step="0.01" {...register('price')} />
                                </Field>
                                <Field label="IVA (%)">
                                    <Input type="number" step="0.01" {...register('tax_rate')} />
                                </Field>
                                <Field label="Stock Actual">
                                    <Input type="number" {...register('current_stock')} />
                                </Field>
                                <Field label="Stock Mínimo">
                                    <Input type="number" {...register('stock_min')} />
                                </Field>
                                <Field label="Stock Máximo">
                                    <Input type="number" {...register('stock_max')} />
                                </Field>
                                <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
                                    <p className="text-xs text-muted-foreground">Margen</p>
                                    <p className="text-lg font-bold text-primary">
                                        {margin.toFixed(1)}%
                                    </p>
                                </div>
                            </div>
                        </Section>
                        <Section title="Multimedia y notas" icon={<Image className="h-4 w-4" />}>
                            <div className="space-y-4">
                                <Field label="URL de imagen">
                                    <Input className="pl-9" {...register('image_path')} />
                                    <Image className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </Field>
                                <div className="space-y-2">
                                    <Label>Descripción</Label>
                                    <div className="relative">
                                        <FileText className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                                        <textarea
                                            rows={4}
                                            className="flex w-full rounded-lg border border-input bg-background px-3 py-2 pl-9 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring resize-none"
                                            {...register('description')}
                                        />
                                    </div>
                                </div>
                            </div>
                        </Section>
                        <div className="flex gap-3">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear producto'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/products')}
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

function Section({
    title,
    icon,
    children,
}: {
    title: string;
    icon: React.ReactNode;
    children: React.ReactNode;
}) {
    return (
        <section>
            <h3 className="text-sm font-semibold mb-3 flex items-center gap-2">
                {icon}
                {title}
            </h3>
            {children}
        </section>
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
