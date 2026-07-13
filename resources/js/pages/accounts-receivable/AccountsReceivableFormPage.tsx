import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { createAccountsReceivable } from '@/lib/api/accountsReceivable';
import { toast } from '@/components/ui/toast';
import { ArrowLeft } from 'lucide-react';

export default function AccountsReceivableFormPage() {
    useEffect(() => {
        document.title = 'Nueva CxC - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [saleId, setSaleId] = useState('');
    const [dueAt, setDueAt] = useState('');
    const mutation = useMutation({
        mutationFn: () => createAccountsReceivable({ sale_id: saleId, due_at: dueAt || null }),
        onSuccess: (account) => {
            queryClient.invalidateQueries({ queryKey: ['accounts-receivable'] });
            toast({ variant: 'success', title: 'Cuenta creada' });
            navigate(`/accounts-receivable/${account.id}`);
        },
    });
    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button
                    variant="ghost"
                    size="icon"
                    onClick={() => navigate('/accounts-receivable')}
                >
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Nueva Cuenta por Cobrar</h1>
                    <p className="text-sm text-muted-foreground">
                        Asocia una venta completada existente
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Datos</CardTitle>
                </CardHeader>
                <CardContent className="space-y-4">
                    <div className="space-y-1.5">
                        <Label>ID de venta</Label>
                        <Input
                            value={saleId}
                            onChange={(event) => setSaleId(event.target.value)}
                            placeholder="UUID de la venta completada"
                        />
                    </div>
                    <div className="space-y-1.5">
                        <Label>Fecha de vencimiento</Label>
                        <Input
                            type="date"
                            value={dueAt}
                            onChange={(event) => setDueAt(event.target.value)}
                        />
                    </div>
                    <div className="flex justify-end gap-2">
                        <Button variant="outline" onClick={() => navigate('/accounts-receivable')}>
                            Cancelar
                        </Button>
                        <Button
                            loading={mutation.isPending}
                            disabled={!saleId}
                            onClick={() => mutation.mutate()}
                        >
                            Crear cuenta
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    );
}
