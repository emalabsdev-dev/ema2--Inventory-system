import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { DashboardWarehouseMetric } from '@/types';

export default function DashboardWarehouseCard({
    stock = [],
    value = [],
}: {
    stock?: DashboardWarehouseMetric[];
    value?: DashboardWarehouseMetric[];
}) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Almacenes destacados</CardTitle>
            </CardHeader>
            <CardContent className="grid gap-4 md:grid-cols-2">
                <div className="space-y-2">
                    <h4 className="text-sm font-semibold">Stock</h4>
                    {stock.map((item) => (
                        <div
                            key={item.warehouse_id}
                            className="flex justify-between rounded-lg bg-muted/30 p-2 text-sm"
                        >
                            <span>{item.name}</span>
                            <strong>{item.quantity ?? 0}</strong>
                        </div>
                    ))}
                </div>
                <div className="space-y-2">
                    <h4 className="text-sm font-semibold">Valor</h4>
                    {value.map((item) => (
                        <div
                            key={item.warehouse_id}
                            className="flex justify-between rounded-lg bg-muted/30 p-2 text-sm"
                        >
                            <span>{item.name}</span>
                            <strong>${(item.value ?? 0).toLocaleString('es-ES')}</strong>
                        </div>
                    ))}
                </div>
            </CardContent>
        </Card>
    );
}
