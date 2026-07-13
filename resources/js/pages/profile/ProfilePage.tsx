import { useEffect, useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import ErrorAlert from '@/components/shared/ErrorAlert';
import { useAuthStore } from '@/stores/authStore';
import { updateProfile as updateProfileApi } from '@/lib/api/auth';
import { User, Mail } from 'lucide-react';

const profileSchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    email: z.string().email('Correo electrónico inválido'),
});

type ProfileForm = z.infer<typeof profileSchema>;

export default function ProfilePage() {
    useEffect(() => {
        document.title = 'Perfil - InventoryPro';
    }, []);
    const { user, setUser } = useAuthStore();
    const [success, setSuccess] = useState<string | null>(null);
    const [error, setError] = useState<string | null>(null);

    const {
        register,
        handleSubmit,
        formState: { errors, isSubmitting },
    } = useForm<ProfileForm>({
        resolver: zodResolver(profileSchema),
        defaultValues: { name: user?.name || '', email: user?.email || '' },
    });

    const onSubmit = async (data: ProfileForm) => {
        setError(null);
        setSuccess(null);
        try {
            const response = await updateProfileApi(data);
            setUser(response.user);
            setSuccess('Perfil actualizado exitosamente');
        } catch (err: unknown) {
            if (err && typeof err === 'object' && 'response' in err) {
                const axiosErr = err as {
                    response?: { data?: { message?: string; errors?: Record<string, string[]> } };
                };
                const msg =
                    axiosErr.response?.data?.message ||
                    Object.values(axiosErr.response?.data?.errors || {}).flat()[0] ||
                    'Error al actualizar el perfil';
                setError(msg);
            } else {
                setError('Error de conexión');
            }
        }
    };

    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div>
                <h1 className="text-2xl font-bold tracking-tight">Perfil</h1>
                <p className="text-muted-foreground text-sm mt-1">
                    Gestiona tu información personal
                </p>
            </div>

            <Card>
                <CardContent className="p-6">
                    <div className="flex items-center gap-4 mb-6">
                        <div className="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary/10 text-primary">
                            <User className="h-7 w-7" />
                        </div>
                        <div>
                            <h2 className="text-lg font-semibold">{user?.name}</h2>
                            <p className="text-sm text-muted-foreground">{user?.email}</p>
                            <div className="mt-1">
                                <Badge
                                    variant={
                                        user?.status === 'active'
                                            ? 'success'
                                            : user?.status === 'inactive'
                                              ? 'warning'
                                              : 'destructive'
                                    }
                                    size="sm"
                                    dot
                                >
                                    {user?.status === 'active'
                                        ? 'Activo'
                                        : user?.status === 'inactive'
                                          ? 'Inactivo'
                                          : 'Suspendido'}
                                </Badge>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Editar Perfil</CardTitle>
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
                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isSubmitting ? 'Guardando...' : 'Guardar cambios'}
                            </Button>
                        </div>
                    </CardContent>
                </form>
            </Card>
        </div>
    );
}
