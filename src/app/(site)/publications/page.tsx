import Link from "next/link";
import { formatDate, getDocuments } from "@/lib/data";
import { publicFileUrl } from "@/lib/supabase/server";
import { DOC_CATEGORIES } from "@/lib/types";
import { Notice, PageHeader, StatusBadge } from "@/components/PageHeader";

export const metadata = { title: "Publications" };
export const dynamic = "force-dynamic";

export default async function Publications({ searchParams }: PageProps<"/publications">) {
  const sp = await searchParams;
  const cat = typeof sp.category === "string" ? sp.category : "";
  const q = typeof sp.q === "string" ? sp.q.toLowerCase() : "";
  const showAll = sp.show === "all";

  const all = await getDocuments();
  const docs = all.filter(
    (d) =>
      (showAll || d.status === "active") &&
      (!cat || d.category === cat) &&
      (!q || `${d.code} ${d.title} ${d.summary ?? ""}`.toLowerCase().includes(q)),
  );

  return (
    <>
      <PageHeader
        eyebrow="Publications"
        title="Guidance notes, templates and reference models."
        intro="IACA periodically publishes structured guidance to improve documentation clarity and responsible custody practice. Every document carries a code, a version and an issue date."
      />
      <div className="mx-auto max-w-6xl px-5 py-12">
        <form className="grid gap-3 border border-rule bg-card p-5 md:grid-cols-[1fr_260px_auto_auto] md:items-end">
          <div>
            <label className="label" htmlFor="q">Search</label>
            <input id="q" name="q" defaultValue={q} className="field" placeholder="Code, title or keyword" />
          </div>
          <div>
            <label className="label" htmlFor="category">Category</label>
            <select id="category" name="category" defaultValue={cat} className="field">
              <option value="">All categories</option>
              {DOC_CATEGORIES.map((c) => (
                <option key={c}>{c}</option>
              ))}
            </select>
          </div>
          <label className="flex items-center gap-2 pb-2 text-sm">
            <input type="checkbox" name="show" value="all" defaultChecked={showAll} />
            Include superseded
          </label>
          <button className="btn justify-center">Filter</button>
        </form>

        <div className="mt-8 overflow-x-auto border border-rule bg-card">
          <table className="w-full min-w-[720px] text-left text-sm">
            <thead className="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
              <tr>
                <th className="px-5 py-3">Code</th>
                <th className="px-5 py-3">Title</th>
                <th className="px-5 py-3">Version</th>
                <th className="px-5 py-3">Issued</th>
                <th className="px-5 py-3">Status</th>
                <th className="px-5 py-3">File</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-rule">
              {docs.length === 0 && (
                <tr>
                  <td colSpan={6} className="px-5 py-8 text-center text-ink-soft">
                    No documents match these filters.
                  </td>
                </tr>
              )}
              {docs.map((d) => {
                const url = publicFileUrl(d.file_path);
                return (
                  <tr key={d.id} className="align-top">
                    <td className="px-5 py-4 font-mono text-accent">{d.code}</td>
                    <td className="px-5 py-4">
                      <Link href={`/publications/${d.code}`} className="font-medium hover:underline">
                        {d.title}
                      </Link>
                      <p className="mt-1 text-xs text-ink-soft">{d.category}</p>
                    </td>
                    <td className="px-5 py-4">v{d.version}</td>
                    <td className="px-5 py-4 whitespace-nowrap">{formatDate(d.issue_date)}</td>
                    <td className="px-5 py-4"><StatusBadge status={d.status} /></td>
                    <td className="px-5 py-4">
                      {url ? (
                        <a href={url} className="underline underline-offset-4">PDF</a>
                      ) : (
                        <span className="text-xs text-ink-soft">Forthcoming</span>
                      )}
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        <div className="mt-12 grid gap-8 md:grid-cols-2">
          <div>
            <h2 className="font-serif text-2xl">Material types</h2>
            <ul className="mt-4 space-y-2 text-ink-soft">
              {DOC_CATEGORIES.map((c) => (
                <li key={c}>
                  <Link href={`/publications?category=${encodeURIComponent(c)}`} className="hover:text-accent">
                    {c}
                  </Link>
                </li>
              ))}
            </ul>
            <p className="mt-4 text-sm">
              Every change is recorded in the <Link href="/revision-log" className="underline">Revision Log</Link>.
            </p>
          </div>
          <Notice>
            Publications are informational references. They are not legal, financial or regulatory
            advice. Consult appropriate professionals in your jurisdiction where required.
          </Notice>
        </div>
      </div>
    </>
  );
}
