import { expect, test } from '@playwright/test';
import type { APIRequestContext, Page } from '@playwright/test';

const demoUser = process.env.E2E_USER_EMAIL || 'admin@inventorypro.demo';
const demoPassword = process.env.E2E_USER_PASSWORD || 'Demo123!';

async function login(page: Page) {
    await page.goto('/login');
    await page.getByLabel('Correo electrónico').fill(demoUser);
    await page.getByLabel('Contraseña').fill(demoPassword);
    await page.getByRole('button', { name: 'Ingresar' }).click();
    await expect(page).toHaveURL(/\/$/);
    await expect(page.getByText('Dashboard').first()).toBeVisible();
}

type ApiRecord = Record<string, unknown> & { id: string };

async function xsrfHeaders(page: Page): Promise<Record<string, string>> {
    const cookies = await page.context().cookies();
    const xsrf = cookies.find((cookie) => cookie.name === 'XSRF-TOKEN')?.value;

    return xsrf ? { 'X-XSRF-TOKEN': decodeURIComponent(xsrf) } : {};
}

async function expectApiOk(response: Awaited<ReturnType<APIRequestContext['get']>>) {
    expect(
        response.ok(),
        `${response.status()} ${response.statusText()} ${await response.text()}`,
    ).toBeTruthy();
}

async function firstRecord(request: APIRequestContext, endpoint: string): Promise<ApiRecord> {
    const response = await request.get(
        endpoint.includes('?') ? `${endpoint}&per_page=1` : `${endpoint}?per_page=1`,
    );
    await expectApiOk(response);
    const json = (await response.json()) as { data?: ApiRecord[] };
    expect(json.data?.length, `Expected demo data for ${endpoint}`).toBeGreaterThan(0);

    return json.data![0];
}

async function records(request: APIRequestContext, endpoint: string): Promise<ApiRecord[]> {
    const response = await request.get(
        endpoint.includes('?') ? `${endpoint}&per_page=20` : `${endpoint}?per_page=20`,
    );
    await expectApiOk(response);
    const json = (await response.json()) as { data?: ApiRecord[] };

    return json.data ?? [];
}

async function apiPost(page: Page, endpoint: string, data?: unknown) {
    return page.request.post(endpoint, { data, headers: await xsrfHeaders(page) });
}

async function apiPut(page: Page, endpoint: string, data?: unknown) {
    return page.request.put(endpoint, { data, headers: await xsrfHeaders(page) });
}

async function apiPatch(page: Page, endpoint: string, data?: unknown) {
    return page.request.patch(endpoint, { data, headers: await xsrfHeaders(page) });
}

async function apiDelete(page: Page, endpoint: string) {
    return page.request.delete(endpoint, { headers: await xsrfHeaders(page) });
}

test('InventoryPro demo journey covers core pages and logout', async ({ page }) => {
    test.setTimeout(120_000);
    await login(page);

    const pages = [
        { path: '/', title: 'Dashboard' },
        { path: '/users', title: 'Usuarios' },
        { path: '/products', title: 'Productos' },
        { path: '/customers', title: 'Clientes' },
        { path: '/suppliers', title: 'Proveedores' },
        { path: '/purchases', title: 'Compras' },
        { path: '/sales', title: 'Ventas' },
        { path: '/transfers', title: 'Transferencias' },
        { path: '/kardex', title: 'Kardex' },
        { path: '/stock-counts', title: 'Conteos Físicos' },
        { path: '/customer-returns', title: 'Devoluciones Clientes' },
        { path: '/supplier-returns', title: 'Devoluciones Proveedores' },
        { path: '/accounts-payable', title: 'Cuentas por Pagar' },
        { path: '/accounts-receivable', title: 'Cuentas por Cobrar' },
        { path: '/reports', title: 'Reportes' },
        { path: '/notifications', title: 'Notificaciones' },
        { path: '/audit-logs', title: 'Auditoría' },
    ];

    for (const entry of pages) {
        await test.step(`loads ${entry.title}`, async () => {
            await page.goto(entry.path);
            await expect(page.getByText(entry.title).first()).toBeVisible();
        });
    }

    await test.step('logout returns to login', async () => {
        await page
            .getByRole('button', { name: /Cerrar sesión/i })
            .first()
            .click();
        await expect(page).toHaveURL(/\/login$/);
        await expect(page.getByRole('button', { name: 'Ingresar' })).toBeVisible();
    });
});

