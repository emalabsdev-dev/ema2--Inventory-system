# Quality Automation

Esta fase agrega calidad tecnica, cobertura y automatizacion sin crear funcionalidades de negocio nuevas.

## Backend Tests

```bash
vendor/bin/phpstan analyse --level=max
vendor/bin/pint --test
php artisan test
```

## Backend Coverage

```bash
composer coverage
```

Reportes generados:

- `coverage/backend/html/index.html`
- `coverage/backend/clover.xml`

Requiere un driver de coverage PHP disponible, como Xdebug o PCOV.

## Playwright E2E

Instalar navegador:

```bash
npm run e2e:install
```

Preparar datos demo:

```bash
npm run e2e:setup
```

Compilar frontend y ejecutar:

```bash
npm run build
npm run e2e
```

La suite inicial cubre:

- Login
- Dashboard
- Productos
- Compras
- Ventas
- Transferencias
- Kardex
- Conteos
- Reportes
- Notificaciones
- Logout

Reporte HTML:

```bash
npm run e2e:report
```

## CI/CD

Workflow principal:

- `.github/workflows/ci.yml`

Incluye:

- PHPStan nivel max
- Pint
- PHPUnit
- Coverage backend
- Composer audit
- ESLint
- NPM audit
- Build frontend
- Playwright
- Docker build dev/production
- Swagger generation
- OpenAPI route parity
- Artefactos de coverage, Playwright y OpenAPI

## CodeQL

Workflow:

- `.github/workflows/codeql.yml`

Lenguajes analizados:

- PHP
- JavaScript/TypeScript

## Dependabot

Configuracion:

- `.github/dependabot.yml`

Ecosistemas:

- Composer
- NPM
- GitHub Actions
- Docker
