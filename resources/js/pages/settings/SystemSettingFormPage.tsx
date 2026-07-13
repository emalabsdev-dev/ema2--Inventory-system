import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import type { UseFormRegisterReturn } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { ArrowLeft, FileText, KeyRound, Settings } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import ErrorAlert from '@/components/shared/ErrorAlert';
import {
    createSetting,
    fetchSetting,
    updateSetting,
    type SystemSettingFormData,
} from '@/lib/api/settings';
import { parseError } from '@/lib/errorParser';
import { toast } from '@/components/ui/toast';
import { settingGroups, settingTypes } from '@/components/settings/SystemSettingFilters';
import { settingGroupLabels } from '@/components/settings/SettingGroupBadge';
import type { SystemSettingType } from '@/types';

const settingSchema = z.object({
    group: z.string().min(1, 'El grupo es requerido'),
    key: z
        .string()
        .min(1, 'La clave es requerida')
        .regex(/^[a-z0-9_\-.]+$/, 'Usa minusculas, numeros, guiones, puntos o guion bajo'),
    type: z.string().min(1, 'El tipo es requerido'),
    value: z.string().optional().or(z.literal('')),
    description: z.string().optional().or(z.literal('')),
    is_public: z.boolean(),
});

type SettingForm = z.infer<typeof settingSchema>;

export default function SystemSettingFormPage() {
    const { id } = useParams<{ id: string }>();
    const isEdit = Boolean(id);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [error, setError] = useState<string | null>(null);
    useEffect(() => {
        document.title = isEdit
            ? 'Editar Configuracion - InventoryPro'
            : 'Nueva Configuracion - InventoryPro';
    }, [isEdit]);

    const { data: setting } = useQuery({
        queryKey: ['setting', id],
        queryFn: () => fetchSetting(id!),
        enabled: isEdit,
    });
    const {
        register,
        handleSubmit,
        reset,
        watch,
        formState: { errors, isSubmitting },
    } = useForm<SettingForm>({
        resolver: zodResolver(settingSchema),
        defaultValues: {
            group: 'company',
            key: '',
            type: 'string',
            value: '',
            description: '',
            is_public: false,
        },
    });
    const selectedType = watch('type') as SystemSettingType;

    useEffect(() => {
        if (setting) {
            reset({
                group: setting.group,
                key: setting.key,
                type: setting.type,
                value: formatFormValue(setting.value, setting.type),
                description: setting.description ?? '',
                is_public: setting.is_public,
            });
        }
    }, [setting, reset]);

    const createMutation = useMutation({
        mutationFn: (data: SystemSettingFormData) => createSetting(data),
        onSuccess: () => {
            invalidate();
            toast({ variant: 'success', title: 'Configuracion creada exitosamente' });
            navigate('/settings');
        },
        onError: (err) => setError(parseError(err, 'Error al crear configuracion')),
    });
    const updateMutation = useMutation({
        mutationFn: (data: Partial<SystemSettingFormData>) => updateSetting(id!, data),
        onSuccess: () => {
            invalidate();
            queryClient.invalidateQueries({ queryKey: ['setting', id] });
            toast({ variant: 'success', title: 'Configuracion actualizada exitosamente' });
            navigate('/settings');
        },
        onError: (err) => setError(parseError(err, 'Error al actualizar configuracion')),
    });

    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['settings'] });
        queryClient.invalidateQueries({ queryKey: ['setting-stats'] });
    };

    const onSubmit = (data: SettingForm) => {
        setError(null);
        const parsedValue = parseValue(data.value ?? '', data.type as SystemSettingType);
        if (parsedValue.error) {
            setError(parsedValue.error);
            return;
        }

        const payload: SystemSettingFormData = {
            group: data.group,
            key: data.key,
            type: data.type,
            value: parsedValue.value,
            description: data.description || undefined,
            is_public: data.is_public,
        };
        if (isEdit) updateMutation.mutate(payload);
        else createMutation.mutate(payload);
    };

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/settings')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {isEdit ? 'Editar Configuracion' : 'Nueva Configuracion'}
                    </h1>
                    <p className="text-muted-foreground text-sm">
                        Configura comportamiento funcional del negocio sin tocar variables tecnicas.
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>{isEdit ? 'Editar' : 'Crear'} configuracion</CardTitle>
                </CardHeader>
                <form onSubmit={handleSubmit(onSubmit)}>
                    <CardContent className="space-y-6">
                        <ErrorAlert message={error} onClose={() => setError(null)} />
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <PlainField label="Grupo" error={errors.group?.message}>
                                <Select
                                    options={settingGroups.map((item) => ({
                                        value: item,
                                        label: settingGroupLabels[item],
                                    }))}
                                    error={!!errors.group}
                                    {...register('group')}
                                />
                            </PlainField>
                            <PlainField label="Tipo" error={errors.type?.message}>
                                <Select
                                    options={settingTypes.map((item) => ({
                                        value: item,
                                        label: item,
                                    }))}
                                    error={!!errors.type}
                                    {...register('type')}
                                />
                            </PlainField>
                        </div>
                        <Field
                            label="Clave"
                            error={errors.key?.message}
                            icon={<KeyRound className="h-4 w-4" />}
                        >
                            <Input
                                className="pl-9 font-mono"
                                error={!!errors.key}
                                placeholder="company_name"
                                {...register('key')}
                            />
                        </Field>
                        <PlainField label="Valor" error={errors.value?.message}>
                            <DynamicValueInput type={selectedType} register={register('value')} />
                        </PlainField>
                        <PlainField label="Descripcion" error={errors.description?.message}>
                            <div className="relative">
                                <FileText className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                <Input
                                    className="pl-9"
                                    error={!!errors.description}
                                    {...register('description')}
                                />
                            </div>
                        </PlainField>
                        <label className="flex items-center gap-3 rounded-lg border border-border/50 bg-muted/20 p-4">
                            <input
                                type="checkbox"
                                className="h-4 w-4 rounded border-border text-primary focus:ring-primary/20"
                                {...register('is_public')}
                            />
                            <span>
                                <span className="block text-sm font-medium">
                                    Configuracion publica
                                </span>
                                <span className="text-xs text-muted-foreground">
                                    Puede ser consultada por pantallas y componentes que necesiten
                                    informacion funcional publica.
                                </span>
                            </span>
                        </label>
                        <div className="rounded-lg border border-border/50 bg-muted/20 p-4 text-xs text-muted-foreground flex gap-2">
                            <Settings className="h-4 w-4 shrink-0" />
                            No guardar credenciales, secretos, hosts, drivers ni configuraciones
                            tecnicas de Laravel. Este centro almacena solo preferencias funcionales
                            del negocio.
                        </div>
                        <div className="flex gap-3 pt-2">
                            <Button
                                type="submit"
                                loading={
                                    isSubmitting ||
                                    createMutation.isPending ||
                                    updateMutation.isPending
                                }
                            >
                                {isEdit ? 'Guardar cambios' : 'Crear configuracion'}
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => navigate('/settings')}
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

