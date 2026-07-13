import { useQuery } from '@tanstack/react-query';
import { fetchUnreadCount } from '@/lib/api/notifications';
import { Bell } from 'lucide-react';

export default function NotificationBadge({ onClick }: { onClick: () => void }) {
    const { data: count } = useQuery({
        queryKey: ['notification-unread-count'],
        queryFn: fetchUnreadCount,
        refetchInterval: 30_000,
        staleTime: 15_000,
    });

    return (
        <button
            onClick={onClick}
            className="relative p-2 rounded-lg hover:bg-accent transition-colors text-muted-foreground hover:text-foreground"
            title="Notificaciones"
        >
            <Bell className="h-5 w-5" />
            {count !== undefined && count > 0 && (
                <span className="absolute -top-0.5 -right-0.5 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-destructive rounded-full shadow-sm">
                    {count > 99 ? '99+' : count}
                </span>
            )}
        </button>
    );
}
