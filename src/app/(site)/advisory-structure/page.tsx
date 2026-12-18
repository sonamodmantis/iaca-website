import Link from "next/link";
import { getAdvisoryMembers } from "@/lib/data";
import { MemberPhoto } from "@/components/MemberPhoto";
import { Notice, PageHeader, Prose } from "@/components/PageHeader";

export const metadata = { title: "Advisory Structure" };
export const dynamic = "force-dynamic";

export default async function Advisory() {
  const members = await getAdvisoryMembers();
  return (
    <>
      <PageHeader
        eyebrow="Governance"
        title="Advisory Structure"
        intro="IACA maintains a consultative advisory structure to support the development of its documentation framework materials. It operates in a non-commercial, non-regulatory capacity."
      />
      <Prose aside={<Notice>The advisory structure is not a governing board, regulatory committee or commercial body.</Notice>}>
        <h2 id="members">Advisory members</h2>
        {members.length === 0 ? (
          <p>Advisory members will be listed here as participation is confirmed.</p>
        ) : (
          <div className="not-prose mb-6 grid gap-4 sm:grid-cols-2">
            {members.map((m) => (
              <Link
                key={m.id}
                href={`/advisory-structure/${m.slug}`}
                className="flex gap-4 border border-rule bg-card p-4 hover:border-ink"
              >
                <MemberPhoto name={m.name} path={m.photo_path} size={64} />
                <span>
                  <span className="block font-serif text-lg leading-snug text-ink">{m.name}</span>
                  {m.role && <span className="block text-sm text-ink">{m.role}</span>}
                  <span className="block text-sm text-ink-soft">
                    {[m.affiliation, m.country].filter(Boolean).join(", ")}
                  </span>
                  {m.expertise && <span className="mt-1 block text-xs text-accent">{m.expertise}</span>}
                </span>
              </Link>
            ))}
          </div>
        )}

        <h2>Purpose of advisory participation</h2>
        <ul>
          <li>Review of framework development.</li>
          <li>Evaluation of documentation structures.</li>
          <li>Discussion of stewardship standards.</li>
          <li>Refinement of reference materials.</li>
        </ul>
        <p>Participation is consultative and carries no operational authority.</p>

        <h2>Composition</h2>
        <p>The advisory structure may include professionals with experience in:</p>
        <ul>
          <li>Conservation</li>
          <li>Documentation systems</li>
          <li>Archival methodology</li>
          <li>Logistics and custody management</li>
          <li>Institutional recordkeeping</li>
        </ul>
        <p>Participation is based on experience and familiarity with the subject matter.</p>

        <h2>Role limitation</h2>
        <p>Advisory participation does not:</p>
        <ul>
          <li>Grant decision-making authority.</li>
          <li>Confer regulatory powers.</li>
          <li>Provide certification rights.</li>
          <li>Establish enforcement mechanisms.</li>
        </ul>

        <h2>Institutional position</h2>
        <p>
          The advisory structure supports documentation integrity and the development of reference
          material. It is not a governing board, regulatory committee or commercial body.
        </p>
      </Prose>
    </>
  );
}
