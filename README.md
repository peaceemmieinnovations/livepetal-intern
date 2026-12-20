# LivePetal Intern

The internship home for LivePetal IT students: courses and quizzes, a
six-month skill plan, daily activity records that compile into IT/SIWES
reports and presentation slides, public portfolios, and a community where
trainees ask questions and showcase what they build.

Initiated by the founding LivePetal IT cohort, built with PEl.

## Stack

Laravel 13, Livewire 4, Flux UI, Fortify auth, Tailwind CSS 4, MySQL.

## Local setup

```bash
composer setup
php artisan db:seed
npm run build
```

`composer setup` installs dependencies, creates `.env`, generates a fresh
`APP_KEY`, migrates and builds assets. Seeding loads reference data only;
demo and known-password accounts are never seeded. To create the first
administrator, set `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` in
`.env` for one seed run, then remove the password.

## Tests

```bash
composer test
```

Runs Pint, PHPStan and the Pest suite.

## Founding cohort showcase

Names, photos and products for the founding cohort live in
`config/founding.php`. Add real people only with their consent; empty
arrays render an honest placeholder.

## Deployment

See `DEPLOY_CPANEL.md`. Secrets belong only in the server `.env`.
