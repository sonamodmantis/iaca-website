import { requireAdmin } from "@/lib/admin";
import { EXPERTISE_AREAS, type AdvisoryMember } from "@/lib/types";
import { MemberPhoto } from "@/components/MemberPhoto";
import { deleteMember, saveMember } from "../../actions";
import { Card, Flash, H1 } from "../Flash";

export default async function AdminAdvisory({ searchParams }: PageProps<"/admin/advisory">) {
  const { sb } = await requireAdmin();
  const sp = await searchParams;
  const { data } = await sb.from("advisory_members").select("*").order("sort_order").order("name");
  const items = (data ?? []) as AdvisoryMember[];
  const e = typeof sp.edit === "string" ? items.find((m) => m.id === sp.edit) : undefined;

  return (
    <>
      <H1 sub="Members appear on the Advisory Structure page, each with a profile page. Lower order numbers are listed first. Only add people who have agreed to be listed.">
        Advisory members
      </H1>
      <Flash searchParams={searchParams} />
      <Card title={e ? `Edit ${e.name}` : "Add a member"}>
        <form action={saveMember} className="grid gap-4 md:grid-cols-3">
          {e && <input type="hidden" name="id" value={e.id} />}
          <div>
            <label className="label">Full name *</label>
            <input name="name" required defaultValue={e?.name} className="field" />
          </div>
          <div>
            <label className="label">Role</label>
            <input name="role" defaultValue={e?.role ?? "Advisory Member"} className="field" />
          </div>
          <div>
            <label className="label">Area of expertise</label>
            <select name="expertise" defaultValue={e?.expertise ?? ""} className="field">
              <option value="">Not specified</option>
              {EXPERTISE_AREAS.map((x) => <option key={x}>{x}</option>)}
            </select>
          </div>
          <div>
            <label className="label">Institution / affiliation</label>
            <input name="affiliation" defaultValue={e?.affiliation ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Country</label>
            <input name="country" defaultValue={e?.country ?? ""} className="field" />
          </div>
          <div>
            <label className="label">LinkedIn URL</label>
            <input name="linkedin_url" type="url" defaultValue={e?.linkedin_url ?? ""} className="field" />
          </div>
          <div>
            <label className="label">Photo (JPEG/PNG, square works best)</label>
            <input name="photo" type="file" accept="image/jpeg,image/png,image/webp" className="field" />
          </div>
          <div>
            <label className="label">Order</label>
            <input name="sort_order" type="number" defaultValue={e?.sort_order ?? 100} className="field" />
          </div>
          <div>
            <label className="label">URL slug (optional)</label>
            <input name="slug" defaultValue={e?.slug} className="field font-mono" />
          </div>
          <div className="md:col-span-3">
            <label className="label">Profile (blank line between paragraphs)</label>
            <textarea name="bio" rows={6} defaultValue={e?.bio} className="field" />
          </div>
          <label className="flex items-center gap-2 text-sm">
            <input type="checkbox" name="published" defaultChecked={e?.published ?? true} /> Show on website
          </label>
          <div className="md:col-span-3"><button className="btn">Save member</button></div>
        </form>
      </Card>
      <ul className="divide-y divide-rule border border-rule bg-card">
        {items.length === 0 && <li className="p-4 text-sm text-ink-soft">No members yet.</li>}
        {items.map((m) => (
          <li key={m.id} className="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
            <div className="flex items-center gap-3">
              <MemberPhoto name={m.name} path={m.photo_path} size={40} />
              <div>
                <p className="font-medium">{m.name}</p>
                <p className="text-xs text-ink-soft">
                  {[m.role, m.affiliation].filter(Boolean).join(" · ")} · order {m.sort_order} · {m.published ? "Shown" : "Hidden"}
                </p>
              </div>
            </div>
            <div className="flex gap-3 text-xs">
              <a className="underline" href={`?edit=${m.id}`}>Edit</a>
              <form action={deleteMember}>
                <input type="hidden" name="id" value={m.id} />
                <button className="text-accent underline">Remove</button>
              </form>
            </div>
          </li>
        ))}
      </ul>
    </>
  );
}
