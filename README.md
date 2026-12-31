# International Art Custody Authority (IACA) website

Plain **PHP + SQLite** website with an admin panel, built to run on ordinary cPanel shared hosting.
No Node.js, no MySQL setup, no external services.

- **Install guide (non-technical):** [docs/INSTALL-cPANEL.md](docs/INSTALL-cPANEL.md)
- **Upload package:** run `tools/make-zip.sh`, then upload `dist/iaca-website-cpanel.zip` to `public_html` and extract it.

## What's where

| Path | Purpose |
| --- | --- |
| `site/` | Everything that goes on the server (the contents of `public_html`). |
| `site/index.php`, `site/.htaccess` | Front controller; all addresses go through it. |
| `site/app/` | Code (denied to visitors by `.htaccess`). `lib/` logic, `handlers/` routes, `views/` templates. |
| `site/app/lib/db.php` | SQLite connection, schema migrations and starter content. |
| `site/assets/` | Built CSS, self-hosted fonts, admin JavaScript and the QR code library (MIT). |
| `site/uploads/` | Publication PDFs and member photos (script execution blocked). |
| `tools/` | Developer tools only: Tailwind CSS build, local dev router, zip builder. |
| `.cpanel.yml` | Optional deployment with cPanel Git Version Control. |

## Requirements

PHP 8.1+ with `pdo_sqlite` and `mbstring` (standard on cPanel). Apache or LiteSpeed with `mod_rewrite`.

## Data

On first visit, `/setup` creates a private data folder: `../iaca-data` (next to the web root) when possible,
otherwise `site/app/data` (blocked by `.htaccess`). It holds `iaca-<random>.sqlite` and admin sessions.
Override the location in `site/app/config.php`.

Schema changes go in `migrations()` in `site/app/lib/db.php` as a new numbered step; they run automatically.

## Features

- Public pages: Home, About, Custody Framework, Institutional Position, Publications (versioned, PDF),
  Revision Log, Reference Index (CDRI) lookup, Documentation Alignment Program (apply + verify statement),
  News & Key Dates, Advisory Structure with member profiles, Contact, Privacy, Terms, plus admin-created pages.
- RSS feed (`/feed.xml`), sitemap (`/sitemap.xml`), `robots.txt`, canonical and Open Graph tags,
  optional Google Analytics 4 and Search Console verification (set in admin Settings).
- Admin panel: publications with automatic superseding, news with scheduling, key dates, advisory members,
  CDRI URN issuing (one at a time or by CSV import), DAP review with 12-month statements, contact messages, extra pages, admin invitations,
  settings and one-click database backup.

## Security

- Admin login: password (12+ chars, bcrypt/argon via `password_hash`) plus TOTP authenticator codes
  (required by default), replay-protected; session fixation protection; 8-hour idle timeout; password
  change signs out other sessions; CSRF tokens on every admin form; login, MFA and reset rate limits.
- Public forms: honeypot + HMAC-signed timing check, per-IP rate limits (IP stored only as a salted hash).
- Output always escaped; admin-entered text uses a tiny safe formatter (headings, lists, bold, links).
- Strict Content-Security-Policy with per-request nonce, HSTS on HTTPS, `X-Frame-Options: DENY`, `nosniff`,
  referrer and permissions policies. Admin pages are `no-store` and `noindex`.
- Uploads: PDF/JPEG/PNG/WebP checked by file signature, size-limited, random file names, scripts blocked.
- Lost access: create an empty `reset-admin` file in the data folder, then open `/setup`.

## Developing

```sh
php -S localhost:8000 -t site tools/dev-router.php   # run locally
tools/build-css.sh                                  # after changing Tailwind classes in templates (needs Node)
tools/make-zip.sh                                   # build the upload package
```
