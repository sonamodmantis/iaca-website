import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import { NEWS_KINDS, type News } from "@/lib/types";
import { deleteNews, saveNews } from "../../actions";
import { Card, Flash, H1 } from "../Flash";

export default async function AdminNews({ searchParams }: PageProps<"/admin/news">) {
  const { sb } = await requireAdmin();
  const sp = await searchParams;
  const { data } = await sb.from("news").select("*").order("published_at", { ascending: false });
  const items = (data ?? []) as News[];
  const e = typeof sp.edit === "string" ? items.find((n) => n.id === sp.edit) : undefined;

  return (
    <>
      <H1 sub="Set a future publish time to schedule an item. It appears on the site automatically at that time.">News &amp; notices</H1>
      <Flash searchParams={searchParams} />
      <Card title={e ? "Edit item" : "Add an item"}>
        <form action={saveNews} className="grid gap-4 md:grid-cols-3">
          {e && <input type="hidden" name="id" value={e.id} />}
          <div className="md:col-span-2">
            <label className="label">Title *</label>
            <input name="title" required defaultValue={e?.title} className="field" />
          </div>
          <div>
            <label className="label">Type</label>
            <select name="kind" defaultValue={e?.kind ?? "News"} className="field">
              {NEWS_KINDS.map((k) => <option key={k}>{k}</option>)}
            </select>
          </div>
          <div>
            <label className="label">URL slug (optional)</label>
            <input name="slug" defaultValue={e?.slug} className="field font-mono" />
          </div>
          <div>
            <label className="label">Publish at</label>
            <input name="published_at" type="datetime-local" defaultValue={e?.published_at?.slice(0, 16)} className="field" />
          </div>
          <label className="flex items-end gap-2 pb-2 text-sm">
            <input type="checkbox" name="published" defaultChecked={e?.published ?? true} /> Published
          </label>
          <div className="md:col-span-3">
            <label className="label">Short summary</label>
            <input name="excerpt" defaultValue={e?.excerpt ?? ""} className="field" />
          </div>
          <div className="md:col-span-3">
            <label className="label">Body (blank line between paragraphs)</label>
            <textarea name="body" rows={8} defaultValue={e?.body} className="field" />
          </div>
          <div><button className="btn">Save</button></div>
        </form>
      </Card>
      <ul className="divide-y divide-rule border border-rule bg-card">
        {items.length === 0 && <li className="p-4 text-sm text-ink-soft">No news yet.</li>}
        {items.map((n) => (
          <li key={n.id} className="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
            <div>
              <p className="font-medium">{n.title}</p>
              <p className="text-xs text-ink-soft">
                {n.kind} · {formatDate(n.published_at)} · {n.published ? "Published" : "Hidden"}
              </p>
            </div>
            <div className="flex gap-3 text-xs">
              <a className="underline" href={`?edit=${n.id}`}>Edit</a>
              <form action={deleteNews}>
                <input type="hidden" name="id" value={n.id} />
                <button className="text-accent underline">Delete</button>
              </form>
            </div>
          </li>
        ))}
      </ul>
    </>
  );
}
