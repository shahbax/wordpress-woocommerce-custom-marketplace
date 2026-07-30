# Architecture

## Design principles

- Domain logic should remain independent of WooCommerce presentation.
- WordPress APIs are used for integration with the CMS.
- WooCommerce is treated as an external commerce subsystem.
- Sensitive customer data is never part of public opportunity responses.
- Database operations should use prepared statements.
- Business rules should move into dedicated services as the project grows.

## Domain boundaries

### Opportunity

Represents a marketplace opportunity and its lifecycle.

### Allocation

Represents permission to access a purchased opportunity.

### Purchase

Represents the relationship between a contractor and an opportunity.

### Commerce

WooCommerce handles the financial transaction.

## Concurrency strategy

The production allocation service should use an atomic database operation or transaction/locking strategy so that:

`allocation_count < allocation_limit`

is enforced at the database operation boundary, not only in PHP.

A future implementation should also maintain an immutable purchase/allocation record with a unique constraint on:

`(opportunity_id, contractor_id)`

This prevents duplicate purchases even if a user submits multiple checkout requests.

## Data protection

Public API responses should expose only non-sensitive fields.

Protected fields include:

- Customer name
- Email
- Phone
- Address

Authorization must be checked server-side every time protected information is requested.
