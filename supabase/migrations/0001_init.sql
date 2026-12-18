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
