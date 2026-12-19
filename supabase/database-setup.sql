-- IACA website: complete database setup (migrations 0001-0005 + starting content + first admin).
-- Paste into Supabase > SQL Editor and click Run. Safe to run more than once.

-- ===== supabase/migrations/0001_init.sql =====
-- IACA website schema
-- Run in the Supabase SQL editor or with `supabase db push`.

create extension if not exists pgcrypto;

-- ---------------------------------------------------------------
-- Admins: users listed here can manage all content.
-- ---------------------------------------------------------------
create table if not exists public.admins (
  user_id uuid primary key references auth.users(id) on delete cascade,
  created_at timestamptz not null default now()
);

create or replace function public.is_admin()
returns boolean language sql stable security definer set search_path = public as $$
  select exists (select 1 from public.admins where user_id = auth.uid());
$$;

-- ---------------------------------------------------------------
-- Publications (versioned documents)
-- ---------------------------------------------------------------
do $$ begin
  create type doc_status as enum ('draft', 'active', 'superseded', 'withdrawn');
exception when duplicate_object then null; end $$;

create table if not exists public.documents (
  id uuid primary key default gen_random_uuid(),
  code text not null,                 -- e.g. CGN-001
  title text not null,
  category text not null,             -- Custody Guidance Note, Documentation Template, ...
  summary text,
  version text not null default '1.0',
  issue_date date not null default current_date,
  status doc_status not null default 'active',
  change_note text,                   -- what changed in this version (shown in Revision Log)
  file_path text,                     -- path in the "publications" storage bucket
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now(),
  unique (code, version)
);
create index if not exists documents_code_idx on public.documents(code);

-- When a new ACTIVE version of a code is added, older active versions become superseded.
create or replace function public.supersede_old_versions()
returns trigger language plpgsql as $$
begin
  if new.status = 'active' then
    update public.documents
       set status = 'superseded', updated_at = now()
     where code = new.code and id <> new.id and status = 'active';
  end if;
  return null;
end $$;

drop trigger if exists documents_supersede on public.documents;
create trigger documents_supersede
  after insert or update of status on public.documents
  for each row when (new.status = 'active')
  execute function public.supersede_old_versions();

-- ---------------------------------------------------------------
-- News & notices
-- ---------------------------------------------------------------
create table if not exists public.news (
  id uuid primary key default gen_random_uuid(),
  slug text not null unique,
  title text not null,
  excerpt text,
  body text not null default '',
  kind text not null default 'News',  -- News | Notice | Release
  published boolean not null default true,
  published_at timestamptz not null default now(),
  created_at timestamptz not null default now()
);

-- ---------------------------------------------------------------
-- Key dates (releases, review windows, meetings, deadlines)
-- ---------------------------------------------------------------
create table if not exists public.key_dates (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  description text,
  kind text not null default 'Milestone', -- Release | Consultation | Meeting | Deadline | Milestone
  starts_on date not null,
  ends_on date,
  link text,
  published boolean not null default true,
  created_at timestamptz not null default now()
);

-- ---------------------------------------------------------------
-- Custody Documentation Reference Index (CDRI)
-- URN format: IACA-CDRI-YYYY-XXXX, sequential per year.
-- ---------------------------------------------------------------
create table if not exists public.cdri_counters (
  year int primary key,
  last_seq int not null default 0
);

create table if not exists public.cdri_records (
  id uuid primary key default gen_random_uuid(),
  urn text not null unique,
  event_type text not null,           -- Intake | Condition Report | Transfer of Custody | Storage | Cross-Border Movement
  event_date date not null,
  jurisdiction text,
  submitting_party text,              -- institution/custodian name as submitted (may be withheld)
  framework_module text,              -- ICF module referenced
  summary text,
  is_public boolean not null default true,
  created_at timestamptz not null default now()
);

create or replace function public.assign_cdri_urn()
returns trigger language plpgsql security definer set search_path = public as $$
declare
  y int := extract(year from coalesce(new.event_date, current_date))::int;
  s int;
