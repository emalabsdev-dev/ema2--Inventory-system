import { useEffect, useState } from 'react';
import { useNavigate, useSearchParams, Link } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
    Card,
    CardHeader,
    CardTitle,
    CardDescription,
    CardContent,
    CardFooter,
} from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import ErrorAlert from '@/components/shared/ErrorAlert';
import { resetPassword } from '@/lib/api/auth';
import { ArrowLeft, Lock, Mail } from 'lucide-react';

const resetSchema = z
    .object({
        email: z.string().email('Correo electrónico inválido'),
        password: z.string().min(8, 'Mínimo 8 caracteres'),
        password_confirmation: z.string().min(1, 'Confirma tu contraseña'),
    })
    .refine((data) => data.password === data.password_confirmation, {
        message: 'Las contraseñas no coinciden',
        path: ['password_confirmation'],
    });

type ResetForm = z.infer<typeof resetSchema>;

export default function ResetPasswordPage() {
    useEffect(() => {
        document.title = 'Restablecer Contraseña - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const [searchParams] = useSearchParams();
    const token = searchParams.get('token') || '';
    const [error, setError] = useState<string | null>(null);

    const {
        register,
        handleSubmit,
        formState: { errors, isSubmitting },
    } = useForm<ResetForm>({
        resolver: zodResolver(resetSchema),
        defaultValues: { email: '', password: '', password_confirmation: '' },
    });

    const onSubmit = async (data: ResetForm) => {
        setError(null);
        try {
            await resetPassword({ ...data, token });
            navigate('/login', { state: { message: 'Contraseña restablecida exitosamente' } });
        } catch (err: unknown) {
            if (err && typeof err === 'object' && 'response' in err) {
                const axiosErr = err as {
                    response?: { data?: { message?: string; errors?: Record<string, string[]> } };
                };
                const msg =
                    axiosErr.response?.data?.message ||
                    axiosErr.response?.data?.errors?.email?.[0] ||
                    'Error al restablecer la contraseña';
                setError(msg);
            } else {
                setError('Error de conexión');
            }
        }
    };

    return (
        <Card>
            <CardHeader className="text-center">
                <CardTitle>Restablecer Contraseña</CardTitle>
                <CardDescription>Ingresa tu nueva contraseña</CardDescription>
            </CardHeader>
            <form onSubmit={handleSubmit(onSubmit)}>
                <CardContent className="space-y-4">
                    <ErrorAlert message={error} onClose={() => setError(null)} />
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
                        <Label htmlFor="password">Nueva contraseña</Label>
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
                        <Label htmlFor="password_confirmation">Confirmar contraseña</Label>
                        <div className="relative">
                            <Lock className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                            <Input
                                id="password_confirmation"
                                type="password"
                                className="pl-9"
                                error={!!errors.password_confirmation}
                                {...register('password_confirmation')}
                            />
                        </div>
                        {errors.password_confirmation && (
                            <p className="text-xs text-destructive font-medium">
                                {errors.password_confirmation.message}
                            </p>
                        )}
                    </div>
                </CardContent>
                <CardFooter className="flex-col space-y-2">
                    <Button type="submit" className="w-full" loading={isSubmitting}>
                        {isSubmitting ? 'Restableciendo...' : 'Restablecer contraseña'}
                    </Button>
                    <Link
                        to="/login"
                        className="flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground transition-colors"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Volver al inicio de sesión
                    </Link>
                </CardFooter>
            </form>
        </Card>
    );
}
