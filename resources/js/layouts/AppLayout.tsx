import { Outlet, useNavigate, useLocation } from 'react-router-dom';
import { useAuthStore } from '@/stores/authStore';
import { useThemeStore } from '@/stores/themeStore';
import { useState, useRef, useEffect } from 'react';
import { Dropdown } from '@/components/ui/dropdown';
import NotificationBadge from '@/components/notifications/NotificationBadge';
import NotificationDropdown from '@/components/notifications/NotificationDropdown';
import {
    LayoutDashboard,
    Tag,
    Package,
    Warehouse,
    ShoppingCart,
    DollarSign,
    Users,
    Truck,
    Shield,
    Settings,
    BarChart3,
    CreditCard,
    ClipboardList,
    Bell,
    Search,
    Sun,
    Moon,
    LogOut,
    ChevronLeft,
    ChevronRight,
    Menu,
    User,
    Sparkles,
    History,
    type LucideIcon,
} from 'lucide-react';

type NavigationItem = {
    label: string;
    icon: LucideIcon;
    path: string;
    disabled?: boolean;
};

type NavigationGroup = {
    group: string;
    items: NavigationItem[];
};

const navigation: NavigationGroup[] = [
    {
        group: 'GENERAL',
        items: [{ label: 'Dashboard', icon: LayoutDashboard, path: '/' }],
    },
    {
        group: 'CATÁLOGO',
        items: [
            { label: 'Productos', icon: Package, path: '/products' },
            { label: 'Categorías', icon: Tag, path: '/categories' },
            { label: 'Stock por Almacén', icon: Warehouse, path: '/warehouse-products' },
            { label: 'Movimientos', icon: Warehouse, path: '/inventory-movements' },
            { label: 'Kardex', icon: ClipboardList, path: '/kardex' },
            { label: 'Conteos Físicos', icon: ClipboardList, path: '/stock-counts' },
            { label: 'Devoluciones Clientes', icon: ClipboardList, path: '/customer-returns' },
            { label: 'Devoluciones Proveedores', icon: ClipboardList, path: '/supplier-returns' },
            { label: 'Almacenes', icon: Warehouse, path: '/warehouses' },
        ],
    },
    {
        group: 'TRANSACCIONES',
        items: [
            { label: 'Compras', icon: ShoppingCart, path: '/purchases' },
            { label: 'Ventas', icon: DollarSign, path: '/sales' },
            { label: 'Transferencias', icon: Warehouse, path: '/transfers' },
        ],
    },
    {
        group: 'PERSONAS',
        items: [
            { label: 'Clientes', icon: Users, path: '/customers' },
            { label: 'Proveedores', icon: Truck, path: '/suppliers' },
        ],
    },
    {
        group: 'FINANCIERO',
        items: [
            { label: 'Cuentas por Cobrar', icon: CreditCard, path: '/accounts-receivable' },
            { label: 'Cuentas por Pagar', icon: DollarSign, path: '/accounts-payable' },
        ],
    },
    {
        group: 'ADMINISTRACIÓN',
        items: [
            { label: 'Usuarios', icon: Shield, path: '/users' },
            { label: 'Roles', icon: Shield, path: '/roles' },
            { label: 'Auditoría', icon: History, path: '/audit-logs' },
            { label: 'Notificaciones', icon: Bell, path: '/notifications' },
            { label: 'Configuración', icon: Settings, path: '/settings' },
        ],
    },
    {
        group: 'ANÁLISIS',
        items: [{ label: 'Reportes', icon: BarChart3, path: '/reports' }],
    },
];

const pageTitles: Record<string, string> = {
    '/': 'Dashboard',
    '/products': 'Productos',
    '/warehouses': 'Almacenes',
    '/warehouse-products': 'Stock por Almacén',
    '/inventory-movements': 'Movimientos',
    '/kardex': 'Kardex',
    '/stock-counts': 'Conteos Físicos',
    '/customer-returns': 'Devoluciones Clientes',
    '/supplier-returns': 'Devoluciones Proveedores',
    '/accounts-receivable': 'Cuentas por Cobrar',
    '/accounts-payable': 'Cuentas por Pagar',
    '/customers': 'Clientes',
    '/suppliers': 'Proveedores',
    '/purchases': 'Compras',
    '/sales': 'Ventas',
    '/transfers': 'Transferencias',
    '/categories': 'Categorías',
    '/users': 'Usuarios',
    '/roles': 'Roles',
    '/audit-logs': 'Auditoría',
    '/notifications': 'Notificaciones',
    '/settings': 'Configuración',
    '/reports': 'Reportes',
    '/profile': 'Perfil',
};