begin
  if new.urn is null or new.urn = '' then
    insert into public.cdri_counters(year, last_seq) values (y, 1)
      on conflict (year) do update set last_seq = cdri_counters.last_seq + 1
      returning last_seq into s;
    new.urn := 'IACA-CDRI-' || y || '-' || lpad(s::text, 4, '0');
  end if;
  return new;
end $$;

drop trigger if exists cdri_assign_urn on public.cdri_records;
create trigger cdri_assign_urn before insert on public.cdri_records
  for each row execute function public.assign_cdri_urn();

-- ---------------------------------------------------------------
-- Documentation Alignment Program applications
-- ---------------------------------------------------------------
do $$ begin
  create type dap_status as enum ('submitted', 'under_review', 'aligned', 'not_aligned', 'withdrawn');
exception when duplicate_object then null; end $$;

create table if not exists public.dap_applications (
  id uuid primary key default gen_random_uuid(),
  reference text unique,              -- DAP-YYYY-XXXX
  institution text not null,
  contact_name text not null,
  email text not null,
  country text,
  documentation_overview text not null,
  status dap_status not null default 'submitted',
  reviewer_notes text,
  statement_issued_on date,
  statement_expires_on date,          -- issued + 12 months
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);

create or replace function public.dap_before_write()
returns trigger language plpgsql security definer set search_path = public as $$
begin
  if tg_op = 'INSERT' then
    new.status := 'submitted';
    new.reviewer_notes := null;
    new.statement_issued_on := null;
    new.statement_expires_on := null;
    new.reference := 'DAP-' || extract(year from now())::int || '-' ||
      upper(substr(replace(gen_random_uuid()::text, '-', ''), 1, 6));
  end if;
  if new.status = 'aligned' and new.statement_issued_on is null then
    new.statement_issued_on := current_date;
  end if;
  if new.statement_issued_on is not null then
    new.statement_expires_on := (new.statement_issued_on + interval '12 months')::date;
  end if;
  new.updated_at := now();
  return new;
end $$;

drop trigger if exists dap_before_write on public.dap_applications;
create trigger dap_before_write before insert or update on public.dap_applications
  for each row execute function public.dap_before_write();

-- Public lookup of a statement by reference (no personal data exposed).
create or replace function public.dap_statement_lookup(ref text)
returns table(reference text, institution text, status dap_status,
              statement_issued_on date, statement_expires_on date)
language sql stable security definer set search_path = public as $$
  select reference, institution, status, statement_issued_on, statement_expires_on
    from public.dap_applications
   where reference = upper(trim(ref)) and status = 'aligned';
$$;

-- ---------------------------------------------------------------
-- Contact messages
-- ---------------------------------------------------------------
create table if not exists public.contact_messages (
  id uuid primary key default gen_random_uuid(),
  name text not null,
  email text not null,
  organisation text,
  topic text not null default 'General',
  message text not null,
  handled boolean not null default false,
  created_at timestamptz not null default now()
);

-- ---------------------------------------------------------------
-- Row Level Security
-- ---------------------------------------------------------------
alter table public.admins enable row level security;
alter table public.documents enable row level security;
alter table public.news enable row level security;
alter table public.key_dates enable row level security;
alter table public.cdri_counters enable row level security;
alter table public.cdri_records enable row level security;
alter table public.dap_applications enable row level security;
alter table public.contact_messages enable row level security;

-- admins
drop policy if exists "admins read self" on public.admins;
create policy "admins read self" on public.admins for select using (user_id = auth.uid());

-- documents
drop policy if exists "public read documents" on public.documents;
create policy "public read documents" on public.documents for select
  using (status <> 'draft' or public.is_admin());
drop policy if exists "admin write documents" on public.documents;
create policy "admin write documents" on public.documents for all
  using (public.is_admin()) with check (public.is_admin());

-- news
drop policy if exists "public read news" on public.news;
create policy "public read news" on public.news for select
  using ((published and published_at <= now()) or public.is_admin());
