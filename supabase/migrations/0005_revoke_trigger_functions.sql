-- Trigger functions never need to be callable through the API.
revoke execute on function public.assign_cdri_urn() from public, anon, authenticated;
revoke execute on function public.dap_before_write() from public, anon, authenticated;
revoke execute on function public.supersede_old_versions() from public, anon, authenticated;
