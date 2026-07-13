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
import { fetchClient, createClient, updateClient, type ClientFormData } from '@/lib/api/clients';
import { parseError } from '@/lib/errorParser';
import {
    ArrowLeft,
    User,
    Mail,
    Phone,
    CreditCard,
    Building2,
    MapPin,
    MapPinned,
    Globe,
    Hash,
    FileText,
} from 'lucide-react';
import { toast } from '@/components/ui/toast';

const clientSchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    last_name: z.string().optional().or(z.literal('')),
    email: z.string().min(1, 'El email es requerido').email('Email inválido'),
    phone: z.string().optional().or(z.literal('')),
    document_type: z.string().optional().or(z.literal('')),
    document_number: z.string().optional().or(z.literal('')),
    company: z.string().optional().or(z.literal('')),
    address: z.string().optional().or(z.literal('')),
    city: z.string().optional().or(z.literal('')),
    state: z.string().optional().or(z.literal('')),
    postal_code: z.string().optional().or(z.literal('')),
    country: z.string().optional().or(z.literal('')),
    status: z.enum(['active', 'inactive', 'vip', 'pending']),
    notes: z.string().optional().or(z.literal('')),
});

type ClientForm = z.infer<typeof clientSchema>;

export default function ClientFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit ? 'Editar Cliente - InventoryPro' : 'Nuevo Cliente - InventoryPro';
    }, [isEdit]);
    const [error, setError] = useState<string | null>(null);

    const { data: client } = useQuery({
        queryKey: ['client', id],
        queryFn: () => fetchClient(id!),
        enabled: isEdit,
    });

    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<ClientForm>({
        resolver: zodResolver(clientSchema),
        defaultValues: {
            name: '',
            last_name: '',
            email: '',
            phone: '',
            document_type: '',
            document_number: '',
            company: '',
            address: '',
            city: '',
            state: '',
            postal_code: '',
            country: '',
            status: 'active',
            notes: '',
        },
    });

    useEffect(() => {
        if (client) {
            reset({
                name: client.name,
                last_name: client.last_name ?? '',
                email: client.email,
                phone: client.phone ?? '',
                document_type: client.document_type ?? '',
                document_number: client.document_number ?? '',
                company: client.company ?? '',
                address: client.address ?? '',
                city: client.city ?? '',
                state: client.state ?? '',
                postal_code: client.postal_code ?? '',
                country: client.country ?? '',
                status: client.status,
                notes: client.notes ?? '',
            });
        }
    }, [client, reset]);

    const createMutation = useMutation({
        mutationFn: (data: ClientFormData) => createClient(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['clients'] });
            queryClient.invalidateQueries({ queryKey: ['client-stats'] });
            toast({ variant: 'success', title: 'Cliente creado exitosamente' });
            navigate('/customers');
        },
        onError: (err) => setError(parseError(err, 'Error al crear cliente')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<ClientFormData>) => updateClient(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['clients'] });
            queryClient.invalidateQueries({ queryKey: ['client', id] });
            queryClient.invalidateQueries({ queryKey: ['client-stats'] });
            toast({ variant: 'success', title: 'Cliente actualizado exitosamente' });
            navigate('/customers');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar cliente')),
    });

    const onSubmit = async (data: ClientForm) => {
        setError(null);
        const payload: ClientFormData = {
            name: data.name,
            last_name: data.last_name || undefined,
            email: data.email,
            phone: data.phone || undefined,
            document_type: data.document_type || undefined,
            document_number: data.document_number || undefined,
            company: data.company || undefined,
            address: data.address || undefined,
            city: data.city || undefined,
            state: data.state || undefined,
            postal_code: data.postal_code || undefined,
            country: data.country || undefined,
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
                <Button variant="ghost" size="icon" onClick={() => navigate('/customers')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Cliente' : 'Nuevo Cliente'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos del cliente'
                            : 'Registra un nuevo cliente en el sistema'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Cliente</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />

                        {/* Personal Info */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <User className="h-4 w-4 text-muted-foreground" />
                                Información Personal
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="name">Nombre *</Label>
                                    <div className="relative">
                                        <User className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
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
                                    <Label htmlFor="last_name">Apellido</Label>
                                    <Input
                                        id="last_name"
                                        error={!!errors.last_name}
                                        {...register('last_name')}
                                    />
                                    {errors.last_name && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.last_name.message}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Contact Info */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Mail className="h-4 w-4 text-muted-foreground" />
                                Información de Contacto
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="email">Email *</Label>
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
                            </div>
                        </div>

                        {/* Document */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <CreditCard className="h-4 w-4 text-muted-foreground" />
                                Documento de Identidad
                            </h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="document_type">Tipo de Documento</Label>
                                    <Select
                                        id="document_type"
                                        options={[
                                            { value: '', label: 'Seleccionar...' },
                                            { value: 'DNI', label: 'DNI' },
                                            { value: 'RUC', label: 'RUC' },
                                            { value: 'CE', label: 'Carné de Extranjería' },
                                            { value: 'Pasaporte', label: 'Pasaporte' },
                                            { value: 'Otro', label: 'Otro' },
                                        ]}
                                        error={!!errors.document_type}
                                        {...register('document_type')}
                                    />
                                    {errors.document_type && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.document_type.message}
                                        </p>
                                    )}
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="document_number">N° de Documento</Label>
                                    <div className="relative">
                                        <Hash className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="document_number"
                                            className="pl-9"
                                            error={!!errors.document_number}
                                            {...register('document_number')}
                                        />
                                    </div>
                                    {errors.document_number && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.document_number.message}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Company */}
                        <div>
                            <h3 className="text-sm font-semibold text-foreground mb-3 flex items-center gap-2">
                                <Building2 className="h-4 w-4 text-muted-foreground" />
                                Empresa
                            </h3>
                            <div className="space-y-2">
                                <Label htmlFor="company">Nombre de Empresa</Label>
                                <div className="relative">
                                    <Building2 className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    <Input
                                        id="company"
                                        className="pl-9"
                                        error={!!errors.company}
                                        {...register('company')}
                                    />
                                </div>
                                {errors.company && (
                                    <p className="text-xs text-destructive font-medium">
                                        {errors.company.message}
                                    </p>
                                )}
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
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div className="space-y-2">
                                        <Label htmlFor="city">Ciudad</Label>
                                        <div className="relative">
                                            <MapPinned className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                            <Input
                                                id="city"
                                                className="pl-9"
                                                error={!!errors.city}
                                                {...register('city')}
                                            />
                                        </div>
                                        {errors.city && (
                                            <p className="text-xs text-destructive font-medium">
                                                {errors.city.message}
                                            </p>
                                        )}
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="state">Estado / Provincia</Label>
                                        <Input
                                            id="state"
                                            error={!!errors.state}
                                            {...register('state')}
                                        />
                                        {errors.state && (
                                            <p className="text-xs text-destructive font-medium">
                                                {errors.state.message}
                                            </p>
                                        )}
                                    </div>
                                    <div className="space-y-2">
                                        <Label htmlFor="postal_code">Código Postal</Label>
                                        <Input
                                            id="postal_code"
                                            error={!!errors.postal_code}
                                            {...register('postal_code')}
                                        />
                                        {errors.postal_code && (
                                            <p className="text-xs text-destructive font-medium">
                                                {errors.postal_code.message}
                                            </p>
                                        )}
                                    </div>
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="country">País</Label>
                                    <div className="relative">
                                        <Globe className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                        <Input
                                            id="country"
                                            className="pl-9"
                                            placeholder="Ej: Perú"
                                            error={!!errors.country}
                                            {...register('country')}
                                        />
                                    </div>
                                    {errors.country && (
                                        <p className="text-xs text-destructive font-medium">
                                            {errors.country.message}
                                        </p>
                                    )}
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
                                        { value: 'vip', label: 'VIP' },
                                        { value: 'pending', label: 'Pendiente' },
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
                                {isEdit ? 'Guardar cambios' : 'Crear cliente'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/customers')}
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
