import "server-only";
import { createHash } from "node:crypto";
import { headers } from "next/headers";
import { createServiceClient } from "./supabase/service";

export async function clientIp() {
  const h = await headers();
  return (h.get("x-forwarded-for")?.split(",")[0] ?? h.get("x-real-ip") ?? "unknown").trim();
}

/** Returns true if the action is allowed, false if the caller is over the limit. */
export async function rateLimit(action: string, max: number, windowSeconds: number) {
  const sb = createServiceClient();
  if (!sb) return true;
  const salt = process.env.RATE_LIMIT_SALT ?? process.env.SUPABASE_SERVICE_ROLE_KEY ?? "";
  const key = createHash("sha256").update(`${salt}:${action}:${await clientIp()}`).digest("hex");
  const { data, error } = await sb.rpc("hit_rate_limit", {
    p_key: key,
    p_max: max,
    p_window_seconds: windowSeconds,
  });
  if (error) return true; // fail open on infrastructure errors; DB constraints still apply
  return data === true;
}

/** Strip control characters (except newlines and tabs) and trim. */
export function clean(v: FormDataEntryValue | null, max: number) {
  return String(v ?? "")
    .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/g, "")
    .trim()
    .slice(0, max);
}

export const isEmail = (e: string) => /^[^\s@<>()]+@[^\s@<>()]+\.[^\s@<>()]{2,}$/.test(e) && e.length <= 320;

/** Basic bot checks: hidden honeypot field filled, or form submitted implausibly fast. */
export function looksLikeBot(fd: FormData) {
  if (String(fd.get("website") ?? "") !== "") return true;
  const started = Number(fd.get("_t") ?? 0);
  if (!started || Date.now() - started < 2500) return true;
  return false;
}
