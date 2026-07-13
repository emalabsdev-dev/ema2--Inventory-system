export interface ApiResponse<T> {
    success: boolean;
    data: T;
    message?: string;
}

export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

export type UserStatus = 'active' | 'inactive' | 'suspended';

export interface User {
    id: string;
    name: string;
    email: string;
    avatar: string | null;
    status: UserStatus;
    email_verified_at: string | null;
    roles: Role[];
    permissions: string[];
    created_at: string;
    updated_at: string;
}

export interface Role {
    id: number;
    name: string;
    guard_name: string;
    description?: string | null;
    is_system: boolean;
    permissions?: Permission[];
    users_count?: number;
    created_at: string;
    updated_at: string;
}

export interface Permission {
    id: number;
    name: string;
    guard_name: string;
}

export type SystemSettingGroup =
    | 'company'
    | 'inventory'
    | 'purchases'
    | 'sales'
    | 'transfers'
    | 'notifications'
    | 'dashboard'
    | 'reports'
    | 'audit'
    | 'system';

export type SystemSettingType =
    'string' | 'integer' | 'decimal' | 'boolean' | 'json' | 'date' | 'time' | 'email' | 'url';

export interface SystemSetting {
    id: string;
    group: SystemSettingGroup;
    key: string;
    value: unknown;
    type: SystemSettingType;
    description: string | null;
    is_public: boolean;
    created_by: string | null;
    updated_by: string | null;
    creator?: User;
    updater?: User;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
}

export interface SystemSettingStats {
    total: number;
    public: number;
    private: number;
    trashed: number;
    by_group: { group: string; total: number }[];
    by_type: { type: string; total: number }[];
}

export interface SystemSettingFilters {
    page?: number;
    per_page?: number;
    search?: string;
    group?: string;
    type?: string;
    is_public?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}

export type {
    AppNotification,
    NotificationCategory,
    NotificationFilters,
    NotificationLevel,
    NotificationStats,
} from './notification';

export interface AuditLog {
    id: string;
    user_id: string | null;
    user?: User;
    event: string;
    module: string;
    model_type: string | null;
    model_id: string | null;
    action: string;
    old_values: Record<string, unknown> | null;
    new_values: Record<string, unknown> | null;
    ip_address: string | null;
    user_agent: string | null;
    url: string | null;
    method: string | null;
    description: string | null;
    created_at: string;
}

export interface AuditLogStats {
    total_events: number;
    events_today: number;
    active_users: number;
    top_modules: { module: string; total: number }[];
    top_actions: { action: string; total: number }[];
    last_event: AuditLog | null;
}

export type ClientStatus = 'active' | 'inactive' | 'vip' | 'pending';

export interface Client {
    id: string;
    name: string;
    last_name: string | null;
    full_name: string;
    email: string;
    phone: string | null;
    document_type: string | null;
    document_number: string | null;
    company: string | null;
    address: string | null;
    city: string | null;
    state: string | null;
    postal_code: string | null;
    country: string | null;
    status: ClientStatus;
    notes: string | null;
    last_purchase_date: string | null;
    total_spent: number;
    created_at: string;
    updated_at: string;
}

export type SupplierStatus = 'active' | 'inactive' | 'blocked';

export interface Supplier {
    id: string;
    company_name: string;
    contact_name: string;
    email: string;
    phone: string | null;
    tax_id: string | null;
    address: string | null;
    city: string | null;
    country: string | null;
    website: string | null;
    status: SupplierStatus;
    notes: string | null;
    total_orders: number;
    total_spent: number;
    last_order_date: string | null;
    created_at: string;
    updated_at: string;
}

export type PurchaseOrderStatus =
    'draft' | 'approved' | 'ordered' | 'sent' | 'partial_received' | 'received' | 'cancelled';
export type PaymentStatus = 'draft' | 'pending' | 'paid' | 'overdue';
export type FinancialAccountStatus = 'pending' | 'partial' | 'paid' | 'overdue' | 'cancelled';

export interface PurchaseOrderItem {
    id?: string;
    purchase_order_id?: string;
    product_id?: string | null;
    product?: Product;
    product_name: string;
    sku: string | null;
    quantity: number;
    received_quantity: number;
    pending_quantity: number;
    received_percentage: number;
    unit_cost: number;
    subtotal: number;
}

export interface PurchaseOrder {
    id: string;
    order_number: string;
    supplier_id: string;
    supplier?: Supplier;
    warehouse_id: string | null;
    warehouse?: Warehouse;
    order_date: string;
    expected_date: string | null;
    currency: string;
    payment_method: string;
    payment_status: PaymentStatus;
    status: PurchaseOrderStatus;
    received_at: string | null;
    inventory_processed_at: string | null;
    notes: string | null;
    items?: PurchaseOrderItem[];
    movements?: InventoryMovement[];
    total_ordered_quantity: number;
    total_received_quantity: number;
    total_pending_quantity: number;
    received_percentage: number;
    subtotal: number;
    tax_percentage: number;
    tax_amount: number;
    discount_percentage: number;
    discount_amount: number;
    shipping_cost: number;
    total_amount: number;
    created_at: string;
    updated_at: string;
}

