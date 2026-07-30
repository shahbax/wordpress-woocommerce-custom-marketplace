# Database

The plugin creates:

`wp_wwcm_opportunities`

The `wp_` prefix depends on the WordPress installation.

Indexes are included for:

- Status
- Category
- City
- Allocation availability

Future tables:

- `wwcm_purchases`
- `wwcm_audit_events`
- `wwcm_access_grants`

The purchase table should include a unique contractor/opportunity constraint.
