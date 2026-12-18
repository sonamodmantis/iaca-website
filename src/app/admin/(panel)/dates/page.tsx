import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import { DATE_KINDS, type KeyDate } from "@/lib/types";
import { deleteDate, saveDate } from "../../actions";
import { Card, Flash, H1 } from "../Flash";

export default async function AdminDates({ searchParams }: PageProps<"/admin/dates">) {
  const { sb } = await requireAdmin();
  const sp = await searchParams;
  const { data } = await sb.from("key_dates").select("*").order("starts_on", { ascending: false });
  const items = (data ?? []) as KeyDate[];
  const e = typeof sp.edit === "string" ? items.find((n) => n.id === sp.edit) : undefined;

  return (
    <>
      <H1 sub="Release dates, consultation windows, meetings and deadlines. Past dates move to the Past list on the site automatically.">Key dates</H1>
      <Flash searchParams={searchParams} />
      <Card title={e ? "Edit date" : "Add a date"}>
        <form action={saveDate} className="grid gap-4 md:grid-cols-4">
          {e && <input type="hidden" name="id" value={e.id} />}
          <div className="md:col-span-2">
            <label className="label">Title *</label>
            <input name="title" required defaultValue={e?.title} className="field" />
          </div>
          <div>
            <label className="label">Type</label>
            <select name="kind" defaultValue={e?.kind ?? "Milestone"} className="field">
              {DATE_KINDS.map((k) => <option key={k}>{k}</option>)}
            </select>
          </div>
          <label className="flex items-end gap-2 pb-2 text-sm">
            <input type="checkbox" name="published" defaultChecked={e?.published ?? true} /> Published
          </label>
          <div>
            <label className="label">Starts *</label>
            <input name="starts_on" type="date" required defaultValue={e?.starts_on} className="field" />
          </div>
          <div>
            <label className="label">Ends</label>
            <input name="ends_on" type="date" defaultValue={e?.ends_on ?? ""} className="field" />
          </div>
          <div className="md:col-span-2">
            <label className="label">Link</label>
            <input name="link" type="url" defaultValue={e?.link ?? ""} className="field" />
          </div>
          <div className="md:col-span-4">
            <label className="label">Description</label>
            <input name="description" defaultValue={e?.description ?? ""} className="field" />
          </div>
          <div><button className="btn">Save</button></div>
        </form>
      </Card>
      <ul className="divide-y divide-rule border border-rule bg-card">
        {items.length === 0 && <li className="p-4 text-sm text-ink-soft">No dates yet.</li>}
        {items.map((d) => (
          <li key={d.id} className="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
            <div>
              <p className="font-medium">{d.title}</p>
              <p className="text-xs text-ink-soft">
                {d.kind} · {formatDate(d.starts_on)}{d.ends_on ? ` to ${formatDate(d.ends_on)}` : ""} · {d.published ? "Published" : "Hidden"}
              </p>
            </div>
            <div className="flex gap-3 text-xs">
              <a className="underline" href={`?edit=${d.id}`}>Edit</a>
              <form action={deleteDate}>
                <input type="hidden" name="id" value={d.id} />
                <button className="text-accent underline">Delete</button>
              </form>
            </div>
          </li>
        ))}
      </ul>
    </>
  );
}
