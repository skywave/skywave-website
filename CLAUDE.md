# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Marketing website for Skywave (enterprise telecoms, Cloud PBX, VoIP, communication hardware) in Zambia, plus a separate Malawi site. Plain PHP + hand-written CSS/JS — no framework, no build step, no package manager, no test suite or linter.

## Commands

```bash
php -S localhost:8000 router.php   # local dev server (router.php mimics .htaccess extensionless URLs)
php -l path/to/file.php            # syntax check a PHP file (the only "lint" available)
```

Local booking-form testing needs MySQL with `app/database/skywave_db.sql` imported; without `app/config.php` or env vars, `booking_process.php` falls back to MySQL `root` with no password.

## Architecture

- **Main (Zambia) site — self-contained pages** at the repo root (`index.php`, `about.php`, `products.php`, `services.php`, `solutions.php`, `fishafrica.php`). Each has its own full `<head>`, header/nav and footer inline — no shared includes, so **nav/footer/meta changes must be repeated in every root page**.
- **Main site assets:** `index.php` and `about.php` use their own `public/css|js/<page>.*`; `products`, `services` and `solutions` share `public/css/offerings.css` on top of `fishafrica.css` (and `fishafrica.js`). Every page loads `public/js/nav.js` for active-tab/in-view-section highlighting.
- **Routing:** Apache `.htaccess` rewrites `/about` → `about.php`. `router.php` reproduces this for the PHP built-in server only; it is not used in production.
- **Malawi site (`malawi/`):** separate multi-page site served at `mw.skywavetech.co.zm`. Unlike the root site, it uses partials: each page sets `$page` and requires `malawi/app/partials/header.php` (per-page meta lives in its `$PAGE_META` array) and `footer.php`. `$base` is derived from `SCRIPT_NAME` so the same code works at `/malawi/` and at a subdomain root — build asset URLs with `$b`, not hard-coded paths. Its assets live under `malawi/public/` and are independent of the root site. Odoo links/partners were deliberately removed from it.
- **Backend handlers:** `app/processes/booking_process.php` (main site booking form → `bookings` table, `mail()` notifications) and `malawi/app/processes/contact_process.php` (Malawi contact form, JSON responses, reuses the same DB settings). Both use `mysqli` prepared statements. Settings resolve in order: `app/config.php` (git-ignored, copy of `app/config.example.php`) → environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `ADMIN_EMAIL`) → local defaults.
- Root pages embed the Odoo live-chat widget (`skywavetechzm.odoo.com`) and JSON-LD structured data in `<head>`.

## Deployment

- **Push to `master` = deploy.** The server runs `deploy/update.sh` every minute (systemd timer), which hard-resets to `origin/master` and `git clean`s — anything edited on the server is lost except `deploy/.env` and `app/config.php`. Changes under `deploy/` trigger a Docker rebuild.
- Production stack (`deploy/`): `php:8.3-apache` + MariaDB 11 via docker compose; the repo is mounted read-only as the docroot. See `deploy/README.md`.
- Apache returns 404 for `.git`, `.playwright-mcp`, `graphify-out`, `docs`, `deploy`, `app/database`, `app/config*`, and `README.md`/`SECURITY.md`. New internal folders should be added to that `RedirectMatch` in `deploy/apache-site.conf`.
- PHP must be a patched release (8.2.35+/8.3.36+/8.4.27+/8.5.12+) — see `SECURITY.md`. `.htaccess` caps request bodies at 1 MB as an interim mitigation; keep it.

## Working notes

- `graphify-out/GRAPH_REPORT.md` is a knowledge-graph summary of the repo — read it first for orientation instead of scanning many files. Check its "Built from commit" against `git rev-parse HEAD`; refresh with `graphify update .`. Never read `graphify-out/cache/`.
- Ignore generated/local artifacts: `.playwright-mcp/`, `git-pull-cron.log`, `git-pull-cron.sh` (local auto-pull script), `*.pdf`, `*.png` screenshots in the root, `public/css/index.css.bak`.
- `public/images/` contains many duplicate/unused logo variants; check which file a page actually references before editing or deleting images.
