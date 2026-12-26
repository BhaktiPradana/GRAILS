# Security Policy

## Supported Versions

| Version | Supported |
| :--- | :--- |
| `main` | Yes |

## Security Practices

- **Zero Hardcoded Secrets**: All API keys, database credentials, and tokens must be injected via environment variables and never committed to source control.
- **Authentication & Authorization**: Dashboard routes enforce session authentication and role-based gates (`AuthGates`); REST API endpoints require `auth:sanctum` tokens.
- **Safe Defaults**: Production debug flags (`APP_DEBUG`, `FLASK_DEBUG`) default to `false`.
- **Automated Audits**: GitHub Dependabot monitors Composer, npm, pip, and GitHub Actions dependencies for known CVEs.

## Reporting a Vulnerability

If you discover a security vulnerability, please do **not** open a public GitHub issue.

1. Use GitHub's private Security Advisory reporting feature on this repository, or contact the maintainer directly via GitHub (`@BhaktiPradana`).
2. Include a clear description of the issue, reproduction steps, and potential impact.
3. You will receive an acknowledgement within 48 hours and a remediation plan once verified.
