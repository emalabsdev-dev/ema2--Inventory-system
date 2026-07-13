import DashboardActivityTimeline from '@/components/dashboard/DashboardActivityTimeline';
import DashboardAuditCard from '@/components/dashboard/DashboardAuditCard';
import DashboardCharts from '@/components/dashboard/DashboardCharts';
import DashboardFilters from '@/components/dashboard/DashboardFilters';
import DashboardFinancialCard from '@/components/dashboard/DashboardFinancialCard';
import DashboardInventoryCard from '@/components/dashboard/DashboardInventoryCard';
import DashboardNotificationsCard from '@/components/dashboard/DashboardNotificationsCard';
import DashboardStatsCards from '@/components/dashboard/DashboardStatsCards';
import DashboardSummary from '@/components/dashboard/DashboardSummary';
import DashboardTopProducts from '@/components/dashboard/DashboardTopProducts';
import DashboardWarehouseCard from '@/components/dashboard/DashboardWarehouseCard';
import { QuickActions } from '@/components/dashboard/QuickActions';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { fetchDashboard } from '@/lib/api/dashboard';
import { useAuthStore } from '@/stores/authStore';
import type { DashboardFilters as Filters } from '@/types';
import { useQuery } from '@tanstack/react-query';
import {
    ClipboardList,
    ClipboardPlus,
    Package,
    Shield,
    ShoppingCart,
    Tag,
    Truck,
    UserPlus,
    Users,
    Zap,
} from 'lucide-react';
import { useEffect, useState } from 'react';

export default function DashboardPage() {
    useEffect(() => {
        document.title = 'Dashboard Ejecutivo - InventoryPro';
    }, []);

    const user = useAuthStore((state) => state.user);
    const [filters, setFilters] = useState<Filters>({});

    const {
        data: dashboard,
        isLoading,
        isFetching,
        error,
    } = useQuery({
        queryKey: ['dashboard', filters],
        queryFn: () => fetchDashboard(filters),
    });

    const canViewUser = user?.permissions?.includes('users.view');
    const canViewCategory = user?.permissions?.includes('categories.view');
    const canCreateUser = user?.permissions?.includes('users.create');
    const canCreateCategory = user?.permissions?.includes('categories.create');
    const canCreateProduct = user?.permissions?.includes('products.create');
    const canCreateInventory = user?.permissions?.includes('inventory.create');
    const canCreateClient = user?.permissions?.includes('clients.create');
    const canCreateSupplier = user?.permissions?.includes('suppliers.create');
    const canCreatePurchase = user?.permissions?.includes('purchases.create');
    const canCreateSale = user?.permissions?.includes('sales.create');
    const loading = isLoading || isFetching;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Dashboard</h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Bienvenido{user?.name ? `, ${user.name}` : ''}. Vista ejecutiva con datos
                        reales del sistema.
                    </p>
                </div>
            </div>

            {error ? (
                <div className="rounded-lg border border-destructive/40 bg-destructive/10 p-4 text-sm text-destructive">
                    No se pudo cargar el dashboard. Revisa tu conexión o permisos.
                </div>
            ) : null}

            <DashboardSummary dashboard={dashboard} />
            <DashboardFilters filters={filters} onChange={setFilters} />
            <DashboardStatsCards stats={dashboard?.stats} loading={loading} />

            <div className="grid gap-6 xl:grid-cols-3">
                <div className="xl:col-span-2">
                    <DashboardActivityTimeline items={dashboard?.activity} loading={loading} />
                </div>
                <div className="space-y-6">
                    <DashboardInventoryCard stats={dashboard?.stats} />
                    <DashboardFinancialCard stats={dashboard?.stats} />
                </div>
            </div>

            <DashboardCharts charts={dashboard?.charts} loading={loading} />

            <div className="grid gap-6 xl:grid-cols-2">
                <DashboardTopProducts
                    sold={dashboard?.top_products.sold}
                    purchased={dashboard?.top_products.purchased}
                    loading={loading}
                />
                <DashboardWarehouseCard
                    stock={dashboard?.top_warehouses.stock}
                    value={dashboard?.top_warehouses.value}
                />
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <DashboardNotificationsCard stats={dashboard?.stats} />
                <DashboardAuditCard stats={dashboard?.stats} />
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>
                        <div className="flex items-center gap-2">
                            <Zap className="h-4 w-4 text-muted-foreground" />
                            Acciones Rápidas
                        </div>
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <QuickActions
                        actions={[
                            ...(canCreateUser
                                ? [
                                      {
                                          label: 'Crear Usuario',
                                          description: 'Añadir nuevo usuario',
                                          icon: UserPlus,
                                          path: '/users/create',
                                          color: 'info' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateProduct
                                ? [
                                      {
                                          label: 'Crear Producto',
                                          description: 'Nuevo SKU',
                                          icon: Package,
                                          path: '/products/create',
                                          color: 'primary' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateInventory
                                ? [
                                      {
                                          label: 'Movimiento',
                                          description: 'Actualizar stock',
                                          icon: ClipboardPlus,
                                          path: '/inventory-movements/create',
                                          color: 'info' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateCategory
                                ? [
                                      {
                                          label: 'Crear Categoría',
                                          description: 'Nueva categoría',
                                          icon: Tag,
                                          path: '/categories/create',
                                          color: 'warning' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateClient
                                ? [
                                      {
                                          label: 'Crear Cliente',
                                          description: 'Registrar cliente',
                                          icon: Users,
                                          path: '/customers/create',
                                          color: 'success' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateSupplier
                                ? [
                                      {
                                          label: 'Crear Proveedor',
                                          description: 'Añadir proveedor',
                                          icon: Truck,
                                          path: '/suppliers/create',
                                          color: 'warning' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreatePurchase
                                ? [
                                      {
                                          label: 'Nueva Compra',
                                          description: 'Crear orden',
                                          icon: ClipboardPlus,
                                          path: '/purchases/create',
                                          color: 'info' as const,
                                      },
                                  ]
                                : []),
                            ...(canCreateSale
                                ? [
                                      {
                                          label: 'Nueva Venta',
                                          description: 'Crear factura',
                                          icon: ShoppingCart,
                                          path: '/sales/create',
                                          color: 'success' as const,
                                      },
                                  ]
                                : []),
                            ...(canViewUser
                                ? [
                                      {
                                          label: 'Ver Usuarios',
                                          description: 'Gestionar usuarios',
                                          icon: Shield,
                                          path: '/users',
                                          color: 'primary' as const,
                                      },
                                  ]
                                : []),
                            ...(canViewCategory
                                ? [
                                      {
                                          label: 'Ver Categorías',
                                          description: 'Gestionar catálogo',
                                          icon: ClipboardList,
                                          path: '/categories',
                                          color: 'primary' as const,
                                      },
                                  ]
                                : []),
                        ]}
                    />
                </CardContent>
            </Card>
        </div>
    );
}
