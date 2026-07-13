import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import FinanceAccountDetail from '@/components/finance/FinanceAccountDetail';
import PaymentDialog from '@/components/finance/PaymentDialog';
import {
    fetchAccountsPayableItem,
    markAccountsPayablePaid,
    payAccountsPayable,
} from '@/lib/api/accountsPayable';
import { toast } from '@/components/ui/toast';
import { ArrowLeft, CreditCard } from 'lucide-react';

export default function AccountsPayableShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [payOpen, setPayOpen] = useState(false);
    useEffect(() => {
        document.title = 'Detalle CxP - InventoryPro';
    }, []);
    const { data: account, isLoading } = useQuery({
        queryKey: ['accounts-payable-item', id],
        queryFn: () => fetchAccountsPayableItem(id!),
        enabled: !!id,
    });
    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['accounts-payable-item', id] });
        queryClient.invalidateQueries({ queryKey: ['accounts-payable'] });
        queryClient.invalidateQueries({ queryKey: ['accounts-payable-stats'] });
    };
    const payMutation = useMutation({
        mutationFn: (payload: Parameters<typeof payAccountsPayable>[1]) =>
            payAccountsPayable(id!, payload),
        onSuccess: () => {
            invalidate();
            setPayOpen(false);
            toast({ variant: 'success', title: 'Pago registrado' });
        },
    });
    const markPaidMutation = useMutation({
        mutationFn: () => markAccountsPayablePaid(id!),
        onSuccess: () => {
            invalidate();
            toast({ variant: 'success', title: 'Cuenta saldada' });
        },
    });
    if (isLoading)
        return (
            <div className="max-w-5xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!account) return <div className="text-center py-20">Cuenta no encontrada</div>;
    return (
        <div className="max-w-5xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={() => navigate('/accounts-payable')}
                    >
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">
                            {account.purchase_order?.order_number ?? 'Cuenta por pagar'}
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            {account.supplier?.company_name || 'Proveedor'}
                        </p>
                    </div>
                </div>
                {account.pending_amount > 0 && account.status !== 'cancelled' && (
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            loading={markPaidMutation.isPending}
                            onClick={() => markPaidMutation.mutate()}
                        >
                            Marcar pagada
                        </Button>
                        <Button onClick={() => setPayOpen(true)}>
                            <CreditCard className="h-4 w-4" />
                            Registrar pago
                        </Button>
                    </div>
                )}
            </div>
            <FinanceAccountDetail account={account} title="Resumen de pago" />
            <PaymentDialog
                open={payOpen}
                pendingAmount={account.pending_amount}
                loading={payMutation.isPending}
                onCancel={() => setPayOpen(false)}
                onConfirm={(payload) => payMutation.mutate(payload)}
            />
        </div>
    );
}