export interface FinancialPayment {
    id: string;
    amount: number;
    paid_at: string;
    created_by: string | null;
    user?: User;
    payment_method: string;
    reference: string | null;
    notes: string | null;
    created_at: string;
}

export interface DocumentAttachment {
    id: string;
    attachable_type: string;
    attachable_id: string;
    original_name: string;
    mime_type: string | null;
    size: number;
    notes: string | null;
    uploaded_by: string | null;
    user?: User;
    download_url: string;
    preview_url: string;
    created_at: string;
    updated_at: string;
}

export interface DocumentTimelineItem {
    type: 'audit' | 'inventory_movement' | 'payment' | 'collection' | 'attachment' | 'notification';
    title: string;
    description: string | null;
    occurred_at: string | null;
    user: string | null;
    metadata: Record<string, unknown>;
}

export interface AccountsReceivable {
    id: string;
    sale_id: string;
    sale?: Sale;
    client_id: string | null;
    client?: Client;
    total_amount: number;
    paid_amount: number;
    pending_amount: number;
    issued_at: string;
    due_at: string | null;
    status: FinancialAccountStatus;
    payments?: FinancialPayment[];
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface AccountsPayable {
    id: string;
    purchase_order_id: string;
    purchase_order?: PurchaseOrder;
    supplier_id: string;
    supplier?: Supplier;
    total_amount: number;
    paid_amount: number;
    pending_amount: number;
    issued_at: string;
    due_at: string | null;
    status: FinancialAccountStatus;
    payments?: FinancialPayment[];
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export type CategoryStatus = 'active' | 'low_stock' | 'inactive';

export type ProductStatus = 'active' | 'inactive' | 'low_stock' | 'out_of_stock';

export interface ProductHistoryItem {
    event: string;
    label: string;
    at: string;
}

export interface Product {
    id: string;
    sku: string;
    barcode: string | null;
    name: string;
    description: string | null;
    image_path: string | null;
    brand: string | null;
    category_id: string | null;
    category?: Category;
    unit: string;
    cost: number;
    price: number;
    tax_rate: number;
    stock_min: number;
    stock_max: number;
    current_stock: number;
    stock_reserved: number;
    stock_committed: number;
    stock_available: number;
    status: ProductStatus;
    variants: unknown[];
    history: ProductHistoryItem[];
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export type InventoryMovementType =
    | 'manual_entry'
    | 'manual_exit'
    | 'adjustment'
    | 'initial_stock'
    | 'purchase'
    | 'sale'
    | 'transfer_in'
    | 'transfer_out'
    | 'return_customer'
    | 'return_supplier';

export type WarehouseStatus = 'active' | 'inactive';

export interface Warehouse {
    id: string;
    name: string;
    code: string;
    address: string | null;
    city: string | null;
    state: string | null;
    country: string | null;
    phone: string | null;
    email: string | null;
    manager: string | null;
    description: string | null;
    status: WarehouseStatus;
    is_main: boolean;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface WarehouseProduct {
    id: string;
    warehouse_id: string;
    warehouse?: Warehouse;
    product_id: string;
    product?: Product;
    quantity: number;
    reserved_quantity: number;
    available_quantity: number;
    minimum_stock: number;
    maximum_stock: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface InventoryMovement {
    id: string;
    warehouse_product_id: string;
    warehouse_product?: WarehouseProduct;
    warehouse_id: string;
    warehouse?: Warehouse;
    product_id: string;
    product?: Product;
    movement_type: InventoryMovementType;
    quantity: number;
    stock_before: number;
    stock_after: number;
    reference_type: string | null;
    reference_id: string | null;
    notes: string | null;
    created_by: string | null;
    user?: User;
    created_at: string;
    type: InventoryMovementType;
    reference: string | null;
    source_location: string | null;
    destination_location: string | null;
    unit_cost: number;
    balance_after: number;
    updated_at?: string;
}

export interface KardexEntry {
    id: string;
    date: string;
    time: string;
    created_at: string;
    product_id: string;
    product?: Product;
    sku: string | null;
    warehouse_id: string;
    warehouse?: Warehouse;
    warehouse_product_id: string;
    warehouse_product?: WarehouseProduct;
    movement_type: InventoryMovementType;
    user?: User;
    created_by: string | null;
    quantity: number;
    entry: number;
    exit: number;
    stock_before: number;
    stock_after: number;
    reference_type: string | null;
    reference_id: string | null;
    reference: string | null;
    document: string | null;
    notes: string | null;
}

export type TransferStatus = 'draft' | 'approved' | 'in_transit' | 'completed' | 'cancelled';

export type StockCountStatus = 'draft' | 'counting' | 'completed' | 'adjusted' | 'cancelled';

export interface StockCountItem {
    id?: string;
    stock_count_id?: string;
    warehouse_product_id: string;
    warehouse_product?: WarehouseProduct;
    product_id: string;
    product?: Product;
    expected_quantity: number;
    counted_quantity: number;
    difference: number;
    adjustment_processed_at: string | null;
    created_at?: string;
    updated_at?: string;
}

export interface StockCount {
    id: string;
    number: string;
    warehouse_id: string;
    warehouse?: Warehouse;
    created_by: string | null;
    created_user?: User;
    approved_by: string | null;
    approved_user?: User;
    status: StockCountStatus;
    started_at: string | null;
    completed_at: string | null;
    adjusted_at: string | null;
    notes: string | null;
    items?: StockCountItem[];
    movements?: InventoryMovement[];
    items_count?: number;
    total_expected: number;
    total_counted: number;
    total_difference: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface TransferOrderItem {
    id?: string;
    transfer_order_id?: string;
    product_id: string;
    product?: Product;
    quantity: number;
    created_at?: string;
    updated_at?: string;
}

export interface TransferOrder {
    id: string;
    transfer_number: string;
    origin_warehouse_id: string;
    origin_warehouse?: Warehouse;
    destination_warehouse_id: string;
    destination_warehouse?: Warehouse;
    requested_by: string | null;
    requested_user?: User;
    approved_by: string | null;
    approved_user?: User;
    status: TransferStatus;
    notes: string | null;
    transferred_at: string | null;
    received_at: string | null;
    inventory_processed_at: string | null;
    items?: TransferOrderItem[];
    items_count?: number;
    total_quantity: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export type SaleStatus =
    | 'draft'
    | 'quote'
    | 'pending'
    | 'approved'
    | 'completed'
    | 'invoiced'
    | 'paid'
    | 'cancelled'
    | 'refunded';
export type SaleReservationStatus = 'unreserved' | 'reserved' | 'processed' | 'cancelled';

export interface SaleItem {
    id?: string;
    sale_id?: string;
    product_id?: string | null;
    product_name: string;
    sku: string | null;
    quantity: number;
    unit_price: number;
    subtotal: number;
}

export interface SaleInventorySummary {
    physical_stock: number;
    reserved_stock: number;
    available_stock: number;
    sale_reserved_quantity: number;
}

export interface Sale {
    id: string;
    invoice_number: string;
    client_id: string | null;
    client?: Client;
    warehouse_id: string | null;
    warehouse?: Warehouse;
    sale_date: string;
    due_date: string | null;
    currency: string;
    payment_method: string;
    payment_status: PaymentStatus;
    status: SaleStatus;
    reservation_status: SaleReservationStatus;
    inventory_summary: SaleInventorySummary;
    delivered_at: string | null;
    inventory_processed_at: string | null;
    notes: string | null;
    items?: SaleItem[];
    subtotal: number;
    tax_percentage: number;
    tax_amount: number;
    discount_percentage: number;
    discount_amount: number;
    total_amount: number;
    created_at: string;
    updated_at: string;
}

export type ReturnStatus = 'draft' | 'approved' | 'completed' | 'cancelled';

export interface CustomerReturnItem {
    id?: string;
    customer_return_id?: string;
    sale_item_id: string;
    sale_item?: SaleItem;
    product_id: string;
    product?: Product;
    quantity: number;
    reason?: string | null;
}
export interface CustomerReturn {
    id: string;
    number: string;
    sale_id: string;
    sale?: Sale;
    warehouse_id: string;
    warehouse?: Warehouse;
    created_by: string | null;
    created_user?: User;
    approved_by: string | null;
    approved_user?: User;
    status: ReturnStatus;
    reason: string | null;
    notes: string | null;
    completed_at: string | null;
    items?: CustomerReturnItem[];
    movements?: InventoryMovement[];
    items_count?: number;
    total_quantity: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface SupplierReturnItem {
    id?: string;
    supplier_return_id?: string;
    purchase_order_item_id: string;
    purchase_order_item?: PurchaseOrderItem;
    product_id: string;
    product?: Product;
    quantity: number;
    reason?: string | null;
}
export interface SupplierReturn {
    id: string;
    number: string;
    purchase_order_id: string;
    purchase_order?: PurchaseOrder;
    warehouse_id: string;
    warehouse?: Warehouse;
    created_by: string | null;
    created_user?: User;
    approved_by: string | null;
    approved_user?: User;
    status: ReturnStatus;
    reason: string | null;
    notes: string | null;
    completed_at: string | null;
    items?: SupplierReturnItem[];
    movements?: InventoryMovement[];
    items_count?: number;
    total_quantity: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
}

export interface Category {
    id: string;
    name: string;
    slug: string;
    description: string | null;
    icon: string | null;
    status: CategoryStatus;
    responsible: string | null;
    products_count?: number;
    created_at: string;
    updated_at: string;
}

export interface ReportSummary {
    products?: number;
    total_stock?: number;
    total_value?: number;
    average_unit_cost?: number;
    out_of_stock?: number;
    low_stock?: number;
    total_value_at_risk?: number;
    movements?: number;
    entries?: number;
    exits?: number;
    total_quantity?: number;
}

export interface DashboardFilters {
    date_from?: string;
    date_to?: string;
    warehouse_id?: string;
    category_id?: string;
    product_id?: string;
    user_id?: string;
    branch?: string;
}

export interface DashboardStats {
    inventory: Record<string, number>;
    purchases: Record<string, number>;
    sales: Record<string, number>;
    transfers: Record<string, number>;
    stock_counts: Record<string, number>;
    returns: Record<string, number>;
    financial: Record<string, number>;
    notifications: Record<string, number>;
    audit: Record<string, number>;
    users: Record<string, number>;
}

export interface DashboardSeriesPoint {
    label: string;
    value: number;
    month?: string;
    date?: string;
}

export interface DashboardProductMetric {
    product_id: string | null;
    name: string;
    sku: string | null;
    quantity?: number;
    movements?: number;
}

export interface DashboardWarehouseMetric {
    warehouse_id: string;
    name: string;
    quantity?: number;
    value?: number;
}

export interface DashboardCharts {
    sales_last_12_months: DashboardSeriesPoint[];
    purchases_last_12_months: DashboardSeriesPoint[];
    inventory_movements: DashboardSeriesPoint[];
    products_most_movement: DashboardProductMetric[];
    products_least_movement: DashboardProductMetric[];
    top_products_sold: DashboardProductMetric[];
    top_products_purchased: DashboardProductMetric[];
    stock_by_warehouse: DashboardWarehouseMetric[];
    value_by_warehouse: DashboardWarehouseMetric[];
    stock_counts_by_status: DashboardSeriesPoint[];
    transfers_by_status: DashboardSeriesPoint[];
    sales_by_status: DashboardSeriesPoint[];
    purchases_by_status: DashboardSeriesPoint[];
    notifications_by_level: DashboardSeriesPoint[];
    audit_activity: DashboardSeriesPoint[];
}

export interface DashboardActivityItem {
    id: string;
    module: string;
    title: string;
    description: string;
    status: string;
    date: string;
    url: string;
}

export interface DashboardTopProducts {
    sold: DashboardProductMetric[];
    purchased: DashboardProductMetric[];
    most_movement: DashboardProductMetric[];
    least_movement: DashboardProductMetric[];
}

export interface DashboardTopWarehouses {
    stock: DashboardWarehouseMetric[];
    value: DashboardWarehouseMetric[];
}

export interface DashboardOverview {
    summary: {
        generated_at: string;
        filters: DashboardFilters;
        headline: Record<string, number>;
    };
    stats: DashboardStats;
    charts: DashboardCharts;
    activity: DashboardActivityItem[];
    top_products: DashboardTopProducts;
    top_warehouses: DashboardTopWarehouses;
    financial: Record<string, unknown>;
    inventory: Record<string, unknown>;
}

export type ReportType =
    | 'inventory'
    | 'purchases'
    | 'sales'
    | 'transfers'
    | 'stock-counts'
    | 'customer-returns'
    | 'supplier-returns'
    | 'kardex'
    | 'accounts-payable'
    | 'accounts-receivable'
    | 'activity'
    | 'profit-loss';

export type ReportFormat = 'csv' | 'xlsx' | 'pdf';

export interface ReportCenterFilters {
    date_from?: string;
    date_to?: string;
    product_id?: string;
    category_id?: string;
    warehouse_id?: string;
    supplier_id?: string;
    client_id?: string;
    user_id?: string;
    status?: string;
    type?: string;
    search?: string;
}

export interface ReportPayload {
    meta: {
        type: ReportType | string;
        title: string;
        filters: ReportCenterFilters;
        generated_at: string;
    };
    summary: Record<string, unknown>;
    columns: string[];
    rows: Record<string, unknown>[];
    charts: { label: string; value: number }[];
    totals: Record<string, unknown>;
}

export interface ReportCenterOverview {
    meta: ReportPayload['meta'];
    summary: Record<string, unknown>;
    reports: { type: ReportType; label: string }[];
}
