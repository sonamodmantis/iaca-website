"use server";

import { revalidatePath } from "next/cache";
import { redirect } from "next/navigation";
import { headers } from "next/headers";
import { requireAdmin, requireSession } from "@/lib/admin";
import { isEmail, rateLimit } from "@/lib/security";
import { createClient } from "@/lib/supabase/server";

const s = (fd: FormData, k: string) => String(fd.get(k) ?? "").trim();
const orNull = (v: string) => (v === "" ? null : v);

function done(path: string, msg: string): never {
  revalidatePath("/", "layout");
  redirect(`${path}?msg=${encodeURIComponent(msg)}`);
}
function fail(path: string, msg: string): never {
  redirect(`${path}?err=${encodeURIComponent(msg)}`);
}

// ---------- auth ----------
export async function signIn(_prev: string | null, fd: FormData): Promise<string | null> {
  const sb = await createClient();
  if (!sb) return "Supabase is not configured.";
  if (!(await rateLimit("login", 10, 900))) return "Too many sign-in attempts. Please wait 15 minutes.";
  const { error } = await sb.auth.signInWithPassword({ email: s(fd, "email"), password: String(fd.get("password") ?? "") });
  if (error) return "Email or password is incorrect.";
  redirect("/admin");
}

export async function requestPasswordReset(_prev: string | null, fd: FormData): Promise<string | null> {
  const generic = "If that email belongs to an admin, a reset link is on its way.";
  const sb = await createClient();
  const email = s(fd, "email").toLowerCase();
  if (!sb || !isEmail(email)) return generic;
  if (!(await rateLimit("reset", 3, 3600))) return generic;
  const h = await headers();
  const origin = process.env.NEXT_PUBLIC_SITE_URL ?? `https://${h.get("host")}`;
  await sb.auth.resetPasswordForEmail(email, { redirectTo: `${origin}/admin/security?set=password` });
  return generic;
}

export async function changePassword(_prev: string | null, fd: FormData): Promise<string | null> {
  const { sb } = await requireSession();
  const pw = String(fd.get("password") ?? "");
  if (pw.length < 12) return "Use at least 12 characters.";
  if (pw !== String(fd.get("confirm") ?? "")) return "The two passwords do not match.";
  const { error } = await sb.auth.updateUser({ password: pw });
  if (error) return error.message;
  return "Password updated.";
}

// ---------- MFA (authenticator app) ----------
export type EnrollState = { factorId?: string; qr?: string; secret?: string; error?: string } | null;

export async function startMfaEnroll(): Promise<EnrollState> {
  const { sb } = await requireSession();
  const { data: list } = await sb.auth.mfa.listFactors();
  for (const f of list?.all ?? []) {
    if (f.status !== "verified") await sb.auth.mfa.unenroll({ factorId: f.id });
  }
  const { data, error } = await sb.auth.mfa.enroll({ factorType: "totp", friendlyName: `IACA admin ${Date.now()}` });
  if (error || !data) return { error: error?.message ?? "Could not start setup." };
  return { factorId: data.id, qr: data.totp.qr_code, secret: data.totp.secret };
}

export async function verifyMfa(_prev: string | null, fd: FormData): Promise<string | null> {
  const { sb } = await requireSession({ allowAal1: true });
  const code = s(fd, "code").replace(/\s/g, "");
  if (!/^\d{6}$/.test(code)) return "Enter the 6-digit code from your authenticator app.";
  if (!(await rateLimit("mfa", 10, 900))) return "Too many attempts. Please wait 15 minutes.";
  let factorId = s(fd, "factorId");
  if (!factorId) {
    const { data } = await sb.auth.mfa.listFactors();
    factorId = data?.totp.find((f) => f.status === "verified")?.id ?? "";
  }
  if (!factorId) return "No authenticator is set up for this account.";
  const { error } = await sb.auth.mfa.challengeAndVerify({ factorId, code });
  if (error) return "That code is not valid. Try the newest code.";
  redirect("/admin");
}

export async function signOut() {
  const sb = await createClient();
  await sb?.auth.signOut();
  redirect("/admin/login");
}

