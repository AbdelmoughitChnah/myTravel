# Functional verification

Verified locally on Windows with PHP 8.2, Laravel 11, SQLite and the application at http://127.0.0.1:8010.

## Automated checks

- `php artisan test --compact`: 47 tests passed, 310 assertions.
- `npm run build`: passed.
- `php artisan view:cache`: passed.
- `php artisan route:cache` followed by `php artisan route:clear`: passed.
- `composer validate --no-check-publish`: passed.
- `git diff --check`: passed.

The feature suite uses an isolated in-memory SQLite database. It covers:

| Area | Verified behavior |
| --- | --- |
| Accounts | Registration, hashed passwords, login/logout, return to intended page, profile editing, current-password checks, protection against submitted role escalation |
| Password recovery | Reset notification generation, valid tokens, rejected invalid/expired/reused tokens, generic response for unknown emails |
| Sessions | Custom password inputs excluded from validation flash data; older database sessions removed after password changes |
| Discovery | Catalog, categories, search, empty results, trip details, hidden/archived trip exclusion, pagination |
| Reservations | Trip selection, field validation, repeated contact details, owner-only access, edits, cancellation, admin confirmation, no reopening cancelled bookings, reconfirmation after edits |
| History | Archived trip details preserved on existing bookings, legacy custom trips remain readable |
| Reviews | Create/read/update/delete, one review per account, ownership checks, admin moderation, HTML escaping, homepage testimonials |
| Contact | Local persistence, validation, private admin inbox, resolved/open status |
| Administration | Dashboard, trip CRUD/archival/restoration, user editing and roles, protected deletion, related data cleanup, admin creation command |
| Access | Guest redirects, ordinary-user denial on admin operations, missing records, CSRF rejection |

## Cleanup and performance

- Removed unused authentication scaffolding, placeholder service templates, dashboard demo assets and duplicate JavaScript libraries.
- Replaced the unused Vite/Tailwind toolchain with static asset minification and an explicit deployment allowlist.
- Consolidated profile updates while retaining password, token and session protections.
- Normalized controller/model filenames for case-sensitive production autoloading.
- Reduced seven oversized photographs from 22.96 MB to 2.58 MB (about 89%) while preserving their URLs; added lazy loading to content images.
- Catalog search uses case-insensitive matching on PostgreSQL as well as SQLite.

## Browser checks

Checked actual forms and persisted database responses in Chromium:

1. Administrator creates a trip; it appears in public search and its detail page.
2. Traveler registers, logs in from the booking page, and retains the selected trip.
3. Traveler creates and updates a reservation, then sees it in account history.
4. Traveler publishes and edits a review and sends a contact message.
5. Traveler edits their profile.
6. Administrator confirms the reservation, reads and resolves the message, and removes the review.
7. Administrator edits, archives and restores the trip; the reservation remains accessible.
8. Traveler cancels the confirmed reservation; history shows Cancelled.

Temporary accounts, the temporary itinerary, messages and bookings used for these browser tests were removed afterward.

Public-page checks found no broken images, page script errors or horizontal overflow at desktop width. At 390px width, home, catalog, category, contact, reviews, profile and reservation pages rendered without horizontal overflow; the mobile navigation and search overlay worked.

## Configuration boundaries

- Email transport is currently `log`. Password reset generation is tested using Laravel notification interception; delivery to a real inbox requires SMTP configuration and has not been verified against an external provider.
- Automated feature tests use SQLite. The Vercel production deployment uses Neon PostgreSQL; public pages, administrator login and contact persistence have been verified there. MySQL remains configurable but has not been tested against an external instance.
- Starter trips are editable examples. Operators should supply their final itineraries and availability before accepting real reservation requests.
- Reservations request a quote and manual confirmation. Online payments and automatic inventory allocation are outside this application's implemented workflow.
- Create a permanent administrator with `php artisan admin:create`; no shared administrator password is seeded.
