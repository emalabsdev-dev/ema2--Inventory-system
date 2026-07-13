## Summary

-

## Scope

-

## Architecture Checklist

- [ ] Preserves `Controller -> Action -> Service -> Model`.
- [ ] Does not duplicate services, API clients or frontend routes.
- [ ] Does not change business rules unless explicitly required.
- [ ] OpenAPI was updated/regenerated if API contracts changed.

## Validation

- [ ] `vendor/bin/phpstan analyse --level=max`
- [ ] `vendor/bin/pint --test`
- [ ] `php artisan test`
- [ ] `npm run lint`
- [ ] `npm run typecheck`
- [ ] `npm run build`
- [ ] `npm run e2e`
- [ ] `php artisan l5-swagger:generate`
- [ ] `composer audit`
- [ ] `npm audit --audit-level=high`

## Notes

-