drop policy if exists "admin write news" on public.news;
create policy "admin write news" on public.news for all
  using (public.is_admin()) with check (public.is_admin());

-- key dates
drop policy if exists "public read dates" on public.key_dates;
create policy "public read dates" on public.key_dates for select
  using (published or public.is_admin());
drop policy if exists "admin write dates" on public.key_dates;
create policy "admin write dates" on public.key_dates for all
  using (public.is_admin()) with check (public.is_admin());

-- cdri
drop policy if exists "public read cdri" on public.cdri_records;
create policy "public read cdri" on public.cdri_records for select
  using (is_public or public.is_admin());
drop policy if exists "admin write cdri" on public.cdri_records;
create policy "admin write cdri" on public.cdri_records for all
  using (public.is_admin()) with check (public.is_admin());

-- dap: anyone may apply, only admins read/update
drop policy if exists "anyone apply dap" on public.dap_applications;
create policy "anyone apply dap" on public.dap_applications for insert with check (true);
drop policy if exists "admin manage dap" on public.dap_applications;
create policy "admin manage dap" on public.dap_applications for all
  using (public.is_admin()) with check (public.is_admin());

-- contact: anyone may write, only admins read/update
drop policy if exists "anyone contact" on public.contact_messages;
create policy "anyone contact" on public.contact_messages for insert with check (true);
drop policy if exists "admin manage contact" on public.contact_messages;
create policy "admin manage contact" on public.contact_messages for all
  using (public.is_admin()) with check (public.is_admin());

grant execute on function public.dap_statement_lookup(text) to anon, authenticated;

-- ---------------------------------------------------------------
-- Storage bucket for publication PDFs (public read, admin write)
-- ---------------------------------------------------------------
insert into storage.buckets (id, name, public)
values ('publications', 'publications', true)
on conflict (id) do nothing;

drop policy if exists "public read publications" on storage.objects;
create policy "public read publications" on storage.objects for select
  using (bucket_id = 'publications');
drop policy if exists "admin write publications" on storage.objects;
create policy "admin write publications" on storage.objects for all
  using (bucket_id = 'publications' and public.is_admin())
  with check (bucket_id = 'publications' and public.is_admin());

-- ===== supabase/migrations/0002_advisory_members.sql =====
-- Advisory members shown on /advisory-structure
create table if not exists public.advisory_members (
  id uuid primary key default gen_random_uuid(),
  slug text not null unique,
  name text not null,
  role text,                 -- e.g. Advisory Member, Chair of Advisory Review
  affiliation text,          -- institution, shown under the name
  expertise text,            -- Conservation | Documentation systems | Archival methodology | Logistics & custody | Institutional recordkeeping
  country text,
  bio text not null default '',
  photo_path text,           -- path in the "publications" bucket, under people/
  linkedin_url text,
  sort_order int not null default 100,
  published boolean not null default true,
  created_at timestamptz not null default now()
);

alter table public.advisory_members enable row level security;

drop policy if exists "public read advisory" on public.advisory_members;
create policy "public read advisory" on public.advisory_members for select
  using (published or public.is_admin());
drop policy if exists "admin write advisory" on public.advisory_members;
create policy "admin write advisory" on public.advisory_members for all
  using (public.is_admin()) with check (public.is_admin());

-- ===== supabase/migrations/0003_security_hardening.sql =====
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

-- ===== supabase/migrations/0004_admin_allowlist.sql =====
-- Admin allowlist: anyone invited with one of these emails becomes an admin automatically.
create table if not exists public.admin_emails (
  email text primary key check (email = lower(email)),
  created_at timestamptz not null default now()
);
alter table public.admin_emails enable row level security;
drop policy if exists "admins manage allowlist" on public.admin_emails;
create policy "admins manage allowlist" on public.admin_emails for all
  using (public.is_admin()) with check (public.is_admin());

create or replace function public.grant_admin_from_allowlist()
returns trigger language plpgsql security definer set search_path = public as $$
begin
  if exists (select 1 from public.admin_emails where email = lower(new.email)) then
    insert into public.admins(user_id) values (new.id) on conflict do nothing;
  end if;
  return new;
