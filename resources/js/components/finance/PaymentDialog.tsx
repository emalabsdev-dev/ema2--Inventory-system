import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Dialog } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import type { PaymentFormData } from '@/lib/api/accountsReceivable';

interface Props {
    open: boolean;
    pendingAmount: number;
    loading?: boolean;
    kind?: 'payment' | 'collection';
    onCancel: () => void;
    onConfirm: (data: PaymentFormData) => void;
}

export default function PaymentDialog({
    open,
    pendingAmount,
    loading,
    kind = 'payment',
    onCancel,
    onConfirm,
}: Props) {
    const [amount, setAmount] = useState('');
    const [paidAt, setPaidAt] = useState(new Date().toISOString().slice(0, 10));
    const [paymentMethod, setPaymentMethod] = useState('bank_transfer');
    const [reference, setReference] = useState('');
    const [notes, setNotes] = useState('');

    const submit = () => {
        const value = Number(amount);
        if (!value || value <= 0 || value > pendingAmount) return;
        onConfirm({
            amount: value,
            paid_at: paidAt,
            payment_method: paymentMethod,
            reference: reference || null,
            notes: notes || null,
        });
    };

    const label = kind === 'collection' ? 'cobro' : 'pago';

    return (
        <Dialog
            open={open}
            onClose={onCancel}
            title={`Registrar ${label}`}
            description={`Saldo pendiente: ${money(pendingAmount)}`}
        >
            <div className="space-y-4">
                <div className="space-y-1.5">
                    <Label>Monto</Label>
                    <Input
                        type="number"
                        min="0.01"
                        max={pendingAmount}
                        step="0.01"
                        value={amount}
                        onChange={(event) => setAmount(event.target.value)}
                        placeholder="0.00"
                    />
                </div>
                <div className="space-y-1.5">
                    <Label>Fecha</Label>
                    <Input
                        type="date"
                        value={paidAt}
                        onChange={(event) => setPaidAt(event.target.value)}
                    />
                </div>
                <div className="space-y-1.5">
                    <Label>Método</Label>
                    <Select
                        value={paymentMethod}
                        onChange={(event) => setPaymentMethod(event.target.value)}
                        options={[
                            { value: 'bank_transfer', label: 'Transferencia' },
                            { value: 'cash', label: 'Efectivo' },
                            { value: 'credit_card', label: 'Tarjeta' },
                            { value: 'manual', label: 'Manual' },
                        ]}
                    />
                </div>
                <div className="space-y-1.5">
                    <Label>Referencia</Label>
                    <Input
                        value={reference}
                        onChange={(event) => setReference(event.target.value)}
                        placeholder="Operación, voucher o nota"
                    />
                </div>
                <div className="space-y-1.5">
                    <Label>Notas</Label>
                    <Input
                        value={notes}
                        onChange={(event) => setNotes(event.target.value)}
                        placeholder="Notas internas"
                    />
                </div>
                <div className="flex justify-end gap-2 pt-2">
                    <Button variant="outline" onClick={onCancel}>
                        Cancelar
                    </Button>
                    <Button loading={loading} onClick={submit}>
                        Guardar {label}
                    </Button>
                </div>
            </div>
        </Dialog>
    );
}

function money(value: number) {
    return (
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
    );
}
