# Demo Guiada InventoryPro

Objetivo: demostrar InventoryPro completo en menos de 15 minutos usando los datos generados por `php artisan demo:install`.

## Preparacion

1. Ejecutar `php artisan demo:install`.
2. Ejecutar `npm run build` si se mostrara el frontend en modo produccion.
3. Iniciar la aplicacion con `php artisan serve` o Docker.
4. Iniciar sesion con `admin@inventorypro.demo` y `Demo123!`.

## Recorrido Sugerido

### 1. Login

Mostrar autenticacion SPA y roles demo.

Tiempo sugerido: 1 minuto.

### 2. Dashboard

Mostrar metricas ejecutivas, actividad, finanzas, inventario, notificaciones y top productos.

Tiempo sugerido: 2 minutos.

### 3. Catalogo

Abrir productos, proveedores, clientes y almacenes para explicar datos maestros.

Tiempo sugerido: 1 minuto.

### 4. Compra

Abrir `PO-DEMO-2026-0001` para mostrar proveedor, items, totales, recepcion y trazabilidad.

Tiempo sugerido: 1.5 minutos.

### 5. Recepcion Parcial

Abrir `PO-DEMO-2026-0002` y explicar cantidades recibidas vs pendientes.

Tiempo sugerido: 1 minuto.

### 6. Transferencia

Abrir `TR-DEMO-2026-0001` para mostrar movimiento entre almacenes.

Tiempo sugerido: 1 minuto.

### 7. Venta

Abrir `INV-DEMO-2026-0001` para mostrar cliente, salida de inventario y estado financiero.

Tiempo sugerido: 1.5 minutos.

### 8. Finanzas y Adjuntos

Abrir cuentas por cobrar o pagar, mostrar porcentaje pagado/cobrado, pagos parciales, adjuntos y timeline.

Tiempo sugerido: 1.5 minutos.

### 9. Kardex y Movimientos

Filtrar por producto usado en venta o transferencia para mostrar trazabilidad.

Tiempo sugerido: 1 minuto.

### 10. Conteo Fisico

Abrir `SC-DEMO-2026-0001` para explicar conteo, diferencias y ajuste.

Tiempo sugerido: 1 minuto.

### 11. Reportes

Abrir Centro de Reportes, mostrar filtros, resumen y exportacion.

Tiempo sugerido: 1.5 minutos.

### 12. Auditoria y Notificaciones

Mostrar eventos generados por operaciones demo y campana de notificaciones.

Tiempo sugerido: 1 minuto.

## Cierre Comercial

Mensajes clave:

- Arquitectura mantenible para crecer por fases.
- Datos auditables y trazabilidad completa.
- Inventario y finanzas conectados.
- Dashboard, reportes y OpenAPI listos para presentacion tecnica.
- Instalacion demo reproducible con un solo comando.
