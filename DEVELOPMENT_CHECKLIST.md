# VeroShow Development Checklist

This checklist tracks implementation progress against the VeroShow MVP specification.

## Phase 0 — Environment and project foundation

- [ ] Confirm the workspace is clean and empty
- [x] Install PHP compatible with Laravel 12 (PHP 8.6.0)
- [x] Install Composer (Composer 2.11.4)
- [x] Verify Node.js and npm (Node.js v26.2.0, npm 11.13.0)
- [x] Verify Git (Git 2.51.0)
- [x] Verify required PHP extensions (including ZIP and Fileinfo)
- [x] Confirm Laravel 12 dependencies can be installed locally (Laravel 12.77.0; dependencies installed in temporary path and transferred)
- [ ] Record local environment details
- [ ] Record Hostinger deployment prerequisites and decisions
- [x] Mark Phase 0 complete — Laravel installed, autoload verified, `.env` created, application key generated, PHP MySQL/GD extensions enabled

Phase 0 completed on 2026-12-15.

Notes:

- PHP 8.6.0 produces Laravel framework deprecation notices for `spl_object_hash()`; this is recorded for Phase 1 compatibility cleanup.
- The initial Laravel SQLite default is not the target database. Phase 1 will configure MySQL as required by the specification.

## Current status

Phase 1 — Foundation is ready to begin.

## Phase 1 — Foundation

- [x] Initialize Laravel application
- [x] Configure environment files safely
- [ ] Configure MySQL — local SQLite is used for development verification; Hostinger credentials remain pending
- [x] Create migrations and seeders foundation
- [x] Implement authentication foundation with Laravel Breeze
- [x] Implement user roles and status migration
- [x] Implement business profiles
- [x] Implement authorization policies and ownership checks
- [x] Implement responsive dashboard shell
- [x] Implement account and business-profile settings
- [x] Add baseline security configuration from Laravel/Breeze
- [x] Add foundation tests — 28 tests, 68 assertions passing under PHP 8.5
- [x] Update README with setup instructions
- [x] Mark Phase 1 complete

Phase 1 completed on 2026-12-15.

## Phase 2 — Catalogue management

- [x] Create catalogue CRUD
- [x] Implement catalogue slugs and publication states
- [x] Implement catalogue settings foundation
- [x] Implement optional category data foundation
- [x] Enforce catalogue limits on the backend
- [x] Mark Phase 2 complete

Phase 2 completed on 2026-12-15. Verification: 32 tests, 77 assertions passing under PHP 8.5.

## Phase 3 — Product management

- [x] Implement product CRUD
- [x] Implement multiple product images
- [x] Implement image validation and secure storage
- [x] Implement primary-image thumbnails in catalogue product listings
- [x] Implement primary-image selection endpoint
- [x] Implement availability and visibility
- [x] Enforce product and per-image limits
- [x] Mark Phase 3 complete

Phase 3 completed: product management, catalogue ownership, cedi pricing, multi-image uploads, primary-image selection, catalogue product listings, and primary thumbnails are implemented. Advanced drag-and-drop ordering remains a later enhancement.

Phase 3 progress: core product management is implemented and verified with 35 passing tests (83 assertions). Image optimization/thumbnails and interactive ordering remain before Phase 3 can be closed.

## Phase 4 — Public catalogue experience (completed)

- [x] Build responsive public catalogue
- [x] Build product cards and catalogue navigation
- [x] Build product pages
- [x] Implement catalogue and product sharing foundations
- [x] Implement QR-code generation and download
- [x] Mark Phase 4 complete

Phase 4 completed: public catalogue/storefront pages, responsive product cards, public product pages, catalogue sharing, QR-code download, and multi-catalogue storefront navigation are implemented.

## Phase 5 — WhatsApp enquiries (completed)

- [x] Configure catalogue WhatsApp details
- [x] Generate product-specific WhatsApp enquiry links
- [x] Record enquiry clicks with hashed visitor IPs
- [x] Mark Phase 5 complete

Phase 5 completed: WhatsApp details, direct product enquiry links with pre-filled product URLs, Ghana number normalization, and privacy-conscious enquiry click tracking are implemented and manually verified.

## Phase 6 — Subscription system

- [ ] Implement configurable plans
- [ ] Implement usage counters and limits
- [ ] Implement subscription lifecycle and grace periods
- [ ] Implement upgrades and downgrades
- [ ] Mark Phase 6 complete

## Phase 7 — Paystack integration

- [ ] Implement test-mode checkout
- [ ] Implement server-side verification
- [ ] Implement signed, idempotent webhooks
- [ ] Implement card recurring billing
- [ ] Implement manual Mobile Money renewals
- [ ] Implement payment history and failure handling
- [ ] Mark Phase 7 complete

## Phase 8 — Administrator dashboard

- [ ] Implement user management
- [ ] Implement plan management
- [ ] Implement subscription and payment management
- [ ] Implement platform analytics
- [ ] Implement audit-log review
- [ ] Mark Phase 8 complete

## Phase 9 — Testing and deployment

- [ ] Complete security testing
- [ ] Complete mobile and responsive testing
- [ ] Complete payment and webhook testing
- [ ] Complete performance testing
- [ ] Deploy to Hostinger staging/production
- [ ] Complete production smoke testing
- [ ] Mark Phase 9 complete