// ---------- documents ----------
export async function saveDocument(fd: FormData) {
  const { sb } = await requireAdmin();
  const path = "/admin/documents";
  const code = s(fd, "code").toUpperCase();
  const version = s(fd, "version");
  if (!/^[A-Z]{2,5}-\d{3}$/.test(code)) fail(path, "Code must look like CGN-001.");
  if (!/^\d+\.\d+$/.test(version)) fail(path, "Version must look like 1.0 or 2.1.");

  let file_path: string | null = null;
  const file = fd.get("file");
  if (file instanceof File && file.size > 0) {
    if (file.size > 25 * 1024 * 1024) fail(path, "PDF must be under 25 MB.");
    const head = new Uint8Array(await file.slice(0, 5).arrayBuffer());
    if (file.type !== "application/pdf" || String.fromCharCode(...head) !== "%PDF-") fail(path, "Please upload a valid PDF.");
    // Random suffix so draft files cannot be found by guessing their address.
    file_path = `${code}/${code}-v${version}-${crypto.randomUUID().slice(0, 8)}.pdf`;
    const { error } = await sb.storage
      .from("publications")
      .upload(file_path, file, { contentType: "application/pdf" });
    if (error) fail(path, `Upload failed: ${error.message}`);
  }

  const row = {
    code,
    version,
    title: s(fd, "title"),
    category: s(fd, "category"),
    summary: orNull(s(fd, "summary")),
    issue_date: s(fd, "issue_date"),
    status: s(fd, "status") || "active",
    change_note: orNull(s(fd, "change_note")),
    ...(file_path ? { file_path } : {}),
  };
  const id = s(fd, "id");
  const { error } = id
    ? await sb.from("documents").update(row).eq("id", id)
    : await sb.from("documents").insert(row);
  if (error) fail(path, error.message.includes("duplicate") ? "That code and version already exist." : error.message);
  done(path, `${code} v${version} saved.`);
}

export async function setDocumentStatus(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("documents").update({ status: s(fd, "status") }).eq("id", s(fd, "id"));
  done("/admin/documents", "Status updated.");
}

// ---------- news ----------
function slugify(t: string) {
  return t.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "").slice(0, 80);
}

export async function saveNews(fd: FormData) {
  const { sb } = await requireAdmin();
  const path = "/admin/news";
  const title = s(fd, "title");
  if (!title) fail(path, "Title is required.");
  const row = {
    title,
    slug: s(fd, "slug") || slugify(title),
    kind: s(fd, "kind") || "News",
    excerpt: orNull(s(fd, "excerpt")),
    body: s(fd, "body"),
    published: fd.get("published") === "on",
    published_at: s(fd, "published_at") ? new Date(s(fd, "published_at")).toISOString() : new Date().toISOString(),
  };
  const id = s(fd, "id");
  const { error } = id ? await sb.from("news").update(row).eq("id", id) : await sb.from("news").insert(row);
  if (error) fail(path, error.message.includes("duplicate") ? "That slug is already used." : error.message);
  done(path, "News item saved.");
}

export async function deleteNews(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("news").delete().eq("id", s(fd, "id"));
  done("/admin/news", "News item deleted.");
}

// ---------- key dates ----------
export async function saveDate(fd: FormData) {
  const { sb } = await requireAdmin();
  const path = "/admin/dates";
  const row = {
    title: s(fd, "title"),
    kind: s(fd, "kind") || "Milestone",
    description: orNull(s(fd, "description")),
    starts_on: s(fd, "starts_on"),
    ends_on: orNull(s(fd, "ends_on")),
    link: orNull(s(fd, "link")),
    published: fd.get("published") === "on",
  };
  if (!row.title || !row.starts_on) fail(path, "Title and start date are required.");
  const id = s(fd, "id");
  const { error } = id ? await sb.from("key_dates").update(row).eq("id", id) : await sb.from("key_dates").insert(row);
  if (error) fail(path, error.message);
  done(path, "Date saved.");
}

export async function deleteDate(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("key_dates").delete().eq("id", s(fd, "id"));
  done("/admin/dates", "Date deleted.");
}

