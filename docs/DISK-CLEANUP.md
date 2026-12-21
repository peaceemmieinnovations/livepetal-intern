# LivePetal disk cleanup plan (TrenetWeb cPanel)

Goal: keep the 1 GB account healthy without deleting live data, backups
that are still the only rollback, or the other apps in `public_html`
(emmyday, nexora, naura, day4, day5 — never touch those).

## 1. Measure first (no deletes)

```bash
du -sh ~ ~/livepeta ~/lp-src ~/backups ~/public_html 2>/dev/null
du -sh ~/backups/* ~/livepeta-old-* ~/lp-*.log ~/lp-*.sh 2>/dev/null | sort -h
df -h ~
```

Record the numbers before and after. Known large items (2026-12-21):
full backup tarball ~158 MB, `~/livepeta-old-20261221-0200`,
per-deploy `.pre*` snapshots inside `~/livepeta`, deploy logs/scripts.

## 2. Safe to remove after a verified deploy

- Deploy logs/scripts older than 7 days: `~/lp-*.log`, `~/soirra-*.log`
  (keep the newest script of each kind for reference).
- `.pre*` snapshots inside `~/livepeta` for deploys already verified
  live for 48+ hours (keep the most recent one as instant rollback).
- Laravel caches (regenerated): `php artisan view:clear`,
  `php artisan cache:clear` — never delete `storage/app` uploads,
  `storage/framework/sessions` while users are active, or `.env`.

## 3. Backups: keep 2, archive the rest off-host

- Keep: newest full backup + newest pre-deploy DB dump on the host.
- Download older tarballs/SQL to Peace's machine or Drive, verify the
  copy opens (`tar -tzf` / file size), only then delete the host copy.
- Never delete the only copy of a backup. `~/livepeta-old-*` is the
  pre-rebuild rollback: archive off-host first, then remove.

## 4. Source checkouts

- `~/lp-src` (deploy source) and `~/soirra` are needed for deploys;
  keep one checkout per app. Remove duplicate staging folders only
  after confirming `git status` is clean and HEAD matches production
  `.deploy-sha`.
- `node_modules` should not live on the host long-term; assets are
  built/appended per deploy. If present and unused, remove after a
  successful deploy + asset check.

## 5. Ongoing guardrails

- Before each deploy: check `df -h ~`; if usage > 80%, clean section 2
  first, then section 3.
- Rotate `storage/logs/laravel.log` monthly (archive off-host).
- One new backup per risky change, named with date; delete/archive the
  previous one in the same session so backups never pile up silently.
- After cleanup: verify `/`, `/courses`, `/stories`, `/hire`,
  `/opportunities` return 200 and record freed space.
