import { getDocuments, getKeyDates, getNews } from "@/lib/data";

export const dynamic = "force-dynamic";

const esc = (s: string) =>
  s.replace(/[<>&'"]/g, (c) => ({ "<": "&lt;", ">": "&gt;", "&": "&amp;", "'": "&apos;", '"': "&quot;" })[c]!);

// One feed for everything that changes: news, new document versions and key dates.
export async function GET() {
  const site = (process.env.NEXT_PUBLIC_SITE_URL ?? "https://internationalartcustody.org").replace(/\/$/, "");
  const [news, docs, dates] = await Promise.all([getNews(50), getDocuments(), getKeyDates()]);

  type Item = { title: string; link: string; date: string; desc: string; cat: string; guid: string };
  const items: Item[] = [
    ...news.map((n) => ({
      title: n.title,
      link: `${site}/news/${n.slug}`,
      date: n.published_at,
      desc: n.excerpt ?? "",
      cat: n.kind,
      guid: `news-${n.id}`,
    })),
    ...docs.map((d) => ({
      title: `${d.code} ${d.title}, version ${d.version}${d.status === "superseded" ? " (superseded)" : ""}`,
      link: `${site}/publications/${d.code}`,
      date: d.created_at ?? d.issue_date,
      desc: d.change_note ?? d.summary ?? "",
      cat: "Publication",
      guid: `doc-${d.code}-${d.version}`,
    })),
    ...dates.map((k) => ({
      title: `${k.kind}: ${k.title} (${k.starts_on}${k.ends_on ? ` to ${k.ends_on}` : ""})`,
      link: `${site}/news#dates`,
      date: (k as { created_at?: string }).created_at ?? k.starts_on,
      desc: k.description ?? "",
      cat: "Key date",
      guid: `date-${k.id}`,
    })),
  ]
    .sort((a, b) => b.date.localeCompare(a.date))
    .slice(0, 60);

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
<title>International Art Custody Authority (IACA)</title>
<link>${site}</link>
<atom:link href="${site}/feed.xml" rel="self" type="application/rss+xml"/>
<description>News, notices, publication releases and key dates from IACA.</description>
<language>en</language>
${items
  .map(
    (i) => `<item>
<title>${esc(i.title)}</title>
<link>${esc(i.link)}</link>
<guid isPermaLink="false">${esc(i.guid)}</guid>
<pubDate>${new Date(i.date.length === 10 ? i.date + "T00:00:00Z" : i.date).toUTCString()}</pubDate>
<category>${esc(i.cat)}</category>
<description>${esc(i.desc)}</description>
</item>`,
  )
  .join("\n")}
</channel>
</rss>`;
  return new Response(xml, {
    headers: { "Content-Type": "application/rss+xml; charset=utf-8", "Cache-Control": "public, max-age=600" },
  });
}
