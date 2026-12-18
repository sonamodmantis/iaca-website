import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import { CDRI_EVENT_TYPES, type CdriRecord } from "@/lib/types";
import { createCdri, toggleCdriPublic } from "../../actions";
import { Card, Flash, H1 } from "../Flash";

export default async function AdminCdri({ searchParams }: PageProps<"/admin/cdri">) {
  const { sb } = await requireAdmin();
  const { data } = await sb.from("cdri_records").select("*").order("created_at", { ascending: false }).limit(200);
  const items = (data ?? []) as CdriRecord[];
  return (
    <>
      <H1 sub="Record a documented custody event. A URN in the format IACA-CDRI-YYYY-XXXX is issued automatically, numbered in sequence for the event's year.">
        Reference Index (CDRI)
      </H1>
      <Flash searchParams={searchParams} />
      <Card title="Issue a new URN">
        <form action={createCdri} className="grid gap-4 md:grid-cols-3">
          <div>
            <label className="label">Event type *</label>
            <select name="event_type" className="field">
              {CDRI_EVENT_TYPES.map((t) => <option key={t}>{t}</option>)}
            </select>
          </div>
          <div>
            <label className="label">Event date *</label>
            <input name="event_date" type="date" required className="field" />
          </div>
          <div>
            <label className="label">Jurisdiction</label>
            <input name="jurisdiction" className="field" />
          </div>
          <div>
            <label className="label">Submitting party (shown publicly)</label>
            <input name="submitting_party" className="field" placeholder="Leave blank to withhold" />
          </div>
          <div>
            <label className="label">Framework module</label>
            <input name="framework_module" className="field" placeholder="e.g. Module 3: Transfer of Custody" />
          </div>
          <label className="flex items-end gap-2 pb-2 text-sm">
            <input type="checkbox" name="is_public" defaultChecked /> Visible in public lookup
          </label>
          <div className="md:col-span-3">
            <label className="label">Summary</label>
            <input name="summary" className="field" />
          </div>
          <div><button className="btn">Issue URN</button></div>
        </form>
      </Card>
      <div className="overflow-x-auto border border-rule bg-card">
        <table className="w-full min-w-[720px] text-left text-sm">
          <thead className="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
            <tr><th className="p-3">URN</th><th className="p-3">Event</th><th className="p-3">Date</th><th className="p-3">Jurisdiction</th><th className="p-3">Public</th></tr>
          </thead>
          <tbody className="divide-y divide-rule">
            {items.map((r) => (
              <tr key={r.id}>
                <td className="p-3 font-mono">{r.urn}</td>
                <td className="p-3">{r.event_type}</td>
                <td className="p-3">{formatDate(r.event_date)}</td>
                <td className="p-3">{r.jurisdiction}</td>
                <td className="p-3">
                  <form action={toggleCdriPublic}>
                    <input type="hidden" name="id" value={r.id} />
                    <input type="hidden" name="is_public" value={String(!r.is_public)} />
                    <button className="underline">{r.is_public ? "Yes" : "No"}</button>
                  </form>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </>
  );
}
