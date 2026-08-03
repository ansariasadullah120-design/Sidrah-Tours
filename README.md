# Sidrah Tours Enterprise

Sidrah Tours Enterprise is a WordPress plugin for an enterprise Hajj, Umrah, Visa and Travel Management System.

## Phase 1 capabilities

- Modular plugin foundation with loader, activation/deactivation classes, security helpers, settings registry, asset loader, database manager, reports service, customer service, payment service and REST loader.
- Enterprise database tables for customers, bookings, payments, installments, documents and booking timeline events.
- WordPress post types for Hajj & Umrah packages, visa applications, flights, hotels, transport and bookings.
- Package management fields for package type, price, departure date, duration, hotel, flight, transport, visa notes, single/double/triple/quad occupancy prices, meals, Haram distance and gallery attachment IDs.
- Premium admin dashboard with revenue, pending payments, pending installments, upcoming travel, latest customers, latest payments, quick actions, report cards, notification panel and chart-ready UI.
- Customer CRM search page with generated customer IDs, contact details, profile fields, passport/Aadhaar/PAN fields and notes storage.
- Booking workflow with booking IDs, customer IDs, booking status, operational statuses, booking timeline events and booking history hooks.
- Payment workflow for the ₹5000 opening offer deposit, remaining balance, installment schedules, payment history records and Razorpay order/signature helpers.
- Opening offer settings for 19 July eligibility, gift tracking statuses and customer eligibility metadata.
- Customer shortcodes for package browsing, booking form, customer login and airline-style booking dashboard.
- REST API endpoints for web, Android and iOS clients.
- Mobile-first responsive CSS and guarded frontend JavaScript for booking submissions.
- Secure customer document uploads for passport, visa copy, photo, Aadhaar, PAN, medical and vaccination files with download/status history.
- WhatsApp webhook notification dispatch and admin notification settings.
- Secure coding patterns including nonce verification, capability checks, sanitization, validation and escaping.

## Shortcodes

- `[sidrah_tours]` - Package grid.
- `[sidrah_booking_form]` - Booking form with ₹5000 deposit messaging.
- `[sidrah_customer_login]` - Customer login form.
- `[sidrah_customer_dashboard]` - Logged-in customer booking tracking.
- `[sidrah_document_upload]` - Logged-in customer document upload form.

## REST API

- `GET /wp-json/sidrah-tours/v1/packages` - List published packages.
- `POST /wp-json/sidrah-tours/v1/bookings` - Create a booking with a logged-in user or valid WordPress REST nonce.
- `GET /wp-json/sidrah-tours/v1/bookings/me` - List current customer bookings.
- `GET /wp-json/sidrah-tours/v1/dashboard` - Admin dashboard stats for mobile/admin apps.
- `GET /wp-json/sidrah-tours/v1/customers?search=` - Admin CRM search for mobile/admin apps.
- `POST /wp-json/sidrah-tours/v1/payments/razorpay-order` - Create a Razorpay deposit order for a customer booking.
- `GET /wp-json/sidrah-tours/v1/documents/me` - List the logged-in customer document records.

## Database tables

- `{prefix}ste_customers`
- `{prefix}ste_bookings`
- `{prefix}ste_payments`
- `{prefix}ste_installments`
- `{prefix}ste_documents`
- `{prefix}ste_timeline`

## Setup

1. Install the plugin in WordPress or copy the repository to `wp-content/plugins/sidrah-tours-enterprise`.
2. Activate **Sidrah Tours Enterprise** to create database tables and register routes.
3. Configure currency, opening offer date, Razorpay credentials and WhatsApp webhook under **Sidrah Tours > Settings**.
4. Create package records and fill package details/occupancy pricing.
5. Add shortcodes to customer-facing pages.

## Phase 2 remaining work

- Add Razorpay checkout UI and webhook controller pages for payment capture and refund automation.
- Add PDF invoice/receipt generation and Excel/PDF export streaming.
- Add document upload UI with file-type restrictions, verification workflow and customer downloads.
- Add role-specific capabilities for sales, accounts, visa, hotel, flight and transport teams.
- Add automated WordPress integration tests, WooCommerce checkout bridge, and performance cache invalidation tests.
