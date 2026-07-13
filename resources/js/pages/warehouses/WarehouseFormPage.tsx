import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { ArrowLeft, Building2, FileText, Hash, Mail, MapPin, Phone, User } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import {
    createWarehouse,
    fetchWarehouse,
    updateWarehouse,
    type WarehouseFormData,
} from '@/lib/api/warehouses';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';

const warehouseSchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    code: z.string().min(1, 'El código es requerido'),
    address: z.string().optional().or(z.literal('')),
    city: z.string().optional().or(z.literal('')),
    state: z.string().optional().or(z.literal('')),
    country: z.string().optional().or(z.literal('')),
    phone: z.string().optional().or(z.literal('')),
    email: z.string().email('Email inválido').optional().or(z.literal('')),
    manager: z.string().optional().or(z.literal('')),
    description: z.string().optional().or(z.literal('')),
    status: z.enum(['active', 'inactive']),
    is_main: z.boolean(),
});

type WarehouseForm = z.infer<typeof warehouseSchema>;

export default function WarehouseFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    useEffect(() => {
        document.title = isEdit ? 'Editar Almacén - InventoryPro' : 'Nuevo Almacén - InventoryPro';
    }, [isEdit]);

    const { data: warehouse } = useQuery({
        queryKey: ['warehouse', id],
        queryFn: () => fetchWarehouse(id!),
        enabled: isEdit,
    });
    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<WarehouseForm>({
        resolver: zodResolver(warehouseSchema),
        defaultValues: {
            name: '',
            code: '',
            address: '',
            city: '',
            state: '',
            country: '',
            phone: '',
            email: '',
            manager: '',
            description: '',
            status: 'active',
            is_main: false,
        },
    });

    useEffect(() => {
        if (warehouse)
            reset({
                name: warehouse.name,
                code: warehouse.code,
                address: warehouse.address ?? '',
                city: warehouse.city ?? '',
                state: warehouse.state ?? '',
                country: warehouse.country ?? '',
                phone: warehouse.phone ?? '',
                email: warehouse.email ?? '',
                manager: warehouse.manager ?? '',
                description: warehouse.description ?? '',
                status: warehouse.status,
                is_main: warehouse.is_main,
            });
    }, [warehouse, reset]);

    const createMutation = useMutation({
        mutationFn: (data: WarehouseFormData) => createWarehouse(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['warehouses'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-stats'] });
            toast({ variant: 'success', title: 'Almacén creado exitosamente' });
            navigate('/warehouses');
        },
        onError: (err) => setError(parseError(err, 'Error al crear almacén')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: Partial<WarehouseFormData>) => updateWarehouse(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['warehouses'] });
            queryClient.invalidateQueries({ queryKey: ['warehouse', id] });
            queryClient.invalidateQueries({ queryKey: ['warehouse-stats'] });
            toast({ variant: 'success', title: 'Almacén actualizado exitosamente' });
            navigate('/warehouses');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar almacén')),
    });

    const onSubmit = (data: WarehouseForm) => {
        setError(null);
        const payload: WarehouseFormData = {
            name: data.name,
            code: data.code,
            address: data.address || undefined,
            city: data.city || undefined,
            state: data.state || undefined,
            country: data.country || undefined,
            phone: data.phone || undefined,
            email: data.email || undefined,
            manager: data.manager || undefined,
            description: data.description || undefined,
            status: data.status,
            is_main: data.is_main,
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/warehouses')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Almacén' : 'Nuevo Almacén'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos del almacén'
                            : 'Registra una nueva bodega o sucursal'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Almacén</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Building2 className="h-4 w-4 text-muted-foreground" />
                                Información General
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <Field
                                    label="Nombre *"
                                    error={errors.name?.message}
                                    icon={<Building2 className="h-4 w-4" />}
                                >
                                    <Input
                                        className="pl-9"
                                        error={!!errors.name}
                                        {...register('name')}
                                    />
                                </Field>
                                <Field
                                    label="Código *"
                                    error={errors.code?.message}
                                    icon={<Hash className="h-4 w-4" />}
                                >
                                    <Input
                                        className="pl-9"
                                        error={!!errors.code}
                                        {...register('code')}
                                    />
                                </Field>
                            </div>
                        </div>
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <User className="h-4 w-4 text-muted-foreground" />
                                Contacto
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <Field
                                    label="Responsable"
                                    error={errors.manager?.message}
                                    icon={<User className="h-4 w-4" />}
                                >
                                    <Input
                                        className="pl-9"
                                        error={!!errors.manager}
                                        {...register('manager')}
                                    />
                                </Field>
                                <Field
                                    label="Email"
                                    error={errors.email?.message}
                                    icon={<Mail className="h-4 w-4" />}
                                >
                                    <Input
                                        type="email"
                                        className="pl-9"
                                        error={!!errors.email}
                                        {...register('email')}
                                    />
                                </Field>
                                <Field
                                    label="Teléfono"
                                    error={errors.phone?.message}
                                    icon={<Phone className="h-4 w-4" />}
                                >
                                    <Input
                                        className="pl-9"
                                        error={!!errors.phone}
                                        {...register('phone')}
                                    />
                                </Field>
                            </div>
                        </div>
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <MapPin className="h-4 w-4 text-muted-foreground" />
                                Dirección
                            </h3>
                            <div className="space-y-3">
                                <Field
                                    label="Dirección"
                                    error={errors.address?.message}
                                    icon={<MapPin className="h-4 w-4" />}
                                >
                                    <Input
                                        className="pl-9"
                                        error={!!errors.address}
                                        {...register('address')}
                                    />
                                </Field>
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <PlainField label="Ciudad" error={errors.city?.message}>
                                        <Input error={!!errors.city} {...register('city')} />
                                    </PlainField>
                                    <PlainField
                                        label="Estado / Provincia"
                                        error={errors.state?.message}
                                    >
                                        <Input error={!!errors.state} {...register('state')} />
                                    </PlainField>
                                    <PlainField label="País" error={errors.country?.message}>
                                        <Input error={!!errors.country} {...register('country')} />
                                    </PlainField>
                                </div>
                            </div>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <PlainField label="Estado" error={errors.status?.message}>
                                <Select
                                    options={[
                                        { value: 'active', label: 'Activo' },
                                        { value: 'inactive', label: 'Inactivo' },
                                    ]}
                                    error={!!errors.status}
                                    {...register('status')}
                                />
                            </PlainField>
                            <label className="flex items-center gap-3 rounded-lg border border-border/50 bg-muted/20 p-4 mt-6">
                                <input
                                    type="checkbox"
                                    className="h-4 w-4 rounded border-border text-primary focus:ring-primary/20"
                                    {...register('is_main')}
                                />
                                <span>
                                    <span className="block text-sm font-medium">
                                        Almacén principal
                                    </span>
                                    <span className="text-xs text-muted-foreground">
                                        Marca este almacén como ubicación principal.
                                    </span>
                                </span>
                            </label>
                        </div>
                        <PlainField label="Descripción" error={errors.description?.message}>
                            <div className="relative">
                                <FileText className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    className="pl-9"
                                    error={!!errors.description}
                                    {...register('description')}
                                />
                            </div>
                        </PlainField>
                        <div className="flex gap-3 pt-2">
                            <Button
                                type="submit"
                                loading={
                                    isSubmitting ||
                                    createMutation.isPending ||
                                    updateMutation.isPending
                                }
                            >
                                {isEdit ? 'Guardar cambios' : 'Crear almacén'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/warehouses')}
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
    icon,
    children,
}: {
    label: string;
    error?: string;
    icon: React.ReactNode;
    children: React.ReactNode;
}) {
    return (
        <div className="space-y-2">
            <Label>{label}</Label>
            <div className="relative">
                <span className="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                    {icon}
                </span>
                {children}
            </div>
            {error && <p className="text-xs text-destructive font-medium">{error}</p>}
        </div>
    );
}

function PlainField({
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
