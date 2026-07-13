import BaseMovementTypeBadge from '@/components/inventory-movements/MovementTypeBadge';
import type { InventoryMovementType } from '@/types';

export default function MovementTypeBadge({ type }: { type: InventoryMovementType }) {
    return <BaseMovementTypeBadge type={type} />;
}
