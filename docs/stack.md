# Stack Tecnológico

## Backend

| Tecnología        | Versión | Propósito                     |
| ----------------- | ------- | ----------------------------- |
| PHP               | 8.3     | Lenguaje base                 |
| Laravel           | 13      | Framework principal           |
| PostgreSQL        | 16      | Base de datos relacional      |
| Laravel Sanctum   | 4.3     | Autenticación SPA por cookies |
| Spatie Permission | 8.1     | RBAC (Roles y permisos)       |
| Laravel Pint      | 1.29    | Code style (PSR-12)           |
| PHPStan           | 2.x     | Analisis estatico nivel max   |
| PHPUnit           | 12      | Testing backend               |
| Larastan          | 3.10    | PHPStan para Laravel          |

## Frontend

| Tecnología             | Versión | Propósito                                    |
| ---------------------- | ------- | -------------------------------------------- |
| React                  | 19      | UI library                                   |
| TypeScript             | 6       | Tipado estático                              |
| Vite                   | 8       | Bundler y dev server                         |
| Tailwind CSS           | 4       | Estilos utility-first                        |
| Componentes UI propios | -       | Componentes reutilizables sobre Tailwind CSS |
| TanStack Query         | 5       | Gestión de datos asíncronos                  |
| React Hook Form        | 7       | Manejo de formularios                        |
| Zod                    | 4       | Validación de esquemas                       |
| Axios                  | 1       | HTTP client                                  |
| React Router           | 7       | Ruteo del lado del cliente                   |
| Lucide React           | -       | Iconos                                       |

## Herramientas de Desarrollo

| Herramienta    | Propósito                                  |
| -------------- | ------------------------------------------ |
| Vite           | Dev server con HMR y build                 |
| ESLint         | Linting de TypeScript/React                |
| Prettier       | Formateo de código                         |
| Husky          | Git hooks                                  |
| lint-staged    | Linting en staged files                    |
| Docker Compose | Entorno local y productivo contenedorizado |

## Requisitos del Sistema

- PHP >= 8.3
- Composer >= 2.5
- Node.js >= 22
- NPM >= 10
- PostgreSQL >= 16
- Git >= 2.40
