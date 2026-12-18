# MyTravel

A Laravel travel reservation application for Tanzania safaris, mountain treks and beach holidays.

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

Requires PHP 8.2+ with PDO SQLite or MySQL, Composer, Node.js and npm.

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

The Blade pages use the assets in `public/assets`. Use `npm run dev` when developing the Vite assets, or `composer run dev` to start Laravel, the queue worker and Vite together. The combined command omits the optional Pail log viewer because Pail requires `pcntl`, which is unavailable on Windows.

## Administrator access

For hosting on Vercel, see [docs/vercel-deployment.md](docs/vercel-deployment.md).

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

Feature tests use an isolated in-memory SQLite database. See [docs/verification.md](docs/verification.md) for the tested workflows and environment limits.

## Structure

```text
app/Http/Controllers/   HTTP handlers and validation
app/Models/             Users, trips, reservations, reviews and messages
routes/                 HTTP routes and the admin creation command
resources/views/        Public and administrator Blade pages
public/assets/          Bundled styles, scripts, fonts and imagery
database/               Migrations and starter trip seeder
tests/Feature/          Integration and access-control tests
```
