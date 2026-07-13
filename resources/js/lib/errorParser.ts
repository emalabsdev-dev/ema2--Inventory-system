interface AxiosError {
    response?: {
        data?: {
            message?: string;
            errors?: Record<string, string[]>;
        };
    };
}

export function parseError(err: unknown, fallback: string): string {
    if (err && typeof err === 'object' && 'response' in err) {
        const axiosErr = err as AxiosError;
        return (
            axiosErr.response?.data?.message ??
            Object.values(axiosErr.response?.data?.errors ?? {}).flat()[0] ??
            fallback
        );
    }
    return 'Error de conexión';
}