// ---------- CDRI ----------
export async function createCdri(fd: FormData) {
  const { sb } = await requireAdmin();
  const path = "/admin/cdri";
  const row = {
    event_type: s(fd, "event_type"),
    event_date: s(fd, "event_date"),
    jurisdiction: orNull(s(fd, "jurisdiction")),
    submitting_party: orNull(s(fd, "submitting_party")),
    framework_module: orNull(s(fd, "framework_module")),
    summary: orNull(s(fd, "summary")),
    is_public: fd.get("is_public") === "on",
  };
  if (!row.event_type || !row.event_date) fail(path, "Event type and date are required.");
  const { data, error } = await sb.from("cdri_records").insert(row).select("urn").single();
  if (error) fail(path, error.message);
  done(path, `Issued ${data.urn}.`);
}

export async function toggleCdriPublic(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("cdri_records").update({ is_public: s(fd, "is_public") === "true" }).eq("id", s(fd, "id"));
  done("/admin/cdri", "Visibility updated.");
}

// ---------- DAP ----------
export async function updateDap(fd: FormData) {
  const { sb } = await requireAdmin();
  const row: Record<string, unknown> = {
    status: s(fd, "status"),
    reviewer_notes: orNull(s(fd, "reviewer_notes")),
  };
  if (s(fd, "statement_issued_on")) row.statement_issued_on = s(fd, "statement_issued_on");
  const { error } = await sb.from("dap_applications").update(row).eq("id", s(fd, "id"));
  if (error) fail("/admin/applications", error.message);
  done("/admin/applications", "Application updated.");
}

// ---------- contact ----------
export async function toggleHandled(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("contact_messages").update({ handled: s(fd, "handled") === "true" }).eq("id", s(fd, "id"));
  done("/admin/messages", "Message updated.");
}

// ---------- advisory members ----------
export async function saveMember(fd: FormData) {
  const { sb } = await requireAdmin();
  const path = "/admin/advisory";
  const name = s(fd, "name");
  if (!name) fail(path, "Name is required.");
  const slug = s(fd, "slug") || slugify(name);

  let photo_path: string | null = null;
  const file = fd.get("photo");
  if (file instanceof File && file.size > 0) {
    if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) fail(path, "Photo must be JPEG, PNG or WebP.");
    if (file.size > 3 * 1024 * 1024) fail(path, "Photo must be under 3 MB.");
    const b = new Uint8Array(await file.slice(0, 12).arrayBuffer());
    const isJpg = b[0] === 0xff && b[1] === 0xd8;
    const isPng = b[0] === 0x89 && b[1] === 0x50 && b[2] === 0x4e && b[3] === 0x47;
    const isWebp = String.fromCharCode(...b.slice(8, 12)) === "WEBP";
    if (!isJpg && !isPng && !isWebp) fail(path, "That file is not a valid image.");
    const ext = file.type.split("/")[1].replace("jpeg", "jpg");
    photo_path = `people/${slug}-${crypto.randomUUID().slice(0, 8)}.${ext}`;
    const { error } = await sb.storage.from("publications").upload(photo_path, file, { contentType: file.type });
    if (error) fail(path, `Upload failed: ${error.message}`);
  }
  const linkedin = s(fd, "linkedin_url");
  if (linkedin && !/^https:\/\/([a-z]+\.)?linkedin\.com\//i.test(linkedin)) fail(path, "LinkedIn link must start with https://www.linkedin.com/");

  const row = {
    name,
    slug,
    role: orNull(s(fd, "role")),
    affiliation: orNull(s(fd, "affiliation")),
    expertise: orNull(s(fd, "expertise")),
    country: orNull(s(fd, "country")),
    bio: s(fd, "bio"),
    linkedin_url: orNull(linkedin),
    sort_order: Number(s(fd, "sort_order")) || 100,
    published: fd.get("published") === "on",
    ...(photo_path ? { photo_path } : {}),
  };
  const id = s(fd, "id");
  const { error } = id
    ? await sb.from("advisory_members").update(row).eq("id", id)
    : await sb.from("advisory_members").insert(row);
  if (error) fail(path, error.message.includes("duplicate") ? "That URL slug is already used." : error.message);
  done(path, `${name} saved.`);
}

export async function deleteMember(fd: FormData) {
  const { sb } = await requireAdmin();
  await sb.from("advisory_members").delete().eq("id", s(fd, "id"));
  done("/admin/advisory", "Member removed.");
}
