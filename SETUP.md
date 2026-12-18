# Setup and deployment

Allow about 30 minutes. You need accounts on GitHub, Supabase and Vercel (free plans are enough to start).

## 1. Supabase (database, file storage, admin login)

1. Create a project at <https://supabase.com/dashboard/projects>. Pick the region closest to most visitors.
2. **Run the database setup.** In *SQL Editor*, run each file in `supabase/migrations/` in order
   (`0001` to `0005`), then `supabase/seed.sql`. Or run `supabase/database-setup.sql`, which contains all of them.
   With the Supabase CLI instead: `supabase link --project-ref <ref>` then `supabase db push`.
3. **Turn off public sign-ups.** *Authentication → Sign In / Providers →* disable **Allow new users to sign up**.
   Admins are invited, never self-registered.
4. **URLs.** *Authentication → URL Configuration*:
   - Site URL: `https://internationalartcustody.org` (or the Vercel preview address until the domain moves)
   - Redirect URLs: add `https://internationalartcustody.org/**` and your Vercel preview address with `/**`
5. **Email links.** *Authentication → Emails → Templates*. In **Invite user** and **Reset password**, replace the link with:
   - Invite: `{{ .SiteURL }}/auth/confirm?token_hash={{ .TokenHash }}&type=invite`
   - Reset password: `{{ .SiteURL }}/auth/confirm?token_hash={{ .TokenHash }}&type=recovery`
6. **Two-step verification.** *Authentication → Multi-Factor* : make sure **TOTP (authenticator app)** is enabled.
7. **Create the first admin.**
   - Put the admin's email on the allowlist in *SQL Editor*:
     ```sql
     insert into public.admin_emails (email) values ('admin@example.org');
     ```
   - *Authentication → Users → Invite user*, enter the same email. Anyone invited with an allowlisted email
     becomes an admin automatically.
   - The admin opens the invite email, sets a password (12+ characters) and sets up an authenticator app.
8. Copy from *Project Settings → API*: the **Project URL**, the **anon public** key and the **service_role** key.
   The service_role key is a secret: paste it only into Vercel, never into chat, email or code.

To add more admins later, repeat step 7. To remove one, delete the email from `public.admin_emails`,
run `delete from public.admins where user_id = ...` and delete the user under *Authentication → Users*.

## 2. Vercel (hosting)

1. At <https://vercel.com/new>, import this GitHub repository. Framework preset: Next.js (detected automatically).
2. Before the first deploy, add these **Environment Variables** (see `.env.example`):

   | Name | Value |
   | --- | --- |
   | `NEXT_PUBLIC_SUPABASE_URL` | Project URL from Supabase |
   | `NEXT_PUBLIC_SUPABASE_ANON_KEY` | anon public key |
   | `SUPABASE_SERVICE_ROLE_KEY` | service_role key (secret) |
   | `NEXT_PUBLIC_SITE_URL` | `https://internationalartcustody.org` |
   | `REQUIRE_ADMIN_MFA` | `true` |
   | `RATE_LIMIT_SALT` | any long random string |
   | `NEXT_PUBLIC_CONTACT_PHONE` | optional, leave empty to hide |
   | `NEXT_PUBLIC_LINKEDIN_URL` | optional, IACA's real LinkedIn page |

3. Deploy. Check the preview address, sign in at `/admin`, and add a test news item.

## 3. Moving the domain

1. In Vercel: *Project → Settings → Domains*, add `internationalartcustody.org` and `www.internationalartcustody.org`.
2. At the domain registrar, change the DNS records to the values Vercel shows.
3. Update the Site URL in Supabase (step 1.4) if you used the preview address.
4. Old WordPress addresses `/privacy-policy-2/` and `/custody-documentation-reference-index/` redirect automatically.

## Security

| Area | Protection |
| --- | --- |
| Database | Row Level Security on every table. Visitors can read only published content. Only admins can write. |
| Public forms | Validated on the server, honeypot and timing checks against bots, rate-limited per IP (contact: 5/hour, applications: 3/day). Inserted with a server-only key; the public key cannot write to these tables. |
| Admin login | Invite-only accounts, sign-ups disabled, 12+ character passwords, login rate limit (10 per 15 min), password reset by email. |
| Two-step verification | Authenticator-app codes. With `REQUIRE_ADMIN_MFA=true` every admin must set it up. Once set up, the database itself refuses admin writes from a session that hasn't passed the second step. |
| Uploads | PDFs only for publications (checked by file signature, 25 MB max); JPEG/PNG/WebP for photos (3 MB max). Bucket-level type and size limits too. |
| Browser | Strict Content-Security-Policy with a per-request nonce, HSTS, `X-Frame-Options: DENY`, `nosniff`, strict referrer policy, permissions policy. No third-party scripts, trackers or fonts. |
| Content | All database content is rendered as text, never as raw HTML, so stored content cannot inject scripts. |
| Admin area | Not indexed by search engines, never cached. |

**Before launch, also:** turn on Supabase *Leaked password protection* (Auth → Passwords) if your plan includes it,
and enable point-in-time backups if the content becomes business-critical.
