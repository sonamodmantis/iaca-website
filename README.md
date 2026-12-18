# International Art Custody Authority (IACA) website

The public website and content administration system for
[internationalartcustody.org](https://internationalartcustody.org).

- **Framework:** Next.js 16 (App Router, server components, server actions)
- **Database, file storage and login:** Supabase (Postgres with Row Level Security)
- **Hosting:** Vercel

See **[SETUP.md](SETUP.md)** for first-time setup and deployment, and
**[ADMIN-GUIDE.md](ADMIN-GUIDE.md)** for how the team updates content.

## What's on the site

| Page | Path | Content source |
| --- | --- | --- |
| Home | `/` | Text + live lists from the database |
| About | `/about` | Text |
| Custody Framework (ICF, modules 1–5) | `/custody-framework` | Text |
| Publications | `/publications`, `/publications/[code]` | `documents` table + PDF storage |
| Revision Log | `/revision-log` | Built automatically from `documents` |
| Reference Index (CDRI) lookup | `/reference-index` | `cdri_records` table |
| Documentation Alignment Program | `/documentation-alignment-program` | `dap_applications` table |
| News & Key Dates | `/news`, `/news/[slug]` | `news`, `key_dates` tables |
| Advisory Structure and member profiles | `/advisory-structure`, `/advisory-structure/[slug]` | Text + `advisory_members` table |
| Institutional Position, Privacy, Terms | | Text |
| Contact | `/contact` | Form saved to `contact_messages` |
| RSS feed | `/feed.xml` | News, document releases, key dates |
| Admin area | `/admin` | Login + two-step verification |

## Local development

```bash
npm install
cp .env.example .env.local   # fill in Supabase values
npm run dev
```

Without Supabase values the public pages still render, using the three documents
from the current Revision Log as sample content. Forms and the admin area need Supabase.

## Database

SQL migrations are in `supabase/migrations/` and must be applied in order.
`supabase/seed.sql` loads the three existing documents (CGN-001, CGN-002, GOV-001).

## Security

See the Security section of [SETUP.md](SETUP.md).