end $$;
revoke all on function public.grant_admin_from_allowlist() from public, anon, authenticated;

drop trigger if exists on_auth_user_created_grant_admin on auth.users;
create trigger on_auth_user_created_grant_admin
  after insert or update of email on auth.users
  for each row execute function public.grant_admin_from_allowlist();

-- Also covers users that already exist.
insert into public.admins(user_id)
select u.id from auth.users u join public.admin_emails a on a.email = lower(u.email)
on conflict do nothing;

-- ===== supabase/migrations/0005_revoke_trigger_functions.sql =====
-- Trigger functions never need to be callable through the API.
revoke execute on function public.assign_cdri_urn() from public, anon, authenticated;
revoke execute on function public.dap_before_write() from public, anon, authenticated;
revoke execute on function public.supersede_old_versions() from public, anon, authenticated;

-- ===== supabase/seed.sql =====
-- Starting content taken from the current internationalartcustody.org Revision Log.
insert into public.documents (code, title, category, summary, version, issue_date, status, change_note) values
 ('CGN-001', 'Intake Documentation Guidance', 'Custody Guidance Note',
  'Reference guidance for recording an artwork at the point of intake: description, medium, dimensions, attribution, visual record, custodian identity, intake date and condition summary.',
  '1.0', '2026-01-15', 'active', 'Initial issue.'),
 ('CGN-002', 'Transfer Protocol Reference', 'Custody Guidance Note',
  'Procedural reference for documenting a transfer of custody: transfer date, condition acknowledgment by the receiving custodian, jurisdiction and transport method.',
  '1.0', '2026-01-22', 'active', 'Initial issue.'),
 ('GOV-001', 'Governance Structure', 'Governance',
  'Describes the consultative advisory structure, role limitations and document control principles of IACA.',
  '1.0', '2026-02-01', 'active', 'Initial issue.')
on conflict (code, version) do nothing;

-- ===== first admin =====
insert into public.admin_emails (email) values ('starkway.capital@gmail.com') on conflict do nothing;
insert into public.admins(user_id) select u.id from auth.users u join public.admin_emails a on a.email = lower(u.email) on conflict do nothing;

-- ===== supabase/migrations/0006_api_grants.sql =====
-- Explicit Data API grants.
-- Supabase projects created after May 2026 no longer give the API roles access to
-- new tables automatically, so the website gets "permission denied" until these
-- grants exist. Row Level Security still decides which rows each role can see.

grant usage on schema public to anon, authenticated, service_role;

-- Public website visitors: read only. RLS hides drafts, unpublished news,
-- unpublished dates and private CDRI records.
grant select on public.documents, public.news, public.key_dates,
  public.cdri_records, public.advisory_members to anon;

-- Signed-in admins. RLS allows each of these only when public.is_admin() is true.
grant select, insert, update, delete on public.documents, public.news,
  public.key_dates, public.cdri_records, public.advisory_members to authenticated;
grant select, update on public.dap_applications, public.contact_messages to authenticated;
grant select on public.admins to authenticated;

-- Website server: stores contact messages and DAP applications after spam checks.
grant select, insert on public.contact_messages, public.dap_applications to service_role;

-- Functions the website calls.
grant execute on function public.is_admin() to anon, authenticated;
grant execute on function public.dap_statement_lookup(text) to anon, authenticated;
grant execute on function public.hit_rate_limit(text, int, int) to service_role;

-- Trigger functions are never called directly (same as 0005, repeated so this file
-- is complete on its own).
revoke execute on function public.assign_cdri_urn() from public, anon, authenticated;
revoke execute on function public.dap_before_write() from public, anon, authenticated;
revoke execute on function public.supersede_old_versions() from public, anon, authenticated;

-- ===== check =====
select 'documents' as item, count(*)::text as value from public.documents union all select 'admin emails', string_agg(email, ', ') from public.admin_emails union all select 'bucket', string_agg(id, ', ') from storage.buckets;
