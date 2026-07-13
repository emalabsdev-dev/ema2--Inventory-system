# InventoryPro API - Desarrollo

## Documentación OpenAPI (Swagger)

La API está documentada con **OpenAPI 3.1** usando l5-swagger + swagger-php.

### Archivos de especificación

Los archivos de anotaciones OpenAPI están en `app/OpenApi/`:

- `OpenApiSpec.php` — Info, servidores, tags, security
- `Schemas.php` — Todos los schemas (request/response)
- `Paths/AuthUserPaths.php` — Auth, usuarios, roles
- `Paths/CatalogPaths.php` — Productos, categorías, proveedores, clientes
- `Paths/InventoryPaths.php` — Almacenes, stock, movimientos
- `Paths/OperationsPaths.php` — Compras, ventas, transferencias, conteos
- `Paths/ReturnsFinancialPaths.php` — Devoluciones, cuentas por pagar/cobrar, dashboard, auditoría
- `Paths/ReportCenterPaths.php` — Centro de reportes
- `Paths/DocumentPaths.php` — Adjuntos y timeline documental
- `Paths/NotificationPaths.php` — Notificaciones
- `Paths/PatchUpdatePaths.php` — Operaciones PATCH puntuales
- `Paths/SynchronizedPaths.php` — Rutas sincronizadas adicionales
- `Paths/SystemSettingsPaths.php` — Centro empresarial de configuración

### Generar documentación

```bash
php artisan l5-swagger:generate
```

Esto genera:

- `storage/api-docs/api-docs.json`
- `storage/api-docs/api-docs.yaml`

### Ver documentación

La UI de Swagger está disponible en: `/api/documentation`

### Configuración

`config/l5-swagger.php` tiene:

- OpenAPI 3.1.0
- Sanctum bearer token auth
- Generate always: true (dev)

## Operación RC1

### Cache y performance

La cache de dashboard/reportes se centraliza en `app/Services/Performance/CacheService.php` con claves versionadas por dominio. No usar cache tags salvo que se cambie oficialmente el store requerido.

Dominios actuales:

- `dashboard`
- `reports`
- `stats`
- `settings`

La invalidación automática está en `app/Observers/CacheInvalidationObserver.php` y se registra junto al observer de auditoría en `AppServiceProvider` para modelos críticos.

### Observabilidad

`app/Http/Middleware/RequestObservability.php` es middleware global. Propaga/genera `X-Request-ID`, agrega `X-Response-Time` y registra logs estructurados por request con usuario, IP, módulo, endpoint, estado, duración y memoria.

### Comandos operativos

```bash
php artisan app:cache:clear-all
php artisan app:optimize
php artisan app:optimize --routes
php artisan app:system:status
php artisan app:system:status --json
php artisan app:health-check
```

`app:system:status` y `app:health-check` reutilizan `app/Services/SystemHealthService.php` para checks de base de datos, Redis, queue, cache, storage, scheduler, `/health` y OpenAPI.

### Frontend

`resources/js/app.tsx` usa `React.lazy` para cargar páginas por ruta. Mantener las rutas existentes y evitar imports estáticos de páginas completas salvo que exista una razón concreta.

## Enterprise Release 1.0

### Arquitectura final

Mantener estrictamente el flujo Controller → Action → Service → Model. No crear servicios paralelos, clientes API duplicados ni rutas frontend hacia endpoints inexistentes.

### Mantenimiento

- Validar rutas reales con `php artisan route:list` antes de modificar OpenAPI.
- Mantener `tests/Feature/OpenApiRouteParityTest.php` pasando cuando se regenere Swagger.
- Centralizar cache de dashboard/reportes/settings en `App\Services\Performance\CacheService`.
- Mantener observabilidad global en `RequestObservability` y headers de seguridad en `SecurityHeaders`.
- No mover rutas API desde `routes/web.php` a `routes/api.php` sin una fase explícita de compatibilidad.

### Operación

Checklist mínimo de release:

- `vendor/bin/phpstan analyse --level=max`
- `vendor/bin/pint --test`
- `php artisan test`
- `npm run lint`
- `npm run typecheck`
- `npm run build`
- `npm run e2e`
- `php artisan l5-swagger:generate`
- `composer audit`
- `npm audit --audit-level=high`

Troubleshooting rápido:

- Usar `php artisan app:system:status --json` para diagnóstico operativo.
- Usar `php artisan app:cache:clear-all` ante datos agregados desactualizados.
- Usar `php artisan l5-swagger:generate` si `/api/documentation` no coincide con rutas reales.

## Enterprise Quality Automation

### Testing y coverage

- Ejecutar `php artisan test` para la suite backend completa.
- Ejecutar `composer coverage` para generar coverage backend en `coverage/backend/html` y Clover en `coverage/backend/clover.xml`.
- Ejecutar Playwright con datos demo: `npm run e2e:install`, `npm run e2e:setup`, `npm run build`, `npm run e2e`.
- La suite E2E vive en `tests/e2e/` y debe reutilizar datos de `DemoDataSeeder`; no depender de servicios externos.

### CI/CD y seguridad

- Workflow principal: `.github/workflows/ci.yml`.
- Workflow CodeQL: `.github/workflows/codeql.yml`.
- Dependabot: `.github/dependabot.yml`.
- Mantener en CI: PHPStan nivel max, Pint, PHPUnit, coverage, Playwright, build frontend, Docker build, Swagger, OpenAPI parity, `composer audit` y `npm audit`.
- No modificar endpoints ni reglas de negocio para satisfacer tests; corregir fixtures o tests si el contrato existente es correcto.

## Publicacion, Staging Y Portafolio Real

### Alcance

- Esta fase es de profesionalizacion, publicacion y documentacion.
- No crear modulos funcionales nuevos.
- No modificar reglas de negocio de inventario, compras, ventas, transferencias, devoluciones, dashboard, reportes ni finanzas.
- No duplicar Services, clientes API ni rutas frontend.
- Reutilizar demo existente: `php artisan demo:install`, `DemoDataSeeder`, `DEMO.md` y usuarios `@inventorypro.demo`.

### GitHub Ready

- Mantener `README.md`, `RELEASE.md`, `ROADMAP.md`, `AGENTS.md` y `audit-log.txt` sincronizados.
- Mantener `LICENSE` si el README declara MIT.
- No usar URLs placeholder de GitHub ni metadata generica de skeleton Laravel.
- Antes de publicar, revisar `.env`, secretos, dumps, `vendor`, `node_modules`, coverage, builds y storage sensible.

### Validacion obligatoria

```bash
vendor/bin/phpstan analyse --level=max
vendor/bin/pint --test
php artisan test
npm run lint
npm run build
php artisan l5-swagger:generate
```
