import React, { useEffect } from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate, useNavigate } from 'react-router-dom';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

import AuthLayout from '@/layouts/AuthLayout';
import AppLayout from '@/layouts/AppLayout';
import ErrorBoundary from '@/components/shared/ErrorBoundary';
import { ToastContainer } from '@/components/ui/toast';
import { useAuthStore } from '@/stores/authStore';

import '../css/app.css';

const LoginPage = React.lazy(() => import('@/pages/auth/LoginPage'));
const ForgotPasswordPage = React.lazy(() => import('@/pages/auth/ForgotPasswordPage'));
const ResetPasswordPage = React.lazy(() => import('@/pages/auth/ResetPasswordPage'));
const NotFoundPage = React.lazy(() => import('@/pages/errors/NotFoundPage'));
const DashboardPage = React.lazy(() => import('@/pages/dashboard/DashboardPage'));
const ProfilePage = React.lazy(() => import('@/pages/profile/ProfilePage'));
const UsersListPage = React.lazy(() => import('@/pages/users/UsersListPage'));
const UserFormPage = React.lazy(() => import('@/pages/users/UserFormPage'));
const UserShowPage = React.lazy(() => import('@/pages/users/UserShowPage'));
const RolesListPage = React.lazy(() => import('@/pages/roles/RolesListPage'));
const RoleFormPage = React.lazy(() => import('@/pages/roles/RoleFormPage'));
const CategoriesListPage = React.lazy(() => import('@/pages/categories/CategoriesListPage'));
const CategoryFormPage = React.lazy(() => import('@/pages/categories/CategoryFormPage'));
const ProductsListPage = React.lazy(() => import('@/pages/products/ProductsListPage'));
const ProductFormPage = React.lazy(() => import('@/pages/products/ProductFormPage'));
const ProductShowPage = React.lazy(() => import('@/pages/products/ProductShowPage'));
const ClientsListPage = React.lazy(() => import('@/pages/clients/ClientsListPage'));
const ClientFormPage = React.lazy(() => import('@/pages/clients/ClientFormPage'));
const ClientShowPage = React.lazy(() => import('@/pages/clients/ClientShowPage'));
const SuppliersListPage = React.lazy(() => import('@/pages/suppliers/SuppliersListPage'));
const SupplierFormPage = React.lazy(() => import('@/pages/suppliers/SupplierFormPage'));
const SupplierShowPage = React.lazy(() => import('@/pages/suppliers/SupplierShowPage'));
const PurchaseListPage = React.lazy(() => import('@/pages/purchases/PurchaseListPage'));
const PurchaseFormPage = React.lazy(() => import('@/pages/purchases/PurchaseFormPage'));
const PurchaseShowPage = React.lazy(() => import('@/pages/purchases/PurchaseShowPage'));
const SalesListPage = React.lazy(() => import('@/pages/sales/SalesListPage'));
const SaleFormPage = React.lazy(() => import('@/pages/sales/SaleFormPage'));
const SaleShowPage = React.lazy(() => import('@/pages/sales/SaleShowPage'));
const TransferListPage = React.lazy(() => import('@/pages/transfers/TransferListPage'));
const TransferFormPage = React.lazy(() => import('@/pages/transfers/TransferFormPage'));
const TransferShowPage = React.lazy(() => import('@/pages/transfers/TransferShowPage'));
const StockCountListPage = React.lazy(() => import('@/pages/stock-counts/StockCountListPage'));
const StockCountFormPage = React.lazy(() => import('@/pages/stock-counts/StockCountFormPage'));
const StockCountShowPage = React.lazy(() => import('@/pages/stock-counts/StockCountShowPage'));
const CustomerReturnListPage = React.lazy(
    () => import('@/pages/customer-returns/CustomerReturnListPage'),
);
const CustomerReturnFormPage = React.lazy(
    () => import('@/pages/customer-returns/CustomerReturnFormPage'),
);
const CustomerReturnShowPage = React.lazy(
    () => import('@/pages/customer-returns/CustomerReturnShowPage'),
);
const SupplierReturnListPage = React.lazy(
    () => import('@/pages/supplier-returns/SupplierReturnListPage'),
);
const SupplierReturnFormPage = React.lazy(
    () => import('@/pages/supplier-returns/SupplierReturnFormPage'),
);
const SupplierReturnShowPage = React.lazy(
    () => import('@/pages/supplier-returns/SupplierReturnShowPage'),
);
const AccountsReceivableListPage = React.lazy(
    () => import('@/pages/accounts-receivable/AccountsReceivableListPage'),
);
const AccountsReceivableFormPage = React.lazy(
    () => import('@/pages/accounts-receivable/AccountsReceivableFormPage'),
);
const AccountsReceivableShowPage = React.lazy(
    () => import('@/pages/accounts-receivable/AccountsReceivableShowPage'),
);
const AccountsPayableListPage = React.lazy(
    () => import('@/pages/accounts-payable/AccountsPayableListPage'),
);
const AccountsPayableFormPage = React.lazy(
    () => import('@/pages/accounts-payable/AccountsPayableFormPage'),
);
const AccountsPayableShowPage = React.lazy(
    () => import('@/pages/accounts-payable/AccountsPayableShowPage'),
);
const ReportsCenterPage = React.lazy(() => import('@/pages/reports/ReportsCenterPage'));
const WarehousesListPage = React.lazy(() => import('@/pages/warehouses/WarehousesListPage'));
const WarehouseFormPage = React.lazy(() => import('@/pages/warehouses/WarehouseFormPage'));
const WarehouseShowPage = React.lazy(() => import('@/pages/warehouses/WarehouseShowPage'));
const WarehouseProductsListPage = React.lazy(
    () => import('@/pages/warehouse-products/WarehouseProductsListPage'),
);
const WarehouseProductFormPage = React.lazy(
    () => import('@/pages/warehouse-products/WarehouseProductFormPage'),
);
const WarehouseProductShowPage = React.lazy(
    () => import('@/pages/warehouse-products/WarehouseProductShowPage'),
);
const InventoryMovementsListPage = React.lazy(
    () => import('@/pages/inventory-movements/InventoryMovementsListPage'),
);
const InventoryMovementFormPage = React.lazy(
    () => import('@/pages/inventory-movements/InventoryMovementFormPage'),
);
const InventoryMovementShowPage = React.lazy(
    () => import('@/pages/inventory-movements/InventoryMovementShowPage'),
);
const KardexListPage = React.lazy(() => import('@/pages/kardex/KardexListPage'));
const AuditLogsListPage = React.lazy(() => import('@/pages/audit-logs/AuditLogsListPage'));
const AuditLogShowPage = React.lazy(() => import('@/pages/audit-logs/AuditLogShowPage'));
const NotificationListPage = React.lazy(() => import('@/pages/notifications/NotificationListPage'));
const NotificationShowPage = React.lazy(() => import('@/pages/notifications/NotificationShowPage'));
const SystemSettingsListPage = React.lazy(() => import('@/pages/settings/SystemSettingsListPage'));
const SystemSettingFormPage = React.lazy(() => import('@/pages/settings/SystemSettingFormPage'));
const SystemSettingShowPage = React.lazy(() => import('@/pages/settings/SystemSettingShowPage'));

