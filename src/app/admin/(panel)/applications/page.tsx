import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import type { DapApplication } from "@/lib/types";
import { StatusBadge } from "@/components/PageHeader";
import { updateDap } from "../../actions";
import { Flash, H1 } from "../Flash";

export default async function AdminDap({ searchParams }: PageProps<"/admin/applications">) {
  const { sb } = await requireAdmin();
  const { data } = await sb.from("dap_applications").select("*").order("created_at", { ascending: false });
  const apps = (data ?? []) as DapApplication[];
  return (
    <>
      <H1 sub="Setting an application to Aligned issues the Alignment Statement today (or on the date you enter) and sets it to expire 12 months later.">
        DAP applications
      </H1>
      <Flash searchParams={searchParams} />
      <div className="space-y-4">
        {apps.length === 0 && <p className="text-sm text-ink-soft">No applications yet.</p>}
        {apps.map((a) => (
          <details key={a.id} className="border border-rule bg-card">
            <summary className="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-4">
              <span>
                <span className="font-mono text-xs text-ink-soft">{a.reference}</span>
                <span className="ml-3 font-medium">{a.institution}</span>
              </span>
              <span className="flex items-center gap-3 text-xs text-ink-soft">
                Received {formatDate(a.created_at)}
                {a.statement_expires_on && <> · expires {formatDate(a.statement_expires_on)}</>}
                <StatusBadge status={a.status} />
              </span>
            </summary>
            <div className="grid gap-6 border-t border-rule p-5 md:grid-cols-2">
              <div className="text-sm">
                <p><span className="text-ink-soft">Contact:</span> {a.contact_name} · <a className="underline" href={`mailto:${a.email}`}>{a.email}</a></p>
                <p className="mt-1"><span className="text-ink-soft">Country:</span> {a.country ?? "Not stated"}</p>
                <p className="mt-4 whitespace-pre-wrap leading-relaxed">{a.documentation_overview}</p>
              </div>
              <form action={updateDap} className="space-y-3">
                <input type="hidden" name="id" value={a.id} />
                <div>
                  <label className="label">Status</label>
                  <select name="status" defaultValue={a.status} className="field">
                    <option value="submitted">Submitted</option>
                    <option value="under_review">Under review</option>
                    <option value="aligned">Aligned (issue statement)</option>
                    <option value="not_aligned">Not aligned</option>
                    <option value="withdrawn">Withdrawn</option>
                  </select>
                </div>
                <div>
                  <label className="label">Statement issue date (optional)</label>
                  <input name="statement_issued_on" type="date" defaultValue={a.statement_issued_on ?? ""} className="field" />
                </div>
                <div>
                  <label className="label">Reviewer notes (internal)</label>
                  <textarea name="reviewer_notes" rows={3} defaultValue={a.reviewer_notes ?? ""} className="field" />
                </div>
                <button className="btn">Update</button>
              </form>
            </div>
          </details>
        ))}
      </div>
    </>
  );
}
