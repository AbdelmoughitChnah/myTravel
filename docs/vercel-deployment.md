# Vercel deployment without Docker

MyTravel runs as a PHP serverless function on Vercel. No Docker installation, container image or Docker build is required. Neon PostgreSQL stores the application's persistent data.

## Deployment files

- `vercel.json`: selects the pinned `vercel-php@0.7.4` runtime (PHP 8.3), builds static assets, and routes application requests to PHP.
- `api/index.php`: boots Laravel and puts disposable framework caches and compiled views under `/tmp`.
- `api/php.ini`: disables public error output and PHP version disclosure.
- `deployment/build-static.mjs`: rebuilds `dist` from an explicit allowlist of assets, favicon and robots.txt, and minifies CSS/JavaScript with esbuild. PHP source is never published as static content.
- `.vercelignore`: excludes environment files, the local database, dependencies, logs and browser test artifacts from uploads.

The linked project is `mytravel` in the `abdelchpro-4470s-projects` team. Its Git repository is `AbdelmoughitChnah/myTravel`, with `main` as the production branch. Node.js 22 is selected for the community runtime.

The PHP runtime is community-maintained rather than an official Vercel runtime, and its repository is archived. The version is pinned for repeatable builds. See the [runtime documentation](https://github.com/vercel-community/php).

## Runtime configuration

Configure environment values in Vercel, never in source control. Pull CLI environment files into `.vercel/` (for example `vercel env pull .vercel/.env.preview.local`) rather than the repository root: a token-only `.env.local` shadows Laravel's development `.env`.

Required production settings:

| Variable | Value or purpose |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | A stable, secret Laravel key; use a separate key for previews |
| `APP_URL` | The public HTTPS site URL |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | Injected by the Neon integration; Laravel also accepts `DB_URL` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_ENCRYPT` | `true` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_CHANNEL` | `stderr` |

Sessions, cache, users, bookings, reviews and contact messages live in PostgreSQL. `/tmp` contains only disposable files. Local SQLite data and `.env` files are not uploaded. Keep `APP_KEY` stable across ordinary deployments because encrypted sessions depend on it.

## Database changes

Apply migrations against the intended online database before promoting a deployment. Run `php artisan migrate --force` from a trusted environment with the online PostgreSQL connection configured and a current PDO PostgreSQL client. Seed starter itineraries with `php artisan db:seed --class=TripSeeder --force`; rerunning this seeder preserves existing edits.

Do not run migrations or administrative bootstrap commands on every HTTP request. Use separate databases or database branches for previews that modify data. Never run the test suite against production data.

Pushes to GitHub `main` trigger production builds automatically. Verify the new deployment reaches Ready and check the public site after each push.

## Manual release checks

1. Run `php artisan test` and `npm run build:vercel`.
2. Deploy a staged production build with `vercel deploy --prod --skip-domain`.
3. Verify `/up`, public pages, login, administrator access and form persistence.
4. Promote the tested deployment with `vercel promote <deployment-url>`.

Production email currently uses Laravel's log mailer. Real password reset email delivery requires SMTP settings. Logs are emitted to Vercel rather than a persistent local file.
