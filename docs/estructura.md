# Estructura del Proyecto

```
inventario/
│
├── app/                              # Código fuente del backend
│   ├── Actions/                      # Operaciones atómicas
│   ├── Enums/                        # PHP 8 Enums
│   ├── Http/
│   │   ├── Controllers/Api/         # Controladores REST
│   │   └── Middleware/               # Middleware personalizado
│   ├── Models/                       # Eloquent Models
│   ├── Providers/                    # Service Providers
│   └── Services/                     # Lógica de negocio
│
├── bootstrap/                        # Configuración de framework
│   └── app.php                       # Middleware y routing config
│
├── config/                           # Configuración de Laravel
│   ├── sanctum.php
│   ├── permission.php
│   └── database.php
│
├── database/
│   ├── factories/                    # Factories para testing
│   ├── migrations/                   # Migraciones de BD
│   └── seeders/                      # Seeders
│
├── docs/                             # Documentación del proyecto
│   ├── arquitectura.md
│   ├── stack.md
│   ├── roadmap.md
│   ├── estructura.md
│   ├── decisiones.md
│   └── convenciones.md
│
├── resources/
│   ├── css/
│   │   └── app.css                  # Tailwind + CSS variables
│   ├── js/                          # Frontend React
│   │   ├── api/                     # Hooks TanStack Query
│   │   ├── components/              # Componentes React
│   │   │   └── ui/                  # Componentes UI reutilizables
│   │   ├── hooks/                   # Custom hooks
│   │   ├── layouts/                 # Layouts
│   │   ├── lib/                     # Utilidades (axios, utils)
│   │   ├── pages/                   # Páginas por módulo
│   │   ├── schemas/                 # Esquemas Zod
│   │   ├── stores/                  # Estado global (opcional)
│   │   ├── types/                   # TypeScript types
│   │   └── app.tsx                  # Entry point React
│   └── views/
│       └── app.blade.php            # SPA wrapper
│
├── routes/
│   ├── api.php                      # Ping tecnico /api/ping
│   ├── web.php                      # API principal bajo /api y SPA fallback
│   └── console.php                  # Artisan commands
│
├── storage/                         # Logs, cache, archivos
├── tests/                           # Tests (Pest/PHPUnit)
│   ├── Unit/
│   └── Feature/
│
├── .env                             # Variables de entorno
├── .env.example                     # Template de .env
├── .gitignore
├── .editorconfig
├── .prettierrc
├── artisan
├── composer.json
├── eslint.config.js
├── package.json
├── pint.json
├── phpstan.neon
├── tsconfig.json
├── vite.config.js
└── README.md
```
