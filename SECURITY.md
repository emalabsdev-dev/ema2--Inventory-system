# Security Policy

## Supported Versions

InventoryPro is maintained from the current `main` branch. Security fixes are applied to the active release line only.

## Reporting A Vulnerability

Do not open public issues for suspected vulnerabilities.

Use GitHub private vulnerability reporting when available, or contact the repository maintainer through the private channel associated with the project publication.

Please include:

- Affected area or endpoint.
- Reproduction steps.
- Expected and actual impact.
- Environment details when relevant.

## Security Checks

The release workflow includes:

- `composer audit`
- `npm audit --audit-level=high`
- CodeQL for PHP and JavaScript/TypeScript
- Dependabot for Composer, NPM, GitHub Actions and Docker
