import { useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { Button } from '@/components/ui/button';
import { FileQuestion } from 'lucide-react';

export default function NotFoundPage() {
    const navigate = useNavigate();

    useEffect(() => {
        document.title = '404 - Página no encontrada';
    }, []);

    return (
        <div className="flex min-h-screen items-center justify-center bg-background">
            <div className="max-w-md text-center animate-fade-in">
                <div className="flex items-center justify-center w-20 h-20 mx-auto rounded-2xl bg-muted text-muted-foreground">
                    <FileQuestion className="h-10 w-10" />
                </div>
                <h1 className="mt-6 text-5xl font-bold tracking-tight">404</h1>
                <p className="mt-2 text-lg font-semibold">Página no encontrada</p>
                <p className="mt-2 text-muted-foreground">
                    La página que buscas no existe o ha sido movida.
                </p>
                <Button className="mt-6" onClick={() => navigate('/')}>
                    Volver al inicio
                </Button>
            </div>
        </div>
    );
}
