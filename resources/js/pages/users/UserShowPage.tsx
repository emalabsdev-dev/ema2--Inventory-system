import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Card, CardContent } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import StatusBadge from '@/components/shared/StatusBadge';
import LoadingScreen from '@/components/shared/LoadingScreen';
import { fetchUser } from '@/lib/api/users';
import { useAuthStore } from '@/stores/authStore';
import { ArrowLeft, Pencil, User, Calendar } from 'lucide-react';

export default function UserShowPage() {
    useEffect(() => {
        document.title = 'Usuario - InventoryPro';
    }, []);
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const currentUser = useAuthStore((s) => s.user);
    const canEdit = currentUser?.permissions?.includes('users.edit');

    const { data: user, isLoading } = useQuery({
        queryKey: ['user', id],
        queryFn: () => fetchUser(id!),
    });

    if (isLoading) return <LoadingScreen />;

    if (!user) {
        return <p className="text-center text-muted-foreground mt-12">Usuario no encontrado</p>;
    }

    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center justify-between">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/users')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">Usuario</h1>
                        <p className="text-muted-foreground text-sm">Detalle del usuario</p>
                    </div>
                </div>
                {canEdit && (
                    <Button onClick={() => navigate(`/users/${id}/edit`)}>
                        <Pencil className="h-4 w-4" />
                        Editar
                    </Button>
                )}
            </div>

            <Card>
                <CardContent className="p-6">
                    <div className="flex items-center gap-4 mb-6">
                        <div className="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary/10 text-primary">
                            <User className="h-7 w-7" />
                        </div>
                        <div>
                            <h2 className="text-lg font-semibold">{user.name}</h2>
                            <p className="text-sm text-muted-foreground">{user.email}</p>
                        </div>
                    </div>

                    <div className="grid grid-cols-2 gap-4">
                        <div className="space-y-1">
                            <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">
                                Estado
                            </p>
                            <StatusBadge status={user.status} />
                        </div>
                        <div className="space-y-1">
                            <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">
                                Email verificado
                            </p>
                            <p className="text-sm font-medium">
                                {user.email_verified_at ? 'Sí' : 'No'}
                            </p>
                        </div>
                        <div className="space-y-1">
                            <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">
                                Roles
                            </p>
                            <div className="flex flex-wrap gap-1">
                                {user.roles.length > 0 ? (
                                    user.roles.map((r) => (
                                        <Badge key={r.id} variant="secondary" size="sm">
                                            {r.name}
                                        </Badge>
                                    ))
                                ) : (
                                    <p className="text-sm text-muted-foreground">Sin roles</p>
                                )}
                            </div>
                        </div>
                        <div className="space-y-1">
                            <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider">
                                Creado
                            </p>
                            <p className="text-sm font-medium flex items-center gap-1.5">
                                <Calendar className="h-3.5 w-3.5 text-muted-foreground" />
                                {new Date(user.created_at).toLocaleDateString('es-ES')}
                            </p>
                        </div>
                    </div>

                    {user.permissions.length > 0 && (
                        <div className="mt-6 pt-6 border-t border-border/50">
                            <p className="text-xs text-muted-foreground font-medium uppercase tracking-wider mb-3">
                                Permisos
                            </p>
                            <div className="flex flex-wrap gap-1.5">
                                {user.permissions.map((perm) => (
                                    <Badge key={perm} variant="default" size="sm">
                                        {perm}
                                    </Badge>
                                ))}
                            </div>
                        </div>
                    )}
                </CardContent>
            </Card>
        </div>
    );
}
