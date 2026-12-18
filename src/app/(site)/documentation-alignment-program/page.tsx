import { formatDate, lookupDapStatement, todayISO } from "@/lib/data";
import { DapForm } from "@/components/Forms";
import { Notice, PageHeader } from "@/components/PageHeader";

export const metadata = { title: "Documentation Alignment Program (DAP)" };
export const dynamic = "force-dynamic";

const steps = [
  ["Application", "The institution submits an application describing its documentation structure."],
  ["Structural review", "IACA reviews documentation format, structural consistency and reference clarity."],
  ["Determination", "IACA determines whether the structure aligns with framework reference principles."],
  ["Alignment Statement", "Where aligned, an Alignment Statement is issued, valid for 12 months."],
];

export default async function Dap({ searchParams }: PageProps<"/documentation-alignment-program">) {
  const sp = await searchParams;
  const ref = typeof sp.ref === "string" ? sp.ref.trim().toUpperCase() : "";
  const statement = ref ? await lookupDapStatement(ref) : null;
  const expired = statement?.statement_expires_on ? statement.statement_expires_on < todayISO() : false;

  return (
    <>
      <PageHeader
        eyebrow="DAP"
        title="Documentation Alignment Program"
        intro="A voluntary review of an institution's documentation structure against IACA framework principles. It is not regulatory certification, compliance approval or operational endorsement."
      />
      <div className="mx-auto max-w-6xl px-5 py-12">
        <ol className="grid gap-px bg-rule md:grid-cols-4">
          {steps.map(([t, b], i) => (
            <li key={t} className="bg-card p-6">
              <p className="font-mono text-sm text-accent">Step {i + 1}</p>
              <p className="mt-3 font-serif text-lg">{t}</p>
              <p className="mt-2 text-sm leading-relaxed text-ink-soft">{b}</p>
            </li>
          ))}
        </ol>

        <div className="mt-14 grid gap-14 lg:grid-cols-[1.3fr_1fr]">
          <section>
            <h2 className="font-serif text-2xl">Apply</h2>
            <div className="mt-6 border border-rule bg-card p-8">
              <DapForm />
            </div>
          </section>
          <aside className="space-y-10">
            <div>
              <h2 className="font-serif text-2xl">Verify a statement</h2>
              <form className="mt-4 flex gap-2">
                <input name="ref" defaultValue={ref} placeholder="DAP-2026-XXXXXX" className="field font-mono uppercase" />
                <button className="btn">Check</button>
              </form>
              {ref && !statement && (
                <p className="mt-4 text-sm">No current Alignment Statement was found for that reference.</p>
              )}
              {statement && (
                <div className="mt-4 border border-rule bg-card p-5 text-sm">
                  <p className="font-mono">{statement.reference}</p>
                  <p className="mt-2 font-serif text-lg">{statement.institution}</p>
                  <p className="mt-2">
                    Issued {formatDate(statement.statement_issued_on)}, valid until{" "}
                    {formatDate(statement.statement_expires_on)}.
                  </p>
                  <p className={`mt-2 font-semibold ${expired ? "text-accent" : "text-ok"}`}>
                    {expired ? "This statement has expired." : "This statement is current."}
                  </p>
                </div>
              )}
            </div>
            <div>
              <h3 className="font-semibold">Program scope</h3>
              <p className="mt-2 text-sm leading-relaxed text-ink-soft">
                The review covers documentation format, structural consistency and reference
                clarity. It does not assess artwork authenticity, ownership status, financial
                valuation, legal compliance or institutional operations.
              </p>
            </div>
            <Notice>
              An Alignment Statement confirms only the structural review and is valid for 12 months.
              Participation is voluntary. IACA is not a certification authority, regulator or
              enforcement body.
            </Notice>
          </aside>
        </div>
      </div>
    </>
  );
}
