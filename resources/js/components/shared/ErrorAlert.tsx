import { Alert, AlertTitle, AlertDescription } from '@/components/ui/alert';

interface ErrorAlertProps {
    message: string | null;
    onClose?: () => void;
}

export default function ErrorAlert({ message, onClose }: ErrorAlertProps) {
    if (!message) return null;

    return (
        <Alert variant="error" onClose={onClose}>
            <AlertTitle>Error</AlertTitle>
            <AlertDescription>{message}</AlertDescription>
        </Alert>
    );
}
