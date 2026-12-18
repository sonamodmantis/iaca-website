import Link from "next/link";
import { formatDate, getDocuments } from "@/lib/data";
import { PageHeader, StatusBadge } from "@/components/PageHeader";

export const metadata = { title: "Revision Log" };
export const dynamic = "force-dynamic";

export default async function RevisionLog() {
  const docs = (await getDocuments()).sort(
    (a, b) => b.issue_date.localeCompare(a.issue_date) || a.code.localeCompare(b.code),
  );
  return (
    <>
      <PageHeader
        eyebrow="Document control"
        title="Revision Log"
        intro="Each document update is recorded with its version number and publication date. Superseded documents remain archived but are clearly marked as inactive."
      />
      <div className="mx-auto max-w-6xl px-5 py-12">
        <div className="overflow-x-auto border border-rule bg-card">
          <table className="w-full min-w-[720px] text-left text-sm">
            <thead className="border-b border-rule text-xs uppercase tracking-wider text-ink-soft">
              <tr>
                <th className="px-5 py-3">Issued</th>
                <th className="px-5 py-3">Code</th>
                <th className="px-5 py-3">Title</th>
                <th className="px-5 py-3">Version</th>
                <th className="px-5 py-3">Change</th>
                <th className="px-5 py-3">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-rule">
              {docs.map((d) => (
                <tr key={d.id}>
                  <td className="px-5 py-4 whitespace-nowrap">{formatDate(d.issue_date)}</td>
                  <td className="px-5 py-4 font-mono text-accent">
                    <Link href={`/publications/${d.code}`}>{d.code}</Link>
                  </td>
                  <td className="px-5 py-4">{d.title}</td>
                  <td className="px-5 py-4">v{d.version}</td>
                  <td className="px-5 py-4 text-ink-soft">{d.change_note}</td>
                  <td className="px-5 py-4"><StatusBadge status={d.status} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <div className="mt-12 grid gap-10 md:grid-cols-2">
          <div>
            <h2 className="font-serif text-2xl">Versioning structure</h2>
            <p className="mt-3 leading-relaxed text-ink-soft">
              Major versions (2.0, 3.0) mark substantive changes to guidance. Minor versions (1.1,
              1.2) mark clarifications and corrections. When a new version is issued, the previous
              version is automatically marked as superseded.
            </p>
          </div>
          <div>
            <h2 className="font-serif text-2xl">Document codes</h2>
            <ul className="mt-3 space-y-1 text-ink-soft">
              <li><span className="font-mono text-ink">CGN</span> · Custody Guidance Note</li>
              <li><span className="font-mono text-ink">DTM</span> · Documentation Template</li>
              <li><span className="font-mono text-ink">HAN</span> · Handling Advisory Note</li>
              <li><span className="font-mono text-ink">RKM</span> · Record-Keeping Reference Model</li>
              <li><span className="font-mono text-ink">GOV</span> · Governance</li>
            </ul>
          </div>
        </div>
      </div>
    </>
  );
}
