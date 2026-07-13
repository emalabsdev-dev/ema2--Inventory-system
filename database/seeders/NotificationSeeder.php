<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->first()?->id;
        if (! $userId) {
            return;
        }

        $notifications = [
            [
                'user_id' => $userId,
                'type' => 'purchase.received',
                'category' => NotificationCategoryEnum::Purchase,
                'level' => NotificationLevelEnum::Success,
                'title' => 'Compra recibida',
                'message' => 'La orden de compra PO-001 ha sido recibida completamente.',
                'data' => ['order_number' => 'PO-001', 'items' => 5],
                'icon' => 'shopping-cart',
                'action_url' => '/purchases/1',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'sale.completed',
                'category' => NotificationCategoryEnum::Sale,
                'level' => NotificationLevelEnum::Success,
                'title' => 'Venta completada',
                'message' => 'La venta INV-001 ha sido completada exitosamente.',
                'data' => ['invoice_number' => 'INV-001', 'total' => 1500.00],
                'icon' => 'check-circle',
                'action_url' => '/sales/1',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'inventory.low_stock',
                'category' => NotificationCategoryEnum::Inventory,
                'level' => NotificationLevelEnum::Warning,
                'title' => 'Stock bajo detectado',
                'message' => 'Varios productos tienen stock por debajo del mínimo.',
                'data' => ['affected_products' => 3],
                'icon' => 'alert-triangle',
                'action_url' => '/warehouse-products',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'transfer.completed',
                'category' => NotificationCategoryEnum::Transfer,
                'level' => NotificationLevelEnum::Info,
                'title' => 'Transferencia completada',
                'message' => 'La transferencia TR-001 entre almacenes ha sido completada.',
                'data' => ['transfer_number' => 'TR-001'],
                'icon' => 'refresh-cw',
                'action_url' => '/transfers/1',
                'is_read' => true,
                'read_at' => now()->subHour(),
            ],
            [
                'user_id' => $userId,
                'type' => 'finance.payment_due',
                'category' => NotificationCategoryEnum::Finance,
                'level' => NotificationLevelEnum::Danger,
                'title' => 'Pago vencido',
                'message' => 'La cuenta por pagar CXP-001 tiene un pago vencido.',
                'data' => ['account_id' => 'CXP-001', 'amount' => 5000.00],
                'icon' => 'alert-triangle',
                'action_url' => '/accounts-payable/1',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'system.config_update',
                'category' => NotificationCategoryEnum::System,
                'level' => NotificationLevelEnum::Info,
                'title' => 'Configuración actualizada',
                'message' => 'La configuración del sistema ha sido actualizada.',
                'data' => ['section' => 'general'],
                'icon' => 'settings',
                'action_url' => '/settings',
                'is_read' => true,
                'read_at' => now()->subDay(),
            ],
            [
                'user_id' => $userId,
                'type' => 'security.login_alert',
                'category' => NotificationCategoryEnum::Security,
                'level' => NotificationLevelEnum::Warning,
                'title' => 'Inicio de sesión desde nueva ubicación',
                'message' => 'Se detectó un inicio de sesión desde una IP no reconocida.',
                'data' => ['ip' => '190.100.50.20', 'location' => 'Lima, Perú'],
                'icon' => 'shield',
                'action_url' => '/audit-logs',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'stock_count.completed',
                'category' => NotificationCategoryEnum::StockCount,
                'level' => NotificationLevelEnum::Info,
                'title' => 'Conteo físico completado',
                'message' => 'El conteo físico CT-001 ha sido completado con diferencias.',
                'data' => ['count_number' => 'CT-001', 'differences' => 2],
                'icon' => 'clipboard-list',
                'action_url' => '/stock-counts/1',
                'is_read' => false,
            ],
            [
                'user_id' => $userId,
                'type' => 'user.welcome',
                'category' => NotificationCategoryEnum::User,
                'level' => NotificationLevelEnum::Success,
                'title' => 'Bienvenido a InventoryPro',
                'message' => 'Tu cuenta ha sido creada exitosamente. Comienza a gestionar tu inventario.',
                'data' => [],
                'icon' => 'user-plus',
                'action_url' => '/',
                'is_read' => true,
                'read_at' => now()->subDays(2),
            ],
            [
                'user_id' => $userId,
                'type' => 'return.completed',
                'category' => NotificationCategoryEnum::Return,
                'level' => NotificationLevelEnum::Info,
                'title' => 'Devolución procesada',
                'message' => 'La devolución de cliente DC-001 ha sido procesada.',
                'data' => ['return_number' => 'DC-001'],
                'icon' => 'rotate-ccw',
                'action_url' => '/customer-returns/1',
                'is_read' => false,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::query()->create($notification);
        }
    }
}
