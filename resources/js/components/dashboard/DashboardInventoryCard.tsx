import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { DashboardStats } from '@/types';

export default function DashboardInventoryCard({ stats }: { stats?: DashboardStats }) {
    const inventory = stats?.inventory;
    return (
        <Card>
            <CardHeader>
                <CardTitle>Inventario</CardTitle>
            </CardHeader>
            <CardContent className="space-y-3">
                <div className="flex justify-between text-sm">
                    <span>Productos</span>
                    <strong>{inventory?.products ?? 0}</strong>
                </div>
                <div className="flex justify-between text-sm">
                    <span>Categorías</span>
                    <strong>{inventory?.categories ?? 0}</strong>
                </div>
                <div className="flex justify-between text-sm">
                    <span>Almacenes</span>
                    <strong>{inventory?.warehouses ?? 0}</strong>
                </div>
                <div className="flex justify-between text-sm">
                    <span>Stock disponible</span>
                    <strong>{inventory?.available_quantity ?? 0}</strong>
                </div>
            </CardContent>
        </Card>
    );
}
