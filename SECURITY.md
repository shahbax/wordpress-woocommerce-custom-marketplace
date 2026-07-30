# Security

## Rules

1. Never expose customer fields through public REST responses.
2. Validate capabilities before administrative mutations.
3. Verify nonces for authenticated browser actions.
4. Sanitize all user input.
5. Escape all output.
6. Use `$wpdb->prepare()` for dynamic SQL.
7. Never trust client-side availability checks.
8. Enforce purchase limits atomically on the server.
9. Verify ownership/authorization before revealing purchased data.
10. Log security-sensitive events.

## Production checklist

- Run PHPStan or Psalm.
- Run PHPCS with WordPress standards.
- Add PHPUnit tests.
- Add WooCommerce integration tests.
- Test concurrent allocation attempts.
- Test duplicate checkout attempts.
- Test refunds and order status transitions.
- Perform an authenticated/unauthenticated data leakage audit.
