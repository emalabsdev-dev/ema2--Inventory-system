# Arquitectura del Sistema

## Diagrama de Arquitectura

```mermaid
graph TB
    subgraph Cliente
        B[React SPA<br/>Vite + TypeScript]
    end

    subgraph Servidor
        direction TB
        L[Laravel 13<br/>PHP 8.3]

        subgraph API
            R[Routes api.php]
            C[Controllers]
            M[Middleware<br/>Sanctum / CORS]
        end

        subgraph Negocio
            S[Services]
            A[Actions]
        end

        subgraph Datos
            E[Eloquent Models]
            P[PostgreSQL]
            Q[Queue: sync]
            CA[Cache: file]
        end

        R --> C
        C --> M
        C --> S
        S --> A
        A --> E
        E --> P
    end

    B -- HTTP/JSON --> L
    B -- Sanctum Cookies --> L

    style Cliente fill:#e1f5fe,stroke:#01579b
    style Servidor fill:#f3e5f5,stroke:#4a148c
    style Datos fill:#e8f5e9,stroke:#1b5e20
```

## Capas de la Aplicación

```
┌──────────────────────────────────────────────┐
│              Presentation Layer               │
│         React SPA / REST API JSON             │
├──────────────────────────────────────────────┤
│              Application Layer                │
│   Controllers → FormRequests → Middleware     │
├──────────────────────────────────────────────┤
│                Domain Layer                   │
│      Services → Actions → Enums → Models      │
├──────────────────────────────────────────────┤
│             Infrastructure Layer              │
│       PostgreSQL / Cache / Filesystem         │
└──────────────────────────────────────────────┘
```

## Flujo de una Petición

```
Navegador (React)
  → Axios (withCredentials)
    → Laravel (Sanctum SPA)
      → api.php (Route)
        → Middleware (CORS, Auth, Role)
          → Controller
            → FormRequest (Validación)
              → Service (Lógica de negocio)
                → Action (Operación atómica)
                  → Model (Eloquent)
                    → PostgreSQL
```

## Principios Arquitectónicos

- **Monolito Modular**: Código organizado en módulos independientes dentro de una misma aplicación.
- **Responsabilidad Única**: Cada clase tiene una única razón de cambio.
- **Controllers delgados**: Solo orquestan, no contienen lógica de negocio.
- **Services con lógica**: Contienen las reglas de negocio.
- **Actions atómicas**: Operaciones individuales reutilizables.
- **Models pasivos**: Solo relaciones, scopes, casts y accesors.

## Decisiones Técnicas

| Decisión        | Alternativa | Elegida              | Razón                              |
| --------------- | ----------- | -------------------- | ---------------------------------- |
| API sin Inertia | Inertia.js  | API REST + React SPA | Separación total frontend/backend  |
| Sanctum SPA     | JWT / OAuth | Sanctum Cookies      | Simplicidad, seguridad CSRF nativa |
| Actions pattern | Repository  | Actions              | Menos código repetitivo            |
| PostgreSQL      | MySQL       | PostgreSQL           | Solicitado por el cliente          |
