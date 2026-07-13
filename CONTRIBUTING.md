# Contributing To InventoryPro

InventoryPro is maintained as a professional Laravel and React portfolio project. Contributions should preserve the current architecture and avoid changing business rules unless an issue explicitly requests it.

## Development Rules

- Keep the flow `Controller -> Action -> Service -> Model`.
- Do not duplicate services, API clients or frontend routes.
- Do not move API routes from `routes/web.php` to `routes/api.php` without a compatibility phase.
- Validate real routes with `php artisan route:list` before changing OpenAPI annotations.
- Update `audit-log.txt` when a phase or release-quality change is completed.

## Local Validation

Run the relevant checks before opening a pull request:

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
```

For demo/E2E changes:

```bash
npm run e2e:setup
npm run build
npm run e2e
```

## Pull Requests

- Describe the problem and the solution.
- List validations executed and their results.
- Include screenshots only when UI behavior changed.
- Do not commit `.env`, dumps, `vendor`, `node_modules`, coverage output or generated local secrets.
