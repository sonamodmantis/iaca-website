import { formatDate, lookupUrn } from "@/lib/data";
import { Notice, PageHeader, Prose } from "@/components/PageHeader";

export const metadata = { title: "Custody Documentation Reference Index (CDRI)" };
export const dynamic = "force-dynamic";

const URN_RE = /^IACA-CDRI-\d{4}-\d{4,}$/;

export default async function ReferenceIndex({ searchParams }: PageProps<"/reference-index">) {
  const sp = await searchParams;
  const urn = typeof sp.urn === "string" ? sp.urn.trim().toUpperCase() : "";
  const valid = URN_RE.test(urn);
  const record = valid ? await lookupUrn(urn) : null;

  return (
    <>
      <PageHeader
        eyebrow="CDRI"
        title="Custody Documentation Reference Index"
        intro="The CDRI assigns a Unique Reference Number (URN) to each documented custody event, so the record can be identified and traced."
      />
      <div className="mx-auto max-w-6xl px-5 pt-12">
        <div className="border border-rule bg-card p-6 md:p-8">
          <form className="grid gap-3 md:grid-cols-[1fr_auto] md:items-end">
            <div>
              <label className="label" htmlFor="urn">Look up a URN</label>
              <input
                id="urn"
                name="urn"
                defaultValue={urn}
                placeholder="IACA-CDRI-2026-0042"
                className="field font-mono uppercase"
              />
            </div>
            <button className="btn justify-center">Look up</button>
          </form>
          {urn && !valid && (
            <p className="mt-5 text-sm text-accent">
              That is not a valid URN. The format is IACA-CDRI-YYYY-XXXX.
            </p>
          )}
          {valid && !record && (
            <p className="mt-5 text-sm">
              No public record was found for <span className="font-mono">{urn}</span>. Check the
              number, or contact IACA if you believe it should be listed.
            </p>
          )}
          {record && (
            <dl className="mt-6 grid gap-x-8 gap-y-4 border-t border-rule pt-6 text-sm sm:grid-cols-2 lg:grid-cols-3">
              <Item k="URN" v={<span className="font-mono">{record.urn}</span>} />
              <Item k="Event type" v={record.event_type} />
              <Item k="Event date" v={formatDate(record.event_date)} />
              <Item k="Jurisdiction" v={record.jurisdiction ?? "Not stated"} />
              <Item k="Framework module" v={record.framework_module ?? "Not stated"} />
              <Item k="Submitted by" v={record.submitting_party ?? "Withheld"} />
              {record.summary && <Item k="Summary" v={record.summary} wide />}
            </dl>
          )}
          {record && (
            <p className="mt-6 text-xs text-ink-soft">
              This URN references a documentation event only. It does not validate authenticity,
              ownership, valuation, legal rights or regulatory compliance.
            </p>
          )}
        </div>
      </div>
      <Prose
        aside={
          <Notice>
            The CDRI is a documentation reference mechanism. It is not an ownership registry, an
            authenticity database or a legal instrument.
          </Notice>
        }
      >
        <h2>Purpose of the CDRI</h2>
        <ul>
          <li>Provide structured referencing of custody events.</li>
          <li>Improve documentation traceability.</li>
          <li>Clarify how custody records are identified.</li>
          <li>Support structured archival referencing.</li>
        </ul>
        <p>The CDRI does not replace an institution&apos;s own documentation systems.</p>
        <h2>URN format</h2>
        <p>
          URNs follow the pattern <strong className="font-mono">IACA-CDRI-YYYY-XXXX</strong>, where
          YYYY is the year of issue and XXXX is a sequential number. Example:{" "}
          <span className="font-mono">IACA-CDRI-2026-0042</span>.
        </p>
        <h2>Scope of reference</h2>
        <p>A URN covers a documented custody event submission only. It is not:</p>
        <ul>
          <li>An ownership registration</li>
          <li>A legal recordation</li>
          <li>A confirmation of title</li>
          <li>An authenticity verification</li>
          <li>A market valuation</li>
        </ul>
      </Prose>
    </>
  );
}

function Item({ k, v, wide }: { k: string; v: React.ReactNode; wide?: boolean }) {
  return (
    <div className={wide ? "sm:col-span-2 lg:col-span-3" : ""}>
      <dt className="text-ink-soft">{k}</dt>
      <dd className="mt-1 font-medium">{v}</dd>
    </div>
  );
}
