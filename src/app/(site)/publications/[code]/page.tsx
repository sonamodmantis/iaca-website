import Link from "next/link";
import { notFound } from "next/navigation";
import { formatDate, getDocumentVersions } from "@/lib/data";
import { publicFileUrl } from "@/lib/supabase/server";
import { Notice, StatusBadge } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export async function generateMetadata({ params }: PageProps<"/publications/[code]">) {
  const { code } = await params;
  const v = await getDocumentVersions(code);
  return { title: v[0] ? `${v[0].code} ${v[0].title}` : "Publication" };
}

export default async function DocPage({ params }: PageProps<"/publications/[code]">) {
  const { code } = await params;
  const versions = await getDocumentVersions(code);
  if (versions.length === 0) notFound();
  const current = versions.find((v) => v.status === "active") ?? versions[0];
  const url = publicFileUrl(current.file_path);

  return (
    <div className="mx-auto max-w-6xl px-5 py-14">
      <Link href="/publications" className="text-sm underline underline-offset-4">
        All publications
      </Link>
      <div className="mt-8 grid gap-12 lg:grid-cols-[1fr_300px]">
        <div>
          <p className="font-mono text-accent">{current.code}</p>
          <h1 className="mt-2 font-serif text-4xl">{current.title}</h1>
          <p className="mt-3 text-sm text-ink-soft">{current.category}</p>
          {current.summary && <p className="mt-6 text-lg leading-relaxed text-ink-soft">{current.summary}</p>}
          <div className="mt-8">
            {url ? (
              <a href={url} className="btn">Download v{current.version} (PDF)</a>
            ) : (
              <p className="text-sm text-ink-soft">
                The downloadable file will be made available when this document is formally released.
              </p>
            )}
          </div>

          <h2 className="mt-14 font-serif text-2xl">Version history</h2>
          <ol className="mt-4 divide-y divide-rule border-y border-rule">
            {versions.map((v) => {
              const vurl = publicFileUrl(v.file_path);
              return (
                <li key={v.id} className="grid grid-cols-[70px_1fr_auto] items-baseline gap-4 py-4">
                  <span className="font-mono">v{v.version}</span>
                  <span>
                    <span className="block text-sm">{formatDate(v.issue_date)}</span>
                    {v.change_note && <span className="text-sm text-ink-soft">{v.change_note}</span>}
                    {vurl && (
                      <a href={vurl} className="ml-2 text-sm underline">PDF</a>
                    )}
                  </span>
                  <StatusBadge status={v.status} />
                </li>
              );
            })}
          </ol>
        </div>
        <aside className="space-y-6">
          <dl className="border border-rule bg-card p-5 text-sm">
            <dt className="text-ink-soft">Current version</dt>
            <dd className="mb-3 font-medium">v{current.version}</dd>
            <dt className="text-ink-soft">Issue date</dt>
            <dd className="mb-3 font-medium">{formatDate(current.issue_date)}</dd>
            <dt className="text-ink-soft">Status</dt>
            <dd><StatusBadge status={current.status} /></dd>
          </dl>
          <Notice>
            Superseded versions remain archived here and are clearly marked as inactive.
          </Notice>
        </aside>
      </div>
    </div>
  );
}
