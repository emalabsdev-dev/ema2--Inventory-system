import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import type { DashboardProductMetric } from '@/types';

function ProductList({ title, products }: { title: string; products: DashboardProductMetric[] }) {
    return (
        <div>
            <h4 className="mb-3 text-sm font-semibold">{title}</h4>
            <div className="space-y-2">
                {products.map((product) => (
                    <div
                        key={`${title}-${product.product_id}-${product.name}`}
                        className="flex items-center justify-between rounded-lg bg-muted/30 px-3 py-2"
                    >
                        <div className="min-w-0">
                            <p className="truncate text-sm font-medium">{product.name}</p>
                            <p className="text-xs text-muted-foreground">{product.sku}</p>
                        </div>
                        <span className="text-sm font-semibold">
                            {product.quantity ?? product.movements ?? 0}
                        </span>
                    </div>
                ))}
            </div>
        </div>
    );
}

export default function DashboardTopProducts({
    sold,
    purchased,
    loading,
}: {
    sold?: DashboardProductMetric[];
    purchased?: DashboardProductMetric[];
    loading: boolean;
}) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Top productos</CardTitle>
            </CardHeader>
            <CardContent>
                {loading ? (
                    <Skeleton className="h-72" />
                ) : (
                    <div className="grid gap-6 md:grid-cols-2">
                        <ProductList title="Vendidos" products={sold ?? []} />
                        <ProductList title="Comprados" products={purchased ?? []} />
                    </div>
                )}
            </CardContent>
        </Card>
    );
}
