import type { MetadataRoute } from "next";
import { getAdvisoryMembers, getDocuments, getNews } from "@/lib/data";

export const dynamic = "force-dynamic";

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const site = (process.env.NEXT_PUBLIC_SITE_URL ?? "https://internationalartcustody.org").replace(/\/$/, "");
  const fixed = [
    "", "/about", "/custody-framework", "/publications", "/revision-log", "/reference-index",
    "/documentation-alignment-program", "/news", "/advisory-structure", "/institutional-position",
    "/contact", "/privacy-policy", "/terms-of-use",
  ].map((p) => ({ url: `${site}${p}` }));
  const [docs, news, members] = await Promise.all([getDocuments(), getNews(), getAdvisoryMembers()]);
  const codes = [...new Set(docs.map((d) => d.code))];
  return [
    ...fixed,
    ...codes.map((c) => ({ url: `${site}/publications/${c}` })),
    ...news.map((n) => ({ url: `${site}/news/${n.slug}`, lastModified: n.published_at })),
    ...members.map((m) => ({ url: `${site}/advisory-structure/${m.slug}` })),
  ];
}