function DynamicValueInput({
    type,
    register,
}: {
    type: SystemSettingType;
    register: UseFormRegisterReturn<'value'>;
}) {
    if (type === 'json')
        return (
            <textarea
                className="min-h-32 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm font-mono"
                placeholder='{"enabled": true}'
                {...register}
            />
        );
    if (type === 'boolean')
        return (
            <Select
                options={[
                    { value: 'true', label: 'true' },
                    { value: 'false', label: 'false' },
                ]}
                {...register}
            />
        );
    const inputType =
        type === 'integer' || type === 'decimal'
            ? 'number'
            : type === 'email'
              ? 'email'
              : type === 'url'
                ? 'url'
                : type === 'date'
                  ? 'date'
                  : type === 'time'
                    ? 'time'
                    : 'text';
    return <Input type={inputType} step={type === 'decimal' ? '0.01' : undefined} {...register} />;
}

function parseValue(value: string, type: SystemSettingType): { value: unknown; error?: string } {
    if (type === 'json') {
        try {
            return { value: JSON.parse(value || '{}') };
        } catch {
            return { value: null, error: 'El valor JSON no es valido.' };
        }
    }
    if (type === 'integer') return { value: Number.parseInt(value, 10) };
    if (type === 'decimal') return { value: Number.parseFloat(value) };
    if (type === 'boolean') return { value: value === 'true' };
    return { value };
}

function formatFormValue(value: unknown, type: SystemSettingType): string {
    if (type === 'json') return JSON.stringify(value ?? {}, null, 2);
    if (typeof value === 'boolean') return value ? 'true' : 'false';
    return value === null || value === undefined ? '' : String(value);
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
