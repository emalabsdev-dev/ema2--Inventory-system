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
import { fetchUser, createUser, updateUser, type UserFormData } from '@/lib/api/users';
import { fetchRoles } from '@/lib/api/roles';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft, User, Mail, Lock } from 'lucide-react';

const preprocessNumbers = (val: unknown) => (Array.isArray(val) ? val.map(Number) : []);

const userSchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    email: z.string().email('Correo electrónico inválido'),
    password: z.string().min(8, 'Mínimo 8 caracteres').optional().or(z.literal('')),
    status: z.enum(['active', 'inactive', 'suspended']),
    roles: z.preprocess(preprocessNumbers, z.array(z.number()).optional()),
});

type UserFormInput = z.input<typeof userSchema>;
type UserForm = z.output<typeof userSchema>;

export default function UserFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit ? 'Editar Usuario - InventoryPro' : 'Nuevo Usuario - InventoryPro';
    }, [isEdit]);
    const [success, setSuccess] = useState<string | null>(null);
    const [error, setError] = useState<string | null>(null);

    const { data: user } = useQuery({
        queryKey: ['user', id],
        queryFn: () => fetchUser(id!),
        enabled: isEdit,
    });

    const { data: rolesData } = useQuery({
        queryKey: ['roles', { all: true }],
        queryFn: () => fetchRoles({ all: true }),
    });

    const allRoles = rolesData?.data ?? [];

    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<UserFormInput, unknown, UserForm>({
        resolver: zodResolver(userSchema),
        defaultValues: { name: '', email: '', password: '', status: 'active', roles: [] },
    });

    useEffect(() => {
        if (user) {
            reset({
                name: user.name,
                email: user.email,
                password: '',
                status: user.status,
                roles: user.roles.map((r) => String(r.id)),
            });
        }
    }, [user, reset]);

    const createMutation = useMutation({
        mutationFn: (data: UserFormData) => createUser(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['users'] });
            setSuccess('Usuario creado exitosamente');
            navigate('/users');
        },
        onError: (err) => setError(parseError(err, 'Error al crear usuario')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<UserFormData>) => updateUser(id!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['users'] });
            queryClient.invalidateQueries({ queryKey: ['user', id] });
            setSuccess('Usuario actualizado exitosamente');
            navigate('/users');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar usuario')),
    });

    const onSubmit = async (data: UserForm) => {
        setError(null);
        setSuccess(null);
        const payload: UserFormData = {
            name: data.name,
            email: data.email,
            status: data.status,
            roles: (data.roles ?? []).map(Number),
        };
        if (data.password) payload.password = data.password;
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/users')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Usuario' : 'Nuevo Usuario'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los datos del usuario'
                            : 'Crea un nuevo usuario en el sistema'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Usuario</CardTitle>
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
                            <Label htmlFor="email">Correo electrónico</Label>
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
                            <Label htmlFor="password">
                                {isEdit
                                    ? 'Nueva contraseña (dejar vacío para mantener)'
                                    : 'Contraseña'}
                            </Label>
                            <div className="relative">
                                <Lock className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    id="password"
                                    type="password"
                                    className="pl-9"
                                    error={!!errors.password}
                                    {...register('password')}
                                />
                            </div>
                            {errors.password && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.password.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="status">Estado</Label>
                            <Select
                                id="status"
                                options={[
                                    { value: 'active', label: 'Activo' },
                                    { value: 'inactive', label: 'Inactivo' },
                                    { value: 'suspended', label: 'Suspendido' },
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
                            <Label>Roles</Label>
                            <div className="grid grid-cols-2 gap-2">
                                {allRoles.map((role) => (
                                    <label
                                        key={role.id}
                                        className="flex items-center gap-2.5 p-2.5 rounded-lg border border-border/50 text-sm hover:bg-accent transition-colors cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary/5"
                                    >
                                        <input
                                            type="checkbox"
                                            value={role.id}
                                            {...register('roles')}
                                            className="rounded border-input text-primary focus:ring-primary"
                                        />
                                        {role.name}
                                    </label>
                                ))}
                            </div>
                            {errors.roles && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.roles.message}
                                </p>
                            )}
                        </div>

                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear usuario'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/users')}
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
