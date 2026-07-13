import { Outlet } from 'react-router-dom';
import { useThemeStore } from '@/stores/themeStore';
import { Moon, Sun, Package } from 'lucide-react';

export default function AuthLayout() {
    const { isDark, toggle } = useThemeStore();

    return (
        <div className="relative min-h-screen flex flex-col items-center justify-center bg-background p-4">
            {/* Theme toggle */}
            <button
                onClick={toggle}
                className="fixed top-4 right-4 p-2 rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-all"
                title={isDark ? 'Modo claro' : 'Modo oscuro'}
            >
                {isDark ? <Sun className="h-5 w-5" /> : <Moon className="h-5 w-5" />}
            </button>

            {/* Logo */}
            <div className="mb-8 flex flex-col items-center gap-3">
                <div className="flex items-center justify-center w-12 h-12 rounded-2xl bg-primary text-primary-foreground shadow-lg">
                    <Package className="h-6 w-6" />
                </div>
                <div className="text-center">
                    <h1 className="text-xl font-bold tracking-tight">InventoryPro</h1>
                    <p className="text-sm text-muted-foreground mt-0.5">Sistema de Gestión</p>
                </div>
            </div>

            <div className="w-full max-w-sm animate-slide-up">
                <Outlet />
            </div>
        </div>
    );
}
