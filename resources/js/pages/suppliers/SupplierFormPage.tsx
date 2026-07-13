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
    fetchSupplier,
    createSupplier,
    updateSupplier,
    type SupplierFormData,
} from '@/lib/api/suppliers';
import { parseError } from '@/lib/errorParser';
import {
    ArrowLeft,
    Building2,
    User,
    Mail,
    Phone,
    FileText,
    Globe,
    MapPin,
    Hash,
} from 'lucide-react';
import { toast } from '@/components/ui/toast';

const supplierSchema = z.object({
    company_name: z.string().min(1, 'El nombre de la empresa es requerido'),
    contact_name: z.string().min(1, 'El nombre del contacto es requerido'),
    email: z.string().min(1, 'El email es requerido').email('Email inválido'),
    phone: z.string().optional().or(z.literal('')),
    tax_id: z.string().optional().or(z.literal('')),
    address: z.string().optional().or(z.literal('')),
    city: z.string().optional().or(z.literal('')),
    country: z.string().optional().or(z.literal('')),
    website: z.string().optional().or(z.literal('')),
    status: z.enum(['active', 'inactive', 'blocked']),
    notes: z.string().optional().or(z.literal('')),
});

type SupplierForm = z.infer<typeof supplierSchema>;

export default function SupplierFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Proveedor - InventoryPro'
            : 'Nuevo Proveedor - InventoryPro';
    }, [isEdit]);
    const [error, setError] = useState<string | null>(null);

    const { data: supplier } = useQuery({
        queryKey: ['supplier', id],
        queryFn: () => fetchSupplier(id!),
        enabled: isEdit,
    });

    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<SupplierForm>({
        resolver: zodResolver(supplierSchema),
        defaultValues: {
            company_name: '',
            contact_name: '',
            email: '',
            phone: '',
            tax_id: '',
            address: '',
            city: '',
            country: '',
            website: '',
            status: 'active',
            notes: '',
        },
    });

    useEffect(() => {
        if (supplier) {
            reset({
                company_name: supplier.company_name,
                contact_name: supplier.contact_name,
                email: supplier.email,
                phone: supplier.phone ?? '',
                tax_id: supplier.tax_id ?? '',
                address: supplier.address ?? '',
                city: supplier.city ?? '',
                country: supplier.country ?? '',
                website: supplier.website ?? '',
                status: supplier.status,
                notes: supplier.notes ?? '',
            });
        }
    }, [supplier, reset]);

    const createMutation = useMutation({
        mutationFn: (data: SupplierFormData) => createSupplier(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            queryClient.invalidateQueries({ queryKey: ['supplier-stats'] });
            toast({ variant: 'success', title: 'Proveedor creado exitosamente' });
            navigate('/suppliers');
        },
        onError: (err) => setError(parseError(err, 'Error al crear proveedor')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<SupplierFormData>) => updateSupplier(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['suppliers'] });
            queryClient.invalidateQueries({ queryKey: ['supplier', id] });
            queryClient.invalidateQueries({ queryKey: ['supplier-stats'] });
            toast({ variant: 'success', title: 'Proveedor actualizado exitosamente' });
            navigate('/suppliers');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar proveedor')),
    });

    const onSubmit = async (data: SupplierForm) => {
        setError(null);
        const payload: SupplierFormData = {
            company_name: data.company_name,
            contact_name: data.contact_name,
            email: data.email,
            phone: data.phone || undefined,
            tax_id: data.tax_id || undefined,
            address: data.address || undefined,
            city: data.city || undefined,
            country: data.country || undefined,
            website: data.website || undefined,
            status: data.status,
            notes: data.notes || undefined,
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/suppliers')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Proveedor' : 'Nuevo Proveedor'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos del proveedor'
                            : 'Registra un nuevo proveedor en el sistema'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Proveedor</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />

                        {/* Company Info */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Building2 className="h-4 w-4 text-muted-foreground" />
                                Información de la Empresa
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="company_name">Nombre de la Empresa *</Label>
                                    <div className="relative">
                                        <Building2 className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="company_name"
                                            className="pl-9"
                                            error={!!errors.company_name}
                                            {...register('company_name')}
                                        />
                                    </div>
                                    {errors.company_name && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.company_name.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="tax_id">RUC / Tax ID</Label>
                                    <div className="relative">
                                        <Hash className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="tax_id"
                                            className="pl-9"
                                            error={!!errors.tax_id}
                                            {...register('tax_id')}
                                        />
                                    </div>
                                    {errors.tax_id && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.tax_id.message}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Contact Info */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <User className="h-4 w-4 text-muted-foreground" />
                                Contacto Directo
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="contact_name">Persona de Contacto *</Label>
                                    <div className="relative">
                                        <User className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="contact_name"
                                            className="pl-9"
                                            error={!!errors.contact_name}
                                            {...register('contact_name')}
                                        />
                                    </div>
                                    {errors.contact_name && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.contact_name.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="email">Email Corporativo *</Label>
                                    <div className="relative">
                                        <Mail className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="email"
                                            type="email"
                                            className="pl-9"
                                            error={!!errors.email}
                                            {...register('email')}
                                        />
                                    </div>
                                    {errors.email && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.email.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="phone">Teléfono</Label>
                                    <div className="relative">
                                        <Phone className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="phone"
                                            className="pl-9"
                                            error={!!errors.phone}
                                            {...register('phone')}
                                        />
                                    </div>
                                    {errors.phone && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.phone.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="website">Sitio Web</Label>
                                    <div className="relative">
                                        <Globe className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="website"
                                            className="pl-9"
                                            placeholder="https://ejemplo.com"
                                            error={!!errors.website}
                                            {...register('website')}
                                        />
                                    </div>
                                    {errors.website && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.website.message}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Address */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <MapPin className="h-4 w-4 text-muted-foreground" />
                                Dirección
                            </h3>
                            <div className="space-y-3">
                                <div className="space-y-2">
                                    <Label htmlFor="address">Dirección</Label>
                                    <div className="relative">
                                        <MapPin className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="address"
                                            className="pl-9"
                                            error={!!errors.address}
                                            {...register('address')}
                                        />
                                    </div>
                                    {errors.address && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.address.message}
                                        </p>
                                    )}
                                </div>
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div className="space-y-2">
                                        <Label htmlFor="city">Ciudad</Label>
                                        <Input
                                            id="city"
                                            error={!!errors.city}
                                            {...register('city')}
                                        />
                                        {errors.city && (
                                            <p className="text-xs text-destructive font-medium">
                                                {errors.city.message}
                                            </p>
                                        )}
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="country">País</Label>
                                        <Input
                                            id="country"
                                            placeholder="Ej: Perú"
                                            error={!!errors.country}
                                            {...register('country')}
                                        />
                                        {errors.country && (
                                            <p className="text-xs text-destructive font-medium">
                                                {errors.country.message}
                                            </p>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Status + Notes */}
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div className="space-y-2">
                                <Label htmlFor="status">Estado</Label>
                                <Select
                                    id="status"
                                    options={[
                                        { value: 'active', label: 'Activo' },
                                        { value: 'inactive', label: 'Inactivo' },
                                        { value: 'blocked', label: 'Bloqueado' },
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
                            <div className="space-y-2">
                                <Label htmlFor="notes">Notas</Label>
                                <div className="relative">
                                    <FileText className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    <Input
                                        id="notes"
                                        className="pl-9"
                                        error={!!errors.notes}
                                        {...register('notes')}
                                    />
                                </div>
                                {errors.notes && (
                                    <p className="text-xs text-destructive font-medium">
                                        {errors.notes.message}
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Actions */}
                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear proveedor'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/suppliers')}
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
