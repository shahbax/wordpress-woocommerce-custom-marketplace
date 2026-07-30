# Development Guide

## Local environment

Recommended:

- LocalWP, Docker, or wp-env
- PHP 8.3+
- MySQL 8+
- WordPress
- WooCommerce
- Composer
- WP-CLI

## Recommended workflow

1. Create a feature branch.
2. Add or update domain services.
3. Add automated tests.
4. Run coding standards.
5. Test with WooCommerce.
6. Test authenticated and unauthenticated requests.
7. Commit using conventional commit style.

Example:

```bash
git checkout -b feature/atomic-allocation
git add .
git commit -m "feat: add atomic opportunity allocation"
```
