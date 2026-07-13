# Changelog

All notable release-quality changes are tracked here. Detailed phase history remains in `audit-log.txt`.

## 1.0.0 - 2026-07-13

- Completed Enterprise Release 1.0 Final audit.
- Confirmed full release validation for backend, frontend, E2E, OpenAPI, audits and Docker Compose config.
- Removed demonstrably unused legacy frontend/request files.
- Fixed production Docker build caching so runtime environment is not frozen during image build.
- Added destructive-action confirmations for notification cleanup and finance attachment deletion.
- Expanded E2E coverage for users, finance, returns, audit, documents and timeline.

## 1.0.0-rc1 - 2026-07-13

- Prepared InventoryPro for Enterprise Release Candidate 1.0.
- Synchronized GitHub-ready documentation and community files.
- Hardened production Docker configuration for runtime environment handling and nginx asset serving.
- Added centralized backup configuration for existing backup commands.
- Fixed dashboard quick action route for inventory movements.

## Pre-1.0 Enterprise Completion - 2026-07-08

- Completed Enterprise Release 1.0 functional scope.
- Added professional demo installation and demo data.
- Added OpenAPI 3.1 documentation and route parity validation.
- Added CI/CD, CodeQL, Dependabot, backend quality checks, frontend quality checks and Playwright E2E coverage.
