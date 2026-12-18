# MyTravel

A Laravel travel reservation application for Tanzania safaris, mountain treks and beach holidays.

Live site: [mytravel-iota.vercel.app](https://mytravel-iota.vercel.app). Hosted on Vercel with Neon PostgreSQL, without Docker.

Built with PHP 8.2+, Laravel 11, Blade, Bootstrap and jQuery. A small esbuild task minifies and packages static assets for deployment.

## Implemented features

- Public trip catalog, category filters, search and individual trip pages.
- Registration, login, logout, profile editing and password recovery.
- Reservations linked to trips, repeat bookings, validated edits, owner cancellation and booking history.
- Administrator confirmation and cancellation; edited bookings return to pending confirmation.
- Trip creation, editing, availability controls, archival and restoration. Archived trips retain their existing reservations.
- Public traveler reviews with one review per account, owner editing/deletion and admin moderation.
- Contact form with a persistent, private administrator inbox and open/resolved status.
- Administrator dashboard, user role management, account creation and user deletion with self-lockout protection.
- Pagination, mobile navigation, theme selection, CSRF protection and request throttling.

Reservations are requests for an itinerary and quote. The application does not collect payment or automatically guarantee trip availability.

## Local setup

Requires PHP 8.2+ with the PDO driver for SQLite, MySQL or PostgreSQL, Composer, Node.js 22 and npm.

```powershell
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

Choose a database in `.env`. For SQLite, set `DB_CONNECTION=sqlite`, remove/comment out `DB_DATABASE`, and create the database file:

```powershell
New-Item database/database.sqlite -ItemType File
```

For MySQL, create an empty database and configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD`. Keep `.env` private.

```powershell
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8010
```

Open http://127.0.0.1:8010. Set `APP_URL=http://127.0.0.1:8010` in `.env` for links generated outside HTTP requests. The seed command creates three starter itineraries without creating users or shared passwords. Running the seeder again preserves existing trip edits.

The Blade pages load assets directly from `public/assets`, so local CSS and JavaScript edits need no watcher. `npm run build` produces a clean `dist` directory with minified static assets for Vercel. It excludes PHP source, environment files and databases. `composer run dev` starts Laravel on its default port 8000.

For PostgreSQL, set `DB_CONNECTION=pgsql` and the connection fields or a private `DATABASE_URL`. Production uses persistent PostgreSQL for data, sessions and cache.

## Administrator access

Production deploys automatically from GitHub `main`. For configuration and manual release checks, see [docs/vercel-deployment.md](docs/vercel-deployment.md).

Create the first administrator interactively:

```powershell
php artisan admin:create owner@example.com --name="Site Owner"
```

The command prompts for and hashes your password. Log in through `/login`, then open `/admin/dashboard`. Additional administrators can be created from the Users page. Administrators cannot delete their own accounts or remove their own administrator role.

## Email and contact workflow

The default `MAIL_MAILER=log` writes password reset emails to `storage/logs/laravel.log`; it does not send real email. Configure an SMTP provider using Laravel's `MAIL_*` environment settings to enable real delivery. Password reset tokens expire after 60 minutes and can be used once.

Contact submissions are saved in the administrator Inbox. Administrators can read messages, open a reply in their email application, and mark conversations resolved or reopen them. Submissions are never sent to the template vendor.

## Verification

```powershell
php artisan test
npm run build
php artisan view:cache
composer validate --no-check-publish
```

The current suite passes 47 feature tests with 310 assertions. Feature tests use an isolated in-memory SQLite database. See [docs/verification.md](docs/verification.md) for the tested workflows and environment limits.

## Structure

```text
app/Actions/            Shared profile update and session handling
app/Http/Controllers/   HTTP handlers and validation
app/Models/             Users, trips, reservations, reviews and messages
routes/                 HTTP routes and the admin creation command
resources/views/        Public and administrator Blade pages
public/assets/          Source styles, scripts, fonts and optimized imagery
deployment/             Static packaging and minification task
database/               Migrations and starter trip seeder
tests/Feature/          Integration and access-control tests
```
