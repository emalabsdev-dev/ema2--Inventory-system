# Registro de Decisiones Técnicas

## ADR-001: Laravel 13 en lugar de Laravel 12

**Contexto**: La planificación inicial especificaba Laravel 12.

**Decisión**: Usar Laravel 13.18 (la versión más reciente disponible).

**Justificación**: Laravel cambió su esquema de versiones. No existe un release público de Laravel 12. La versión actual estable es 13.x. Laravel 13 tiene todas las mejoras de rendimiento, seguridad y nuevas características del framework.

**Consecuencias**: Se usará la última versión estable con mejor soporte a largo plazo.

---

## ADR-002: API REST + React SPA en lugar de Inertia.js

**Contexto**: Necesitábamos unificar el frontend y backend.

**Decisión**: API REST con Laravel Sanctum (SPA cookies) + React independiente.

**Justificación**: Separación total de concerns. El frontend y backend pueden evolucionar de forma independiente. Permite escalar a aplicaciones móviles o third-party APIs en el futuro sin cambios arquitectónicos.

**Consecuencias**: Mayor complejidad inicial (CORS, doble servidor en dev), pero mejor separación a largo plazo.

---

## ADR-003: Action Pattern en lugar de Repository Pattern

**Contexto**: Necesitábamos un patrón para organizar la lógica de operaciones.

**Decisión**: Usar Actions (clases invocables con `__invoke`) en lugar de Repositories.

**Justificación**: Los Actions representan operaciones de negocio específicas con una sola responsabilidad. Son más fáciles de testear, componer y reutilizar que los Repositories genéricos. Se evita la abstracción innecesaria de interfaces cuando solo hay una implementación.

**Consecuencias**: Menos archivos de interfaz. Las operaciones de negocio son explícitas y localizables.

---

## ADR-004: PostgreSQL como base de datos principal

**Contexto**: La planificación inicial definía PostgreSQL.

**Decisión**: Usar PostgreSQL 16 con autenticación trust para desarrollo local.

**Justificación**: PostgreSQL ofrece mejor soporte para tipos de datos avanzados (JSONB, arrays), mejor rendimiento en consultas complejas, y es la base de datos elegida por el cliente para el portafolio.

**Consecuencias**: Las migraciones deben ser compatibles con PostgreSQL. Se debe tener cuidado con funciones específicas de MySQL.

---

## ADR-005: Sanctum SPA con cookies en lugar de JWT

**Contexto**: Necesitábamos autenticación para el frontend SPA.

**Decisión**: Usar Laravel Sanctum con autenticación basada en cookies (SPA) en lugar de tokens JWT.

**Justificación**: Sanctum SPA proporciona protección CSRF nativa, las cookies HttpOnly previenen XSS, y la configuración es más simple que JWT para aplicaciones first-party.

**Consecuencias**: El frontend y backend deben estar en el mismo dominio o configurar CORS correctamente. Las peticiones deben incluir `withCredentials: true`.

---

## ADR-006: Componentes UI propios sobre Tailwind CSS

**Contexto**: Necesitabamos componentes reutilizables sin acoplar el frontend a un framework visual pesado.

**Decisión**: Mantener componentes UI propios en `resources/js/components/ui` sobre Tailwind CSS.

**Justificación**: El proyecto conserva control completo del codigo visual, reduce dependencias directas y permite adaptar rapidamente formularios, tablas, dialogos, badges, cards y layouts al dominio empresarial.

**Consecuencias**: Las mejoras visuales se hacen dentro del repositorio y deben respetar el lenguaje existente.
