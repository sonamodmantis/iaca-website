import "server-only";
import { redirect } from "next/navigation";
import { createClient } from "./supabase/server";

/**
 * Signed-in user, with MFA checks, but without requiring admin rights.
 * Used by the security/MFA pages so a new admin can set up a second factor.
 */
export async function requireSession(opts: { allowAal1?: boolean } = {}) {
  const sb = await createClient();
  if (!sb) redirect("/admin/login?e=config");
  const {
    data: { user },
  } = await sb.auth.getUser();
  if (!user) redirect("/admin/login");

  const { data: aal } = await sb.auth.mfa.getAuthenticatorAssuranceLevel();
  const needsSecondFactor = aal?.nextLevel === "aal2" && aal.currentLevel !== "aal2";
  if (needsSecondFactor && !opts.allowAal1) redirect("/admin/mfa");

  const { data: factors } = await sb.auth.mfa.listFactors();
  const hasMfa = (factors?.totp ?? []).some((f) => f.status === "verified");
  return { sb, user, hasMfa, aal: aal?.currentLevel ?? "aal1" };
}

/** Returns a Supabase client for a signed-in admin, or redirects. */
export async function requireAdmin() {
  const { sb, user, hasMfa } = await requireSession();
  if (process.env.REQUIRE_ADMIN_MFA === "true" && !hasMfa) redirect("/admin/security?mfa=required");
  const { data: isAdmin } = await sb.rpc("is_admin");
  if (!isAdmin) redirect("/admin/login?e=forbidden");
  return { sb, user };
}
