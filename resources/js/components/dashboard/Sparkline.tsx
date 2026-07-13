import { cn } from '@/lib/utils';

interface SparklineProps {
    data: number[];
    color?: string;
    height?: number;
    width?: number;
    className?: string;
}

function Sparkline({
    data,
    color = 'hsl(var(--primary))',
    height = 40,
    width = 120,
    className,
}: SparklineProps) {
    if (data.length < 2) return null;

    const min = Math.min(...data);
    const max = Math.max(...data);
    const range = max - min || 1;
    const stepX = width / (data.length - 1);

    const points = data.map((v, i) => {
        const x = i * stepX;
        const y = height - ((v - min) / range) * (height - 4) - 2;
        return `${x},${y}`;
    });

    const areaPoints = `0,${height} ${points.join(' ')} ${width},${height}`;

    return (
        <svg
            viewBox={`0 0 ${width} ${height}`}
            width={width}
            height={height}
            className={cn('shrink-0', className)}
            preserveAspectRatio="none"
        >
            <defs>
                <linearGradient id={`sparkline-fill-${color}`} x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stopColor={color} stopOpacity="0.2" />
                    <stop offset="100%" stopColor={color} stopOpacity="0" />
                </linearGradient>
            </defs>
            <polygon points={areaPoints} fill={`url(#sparkline-fill-${color})`} />
            <polyline
                points={points.join(' ')}
                fill="none"
                stroke={color}
                strokeWidth="1.5"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
        </svg>
    );
}

export { Sparkline };
