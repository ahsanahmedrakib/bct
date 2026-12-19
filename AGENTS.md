# Project Rules (BCT)

## Seed data separation
- The database contains seed data (default products/projects/categories marked with `seed = true`) for populating the public website.
- **The admin panel must ALWAYS show real data only. Seed data must NEVER appear anywhere in the admin panel** — not in lists, stats/dashboard counts, dropdowns, or recent items. All admin queries must filter `where('seed', false)`.
- Seed rows are read-only from the admin API: show / update / delete on a seed record returns 403.
- Admin-added records are always stored with `seed = false`.
- The public website shows seed data AND admin data; admin (non-seed) data displays over seed data.

## Migrations on live (cPanel)
- The live site is hosted on cPanel with no terminal, so `php artisan migrate` cannot be run there.
- Whenever a migration is created or changed, ALWAYS also write out the equivalent raw MySQL SQL so it can be executed in phpMyAdmin on the live server.
- The SQL should mirror the migration (schema change + data backfill) and also insert the migration row into the `migrations` table so Laravel does not try to re-run it later.

## General
- Follow existing conventions (Laravel, blade layouts, `resources/js/admin.js` as the shared admin script).

## Tailwind CSS
- ALWAYS use canonical Tailwind utility classes. Never use an arbitrary value when a canonical equivalent exists (e.g. `lg:pl-68` not `lg:pl-[17rem]`, `h-88` not `h-[22rem]`, `max-h-120` not `max-h-[30rem]`, `z-100` not `z-[100]`).
- Never put conflicting utilities on the same element (e.g. `hidden` together with `flex`/`grid`/`block`). Toggle display classes from JavaScript instead (e.g. `hidden` + `data-display="flex"`).
- Keep arbitrary values only when there is no canonical equivalent (e.g. `text-[11px]`, `rounded-[20px]`, `stroke-[2.5]`).
