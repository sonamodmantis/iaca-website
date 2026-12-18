import { requireAdmin } from "@/lib/admin";
import { formatDate } from "@/lib/data";
import type { ContactMessage } from "@/lib/types";
import { toggleHandled } from "../../actions";
import { Flash, H1 } from "../Flash";

export default async function AdminMessages({ searchParams }: PageProps<"/admin/messages">) {
  const { sb } = await requireAdmin();
  const { data } = await sb.from("contact_messages").select("*").order("created_at", { ascending: false }).limit(200);
  const items = (data ?? []) as ContactMessage[];
  return (
    <>
      <H1>Messages</H1>
      <Flash searchParams={searchParams} />
      <ul className="space-y-3">
        {items.length === 0 && <li className="text-sm text-ink-soft">No messages yet.</li>}
        {items.map((m) => (
          <li key={m.id} className={`border border-rule bg-card p-5 ${m.handled ? "opacity-60" : ""}`}>
            <div className="flex flex-wrap items-start justify-between gap-3 text-sm">
              <div>
                <p className="font-medium">{m.name} {m.organisation && <span className="text-ink-soft">· {m.organisation}</span>}</p>
                <p className="text-xs text-ink-soft">
                  <a className="underline" href={`mailto:${m.email}`}>{m.email}</a> · {m.topic} · {formatDate(m.created_at)}
                </p>
              </div>
              <form action={toggleHandled}>
                <input type="hidden" name="id" value={m.id} />
                <input type="hidden" name="handled" value={String(!m.handled)} />
                <button className="text-xs underline">{m.handled ? "Mark unhandled" : "Mark handled"}</button>
              </form>
            </div>
            <p className="mt-3 whitespace-pre-wrap text-sm leading-relaxed">{m.message}</p>
          </li>
        ))}
      </ul>
    </>
  );
}
