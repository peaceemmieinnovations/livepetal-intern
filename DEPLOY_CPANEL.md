# Deploying LivePetal Intern on cPanel

Never commit secrets. `APP_KEY`, database passwords, mail credentials and
API keys belong only in the server `.env`, which must never be committed,
shared in chat, or pasted into documentation.

> Security note: an earlier version of this file contained a real-looking
> `APP_KEY`. Treat that key as compromised forever: generate a new key on
> the server, never reuse the published value, and purge it from Git
> history in a separate, coordinated history rewrite. Rotating the key
> invalidates data encrypted with the old key, so plan the rotation.

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`,
  `xml`, `ctype`, `json`, `fileinfo`, `curl`; `gd`, `intl`, `zip` and
  `bcmath` for PDF export and uploads.
- MySQL or MariaDB.
- Composer and Node for the build, locally or in CI. Upload a built bundle
  (`vendor/` and `public/build/` included) when the host has no shell.

## Server layout

Keep the Laravel application outside `public_html` (for example
`~/livepeta`) and let `public_html/index.php` delegate to the app's
`public/index.php`. Do not delete other applications sharing
`public_html`. Back up files and the database before every deploy.

## Environment

Create `.env` on the server only:

- `APP_NAME="LivePetal Intern"`, `APP_ENV=production`, `APP_DEBUG=false`
- `APP_URL=https://livepetalintern.com.ng`
- a freshly generated `APP_KEY` (`php artisan key:generate`)
- `DB_*` for the cPanel MySQL database and user
- database session, cache and queue drivers
- real `MAIL_*` SMTP settings for verification and password reset

Set `.env` permissions to `0600`, directories to `0755`, files to `0644`,
with `storage/` and `bootstrap/cache/` writable by PHP.

## Release steps

1. Back up the database and the current application directory.
2. Upload and extract the new bundle beside the live app.
3. Run migrations (`php artisan migrate --force`) and seed reference data
   only. Demo and known-password seeders must never run in production.
4. Clear and rebuild caches: `config:cache`, `route:cache`, `view:cache`.
5. Verify `/`, `/courses`, `/community`, `/blog`, `/login`, `/register`
   and check `storage/logs/laravel.log` for new errors.
6. Delete uploaded archives from the server after verification.

Livewire page files use the `⚡` filename prefix. If an upload tool mangles
that prefix (for example to `?`), pages fail with component-not-found
errors; rename the files back or drop the prefix consistently.