const queryClient = new QueryClient({
    defaultOptions: {
        queries: {
            staleTime: 5 * 60 * 1000,
            retry: 1,
            retryDelay: (attemptIndex) => Math.min(1000 * 2 ** attemptIndex, 10000),
            refetchOnWindowFocus: false,
        },
    },
});

queryClient.setQueryDefaults(['user'], { staleTime: 30 * 1000 });
queryClient.setQueryDefaults(['permissions'], { staleTime: 30 * 60 * 1000 });

function ProtectedRoute({ children }: { children: React.ReactNode }) {
    const navigate = useNavigate();
    const isAuthenticated = useAuthStore((state) => state.isAuthenticated);
    const logout = useAuthStore((state) => state.logout);

    useEffect(() => {
        const handleUnauthorized = () => {
            logout();
            navigate('/login', { replace: true });
        };

        window.addEventListener('auth:unauthorized', handleUnauthorized);

        return () => {
            window.removeEventListener('auth:unauthorized', handleUnauthorized);
        };
    }, [navigate, logout]);

    if (!isAuthenticated) {
        return <Navigate to="/login" replace />;
    }
    return <>{children}</>;
}

function PublicRoute({ children }: { children: React.ReactNode }) {
    const isAuthenticated = useAuthStore((state) => state.isAuthenticated);
    if (isAuthenticated) {
        return <Navigate to="/" replace />;
    }
    return <>{children}</>;
}

