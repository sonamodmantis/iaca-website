import Link from "next/link";
import { requireAdmin } from "@/lib/admin";
import { H1 } from "./Flash";

export default async function Overview() {
  const { sb } = await requireAdmin();
  const count = async (table: string, f?: [string, unknown]) => {
    let q = sb.from(table).select("*", { count: "exact", head: true });
    if (f) q = q.eq(f[0], f[1]);
    const { count } = await q;
    return count ?? 0;
  };
  const now = new Date();
  const today = now.toISOString().slice(0, 10);
  now.setUTCDate(now.getUTCDate() + 30);
  const soon = now.toISOString().slice(0, 10);
  const [docs, news, newApps, unread, cdri, expiring] = await Promise.all([
    count("documents", ["status", "active"]),
    count("news"),
    count("dap_applications", ["status", "submitted"]),
    count("contact_messages", ["handled", false]),
    count("cdri_records"),
    sb
      .from("dap_applications")
      .select("id", { count: "exact", head: true })
      .eq("status", "aligned")
      .gte("statement_expires_on", today)
      .lte("statement_expires_on", soon)
      .then((r) => r.count ?? 0),
  ]);
  const tiles: [string, number, string][] = [
    ["Active publications", docs, "/admin/documents"],
    ["News items", news, "/admin/news"],
    ["URNs issued", cdri, "/admin/cdri"],
    ["New DAP applications", newApps, "/admin/applications"],
    ["Statements expiring in 30 days", expiring, "/admin/applications"],
    ["Unhandled messages", unread, "/admin/messages"],
  ];
  return (
    <>
      <H1 sub="Everything you add here appears on the public site immediately.">Overview</H1>
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {tiles.map(([label, n, href]) => (
          <Link key={label} href={href} className="border border-rule bg-card p-5 hover:border-ink">
            <p className="text-sm text-ink-soft">{label}</p>
            <p className="mt-2 font-serif text-4xl">{n}</p>
          </Link>
        ))}
      </div>
    </>
  );
}
