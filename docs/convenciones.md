# Convenciones del Proyecto

## Código

- **Idioma**: Todo el código en inglés (clases, métodos, variables).
- **Comentarios**: Solo para lógica compleja. El código debe ser auto-documentado.
- **No dejar código comentado**: Eliminar en lugar de comentar.
- **Funciones puras**: Preferir funciones sin efectos secundarios.
- **Early return**: Evitar condicionales anidados profundos.

## Backend (Laravel)

### Estilo

- PSR-12 (aplicado por Laravel Pint)
- Tipado estricto: `declare(strict_types=1)` en todos los archivos
- Constructor promotion con `readonly` cuando sea posible
- PHP 8.3 Enums nativos en lugar de class constants

### Nomenclatura

| Elemento     | Convención            | Ejemplo               |
| ------------ | --------------------- | --------------------- |
| Classes      | PascalCase            | `CreateProductAction` |
| Methods      | camelCase             | `generateSku()`       |
| Properties   | camelCase             | `$minimumStock`       |
| Variables    | camelCase             | `$totalAmount`        |
| Constants    | UPPER_SNAKE           | `MAX_RETRIES`         |
| Table names  | snake_case plural     | `inventory_movements` |
| Column names | snake_case            | `selling_price`       |
| Foreign keys | snake_case            | `product_id`          |
| Pivot tables | singular alphabetical | `product_category`    |

### Estructura de Clases

```
Controller  → Solo orquesta request → response
Service     → Lógica de negocio, llama Actions
Action      → Una operación, método __invoke()
Model       → Relaciones, scopes, casts, accesors
Enum        → Valores fijos con métodos helper
FormRequest → Validación + autorización
Resource    → Transformación de datos para API
Policy      → Reglas de autorización por modelo
Migration   → Atómica, siempre con down()
Seeder      → Datos iniciales + demo
```

## Frontend (React + TypeScript)

### Estilo

- ESLint + Prettier obligatorio
- Sin `any` (excepción: migraciones complejas)
- Componentes funcionales con arrow functions
- Exportaciones nombradas (no default exports)

### Nomenclatura

| Elemento    | Convención              | Ejemplo           |
| ----------- | ----------------------- | ----------------- |
| Componentes | PascalCase              | `ProductList`     |
| Hooks       | use + camelCase         | `useProducts`     |
| Handlers    | handle + camelCase      | `handleSubmit`    |
| Props       | camelCase               | `isLoading`       |
| Archivos    | PascalCase (components) | `ProductList.tsx` |
| Archivos    | camelCase (utils)       | `formatters.ts`   |
| Schemas Zod | camelCase               | `productSchema`   |

### Estructura de Componentes

```tsx
// Imports
import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

// Types/Interfaces
interface ProductListProps {
    categoryId?: string;
}

// Component
export function ProductList({ categoryId }: ProductListProps) {
    // Hooks
    const { data } = useQuery({ queryKey: ['products'] });

    // Handlers
    const handleClick = () => {};

    // Render
    return <div>...</div>;
}
```

### Organización de Archivos

```
Un componente por archivo
Archivos pequeños: < 200 líneas
Carpetas en plural: components/, pages/, hooks/
```

## Commits (Conventional Commits)

```
feat:     Nueva funcionalidad         → feat: add product CRUD
fix:      Corrección de bug           → fix: prevent negative stock
refactor: Refactorización             → refactor: extract sku generator
test:     Pruebas                     → test: add inventory transfer tests
docs:     Documentación               → docs: update api endpoints
chore:    Mantenimiento               → chore: update dependencies
style:    Formato de código           → style: apply pint formatting
```

## Git Flow

```
main        → Producción
develop     → Integración
feature/*   → Nuevas funcionalidades (desde develop)
fix/*       → Correcciones (desde develop)
```

## Testing

- Pest PHP para backend
- Tests unitarios para Actions y Services
- Tests de integración para endpoints
- Cobertura mínima: 70%
- Nomenclatura: `{NombreClase}Test.php`
- Métodos de test descriptivos: `it_creates_a_product_with_valid_data()`