function App() {
    return (
        <React.StrictMode>
            <QueryClientProvider client={queryClient}>
                <BrowserRouter>
                    <ErrorBoundary>
                        <ToastContainer />
                        <React.Suspense
                            fallback={
                                <div className="p-6 text-sm text-muted-foreground">Cargando...</div>
                            }
                        >
                            <Routes>
                                <Route
                                    element={
                                        <PublicRoute>
                                            <AuthLayout />
                                        </PublicRoute>
                                    }
                                >
                                    <Route path="/login" element={<LoginPage />} />
                                    <Route
                                        path="/forgot-password"
                                        element={<ForgotPasswordPage />}
                                    />
                                    <Route path="/reset-password" element={<ResetPasswordPage />} />
                                </Route>

                                <Route
                                    element={
                                        <ProtectedRoute>
                                            <AppLayout />
                                        </ProtectedRoute>
                                    }
                                >
                                    <Route path="/" element={<DashboardPage />} />
                                    <Route path="/profile" element={<ProfilePage />} />
                                    <Route path="/users" element={<UsersListPage />} />
                                    <Route path="/users/create" element={<UserFormPage />} />
                                    <Route path="/users/:id" element={<UserShowPage />} />
                                    <Route path="/users/:id/edit" element={<UserFormPage />} />
                                    <Route path="/roles" element={<RolesListPage />} />
                                    <Route path="/roles/create" element={<RoleFormPage />} />
                                    <Route path="/roles/:id/edit" element={<RoleFormPage />} />
                                    <Route path="/categories" element={<CategoriesListPage />} />
                                    <Route
                                        path="/categories/create"
                                        element={<CategoryFormPage />}
                                    />
                                    <Route
                                        path="/categories/:id/edit"
                                        element={<CategoryFormPage />}
                                    />
                                    <Route path="/products" element={<ProductsListPage />} />
                                    <Route path="/products/create" element={<ProductFormPage />} />
                                    <Route path="/products/:id" element={<ProductShowPage />} />
                                    <Route
                                        path="/products/:id/edit"
                                        element={<ProductFormPage />}
                                    />
                                    <Route path="/warehouses" element={<WarehousesListPage />} />
                                    <Route
                                        path="/warehouses/create"
                                        element={<WarehouseFormPage />}
                                    />
                                    <Route path="/warehouses/:id" element={<WarehouseShowPage />} />
                                    <Route
                                        path="/warehouses/:id/edit"
                                        element={<WarehouseFormPage />}
                                    />
                                    <Route
                                        path="/warehouse-products"
                                        element={<WarehouseProductsListPage />}
                                    />
                                    <Route
                                        path="/warehouse-products/create"
                                        element={<WarehouseProductFormPage />}
                                    />
                                    <Route
                                        path="/warehouse-products/:id"
                                        element={<WarehouseProductShowPage />}
                                    />
                                    <Route
                                        path="/warehouse-products/:id/edit"
                                        element={<WarehouseProductFormPage />}
                                    />
                                    <Route
                                        path="/inventory-movements"
                                        element={<InventoryMovementsListPage />}
                                    />
                                    <Route
                                        path="/inventory-movements/create"
                                        element={<InventoryMovementFormPage />}
                                    />
                                    <Route
                                        path="/inventory-movements/:id"
                                        element={<InventoryMovementShowPage />}
                                    />
                                    <Route path="/kardex" element={<KardexListPage />} />
                                    <Route path="/customers" element={<ClientsListPage />} />
                                    <Route path="/customers/create" element={<ClientFormPage />} />
                                    <Route path="/customers/:id" element={<ClientShowPage />} />
                                    <Route
                                        path="/customers/:id/edit"
                                        element={<ClientFormPage />}
                                    />
                                    <Route path="/suppliers" element={<SuppliersListPage />} />
                                    <Route
                                        path="/suppliers/create"
                                        element={<SupplierFormPage />}
                                    />
                                    <Route path="/suppliers/:id" element={<SupplierShowPage />} />
                                    <Route
                                        path="/suppliers/:id/edit"
                                        element={<SupplierFormPage />}
                                    />
                                    <Route path="/purchases" element={<PurchaseListPage />} />
                                    <Route
                                        path="/purchases/create"
                                        element={<PurchaseFormPage />}
                                    />
                                    <Route path="/purchases/:id" element={<PurchaseShowPage />} />
                                    <Route
                                        path="/purchases/:id/edit"
                                        element={<PurchaseFormPage />}
                                    />
                                    <Route path="/sales" element={<SalesListPage />} />
                                    <Route path="/sales/create" element={<SaleFormPage />} />
                                    <Route path="/sales/:id" element={<SaleShowPage />} />
                                    <Route path="/sales/:id/edit" element={<SaleFormPage />} />
                                    <Route path="/transfers" element={<TransferListPage />} />
                                    <Route
                                        path="/transfers/create"
                                        element={<TransferFormPage />}
                                    />
                                    <Route path="/transfers/:id" element={<TransferShowPage />} />
                                    <Route
                                        path="/transfers/:id/edit"
                                        element={<TransferFormPage />}
                                    />
                                    <Route path="/stock-counts" element={<StockCountListPage />} />
                                    <Route
                                        path="/stock-counts/create"
                                        element={<StockCountFormPage />}
                                    />
                                    <Route
                                        path="/stock-counts/:id"
                                        element={<StockCountShowPage />}
                                    />
                                    <Route
                                        path="/stock-counts/:id/edit"
                                        element={<StockCountFormPage />}
                                    />
                                    <Route
                                        path="/customer-returns"
                                        element={<CustomerReturnListPage />}
                                    />
                                    <Route
                                        path="/customer-returns/create"
                                        element={<CustomerReturnFormPage />}
                                    />
                                    <Route
                                        path="/customer-returns/:id"
                                        element={<CustomerReturnShowPage />}
                                    />
                                    <Route
                                        path="/customer-returns/:id/edit"
                                        element={<CustomerReturnFormPage />}
                                    />
                                    <Route
                                        path="/supplier-returns"
                                        element={<SupplierReturnListPage />}
                                    />
                                    <Route
                                        path="/supplier-returns/create"
                                        element={<SupplierReturnFormPage />}
                                    />
                                    <Route
                                        path="/supplier-returns/:id"
                                        element={<SupplierReturnShowPage />}
                                    />
                                    <Route
                                        path="/supplier-returns/:id/edit"
                                        element={<SupplierReturnFormPage />}
                                    />
                                    <Route
                                        path="/accounts-receivable"
                                        element={<AccountsReceivableListPage />}
                                    />
                                    <Route
                                        path="/accounts-receivable/create"
                                        element={<AccountsReceivableFormPage />}
                                    />
                                    <Route
                                        path="/accounts-receivable/:id"
                                        element={<AccountsReceivableShowPage />}
                                    />
                                    <Route
                                        path="/accounts-payable"
                                        element={<AccountsPayableListPage />}
                                    />
                                    <Route
                                        path="/accounts-payable/create"
                                        element={<AccountsPayableFormPage />}
                                    />
                                    <Route
                                        path="/accounts-payable/:id"
                                        element={<AccountsPayableShowPage />}
                                    />
                                    <Route path="/reports" element={<ReportsCenterPage />} />
                                    <Route path="/audit-logs" element={<AuditLogsListPage />} />
                                    <Route path="/audit-logs/:id" element={<AuditLogShowPage />} />
                                    <Route
                                        path="/notifications"
                                        element={<NotificationListPage />}
                                    />
                                    <Route
                                        path="/notifications/:id"
                                        element={<NotificationShowPage />}
                                    />
                                    <Route path="/settings" element={<SystemSettingsListPage />} />
                                    <Route
                                        path="/settings/create"
                                        element={<SystemSettingFormPage />}
                                    />
                                    <Route
                                        path="/settings/:id"
                                        element={<SystemSettingShowPage />}
                                    />
                                    <Route
                                        path="/settings/:id/edit"
                                        element={<SystemSettingFormPage />}
                                    />
                                </Route>

                                <Route path="*" element={<NotFoundPage />} />
                            </Routes>
                        </React.Suspense>
                    </ErrorBoundary>
                </BrowserRouter>
            </QueryClientProvider>
        </React.StrictMode>
    );
}

const root = document.getElementById('app');

if (root) {
    ReactDOM.createRoot(root).render(<App />);
}

export default App;
