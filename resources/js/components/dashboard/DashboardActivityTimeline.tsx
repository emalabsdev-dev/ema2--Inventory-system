import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import type { DashboardActivityItem } from '@/types';
import { useNavigate } from 'react-router-dom';

export default function DashboardActivityTimeline({
    items,
    loading,
}: {
    items?: DashboardActivityItem[];
    loading: boolean;
}) {
    const navigate = useNavigate();

    return (
        <Card>
            <CardHeader>
                <CardTitle>Actividad reciente</CardTitle>
            </CardHeader>
            <CardContent className="space-y-3">
                {loading
                    ? Array.from({ length: 8 }).map((_, index) => (
                          <Skeleton key={index} className="h-14" />
                      ))
                    : (items ?? []).map((item) => (
                          <button
                              key={item.id}
                              onClick={() => navigate(item.url)}
                              className="flex w-full items-start gap-3 rounded-lg border border-border/40 p-3 text-left transition-colors hover:bg-accent/40"
                          >
                              <span className="mt-1 h-2.5 w-2.5 rounded-full bg-primary" />
                              <span className="min-w-0 flex-1">
                                  <span className="block text-sm font-medium">{item.title}</span>
                                  <span className="block truncate text-xs text-muted-foreground">
                                      {item.description}
                                  </span>
                              </span>
                              <span className="flex shrink-0 flex-col items-end gap-1">
                                  <Badge variant="outline">{item.module}</Badge>
                                  <span className="text-[11px] text-muted-foreground">
                                      {new Date(item.date).toLocaleString('es-ES')}
                                  </span>
                              </span>
                          </button>
                      ))}
            </CardContent>
        </Card>
    );
}
