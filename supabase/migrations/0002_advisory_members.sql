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
