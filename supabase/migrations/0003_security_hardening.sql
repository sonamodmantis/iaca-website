-- Security hardening
-- 1. Public form submissions no longer go straight into tables with the public key.
--    The website server inserts them with the service role after validation,
--    spam checks and rate limiting.
-- 2. Admin access requires a second factor (MFA) once the admin has enrolled one.
-- 3. Length limits at the database level.
-- 4. Upload size and type limits on the storage bucket.

-- ---------- 1. remove direct public inserts ----------
drop policy if exists "anyone apply dap" on public.dap_applications;
drop policy if exists "anyone contact" on public.contact_messages;

-- Rate limiting (only the service role can touch this table: RLS on, no policies).
create table if not exists public.rate_limits (
  id bigserial primary key,
  key text not null,
  created_at timestamptz not null default now()
);
create index if not exists rate_limits_key_time_idx on public.rate_limits(key, created_at);
alter table public.rate_limits enable row level security;

create or replace function public.hit_rate_limit(p_key text, p_max int, p_window_seconds int)
returns boolean language plpgsql security definer set search_path = public as $$
declare n int;
begin
  delete from public.rate_limits where created_at < now() - interval '1 day';
  select count(*) into n from public.rate_limits
   where key = p_key and created_at > now() - make_interval(secs => p_window_seconds);
  if n >= p_max then
    return false;
  end if;
  insert into public.rate_limits(key) values (p_key);
  return true;
end $$;
revoke all on function public.hit_rate_limit(text, int, int) from public, anon, authenticated;
grant execute on function public.hit_rate_limit(text, int, int) to service_role;

-- ---------- 2. MFA-aware admin check ----------
-- An admin who has enrolled an authenticator app must have verified it in this session (aal2).
create or replace function public.is_admin()
returns boolean language sql stable security definer set search_path = public as $$
  select exists (select 1 from public.admins where user_id = auth.uid())
     and (
       coalesce(auth.jwt() ->> 'aal', 'aal1') = 'aal2'
       or not exists (
         select 1 from auth.mfa_factors
          where user_id = auth.uid() and status = 'verified'
       )
     );
$$;

-- Pin search_path on the remaining trigger function.
alter function public.supersede_old_versions() set search_path = public;

-- ---------- 3. length limits ----------
alter table public.contact_messages
  drop constraint if exists contact_len,
  add constraint contact_len check (
    char_length(name) <= 200 and char_length(email) <= 320
    and char_length(coalesce(organisation, '')) <= 300
    and char_length(topic) <= 100 and char_length(message) <= 5000);

alter table public.dap_applications
  drop constraint if exists dap_len,
  add constraint dap_len check (
    char_length(institution) <= 300 and char_length(contact_name) <= 200
    and char_length(email) <= 320 and char_length(coalesce(country, '')) <= 100
    and char_length(documentation_overview) <= 10000);

alter table public.documents
  drop constraint if exists documents_code_fmt,
  add constraint documents_code_fmt check (code ~ '^[A-Z]{2,5}-[0-9]{3}$' and version ~ '^[0-9]+\.[0-9]+$');

-- Links shown on the site must be https.
alter table public.key_dates
  drop constraint if exists key_dates_link_https,
  add constraint key_dates_link_https check (link is null or link ~* '^https://');
alter table public.advisory_members
  drop constraint if exists advisory_linkedin_https,
  add constraint advisory_linkedin_https check (linkedin_url is null or linkedin_url ~* '^https://([a-z]+\.)?linkedin\.com/');

-- ---------- 4. storage limits ----------
update storage.buckets
   set file_size_limit = 26214400, -- 25 MB
       allowed_mime_types = array['application/pdf', 'image/jpeg', 'image/png', 'image/webp']
 where id = 'publications';

-- Files in a public bucket are served by URL without any SELECT policy.
-- Removing the SELECT policy stops anyone from listing every file in the bucket.
drop policy if exists "public read publications" on storage.objects;
