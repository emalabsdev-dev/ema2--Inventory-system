<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (SystemSetting::query()->exists()) {
            return;
        }

        $settings = [
            ['company', 'company_name', 'string', 'InventoryPro', 'Nombre comercial mostrado en documentos y reportes.', true],
            ['company', 'company_email', 'email', 'contacto@inventorypro.test', 'Correo funcional de contacto de la empresa.', true],
            ['company', 'company_website', 'url', 'https://inventorypro.test', 'Sitio web publico de la empresa.', true],
            ['inventory', 'default_low_stock_threshold', 'integer', 10, 'Umbral funcional de referencia para alertas de stock bajo.', false],
            ['inventory', 'allow_negative_stock', 'boolean', false, 'Preferencia funcional para permitir stock negativo en operaciones futuras.', false],
            ['purchases', 'default_purchase_tax_rate', 'decimal', 18.0, 'Tasa de impuesto referencial para compras.', false],
            ['sales', 'default_sales_tax_rate', 'decimal', 18.0, 'Tasa de impuesto referencial para ventas.', false],
            ['transfers', 'require_transfer_approval', 'boolean', true, 'Indica si las transferencias requieren aprobacion funcional.', false],
            ['notifications', 'notify_low_stock', 'boolean', true, 'Activa notificaciones funcionales de stock bajo.', false],
            ['dashboard', 'default_dashboard_range', 'string', '30d', 'Rango por defecto para vistas ejecutivas.', false],
            ['reports', 'default_export_format', 'string', 'xlsx', 'Formato funcional sugerido para exportaciones.', false],
            ['audit', 'audit_retention_days', 'integer', 365, 'Dias funcionales de referencia para retencion de auditoria.', false],
            ['system', 'business_timezone', 'string', 'America/Lima', 'Zona horaria funcional usada en reportes de negocio.', true],
        ];

        foreach ($settings as [$group, $key, $type, $value, $description, $isPublic]) {
            SystemSetting::query()->create([
                'group' => $group,
                'key' => $key,
                'type' => $type,
                'value' => ['value' => $value],
                'description' => $description,
                'is_public' => $isPublic,
            ]);
        }
    }
}
