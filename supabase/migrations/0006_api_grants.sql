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
