# Sidrah Tours Enterprise

Sidrah Tours Enterprise is a WordPress plugin foundation for a mobile responsive Hajj and Umrah booking operation.

## Current capabilities

- Registers enterprise content types for Hajj & Umrah packages, bookings, visas, flights, hotels, and transport.
- Adds a **Sidrah Tours** admin dashboard with operational counts and quick actions.
- Adds package detail fields for price, departure date, duration, hotel, flight, transport, and visa notes.
- Provides `[sidrah_tours limit="6"]` to display published packages.
- Provides `[sidrah_booking_form]` for secure customer booking requests with nonce validation.
- Supports a ₹5000 deposit workflow and creates a starter installment schedule for remaining balances.
- Provides `[sidrah_customer_login]` and `[sidrah_customer_dashboard]` for customer login and booking tracking.
- Adds Razorpay setting fields and a payment URL integration point for deposit collection.
- Adds WhatsApp webhook settings and booking-created notification dispatch.
- Exposes REST API endpoints under `/wp-json/sidrah-tours/v1` for packages and customer bookings.
- Includes responsive frontend styling and uninstall cleanup.

## Shortcodes

- `[sidrah_tours]` - Package grid.
- `[sidrah_booking_form]` - Booking form with ₹5000 deposit messaging.
- `[sidrah_customer_login]` - Customer login form.
- `[sidrah_customer_dashboard]` - Logged-in customer booking tracking.

## REST API

- `GET /wp-json/sidrah-tours/v1/packages` - List published packages.
- `POST /wp-json/sidrah-tours/v1/bookings` - Create a booking with a logged-in user or valid WordPress REST nonce.
- `GET /wp-json/sidrah-tours/v1/bookings/me` - List current customer bookings.

## Development notes

1. Install the plugin in a WordPress site or copy this repository into `wp-content/plugins/sidrah-tours-enterprise`.
2. Activate **Sidrah Tours Enterprise** in WordPress Admin.
3. Add packages under **Tour Packages** and fill in package detail fields.
4. Configure Razorpay and WhatsApp settings under **Sidrah Tours > Settings**.
5. Add the shortcodes to public/customer pages.

## Suggested next milestones

- Replace the Razorpay checkout placeholder URL with server-side order creation and webhook signature verification.
- Add dedicated relational tables for high-volume bookings, payments, travelers, passports, and audit logs.
- Add granular capabilities for sales, visa, accounts, and operations teams.
- Add automated tests with a WordPress testing harness.
- Add production-grade email templates, WhatsApp templates, and payment receipt PDFs.