test('InventoryPro demo data supports core operational flow', async ({ page }) => {
    await login(page);

    const productSeed = await firstRecord(page.request, '/api/products');
    const supplier = await firstRecord(page.request, '/api/suppliers');
    const client = await firstRecord(page.request, '/api/clients');
    const warehouse = await firstRecord(page.request, '/api/warehouses');
    const warehouses = await records(page.request, '/api/warehouses');
    const stock = await firstRecord(page.request, '/api/warehouse-products');
    const stockedProductId = String(stock.product_id ?? productSeed.id);
    const stockedWarehouseId = String(stock.warehouse_id ?? warehouse.id);
    const destinationWarehouse = warehouses.find(
        (candidate) => candidate.id !== stockedWarehouseId,
    );
    expect(
        destinationWarehouse,
        'Expected at least two demo warehouses for transfer flow',
    ).toBeTruthy();

    await test.step('CRUD Productos', async () => {
        const sku = `E2E-${Date.now()}`;
        const create = await apiPost(page, '/api/products', {
            sku,
            name: 'Producto QA E2E',
            unit: 'unit',
            cost: 10,
            price: 20,
            tax_rate: 18,
            stock_min: 0,
            stock_max: 100,
            current_stock: 0,
            status: 'active',
            variants: [],
        });
        await expectApiOk(create);
        const created = (await create.json()) as { product: ApiRecord };

        const show = await page.request.get(`/api/products/${created.product.id}`);
        await expectApiOk(show);

        const update = await apiPut(page, `/api/products/${created.product.id}`, {
            description: 'Actualizado por QA E2E',
        });
        await expectApiOk(update);

        const destroy = await apiDelete(page, `/api/products/${created.product.id}`);
        await expectApiOk(destroy);
    });

    let purchaseId = '';
    let purchaseItemId = '';
    let purchaseAttachmentId = '';

    await test.step('Compra y recepción', async () => {
        const create = await apiPost(page, '/api/purchases', {
            supplier_id: supplier.id,
            warehouse_id: stockedWarehouseId,
            order_date: new Date().toISOString().slice(0, 10),
            items: [
                {
                    product_id: stockedProductId,
                    product_name: String(productSeed.name ?? 'Producto demo'),
                    quantity: 1,
                    unit_cost: 10,
                },
            ],
            notes: 'Compra QA E2E',
        });
        await expectApiOk(create);
        const json = (await create.json()) as {
            purchase_order: ApiRecord & { items?: ApiRecord[] };
        };
        purchaseId = json.purchase_order.id;
        purchaseItemId = json.purchase_order.items?.[0]?.id ?? '';
        expect(purchaseItemId).not.toBe('');

        const receive = await apiPost(page, `/api/purchases/${purchaseId}/receive`, {
            items: [{ purchase_order_item_id: purchaseItemId, received_quantity: 1 }],
        });
        await expectApiOk(receive);

        const attachment = await page.request.post(
            `/api/documents/purchase/${purchaseId}/attachments`,
            {
                headers: await xsrfHeaders(page),
                multipart: {
                    file: {
                        name: 'e2e-evidence.pdf',
                        mimeType: 'application/pdf',
                        buffer: Buffer.from('%PDF-1.4\n% InventoryPro E2E evidence\n'),
                    },
                    notes: 'Evidencia documental QA E2E',
                },
            },
        );
        await expectApiOk(attachment);
        const attachmentJson = (await attachment.json()) as { attachment: ApiRecord };
        purchaseAttachmentId = attachmentJson.attachment.id;

        const timeline = await page.request.get(`/api/documents/purchase/${purchaseId}/timeline`);
        await expectApiOk(timeline);
        const timelineJson = (await timeline.json()) as { timeline?: Array<{ type: string }> };
        expect(timelineJson.timeline?.some((item) => item.type === 'attachment')).toBeTruthy();
    });

    let saleId = '';
    let saleItemId = '';

    await test.step('Venta, reserva y cobro', async () => {
        const create = await apiPost(page, '/api/sales', {
            client_id: client.id,
            warehouse_id: stockedWarehouseId,
            sale_date: new Date().toISOString().slice(0, 10),
            status: 'completed',
            payment_status: 'pending',
            payment_method: 'cash',
            items: [
                {
                    product_id: stockedProductId,
                    product_name: String(productSeed.name ?? 'Producto demo'),
                    quantity: 1,
                    unit_price: 20,
                },
            ],
        });
        await expectApiOk(create);
        const json = (await create.json()) as { sale: ApiRecord & { items?: ApiRecord[] } };
        saleId = json.sale.id;
        saleItemId = json.sale.items?.[0]?.id ?? '';
        expect(saleItemId).not.toBe('');

        const accountResponse = await apiPost(page, '/api/accounts-receivable', {
            sale_id: saleId,
        });
        await expectApiOk(accountResponse);
        const accountJson = (await accountResponse.json()) as { account: ApiRecord };

        const collection = await apiPost(
            page,
            `/api/accounts-receivable/${accountJson.account.id}/payments`,
            {
                amount: 1,
                paid_at: new Date().toISOString().slice(0, 10),
                payment_method: 'cash',
            },
        );
        await expectApiOk(collection);
    });

    await test.step('Transferencia', async () => {
        const create = await apiPost(page, '/api/transfers', {
            origin_warehouse_id: stockedWarehouseId,
            destination_warehouse_id: destinationWarehouse!.id,
            items: [{ product_id: stockedProductId, quantity: 1 }],
            notes: 'Transferencia QA E2E',
        });
        await expectApiOk(create);
    });

    await test.step('Conteo físico', async () => {
        const create = await apiPost(page, '/api/stock-counts', {
            warehouse_id: stockedWarehouseId,
            items: [
                {
                    warehouse_product_id: stock.id,
                    product_id: stockedProductId,
                    counted_quantity: Number(stock.quantity ?? 1),
                },
            ],
            notes: 'Conteo QA E2E',
        });
        await expectApiOk(create);
        const json = (await create.json()) as { stock_count: ApiRecord };

        const adjust = await apiPost(page, `/api/stock-counts/${json.stock_count.id}/adjust`);
        await expectApiOk(adjust);
    });

    await test.step('Devolución y pago', async () => {
        const customerReturn = await apiPost(page, '/api/customer-returns', {
            sale_id: saleId,
            warehouse_id: stockedWarehouseId,
            items: [{ sale_item_id: saleItemId, product_id: stockedProductId, quantity: 1 }],
            reason: 'Validación QA E2E',
        });
        await expectApiOk(customerReturn);

        const supplierReturn = await apiPost(page, '/api/supplier-returns', {
            purchase_order_id: purchaseId,
            warehouse_id: stockedWarehouseId,
            items: [
                {
                    purchase_order_item_id: purchaseItemId,
                    product_id: stockedProductId,
                    quantity: 1,
                },
            ],
            reason: 'Validación QA E2E',
        });
        await expectApiOk(supplierReturn);

        const accountResponse = await apiPost(page, '/api/accounts-payable', {
            purchase_order_id: purchaseId,
        });
        await expectApiOk(accountResponse);
        const accountJson = (await accountResponse.json()) as { account: ApiRecord };

        const payment = await apiPost(
            page,
            `/api/accounts-payable/${accountJson.account.id}/payments`,
            {
                amount: 1,
                paid_at: new Date().toISOString().slice(0, 10),
                payment_method: 'cash',
            },
        );
        await expectApiOk(payment);
    });

    await test.step('Notificaciones', async () => {
        const notification = await firstRecord(page.request, '/api/notifications');
        const markRead = await apiPatch(page, `/api/notifications/${notification.id}/mark-read`);
        await expectApiOk(markRead);
    });

    await test.step('Dashboard, reportes, auditoría y documentos', async () => {
        const dashboard = await page.request.get('/api/dashboard');
        await expectApiOk(dashboard);

        const reports = await page.request.get('/api/reports');
        await expectApiOk(reports);

        const audit = await firstRecord(page.request, '/api/audit-logs');
        expect(audit.id).not.toBe('');

        const attachments = await page.request.get(
            `/api/documents/purchase/${purchaseId}/attachments`,
        );
        await expectApiOk(attachments);
        const attachmentsJson = (await attachments.json()) as { attachments?: ApiRecord[] };
        expect(
            attachmentsJson.attachments?.some(
                (attachment) => attachment.id === purchaseAttachmentId,
            ),
        ).toBeTruthy();
    });
});
