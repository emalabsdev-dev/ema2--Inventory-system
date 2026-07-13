import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import ErrorAlert from '@/components/shared/ErrorAlert';
import LoadingScreen from '@/components/shared/LoadingScreen';
import {
    fetchRole,
    createRole,
    updateRole,
    fetchPermissions,
    type RoleFormData,
} from '@/lib/api/roles';
import { parseError } from '@/lib/errorParser';
import { ArrowLeft } from 'lucide-react';

const preprocessNumbers = (val: unknown) => (Array.isArray(val) ? val.map(Number) : []);

const roleSchema = z.object({
    name: z.string().min(1, 'El nombre es requerido'),
    description: z.string().optional(),
    permissions: z.preprocess(preprocessNumbers, z.array(z.number()).optional()),
});

type RoleFormInput = z.input<typeof roleSchema>;
type RoleForm = z.output<typeof roleSchema>;

export default function RoleFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const roleId = id ? Number(id) : undefined;
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    useEffect(() => {
        document.title = isEdit ? 'Editar Rol - InventoryPro' : 'Nuevo Rol - InventoryPro';
    }, [isEdit]);
    const [success, setSuccess] = useState<string | null>(null);
    const [error, setError] = useState<string | null>(null);

    const { data: role, isLoading: roleLoading } = useQuery({
        queryKey: ['role', roleId],
        queryFn: () => fetchRole(roleId!),
        enabled: isEdit,
    });

    const { data: permissions } = useQuery({
        queryKey: ['permissions'],
        queryFn: () => fetchPermissions(),
    });

    const groupedPermissions = permissions
        ? Object.entries(
              permissions.reduce<Record<string, typeof permissions>>(
                  (acc, perm) => {
                      const group = perm.name.split('.')[0];
                      if (!acc[group]) acc[group] = [];
                      (acc[group] as typeof permissions).push(perm);
                      return acc;
                  },
                  {} as Record<string, typeof permissions>,
              ),
          )
        : [];

    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting },
    } = useForm<RoleFormInput, unknown, RoleForm>({
        resolver: zodResolver(roleSchema),
        defaultValues: { name: '', description: '', permissions: [] },
    });

    useEffect(() => {
        if (role) {
            reset({
                name: role.name,
                description: role.description ?? '',
                permissions: role.permissions?.map((p) => String(p.id)),
            });
        }
    }, [role, reset]);

    const createMutation = useMutation({
        mutationFn: (data: RoleFormData) => createRole(data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['roles'] });
            setSuccess('Rol creado exitosamente');
            navigate('/roles');
        },
        onError: (err) => setError(parseError(err, 'Error al crear rol')),
    });

    const updateMutation = useMutation({
        mutationFn: (data: Partial<RoleFormData>) => updateRole(roleId!, data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['roles'] });
            queryClient.invalidateQueries({ queryKey: ['role', roleId] });
            setSuccess('Rol actualizado exitosamente');
            navigate('/roles');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar rol')),
    });

    const onSubmit = async (data: RoleForm) => {
        setError(null);
        setSuccess(null);
        const payload: RoleFormData = {
            name: data.name,
            description: data.description || undefined,
            permissions: (data.permissions ?? []).map(Number),
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    if (isEdit && roleLoading) return <LoadingScreen />;

    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/roles')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Rol' : 'Nuevo Rol'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        {isEdit
                            ? 'Modifica los permisos del rol'
                            : 'Crea un nuevo rol con permisos'}
                    </p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} Rol</CardTitle>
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
                            <Input id="name" error={!!errors.name} {...register('name')} />
                            {errors.name && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.name.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="description">Descripción</Label>
                            <Input
                                id="description"
                                error={!!errors.description}
                                {...register('description')}
                            />
                            {errors.description && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.description.message}
                                </p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label>Permisos</Label>
                            {groupedPermissions.map(([group, perms]) => (
                                <div key={group} className="space-y-1.5">
                                    <p className="text-xs font-semibold text-muted-foreground uppercase tracking-wider">
                                        {group}
                                    </p>
                                    <div className="grid grid-cols-2 gap-1.5">
                                        {perms.map((perm) => (
                                            <label
                                                key={perm.id}
                                                className="flex items-center gap-2.5 p-2.5 rounded-lg border border-border/50 text-sm hover:bg-accent transition-colors cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary/5"
                                            >
                                                <input
                                                    type="checkbox"
                                                    value={perm.id}
                                                    {...register('permissions')}
                                                    className="rounded border-input text-primary focus:ring-primary"
                                                />
                                                {perm.name}
                                            </label>
                                        ))}
                                    </div>
                                </div>
                            ))}
                            {errors.permissions && (
                                <p className="text-xs text-destructive font-medium">
                                    {errors.permissions.message}
                                </p>
                            )}
                        </div>

                        <div className="flex gap-3 pt-2">
                            <Button type="submit" loading={isSubmitting}>
                                {isEdit ? 'Guardar cambios' : 'Crear rol'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/roles')}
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
