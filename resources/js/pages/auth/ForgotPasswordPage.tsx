import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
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
import { Alert, AlertTitle, AlertDescription } from '@/components/ui/alert';
import ErrorAlert from '@/components/shared/ErrorAlert';
import { forgotPassword } from '@/lib/api/auth';
import { ArrowLeft, Mail, CheckCircle } from 'lucide-react';

const forgotSchema = z.object({
    email: z.string().email('Correo electrónico inválido'),
});

type ForgotForm = z.infer<typeof forgotSchema>;

export default function ForgotPasswordPage() {
    useEffect(() => {
        document.title = 'Recuperar Contraseña - InventoryPro';
    }, []);
    const [success, setSuccess] = useState<string | null>(null);
    const [error, setError] = useState<string | null>(null);

    const {
        register,
        handleSubmit,
        formState: { errors, isSubmitting },
    } = useForm<ForgotForm>({
        resolver: zodResolver(forgotSchema),
    });

    const onSubmit = async (data: ForgotForm) => {
        setError(null);
        setSuccess(null);
        try {
            const response = await forgotPassword(data.email);
            setSuccess(response.message);
        } catch (err: unknown) {
            if (err && typeof err === 'object' && 'response' in err) {
                const axiosErr = err as {
                    response?: { data?: { message?: string; errors?: Record<string, string[]> } };
                };
                const msg =
                    axiosErr.response?.data?.message ||
                    axiosErr.response?.data?.errors?.email?.[0] ||
                    'Error al enviar el enlace';
                setError(msg);
            } else {
                setError('Error de conexión');
            }
        }
    };

    return (
        <Card>
            <CardHeader className="text-center">
                <CardTitle>Recuperar Contraseña</CardTitle>
                <CardDescription>
                    Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña
                </CardDescription>
            </CardHeader>
            <form onSubmit={handleSubmit(onSubmit)}>
                <CardContent className="space-y-4">
                    {success && (
                        <Alert variant="success">
                            <CheckCircle className="h-4 w-4" />
                            <AlertTitle>Correo enviado</AlertTitle>
                            <AlertDescription>{success}</AlertDescription>
                        </Alert>
                    )}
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
                </CardContent>
                <CardFooter className="flex-col space-y-2">
                    <Button type="submit" className="w-full" loading={isSubmitting}>
                        {isSubmitting ? 'Enviando...' : 'Enviar enlace'}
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
