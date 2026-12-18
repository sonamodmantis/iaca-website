import type { EmailOtpType } from "@supabase/supabase-js";
import { NextResponse, type NextRequest } from "next/server";
import { createClient } from "@/lib/supabase/server";

// Handles links in Supabase emails (invite, password recovery, magic link).
// Email templates must link to: {{ .SiteURL }}/auth/confirm?token_hash={{ .TokenHash }}&type=<type>
export async function GET(request: NextRequest) {
  const url = request.nextUrl;
  const token_hash = url.searchParams.get("token_hash");
  const type = url.searchParams.get("type") as EmailOtpType | null;
  const next = url.searchParams.get("next") ?? "";
  // Only allow redirects inside the admin area.
  const safeNext = /^\/admin(\/[\w\-/?=&]*)?$/.test(next) ? next : "";

  const sb = await createClient();
  if (sb && token_hash && type) {
    const { error } = await sb.auth.verifyOtp({ type, token_hash });
    if (!error) {
      const dest =
        safeNext || (type === "invite" || type === "recovery" ? "/admin/security?set=password" : "/admin");
      return NextResponse.redirect(new URL(dest, url.origin));
    }
  }
  return NextResponse.redirect(new URL("/admin/login?e=link", url.origin));
}
