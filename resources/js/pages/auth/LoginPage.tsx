import { useEffect, useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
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
import { useAuthStore } from '@/stores/authStore';
import { login as loginApi } from '@/lib/api/auth';
import { Mail, Lock } from 'lucide-react';

const loginSchema = z.object({
    email: z.string().email('Correo electrónico inválido'),
    password: z.string().min(1, 'La contraseña es requerida'),
});

type LoginForm = z.infer<typeof loginSchema>;

export default function LoginPage() {
    useEffect(() => {
        document.title = 'Iniciar Sesión - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const { setUser } = useAuthStore();
    const [error, setError] = useState<string | null>(null);

    const {
        register,
        handleSubmit,
        formState: { errors, isSubmitting },
    } = useForm<LoginForm>({
        resolver: zodResolver(loginSchema),
    });

    const onSubmit = async (data: LoginForm) => {
        setError(null);
        try {
            const response = await loginApi(data.email, data.password);
            setUser(response.user);
            navigate('/');
        } catch (err: unknown) {
            if (err && typeof err === 'object' && 'response' in err) {
                const axiosErr = err as {
                    response?: { data?: { message?: string; errors?: Record<string, string[]> } };
                };
                const msg =
                    axiosErr.response?.data?.message ||
                    axiosErr.response?.data?.errors?.email?.[0] ||
                    'Error al iniciar sesión';
                setError(msg);
            } else {
                setError('Error de conexión');
            }
        }
    };

    return (
        <Card>
            <CardHeader className="text-center">
                <CardTitle>Iniciar Sesión</CardTitle>
                <CardDescription>Ingresa tus credenciales para acceder al sistema</CardDescription>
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
                                placeholder="correo@ejemplo.com"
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
                        <Label htmlFor="password">Contraseña</Label>
                        <div className="relative">
                            <Lock className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                            <Input
                                id="password"
                                type="password"
                                placeholder="••••••••"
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
                    <div className="text-sm text-right">
                        <Link
                            to="/forgot-password"
                            className="text-primary hover:underline font-medium"
                        >
                            ¿Olvidaste tu contraseña?
                        </Link>
                    </div>
                </CardContent>
                <CardFooter>
                    <Button type="submit" className="w-full" loading={isSubmitting}>
                        {isSubmitting ? 'Ingresando...' : 'Ingresar'}
                    </Button>
                </CardFooter>
            </form>
        </Card>
    );
}
