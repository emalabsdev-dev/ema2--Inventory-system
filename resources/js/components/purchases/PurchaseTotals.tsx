interface PurchaseTotalsProps {
    subtotal: number;
    taxPercentage: number;
    taxAmount: number;
    discountPercentage: number;
    discountAmount: number;
    shippingCost: number;
    total: number;
}

export default function PurchaseTotals({
    subtotal,
    taxPercentage,
    taxAmount,
    discountPercentage,
    discountAmount,
    shippingCost,
    total,
}: PurchaseTotalsProps) {
    const formatCurrency = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    return (
        <div className="bg-muted/20 rounded-lg border border-border/30 p-4 space-y-2">
            <div className="flex justify-between text-sm">
                <span className="text-muted-foreground">Subtotal</span>
                <span className="font-medium">{formatCurrency(subtotal)}</span>
            </div>
            {taxPercentage > 0 && (
                <div className="flex justify-between text-sm">
                    <span className="text-muted-foreground">IVA ({taxPercentage}%)</span>
                    <span className="font-medium">{formatCurrency(taxAmount)}</span>
                </div>
            )}
            {discountPercentage > 0 && (
                <div className="flex justify-between text-sm">
                    <span className="text-muted-foreground">Descuento ({discountPercentage}%)</span>
                    <span className="font-medium text-destructive">
                        -{formatCurrency(discountAmount)}
                    </span>
                </div>
            )}
            {shippingCost > 0 && (
                <div className="flex justify-between text-sm">
                    <span className="text-muted-foreground">Envío</span>
                    <span className="font-medium">{formatCurrency(shippingCost)}</span>
                </div>
            )}
            <div className="flex justify-between text-base font-bold pt-2 border-t border-border/50">
                <span>Total</span>
                <span className="text-primary">{formatCurrency(total)}</span>
            </div>
        </div>
    );
}