function pageTitle(path: string): string {
    const segment = '/' + path.split('/').filter(Boolean)[0];
    return pageTitles[segment] || segment.charAt(1).toUpperCase() + segment.slice(2);
}

export default function AppLayout() {
    const navigate = useNavigate();
    const location = useLocation();
    const { user, logout } = useAuthStore();
    const { isDark, toggle } = useThemeStore();
    const [sidebarCollapsed, setSidebarCollapsed] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);
    const [searchOpen, setSearchOpen] = useState(false);
    const [notificationOpen, setNotificationOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState('');
    const searchRef = useRef<HTMLInputElement>(null);

    useEffect(() => {
        const handler = (e: KeyboardEvent) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                setSearchOpen(true);
                setTimeout(() => searchRef.current?.focus(), 100);
            }
            if (e.key === 'Escape') {
                setSearchOpen(false);
                setMobileOpen(false);
            }
        };
        document.addEventListener('keydown', handler);
        return () => document.removeEventListener('keydown', handler);
    }, []);

    const handleLogout = async () => {
        try {
            const { logout: logoutApi } = await import('@/lib/api/auth');
            await logoutApi();
        } catch {
            /* ignore */
        }
        logout();
        navigate('/login');
    };

    const isActive = (path: string) => {
        if (path === '/') return location.pathname === '/';
        return location.pathname.startsWith(path);
    };

    const searchablePages = navigation.flatMap((g) =>
        g.items.map((item) => ({ ...item, group: g.group })),
    );

    const filteredPages = searchQuery
        ? searchablePages.filter(
              (p) =>
                  p.label.toLowerCase().includes(searchQuery.toLowerCase()) ||
                  p.group.toLowerCase().includes(searchQuery.toLowerCase()),
          )
        : searchablePages;

    const collapsedSidebar = sidebarCollapsed && !mobileOpen;
    const sidebarWidth = collapsedSidebar ? 'w-16' : 'w-56';

    return (
        <div className="min-h-screen bg-background">
            {/* Mobile overlay */}
            {mobileOpen && (
                <div
                    className="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden"
                    onClick={() => setMobileOpen(false)}
                />
            )}

            {/* Sidebar */}
            <aside
                className={`fixed inset-y-0 left-0 z-50 ${sidebarWidth} bg-sidebar border-r border-sidebar-border flex flex-col transition-all duration-300 ease-in-out
                    ${mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'}`}
            >
                {/* Logo */}
                <div className="flex items-center h-14 px-4 border-b border-sidebar-border shrink-0">
                    <div className="flex items-center gap-2.5 min-w-0">
                        <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-primary/70 text-primary-foreground shadow-sm shrink-0">
                            <Sparkles className="h-4 w-4" />
                        </div>
                        {!collapsedSidebar && (
                            <div className="min-w-0">
                                <span className="font-semibold text-sm text-foreground truncate block leading-tight">
                                    InventoryPro
                                </span>
                                <span className="text-[10px] text-sidebar-foreground/50 font-medium tracking-wide">
                                    Enterprise SaaS
                                </span>
                            </div>
                        )}
                    </div>
                </div>

                {/* Navigation */}
                <nav className="flex-1 overflow-y-auto py-4 px-2 space-y-5 scrollbar-none">
                    {navigation.map((group) => (
                        <div key={group.group}>
                            {!collapsedSidebar && (
                                <p className="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-sidebar-foreground/40">
                                    {group.group}
                                </p>
                            )}
                            <div className="space-y-0.5">
                                {group.items.map((item) => {
                                    const active = !item.disabled && isActive(item.path);
                                    const Icon = item.icon;
                                    return (
                                        <button
                                            key={item.path}
                                            disabled={item.disabled}
                                            onClick={() => {
                                                if (!item.disabled) {
                                                    navigate(item.path);
                                                    setMobileOpen(false);
                                                    setSearchOpen(false);
                                                }
                                            }}
                                            className={`relative flex items-center gap-3 w-full rounded-lg text-sm font-medium transition-all duration-150
                                                 ${collapsedSidebar ? 'justify-center px-0 py-2.5' : 'px-3 py-2'}
                                                ${
                                                    active
                                                        ? 'bg-sidebar-accent/10 text-sidebar-accent before:absolute before:left-0 before:top-1/2 before:-translate-y-1/2 before:w-0.5 before:h-5 before:bg-sidebar-accent before:rounded-full'
                                                        : 'text-sidebar-foreground hover:bg-sidebar-muted hover:text-foreground'
                                                }
                                                ${item.disabled ? 'opacity-40 cursor-not-allowed select-none' : 'cursor-pointer'}
                                            `}
                                            title={collapsedSidebar ? item.label : undefined}
                                        >
                                            <Icon className="h-4 w-4 shrink-0" />
                                            {!collapsedSidebar && (
                                                <span className="flex-1 text-left truncate">
                                                    {item.label}
                                                </span>
                                            )}
                                            {!collapsedSidebar && item.disabled && (
                                                <span className="text-[9px] font-semibold uppercase tracking-wider px-1.5 py-0.5 rounded-full bg-sidebar-muted text-sidebar-foreground/40 border border-sidebar-border shrink-0">
                                                    Próximamente
                                                </span>
                                            )}
                                        </button>
                                    );
                                })}
                            </div>
                            {group !== navigation[navigation.length - 1] && !collapsedSidebar && (
                                <div className="mt-4 mx-3 border-t border-sidebar-border/50" />
                            )}
                        </div>
                    ))}
                </nav>

                {/* User footer */}
                <div className="border-t border-sidebar-border p-2">
                    <button
                        onClick={() => navigate('/profile')}
                        className={`flex items-center gap-3 w-full rounded-lg text-sm transition-all duration-150 hover:bg-sidebar-muted
                             ${collapsedSidebar ? 'justify-center p-2' : 'p-2'}`}
                    >
                        <div className="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-primary/80 to-primary text-primary-foreground shrink-0 text-xs font-semibold shadow-sm">
                            {user?.name?.charAt(0)?.toUpperCase() || 'U'}
                        </div>
                        {!collapsedSidebar && (
                            <div className="flex-1 min-w-0 text-left">
                                <p className="text-sm font-medium truncate text-foreground">
                                    {user?.name || 'Usuario'}
                                </p>
                                <p className="text-[11px] text-sidebar-foreground/60 truncate">
                                    {user?.email || ''}
                                </p>
                            </div>
                        )}
                    </button>
                    <button
                        onClick={handleLogout}
                        className={`flex items-center gap-3 w-full rounded-lg text-sm text-sidebar-foreground hover:text-destructive hover:bg-destructive/10 transition-all duration-150 mt-1
                             ${collapsedSidebar ? 'justify-center p-2' : 'p-2'}`}
                        title="Cerrar sesión"
                    >
                        <LogOut className="h-4 w-4 shrink-0" />
                        {!collapsedSidebar && <span>Cerrar sesión</span>}
                    </button>
                </div>

                {/* Collapse toggle */}
                <button
                    onClick={() => setSidebarCollapsed(!sidebarCollapsed)}
                    className="hidden lg:flex items-center justify-center h-8 border-t border-sidebar-border text-sidebar-foreground/60 hover:text-foreground hover:bg-sidebar-muted transition-all"
                >
                    {sidebarCollapsed ? (
                        <ChevronRight className="h-4 w-4" />
                    ) : (
                        <ChevronLeft className="h-4 w-4" />
                    )}
                </button>
            </aside>

            {/* Main area */}
            <div
                className={`transition-all duration-300 ease-in-out ${sidebarCollapsed ? 'lg:ml-16' : 'lg:ml-56'}`}
            >
                {/* Navbar */}
                <header className="sticky top-0 z-30 h-14 border-b border-border/50 bg-background/80 backdrop-blur-md">
                    <div className="flex items-center h-full px-4 gap-3">
                        {/* Mobile menu */}
                        <button
                            className="lg:hidden p-2 rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-colors"
                            onClick={() => setMobileOpen(true)}
                        >
                            <Menu className="h-5 w-5" />
                        </button>

                        {/* Breadcrumbs */}
                        <nav className="hidden sm:flex items-center gap-1.5 text-sm">
                            <button
                                onClick={() => navigate('/')}
                                className="text-muted-foreground hover:text-foreground transition-colors text-sm"
                            >
                                Dashboard
                            </button>
                            {location.pathname !== '/' && (
                                <>
                                    <span className="text-muted-foreground/30 mx-0.5">/</span>
                                    <span className="text-foreground font-medium text-sm">
                                        {pageTitle(location.pathname)}
                                    </span>
                                </>
                            )}
                        </nav>

                        <div className="flex-1" />

                        {/* Global search button */}
                        <button
                            onClick={() => setSearchOpen(true)}
                            className="hidden md:flex items-center gap-2 h-8 px-3 rounded-lg border border-input bg-background text-sm text-muted-foreground hover:border-foreground/20 hover:text-foreground transition-all min-w-[200px]"
                        >
                            <Search className="h-3.5 w-3.5" />
                            <span>Buscar...</span>
                            <kbd className="ml-auto text-[10px] px-1.5 py-0.5 rounded border border-border bg-muted font-mono text-muted-foreground/60">
                                ⌘K
                            </kbd>
                        </button>

                        {/* Search modal */}
                        {searchOpen && (
                            <div
                                className="fixed inset-0 z-50 animate-fade-in"
                                onClick={() => setSearchOpen(false)}
                            >
                                <div className="fixed inset-0 bg-black/20 backdrop-blur-sm" />
                                <div className="fixed top-[12%] left-1/2 -translate-x-1/2 w-full max-w-lg animate-slide-up">
                                    <div
                                        className="bg-card rounded-xl border border-border/50 shadow-2xl overflow-hidden"
                                        onClick={(e) => e.stopPropagation()}
                                    >
                                        <div className="flex items-center gap-3 px-4 py-3 border-b border-border/50">
                                            <Search className="h-4 w-4 text-muted-foreground shrink-0" />
                                            <input
                                                ref={searchRef}
                                                value={searchQuery}
                                                onChange={(e) => setSearchQuery(e.target.value)}
                                                placeholder="Buscar páginas y funcionalidades..."
                                                className="flex-1 bg-transparent border-none outline-none text-sm placeholder:text-muted-foreground/40"
                                            />
                                            <button
                                                onClick={() => setSearchOpen(false)}
                                                className="text-[11px] text-muted-foreground/60 px-1.5 py-0.5 rounded border border-border bg-muted font-medium"
                                            >
                                                ESC
                                            </button>
                                        </div>
                                        <div className="max-h-64 overflow-y-auto p-2">
                                            {filteredPages.length === 0 ? (
                                                <div className="px-3 py-8 text-center text-sm text-muted-foreground">
                                                    No se encontraron resultados para "{searchQuery}
                                                    "
                                                </div>
                                            ) : (
                                                filteredPages.map((page) => {
                                                    const Icon = page.icon;
                                                    return (
                                                        <button
                                                            key={page.path}
                                                            onClick={() => {
                                                                if (!page.disabled) {
                                                                    navigate(page.path);
                                                                    setSearchOpen(false);
                                                                    setSearchQuery('');
                                                                }
                                                            }}
                                                            className={`flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm transition-colors ${
                                                                page.disabled
                                                                    ? 'opacity-40 cursor-not-allowed'
                                                                    : 'hover:bg-accent text-foreground'
                                                            }`}
                                                            disabled={page.disabled}
                                                        >
                                                            <div className="flex items-center justify-center w-7 h-7 rounded-lg bg-muted text-muted-foreground">
                                                                <Icon className="h-3.5 w-3.5" />
                                                            </div>
                                                            <div className="flex-1 text-left">
                                                                <span className="font-medium">
                                                                    {page.label}
                                                                </span>
                                                                <span className="text-muted-foreground/50 ml-2 text-xs">
                                                                    {page.group}
                                                                </span>
                                                            </div>
                                                            {page.disabled && (
                                                                <span className="text-[9px] font-semibold uppercase px-1.5 py-0.5 rounded-full bg-muted text-muted-foreground/50">
                                                                    Próximamente
                                                                </span>
                                                            )}
                                                        </button>
                                                    );
                                                })
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* Actions */}
                        <button
                            onClick={toggle}
                            className="p-2 rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-all"
                            title={isDark ? 'Modo claro' : 'Modo oscuro'}
                        >
                            {isDark ? <Sun className="h-4 w-4" /> : <Moon className="h-4 w-4" />}
                        </button>

                        <div className="relative">
                            <NotificationBadge
                                onClick={() => setNotificationOpen((prev) => !prev)}
                            />
                            {notificationOpen && (
                                <NotificationDropdown onClose={() => setNotificationOpen(false)} />
                            )}
                        </div>

                        {/* User dropdown */}
                        <Dropdown
                            align="end"
                            items={[
                                {
                                    label: 'Mi Perfil',
                                    icon: <User className="h-4 w-4" />,
                                    onClick: () => navigate('/profile'),
                                },
                                {
                                    label: isDark ? 'Modo Claro' : 'Modo Oscuro',
                                    icon: isDark ? (
                                        <Sun className="h-4 w-4" />
                                    ) : (
                                        <Moon className="h-4 w-4" />
                                    ),
                                    onClick: toggle,
                                },
                                {
                                    label: 'Cerrar Sesión',
                                    icon: <LogOut className="h-4 w-4" />,
                                    onClick: handleLogout,
                                    variant: 'destructive',
                                },
                            ]}
                        >
                            <button className="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-primary/80 to-primary text-primary-foreground text-xs font-semibold hover:shadow-md transition-all cursor-pointer">
                                {user?.name?.charAt(0)?.toUpperCase() || 'U'}
                            </button>
                        </Dropdown>
                    </div>
                </header>

                {/* Page content */}
                <main className="p-6 animate-fade-in">
                    <Outlet />
                </main>
            </div>
        </div>
    );
}
