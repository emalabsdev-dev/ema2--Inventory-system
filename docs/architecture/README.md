# Arquitectura InventoryPro

## Arquitectura General

```mermaid
flowchart TD
    Browser[React SPA] --> Axios[Axios API Client]
    Axios --> Routes[Laravel Routes /api]
    Routes --> Controller[API Controller]
    Controller --> Request[Form Request]
    Controller --> Policy[Policy / Gate]
    Controller --> Action[Action]
    Action --> Service[Domain Service]
    Service --> Model[Eloquent Model]
    Model --> Database[(PostgreSQL)]
    Service --> Resource[API Resource]
    Resource --> Browser
```

## Flujo Controller Action Service Model

```mermaid
sequenceDiagram
    participant UI as React Page
    participant C as Controller
    participant A as Action
    participant S as Service
    participant M as Model
    participant DB as PostgreSQL

    UI->>C: Request API
    C->>C: authorize + validate
    C->>A: execute(payload)
    A->>S: delega operacion
    S->>S: reglas + transaccion
    S->>M: persistencia
    M->>DB: query
    DB-->>M: datos
    M-->>S: modelo actualizado
    S-->>A: resultado
    A-->>C: modelo/recurso
    C-->>UI: JSON Resource
```

## Flujo De Inventario

```mermaid
flowchart LR
    Purchase[Compra recibida] --> InMove[Movimiento purchase]
    Sale[Venta completada] --> OutMove[Movimiento sale]
    Transfer[Transferencia] --> TransferOut[transfer_out]
    Transfer --> TransferIn[transfer_in]
    Count[Conteo fisico] --> Adjustment[adjustment]
    Returns[Devoluciones] --> ReturnMove[return_customer / return_supplier]
    InMove --> Stock[warehouse-products]
    OutMove --> Stock
    TransferOut --> Stock
    TransferIn --> Stock
    Adjustment --> Stock
    ReturnMove --> Stock
    Stock --> Kardex[Kardex y reportes]
```

## Flujo Financiero

```mermaid
flowchart TD
    Purchase[Compra recibida] --> AP[Cuenta por pagar]
    Sale[Venta completada] --> AR[Cuenta por cobrar]
    AP --> Payment[Pago parcial o total]
    AR --> Collection[Cobro parcial o total]
    Payment --> BalanceAP[paid_amount / pending_amount / status]
    Collection --> BalanceAR[paid_amount / pending_amount / status]
    BalanceAP --> Reports[Dashboard y reportes]
    BalanceAR --> Reports
```

## Flujo Documental

```mermaid
flowchart TD
    Document[Compra/Venta/Transferencia/Finanzas] --> Upload[Subir adjunto]
    Upload --> Storage[Laravel Storage]
    Upload --> Metadata[document_attachments]
    Metadata --> Download[Descarga]
    Metadata --> Preview[Preview]
    Metadata --> Timeline[Timeline documental]
```

## Flujo De Auditoria

```mermaid
flowchart TD
    ModelEvent[created/updated/deleted/restored] --> Observer[AuditObserver]
    AuthEvent[login/logout/password reset] --> Listener[Event Listener]
    Observer --> Logger[AuditLogger]
    Listener --> Logger
    Logger --> AuditLog[(audit_logs)]
    AuditLog --> AuditUI[Modulo Auditoria]
    AuditLog --> Timeline[Timeline documental]
```

## Notas De Mantenimiento

- No mover rutas API desde `routes/web.php` a `routes/api.php` sin fase explicita.
- Mantener OpenAPI en `app/OpenApi/` sincronizado con rutas reales.
- Mantener `tests/Feature/OpenApiRouteParityTest.php` pasando.
- Mantener `Controller -> Action -> Service -> Model` para cambios funcionales.
