# InventoryPro

[![CI](https://img.shields.io/badge/CI-GitHub%20Actions-2088ff)](.github/workflows/ci.yml)
[![CodeQL](https://img.shields.io/badge/CodeQL-PHP%20%2B%20TypeScript-6f42c1)](.github/workflows/codeql.yml)
[![Tests](https://img.shields.io/badge/tests-PHPUnit%20%2B%20Playwright-blue)](#quality-and-testing)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20max-success)](#quality-and-testing)
[![OpenAPI](https://img.shields.io/badge/OpenAPI-3.1-orange)](#openapi-documentation)
[![Docker](https://img.shields.io/badge/Docker-ready-blue)](#docker-setup)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

InventoryPro is a production-grade inventory management SaaS built with Laravel, React and TypeScript. It connects catalog management, warehouse stock, purchases, sales, transfers, stock counts, returns, operational finance, reporting, audit logs, notifications and document timelines in one coherent business workflow.

The project is maintained as a professional software portfolio and a reusable technical foundation for future SaaS products by **EMA2 Labs**.

## Table Of Contents

- [Project Objective](#project-objective)
- [Screenshots And Demo Assets](#screenshots-and-demo-assets)
- [Core Features](#core-features)
- [Technology Stack](#technology-stack)
- [Architecture](#architecture)
- [Requirements](#requirements)
- [Local Installation](#local-installation)
- [Docker Setup](#docker-setup)
- [Environment Variables](#environment-variables)
- [Running The Backend](#running-the-backend)
- [Running The Frontend](#running-the-frontend)
- [Available Scripts](#available-scripts)
- [Project Structure](#project-structure)
- [Demo Data](#demo-data)
- [Quality And Testing](#quality-and-testing)
- [OpenAPI Documentation](#openapi-documentation)
- [CI/CD And Security](#cicd-and-security)
- [Roadmap](#roadmap)
- [Project Status](#project-status)
- [Author](#author)
- [License](#license)

## Project Objective

InventoryPro demonstrates how a modern inventory system can be built as a maintainable full-stack SaaS application. The system is designed to provide:

- Clear operational traceability across inventory, purchases, sales and finance.
- A strict backend architecture with controllers delegating business operations to actions and services.
- A modern React SPA with typed API clients and production-ready routing.
- Reproducible demo data for product presentations and technical reviews.
- Automated validation through static analysis, tests, E2E coverage, OpenAPI generation and dependency audits.

## Screenshots And Demo Assets

Real visual assets should be added only after capturing the running application. Placeholder or fake screenshots are intentionally not included.

Recommended assets:

- `docs/screenshots/dashboard.png` - Executive dashboard.
- `docs/screenshots/products.png` - Product catalog.
- `docs/screenshots/purchase-receipt.png` - Purchase receiving flow.
- `docs/screenshots/sale-detail.png` - Completed sale detail.
- `docs/screenshots/finance-attachments.png` - Finance attachments and timeline.
- `docs/screenshots/reports.png` - Report center.
- `docs/gifs/purchase-receive.gif` - Purchase and receiving workflow.
- `docs/videos/inventorypro-demo-15min.mp4` - Complete product walkthrough.

## Core Features

- SPA authentication with Laravel Sanctum.
- Role-based access control with Spatie Laravel Permission.
- User, role and permission management.
- Product, category, customer, supplier and warehouse catalogs.
- Warehouse stock, inventory movements and Kardex traceability.
- Purchase orders with partial or complete receiving.
- Sales with stock impact and accounts receivable creation.
- Warehouse transfers with origin and destination movements.
- Physical stock counts with controlled adjustments.
- Customer returns and supplier returns.
- Accounts payable and accounts receivable with partial payments/collections.
- Document attachments with Laravel Storage.
- Document timeline combining audit events, notifications and attachments.
- Executive dashboard with operational, financial and inventory indicators.
- Report center with filters and export support.
- Immutable audit trail through observers and authentication events.
- Business notifications for relevant operational events.
- Company settings with centralized cache invalidation.
- Health checks, backups, queue workers and scheduler support.
- OpenAPI 3.1 documentation generated with l5-swagger.
- CI/CD automation with GitHub Actions, CodeQL, Dependabot and Playwright.

## Technology Stack

Backend:

- PHP 8.3
- Laravel 13
- PostgreSQL 16
- Redis 7
- Laravel Sanctum
- Spatie Laravel Permission
- l5-swagger / swagger-php
- PHPStan with Larastan
- Laravel Pint
- PHPUnit

Frontend:

- React 19
- TypeScript 6
- Vite 8
- Tailwind CSS 4
- TanStack Query 5
- TanStack Table
- React Router 7
- React Hook Form 7
- Zod 4
- Recharts
- Axios
- Zustand
- Lucide React

Infrastructure and automation:

- Docker and Docker Compose
- Nginx
- Redis-backed cache, sessions and queues for containerized environments
- Dedicated queue worker and scheduler services
- GitHub Actions CI
- CodeQL
- Dependabot
- Playwright E2E

## Architecture

InventoryPro follows a strict backend flow:

```text
Controller
  -> Action
  -> Service
  -> Model
```

Responsibilities:

- `Controller`: authorizes, validates, delegates and returns JSON/API resources.
- `Action`: encapsulates write operations and application use cases.
- `Service`: owns business rules, transactions, calculations, reports and cache usage.
- `Model`: defines Eloquent persistence, relationships, casts and scopes.
- `Resource`: transforms public API responses.
- `Policy/Gate`: enforces module-level permissions.
- `Observer`: records audit events and invalidates aggregate cache.

Frontend flow:

- React Router defines SPA routes.
- `React.lazy` loads pages by route.
- TanStack Query manages client-side server state.
- API clients live in `resources/js/lib/api`.
- Zustand stores authentication and theme state.

Technical notes:

- The main API is registered in `routes/web.php` under the `/api` prefix for compatibility with the existing SPA/Sanctum setup.
- `routes/api.php` keeps the technical `/api/ping` endpoint.
- OpenAPI annotations live in `app/OpenApi/`.
- Route/OpenAPI parity is validated by `tests/Feature/OpenApiRouteParityTest.php`.
- Dashboard, reports, stats and settings cache is centralized in `App\Services\Performance\CacheService`.

## Requirements

- PHP 8.3 or higher.
- Composer 2.5 or higher.
- Node.js 22 or higher.
- NPM 10 or higher.
- PostgreSQL 16 for production-like environments.
- Redis 7 recommended for cache, sessions and queues.
- Docker Desktop or Docker Engine for containerized setup.

## Local Installation

Quick demo setup:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan demo:install
npm run build
php artisan serve
```

Manual setup:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan db:seed --class=Database\\Seeders\\DemoDataSeeder
php artisan l5-swagger:generate
npm run build
php artisan serve
```

Application URL:

```text
http://localhost:8000
```

## Docker Setup

Development:

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan demo:install
```

Production-like compose file:

```bash
docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
docker compose -f docker-compose.prod.yml exec app php artisan l5-swagger:generate
```

Services included:

| Service     | Purpose                     |
| ----------- | --------------------------- |
| `app`       | Laravel PHP-FPM application |
| `nginx`     | Web server                  |
| `pgsql`     | PostgreSQL database         |
| `redis`     | Cache, sessions and queues  |
| `queue`     | Laravel queue worker        |
| `scheduler` | Laravel scheduler worker    |

## Environment Variables

Use `.env.example` as the source of truth. Important variables:

| Variable                     | Purpose                          | Example                                 |
| ---------------------------- | -------------------------------- | --------------------------------------- |
| `APP_NAME`                   | Application name                 | `InventoryPro`                          |
| `APP_ENV`                    | Laravel environment              | `local`, `production`                   |
| `APP_KEY`                    | Laravel encryption key           | Generated by `php artisan key:generate` |
| `APP_DEBUG`                  | Framework debug mode             | `false` in production                   |
| `APP_URL`                    | Backend/application URL          | `https://inventorypro.company`          |
| `FRONTEND_URL`               | SPA origin                       | `https://inventorypro.company`          |
| `DB_CONNECTION`              | Database driver                  | `pgsql`                                 |
| `DB_HOST`                    | Database host                    | `127.0.0.1` or `pgsql`                  |
| `DB_DATABASE`                | Database name                    | `inventario`                            |
| `DB_USERNAME`                | Database user                    | `postgres`                              |
| `DB_PASSWORD`                | Database password                | Set outside the repository              |
| `CACHE_STORE`                | Cache driver                     | `file` or `redis`                       |
| `QUEUE_CONNECTION`           | Queue driver                     | `sync` or `redis`                       |
| `SESSION_DRIVER`             | Session driver                   | `cookie` or `redis`                     |
| `SANCTUM_STATEFUL_DOMAINS`   | Trusted SPA domains              | `localhost:5173`                        |
| `L5_SWAGGER_GENERATE_ALWAYS` | Swagger auto-generation          | `false` in production                   |
| `BACKUP_DISK`                | Backup destination               | `local`                                 |
| `BACKUP_COMPRESS`            | Database backup gzip compression | `true`                                  |
| `BACKUP_KEEP_DAYS`           | Backup retention window          | `30`                                    |

Never commit `.env`, credentials, keys, database dumps or local secrets.

## Running The Backend

```bash
php artisan serve
php artisan queue:work
php artisan schedule:work
```

Operational commands:

```bash
php artisan app:system:status
php artisan app:system:status --json
php artisan app:health-check
php artisan app:cache:clear-all
php artisan backup:database
php artisan backup:storage
```

## Running The Frontend

Development server:

```bash
npm run dev
```

Production build:

```bash
npm run build
```

## Available Scripts

Backend:

```bash
composer install
composer test
composer coverage
vendor/bin/phpstan analyse --level=max
vendor/bin/pint --test
php artisan test
php artisan l5-swagger:generate
composer audit
```

Frontend:

```bash
npm install
npm run dev
npm run lint
npm run typecheck
npm run build
npm run e2e:install
npm run e2e:setup
npm run e2e
npm run e2e:report
npm audit --audit-level=high
```

## Project Structure

```text
app/
  Actions/              Application use cases
  Console/Commands/     Operational commands
  Http/Controllers/Api/ API controllers
  Http/Requests/        Form request validation
  Http/Resources/       API response resources
  Models/               Eloquent models
  OpenApi/              Swagger/OpenAPI annotations
  Policies/             Authorization policies
  Services/             Business logic and reporting
bootstrap/              Laravel bootstrap files
config/                 Framework and application config
database/               Migrations, factories and seeders
docker/                 Nginx/PHP/Supervisor configuration
docs/                   Supporting documentation and visual asset folders
resources/js/           React SPA source code
routes/                 Web/API/console route definitions
storage/api-docs/       Generated OpenAPI artifacts
tests/                  PHPUnit and Playwright test suites
```

## Demo Data

Prepare a complete business demo:

```bash
php artisan demo:install
```

Force setup in protected environments:

```bash
php artisan demo:install --force
```

Default demo credentials:

| Role          | Email                          | Password   |
| ------------- | ------------------------------ | ---------- |
| Administrator | `admin@inventorypro.demo`      | `Demo123!` |
| Supervisor    | `supervisor@inventorypro.demo` | `Demo123!` |
| Seller        | `vendedor@inventorypro.demo`   | `Demo123!` |
| Operator      | `operador@inventorypro.demo`   | `Demo123!` |

The guided demo script is documented in `DEMO.md`.

## Quality And Testing

Release validation checklist:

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
docker compose -f docker-compose.prod.yml config
```

E2E setup:

```bash
npm run e2e:install
npm run e2e:setup
npm run build
npm run e2e
```

The Playwright suite uses demo data and covers authentication, catalog navigation, purchases, receiving, inventory, sales, transfers, stock counts, returns, payments, collections, dashboard, reports, notifications, audit logs, documents and timeline.

## OpenAPI Documentation

Generate Swagger/OpenAPI artifacts:

```bash
php artisan l5-swagger:generate
```

Generated files:

- `storage/api-docs/api-docs.json`
- `storage/api-docs/api-docs.yaml`

Swagger UI is available at:

```text
/api/documentation
```

## CI/CD And Security

The repository includes:

- GitHub Actions CI for backend, frontend, Playwright, Docker build and OpenAPI artifacts.
- CodeQL analysis for PHP and JavaScript/TypeScript.
- Dependabot for Composer, NPM, GitHub Actions and Docker.
- `composer audit` and `npm audit --audit-level=high` in the release validation workflow.
- `.gitignore` rules for `.env`, dependencies, caches, logs, builds and sensitive storage files.

Before publishing or deploying, verify that no secrets, `.env` files, database dumps, local logs or generated dependencies are staged.

## Roadmap

Current status: **Enterprise Release 1.0 Final**.

Recommended next steps:

- Publish the repository and tag `v1.0.0`.
- Deploy a public staging/demo environment.
- Capture real screenshots, GIFs and a walkthrough video.
- Add repository URLs to package metadata if the repository location changes.
- Document a rebranding checklist for using InventoryPro as a reusable SaaS template.

## Project Status

InventoryPro is feature-complete for the current release scope and has passed the final validation suite locally. It is ready to be reviewed as a professional public repository and used as a foundation for future business software projects.

## Author

Built and maintained by **EMA2 Labs**.

- GitHub: [emalabsdev-dev](https://github.com/emalabsdev-dev)
- Repository: [ema2--Inventory-system](https://github.com/emalabsdev-dev/ema2--Inventory-system)

## License

InventoryPro is open-sourced under the [MIT license](LICENSE).
