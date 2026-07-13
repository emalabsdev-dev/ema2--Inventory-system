import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { createAccountsPayable } from '@/lib/api/accountsPayable';
import { toast } from '@/components/ui/toast';
import { ArrowLeft } from 'lucide-react';

export default function AccountsPayableFormPage() {
    useEffect(() => {
        document.title = 'Nueva CxP - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [purchaseOrderId, setPurchaseOrderId] = useState('');
    const [dueAt, setDueAt] = useState('');
    const mutation = useMutation({
        mutationFn: () =>
            createAccountsPayable({ purchase_order_id: purchaseOrderId, due_at: dueAt || null }),
        onSuccess: (account) => {
            queryClient.invalidateQueries({ queryKey: ['accounts-payable'] });
            toast({ variant: 'success', title: 'Cuenta creada' });
            navigate(`/accounts-payable/${account.id}`);
        },
    });
    return (
        <div className="max-w-2xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button variant="ghost" size="icon" onClick={() => navigate('/accounts-payable')}>
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Nueva Cuenta por Pagar</h1>
                    <p className="text-sm text-muted-foreground">
                        Asocia una compra recibida existente
                    </p>
                </div>
            </div>
            <Card>
                <CardHeader>
                    <CardTitle>Datos</CardTitle>
                </CardHeader>
                <CardContent className="space-y-4">
                    <div className="space-y-1.5">
                        <Label>ID de compra</Label>
                        <Input
                            value={purchaseOrderId}
                            onChange={(event) => setPurchaseOrderId(event.target.value)}
                            placeholder="UUID de la compra recibida"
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
                        <Button variant="outline" onClick={() => navigate('/accounts-payable')}>
                            Cancelar
                        </Button>
                        <Button
                            loading={mutation.isPending}
                            disabled={!purchaseOrderId}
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
