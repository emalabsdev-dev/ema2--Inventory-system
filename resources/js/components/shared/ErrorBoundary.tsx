import { Component, ErrorInfo, ReactNode } from 'react';
import { Button } from '@/components/ui/button';
import { AlertTriangle } from 'lucide-react';

interface Props {
    children: ReactNode;
}
interface State {
    hasError: boolean;
    error: Error | null;
}

export default class ErrorBoundary extends Component<Props, State> {
    constructor(props: Props) {
        super(props);
        this.state = { hasError: false, error: null };
    }

    static getDerivedStateFromError(error: Error): State {
        return { hasError: true, error };
    }

    componentDidCatch(error: Error, errorInfo: ErrorInfo): void {
        console.error('ErrorBoundary caught an error:', error, errorInfo);
    }

    handleReload = (): void => {
        window.location.reload();
    };

    render(): ReactNode {
        if (this.state.hasError) {
            return (
                <div className="flex min-h-screen items-center justify-center bg-background">
                    <div className="max-w-md text-center animate-fade-in">
                        <div className="flex items-center justify-center w-16 h-16 mx-auto rounded-2xl bg-destructive-subtle text-destructive">
                            <AlertTriangle className="h-8 w-8" />
                        </div>
                        <h1 className="mt-6 text-2xl font-bold tracking-tight">Algo salió mal</h1>
                        <p className="mt-2 text-muted-foreground">
                            Ocurrió un error inesperado. Por favor, intenta recargar la página.
                        </p>
                        <Button className="mt-6" onClick={this.handleReload}>
                            Recargar página
                        </Button>
                    </div>
                </div>
            );
        }
        return this.props.children;
    }
}
