# Roadmap — InventoryPro

Este archivo reemplaza el roadmap inicial historico. El proyecto alcanzo `Enterprise Release 1.0 Final`; por tanto, el roadmap vigente se centra en publicacion, demo publica, portafolio, staging y reutilizacion como base tecnica.

## Estado Actual

InventoryPro cuenta actualmente con:

- Backend Laravel 13 sobre PHP 8.3.
- Frontend React 19 + TypeScript 6 + Vite 8.
- PostgreSQL 16 y Redis 7 en Docker.
- API principal bajo `routes/web.php` con prefijo `/api` por compatibilidad existente.
- `routes/api.php` reservado para `/api/ping`.
- Arquitectura `Controller -> Action -> Service -> Model`.
- OpenAPI 3.1 sincronizado con rutas reales mediante `OpenApiRouteParityTest`.
- Demo reproducible con `php artisan demo:install`.
- CI/CD con GitHub Actions, CodeQL, Dependabot, PHPUnit, PHPStan, Pint, ESLint, build, Playwright, Docker build y Swagger.

## Modulos Implementados

| Area           | Modulos                                                         |
| -------------- | --------------------------------------------------------------- |
| Autenticacion  | Login, logout, perfil, recuperacion y reset de password         |
| Administracion | Usuarios, roles, permisos, configuracion empresarial            |
| Catalogo       | Productos, categorias, clientes, proveedores                    |
| Inventario     | Almacenes, stock por almacen, movimientos, Kardex               |
| Operaciones    | Compras, ventas, transferencias, conteos fisicos                |
| Devoluciones   | Devoluciones de clientes y devoluciones a proveedores           |
| Finanzas       | Cuentas por cobrar, cuentas por pagar, pagos y cobros parciales |
| Analitica      | Dashboard ejecutivo y centro de reportes                        |
| Trazabilidad   | Auditoria, notificaciones, adjuntos y timeline documental       |
| Operacion      | Health checks, backups, cache, scheduler, queue workers, Docker |

## Fases Completadas

| Fase                                    | Estado     |
| --------------------------------------- | ---------- |
| Setup full-stack                        | Completado |
| Auth, usuarios, roles y permisos        | Completado |
| Catalogo empresarial                    | Completado |
| Inventario, stock, movimientos y Kardex | Completado |
| Compras, ventas y transferencias        | Completado |
| Conteos fisicos y devoluciones          | Completado |
| Finanzas operativas                     | Completado |
| Dashboard y reportes                    | Completado |
| Auditoria y notificaciones              | Completado |
| Configuracion empresarial               | Completado |
| Documentos y timeline                   | Completado |
| Performance, observabilidad y operacion | Completado |
| Docker, backups, CI/CD y seguridad      | Completado |
| Demo profesional y datos demo           | Completado |
| Enterprise Quality Automation           | Completado |
| Enterprise Release 1.0                  | Completado |

## Roadmap Vigente

### Fase Actual — Publicacion Y Demo Publica

Objetivo: publicar el repositorio, desplegar una demo publica y preparar evidencia visual real sin crear modulos funcionales nuevos.

Incluye:

- Publicacion controlada del repositorio.
- Entorno staging o demo publica.
- Capturas, GIFs o video demo reales.
- Verificacion de `/health`, login, dashboard, reportes, Swagger y flujo demo.

### Siguiente Fase Recomendada — Evidencia Visual Y Staging

Objetivo: desplegar una instancia publica de demostracion.

Incluye:

- Entorno staging con Docker o plataforma equivalente.
- Variables reales de entorno.
- HTTPS y dominio.
- Ejecucion de `demo:install` controlada.
- Verificacion de `/health`, `/up`, login, dashboard, reportes y Swagger.
- Capturas, GIFs y video demo reales.

### Fase Posterior — Plantilla Reutilizable

Objetivo: convertir InventoryPro en base reutilizable para futuros proyectos.

Incluye:

- Guia de personalizacion de marca.
- Checklist para renombrar producto.
- Separacion de datos demo por industria.
- Documentacion de modulos opcionales.
- Guia para crear un nuevo SaaS desde esta base.

## Reglas De Evolucion

- Mantener `Controller -> Action -> Service -> Model`.
- No duplicar Services ni clientes API.
- No crear rutas frontend hacia endpoints inexistentes.
- Validar rutas reales antes de modificar OpenAPI.
- Mantener `tests/Feature/OpenApiRouteParityTest.php` pasando.
- No mover la API de `routes/web.php` a `routes/api.php` sin fase explicita de compatibilidad.
- Documentar cada fase en `audit-log.txt`.

## Validaciones De Release

```bash
vendor/bin/phpstan analyse --level=max
vendor/bin/pint --test
php artisan test
npm run lint
npm run typecheck
npm run build
npm run e2e
php artisan l5-swagger:generate
composer audit
npm audit --audit-level=high
```
