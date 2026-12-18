import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import { publicFileUrl } from "@/lib/supabase/server";
import { DOC_CATEGORIES, type Doc } from "@/lib/types";
import { StatusBadge } from "@/components/PageHeader";
import { saveDocument, setDocumentStatus } from "../../actions";
import { Card, Flash, H1 } from "../Flash";

export default async function AdminDocs({ searchParams }: PageProps<"/admin/documents">) {
  const { sb } = await requireAdmin();
  const sp = await searchParams;
  const { data } = await sb.from("documents").select("*").order("code").order("issue_date", { ascending: false });
  const docs = (data ?? []) as Doc[];
  const editing = typeof sp.edit === "string" ? docs.find((d) => d.id === sp.edit) : undefined;
  const base = typeof sp.newversion === "string" ? docs.find((d) => d.id === sp.newversion) : undefined;
  const d = editing ?? base;

  return (
    <>
      <H1 sub="Add a document or a new version of an existing one. Publishing a new active version automatically marks the older version as superseded and adds it to the Revision Log.">
        Publications
      </H1>
      <Flash searchParams={searchParams} />
      <Card title={editing ? `Edit ${editing.code} v${editing.version}` : base ? `New version of ${base.code}` : "Add a document"}>
        <form action={saveDocument} className="grid gap-4 md:grid-cols-4">
          {editing && <input type="hidden" name="id" value={editing.id} />}
          <div>
            <label className="label">Code *</label>
            <input name="code" required defaultValue={d?.code} placeholder="CGN-003" className="field font-mono" readOnly={!!d} />
          </div>
          <div>
            <label className="label">Version *</label>
            <input name="version" required defaultValue={editing?.version ?? ""} placeholder="1.0" className="field" />
          </div>
          <div>
            <label className="label">Issue date *</label>
            <input name="issue_date" type="date" required defaultValue={editing?.issue_date ?? new Date().toISOString().slice(0, 10)} className="field" />
          </div>
          <div>
            <label className="label">Status</label>
            <select name="status" defaultValue={editing?.status ?? "active"} className="field">
              <option value="active">Active (publish)</option>
              <option value="draft">Draft (hidden)</option>
              <option value="superseded">Superseded</option>
              <option value="withdrawn">Withdrawn</option>
            </select>
          </div>
          <div className="md:col-span-2">
            <label className="label">Title *</label>
            <input name="title" required defaultValue={d?.title} className="field" />
          </div>
          <div className="md:col-span-2">
            <label className="label">Category *</label>
            <select name="category" defaultValue={d?.category} className="field">
              {DOC_CATEGORIES.map((c) => <option key={c}>{c}</option>)}
            </select>
          </div>
          <div className="md:col-span-4">
            <label className="label">Summary</label>
            <textarea name="summary" rows={3} defaultValue={d?.summary ?? ""} className="field" />
          </div>
          <div className="md:col-span-2">
            <label className="label">What changed in this version</label>
            <input name="change_note" defaultValue={editing?.change_note ?? (base ? "" : "Initial issue.")} className="field" />
          </div>
          <div className="md:col-span-2">
            <label className="label">PDF file {editing?.file_path && "(leave empty to keep current)"}</label>
            <input name="file" type="file" accept="application/pdf" className="field" />
          </div>
          <div className="md:col-span-4">
            <button className="btn">Save document</button>
          </div>
        </form>
      </Card>

      <div className="overflow-x-auto border border-rule bg-card">
        <table className="w-full min-w-[800px] text-left text-sm">
          <thead className="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
            <tr><th className="p-3">Code</th><th className="p-3">Title</th><th className="p-3">Version</th><th className="p-3">Issued</th><th className="p-3">Status</th><th className="p-3">File</th><th className="p-3"></th></tr>
          </thead>
          <tbody className="divide-y divide-rule">
            {docs.map((doc) => {
              const url = publicFileUrl(doc.file_path);
              return (
                <tr key={doc.id}>
                  <td className="p-3 font-mono">{doc.code}</td>
                  <td className="p-3">{doc.title}</td>
                  <td className="p-3">v{doc.version}</td>
                  <td className="p-3 whitespace-nowrap">{formatDate(doc.issue_date)}</td>
                  <td className="p-3"><StatusBadge status={doc.status} /></td>
                  <td className="p-3">{url ? <a className="underline" href={url}>PDF</a> : "None"}</td>
                  <td className="p-3 whitespace-nowrap text-xs">
                    <a className="underline" href={`?edit=${doc.id}`}>Edit</a>
                    {" · "}
                    <a className="underline" href={`?newversion=${doc.id}`}>New version</a>
                    {doc.status !== "withdrawn" && (
                      <form action={setDocumentStatus} className="inline">
                        <input type="hidden" name="id" value={doc.id} />
                        <input type="hidden" name="status" value="withdrawn" />
                        {" · "}<button className="underline">Withdraw</button>
                      </form>
                    )}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
    </>
  );
}
