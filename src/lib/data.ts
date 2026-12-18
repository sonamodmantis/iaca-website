import { createClient } from "./supabase/server";
import { seedDates, seedDocuments, seedNews } from "./seed";
import type { AdvisoryMember, CdriRecord, Doc, KeyDate, News } from "./types";

export async function getDocuments(): Promise<Doc[]> {
  const sb = await createClient();
  if (!sb) return seedDocuments;
  const { data, error } = await sb
    .from("documents")
    .select("*")
    .neq("status", "draft")
    .order("code")
    .order("issue_date", { ascending: false });
  if (error) throw error;
  return data as Doc[];
}

export async function getDocumentVersions(code: string): Promise<Doc[]> {
  const docs = await getDocuments();
  return docs
    .filter((d) => d.code.toLowerCase() === code.toLowerCase())
    .sort((a, b) => b.issue_date.localeCompare(a.issue_date));
}

export async function getNews(limit?: number): Promise<News[]> {
  const sb = await createClient();
  if (!sb) return seedNews.slice(0, limit);
  let q = sb.from("news").select("*").order("published_at", { ascending: false });
  if (limit) q = q.limit(limit);
  const { data, error } = await q;
  if (error) throw error;
  return data as News[];
}

export async function getNewsItem(slug: string): Promise<News | null> {
  const sb = await createClient();
  if (!sb) return seedNews.find((n) => n.slug === slug) ?? null;
  const { data } = await sb.from("news").select("*").eq("slug", slug).maybeSingle();
  return (data as News) ?? null;
}

export async function getKeyDates(): Promise<KeyDate[]> {
  const sb = await createClient();
  if (!sb) return seedDates;
  const { data, error } = await sb
    .from("key_dates")
    .select("*")
    .order("starts_on", { ascending: true });
  if (error) throw error;
  return data as KeyDate[];
}

export async function lookupUrn(urn: string): Promise<CdriRecord | null> {
  const sb = await createClient();
  if (!sb) return null;
  const { data } = await sb
    .from("cdri_records")
    .select("*")
    .eq("urn", urn.trim().toUpperCase())
    .maybeSingle();
  return (data as CdriRecord) ?? null;
}

export type DapLookup = {
  reference: string;
  institution: string;
  status: string;
  statement_issued_on: string | null;
  statement_expires_on: string | null;
};

export async function lookupDapStatement(ref: string): Promise<DapLookup | null> {
  const sb = await createClient();
  if (!sb) return null;
  const { data } = await sb.rpc("dap_statement_lookup", { ref });
  const rows = (data ?? []) as DapLookup[];
  return rows[0] ?? null;
}

export function todayISO() {
  return new Date().toISOString().slice(0, 10);
}

export function formatDate(d: string | null | undefined) {
  if (!d) return "";
  const date = new Date(d.length === 10 ? d + "T00:00:00Z" : d);
  return date.toLocaleDateString("en-GB", {
    day: "numeric",
    month: "long",
    year: "numeric",
    timeZone: "UTC",
  });
}

export async function getAdvisoryMembers(): Promise<AdvisoryMember[]> {
  const sb = await createClient();
  if (!sb) return [];
  const { data, error } = await sb
    .from("advisory_members")
    .select("*")
    .eq("published", true)
    .order("sort_order")
    .order("name");
  if (error) throw error;
  return data as AdvisoryMember[];
}

export async function getAdvisoryMember(slug: string): Promise<AdvisoryMember | null> {
  const sb = await createClient();
  if (!sb) return null;
  const { data } = await sb.from("advisory_members").select("*").eq("slug", slug).maybeSingle();
  return (data as AdvisoryMember) ?? null;
}
