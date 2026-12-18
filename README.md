# WP Transfers

A WordPress booking plugin for private transfers around Berlin. Passengers can compare vehicles that fit their group, review a fixed euro fare and request a ride. Operators set capacity and prices in WordPress.

![Berlin transfer planner showing three available vehicles and a €28 fare](demo/preview.png)

## Try the planner

With PHP 8.1+ installed, run this from the repository root.

```sh
php -S 127.0.0.1:8080
```

Open [the local demo](http://127.0.0.1:8080/demo/). The demo uses the same PHP pricing class, template and JavaScript as the plugin. It supplies three sample vehicles and stops before contact details, persistence and payment.

1. Start with two passengers. The lowest airport fare is €28.
2. Set seven passengers and one child seat. Only the V-Class fits, at €35 plus €5.
3. Switch to long distance. The same vehicle now costs €70 including the seat.
4. Add an eighth passenger. The planner explains why booking is unavailable.

## Install in WordPress

1. Copy `taylon-transfer-ultimate/` into `wp-content/plugins/` and activate **WP Transfers**. The plugin creates its booking table and seeds a sample fleet on first activation.
2. Configure unique vehicle names, capacities and both tariffs before accepting requests. Use a single currency, EUR. The child theme and site importer are optional.
3. Add `[ttu_booking_form]` to a page. The plugin also reserves `/book/`, `/booking-success/` and `/booking-cancelled/`. Use pretty permalinks for these routes. Exclude the booking page from full-page caching to keep the form nonce fresh.
4. With Stripe disabled, requests stay pending for operator review. Verify outbound WordPress email on staging.
5. For optional Checkout, run `composer install --no-dev` in the plugin directory. Configure test credentials and the webhook signing secret in the Stripe settings. Register `https://your-domain.example/wp-admin/admin-ajax.php?action=ttu_stripe_webhook` for `checkout.session.completed`. Test with sandbox credentials before enabling real payments.

## How a request moves through the system

| Boundary | Responsibility |
| --- | --- |
| [Browser](taylon-transfer-ultimate/assets/js/planner.js) | Debounces quote requests, cancels stale responses and keeps contact fields out of quote URLs. |
| [WordPress REST](taylon-transfer-ultimate/includes/planner.php) | Public read-only fleet availability by capacity. Returns HTTP 422 for invalid counts. |
| [PHP pricing](taylon-transfer-ultimate/includes/class-fares.php) | Filters active vehicles, validates luggage and seats, sorts by price and computes in integer cents. |
| [Booking action](taylon-transfer-ultimate/includes/class-booking-system.php) | Checks the form nonce and Berlin pickup time, recalculates the fare and writes a pending request via wpdb. |
| [Stripe webhook](taylon-transfer-ultimate/includes/class-stripe-integration.php) | Verifies the signature, then matches the paid amount, currency, reference and pending state in a conditional update. A repeated event cannot confirm the same row twice. |

Example quote for a site using pretty permalinks

```http
GET /wp-json/wp-transfers/v1/offers?booking_type=airport&passengers=2&luggage=1&baby_seats=1
```

## Verification and limits

Run `php tests/booking.php`. The test substitutes WordPress functions, storage and email. It exercises both tariffs, invalid input, stale quotes, offline requests, amount mismatches and repeated payment events. GitHub Actions also checks PHP and JavaScript syntax.

Prices depend on the selected tariff. Addresses are free text and distance is not calculated. Capacity describes a vehicle class and does not reserve a specific driver or time slot. The planner currently uses English and Berlin time. Production validation still requires a WordPress database, mail delivery and signed Stripe test events. Before a high-volume rollout, add request idempotency, driver scheduling and a retryable notification queue.
