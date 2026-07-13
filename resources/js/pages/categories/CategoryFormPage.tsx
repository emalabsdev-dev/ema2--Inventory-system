import { useEffect, useState } from 'react';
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
import {
    fetchCategory,
    createCategory,
    updateCategory,
    type CategoryFormData,
} from '@/lib/api/categories';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft, Package, User, FileText } from 'lucide-react';

const categorySchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    description: z.string().optional().or(z.literal('')),
    icon: z.string().optional().or(z.literal('')),
    status: z.enum(['active', 'low_stock', 'inactive']),
    responsible: z.string().optional().or(z.literal('')),
});

type CategoryForm = z.infer<typeof categorySchema>;

export default function CategoryFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Categoría - InventoryPro'
            : 'Nueva Categoría - InventoryPro';
    }, [isEdit]);
    const [success, setSuccess] = useState<string | null>(null);
    const [error, setError] = useState<string | null>(null);

    const { data: category } = useQuery({
        queryKey: ['category', id],
        queryFn: () => fetchCategory(id!),
        enabled: isEdit,
    });

    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<CategoryForm>({
        resolver: zodResolver(categorySchema),
        defaultValues: { name: '', description: '', icon: '', status: 'active', responsible: '' },
    });

    useEffect(() => {
        if (category) {
            reset({
                name: category.name,
                description: category.description ?? '',
                icon: category.icon ?? '',
                status: category.status,
                responsible: category.responsible ?? '',
            });
        }
    }, [category, reset]);

    const createMutation = useMutation({
        mutationFn: (data: CategoryFormData) => createCategory(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            setSuccess('Categoría creada exitosamente');
            navigate('/categories');
        },
        onError: (err) => setError(parseError(err, 'Error al crear categoría')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<CategoryFormData>) => updateCategory(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['categories'] });
            queryClient.invalidateQueries({ queryKey: ['category', id] });
            setSuccess('Categoría actualizada exitosamente');
            navigate('/categories');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar categoría')),
    });

    const onSubmit = async (data: CategoryForm) => {
        setError(null);
        setSuccess(null);
        const payload: CategoryFormData = {
            name: data.name,
            description: data.description || undefined,
            icon: data.icon || undefined,
            status: data.status,
            responsible: data.responsible || undefined,
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/categories')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Categoría' : 'Nueva Categoría'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos de la categoría'
                            : 'Crea una nueva categoría de productos'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Categoría</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-4">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        {success && (
                            <div className="bg-success-subtle text-success text-sm rounded-lg p-3 font-medium">
                                {success}
                            </div>
                        )}

                        <div className="space-y-2">
                            <Label htmlFor="name">Nombre</Label>
                            <div className="relative">
                                <Package className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    id="name"
                                    className="pl-9"
                                    error={!!errors.name}
                                    {...register('name')}
                                />
                            </div>
                            {errors.name && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.name.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="description">Descripción</Label>
                            <div className="relative">
                                <FileText className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    id="description"
                                    className="pl-9"
                                    error={!!errors.description}
                                    {...register('description')}
                                />
                            </div>
                            {errors.description && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.description.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="icon">Icono</Label>
                            <Input
                                id="icon"
                                placeholder="Nombre del icono (Material Symbols)"
                                error={!!errors.icon}
                                {...register('icon')}
                            />
                            {errors.icon && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.icon.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="responsible">Responsable</Label>
                            <div className="relative">
                                <User className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    id="responsible"
                                    className="pl-9"
                                    error={!!errors.responsible}
                                    {...register('responsible')}
                                />
                            </div>
                            {errors.responsible && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.responsible.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="status">Estado</Label>
                            <Select
                                id="status"
                                options={[
                                    { value: 'active', label: 'Activo' },
                                    { value: 'low_stock', label: 'Bajo Stock' },
                                    { value: 'inactive', label: 'Inactivo' },
                                ]}
                                error={!!errors.status}
                                {...register('status')}
                            />
                            {errors.status && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.status.message}
                                </p>
                            )}
                        </div>

                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear categoría'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/categories')}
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
