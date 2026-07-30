# WooCommerce Integration

WooCommerce is intentionally isolated behind an integration boundary.

Planned flow:

1. Contractor selects an opportunity.
2. Plugin validates availability and eligibility.
3. Plugin creates or resolves a WooCommerce product representation.
4. Opportunity is added to cart with immutable metadata.
5. WooCommerce processes checkout and payment.
6. Plugin listens to the appropriate successful payment/order transition.
7. Plugin performs atomic allocation.
8. Access grant is created.
9. Protected customer data becomes available to the authorized contractor.

The final implementation must not rely solely on browser-side checks.

No WooCommerce core files should be modified.
