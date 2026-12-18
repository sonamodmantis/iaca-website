import Link from "next/link";
import { formatDate, getDocuments, getKeyDates, getNews, todayISO } from "@/lib/data";
import { StatusBadge } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

const focus = [
  {
    n: "01",
    title: "Custody Documentation",
    body: "Structured models for recording intake, transfer and storage events, so every change of hands leaves a clear record.",
  },
  {
    n: "02",
    title: "Condition Reporting",
    body: "Neutral guidance for describing an artwork's physical state consistently at each custody event.",
  },
  {
    n: "03",
    title: "Transfer Protocols",
    body: "Procedural references for documented handovers between custodians, including acknowledgment of condition.",
  },
  {
    n: "04",
    title: "Cross-Border Clarity",
    body: "Reference guidance that reduces ambiguity when artworks move between jurisdictions.",
  },
];

export default async function Home() {
  const [docs, news, dates] = await Promise.all([getDocuments(), getNews(3), getKeyDates()]);
  const latestDocs = docs.filter((d) => d.status === "active").slice(0, 4);
  const upcoming = dates.filter((d) => (d.ends_on ?? d.starts_on) >= todayISO()).slice(0, 4);

  return (
    <>
      {/* Hero */}
      <section className="border-b border-rule">
        <div className="mx-auto grid max-w-6xl gap-12 px-5 py-20 md:grid-cols-[1.5fr_1fr] md:py-28">
          <div>
            <p className="eyebrow">Independent · Standards-oriented · Non-commercial</p>
            <h1 className="mt-5 font-serif text-[2.6rem] leading-[1.1] md:text-6xl">
              Clear custody records for artworks that move.
            </h1>
            <p className="mt-6 max-w-xl text-lg leading-relaxed text-ink-soft">
              The International Art Custody Authority (IACA) develops reference frameworks for
              structured documentation and responsible stewardship of physical artworks across
              jurisdictions.
            </p>
            <div className="mt-9 flex flex-wrap gap-3">
              <Link href="/custody-framework" className="btn">
                Read the Custody Framework
              </Link>
              <Link href="/publications" className="btn-outline">
                Browse publications
              </Link>
            </div>
          </div>
          <div className="self-end border border-rule bg-card p-6">
            <p className="eyebrow">Reference lookup</p>
            <p className="mt-3 font-serif text-xl">Check a CDRI reference number</p>
            <form action="/reference-index" className="mt-5 space-y-3">
              <label className="label" htmlFor="urn">
                Unique Reference Number
              </label>
              <input
                id="urn"
                name="urn"
                placeholder="IACA-CDRI-2026-0042"
                className="field font-mono uppercase"
              />
              <button className="btn w-full justify-center">Look up</button>
            </form>
            <p className="mt-4 text-xs leading-relaxed text-ink-soft">
              A URN identifies a documented custody event only. It does not verify authenticity,
              ownership or value.
            </p>
          </div>
        </div>
      </section>

      {/* Why */}
      <section className="mx-auto grid max-w-6xl gap-10 px-5 py-20 md:grid-cols-[1fr_1.4fr]">
        <div>
          <p className="eyebrow">Why custody standards matter</p>
          <h2 className="mt-3 font-serif text-3xl leading-snug">
            Ambiguous records create risk for everyone who handles a work.
          </h2>
        </div>
        <div className="space-y-4 text-lg leading-relaxed text-ink-soft">
          <p>
            Artworks now cross borders more often than ever. Unclear custody records, inconsistent
            transfer documentation and informal storage arrangements create risk for collectors,
            custodians, institutions and cross-border stakeholders.
          </p>
          <p>
            IACA publishes neutral, framework-oriented reference material so that each intake,
            condition report, transfer and movement is documented in a consistent, traceable way.
          </p>
        </div>
      </section>

      {/* Focus areas */}
      <section className="border-y border-rule bg-card">
        <div className="mx-auto max-w-6xl px-5 py-20">
          <p className="eyebrow">Core areas of focus</p>
          <div className="mt-10 grid gap-px bg-rule md:grid-cols-2 lg:grid-cols-4">
            {focus.map((f) => (
              <div key={f.n} className="bg-card p-7">
                <p className="font-mono text-sm text-accent">{f.n}</p>
                <h3 className="mt-4 font-serif text-xl">{f.title}</h3>
                <p className="mt-3 text-[0.95rem] leading-relaxed text-ink-soft">{f.body}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Publications + Dates */}
      <section className="mx-auto grid max-w-6xl gap-14 px-5 py-20 lg:grid-cols-[1.5fr_1fr]">
        <div>
          <div className="flex items-end justify-between">
            <div>
              <p className="eyebrow">Publications</p>
              <h2 className="mt-2 font-serif text-3xl">Current documents</h2>
            </div>
            <Link href="/publications" className="text-sm underline underline-offset-4">
              All publications
            </Link>
          </div>
          <ul className="mt-8 divide-y divide-rule border-y border-rule">
            {latestDocs.map((d) => (
              <li key={d.id}>
                <Link
                  href={`/publications/${d.code}`}
                  className="grid grid-cols-[90px_1fr_auto] items-baseline gap-4 py-4 hover:bg-card"
                >
                  <span className="font-mono text-sm text-accent">{d.code}</span>
                  <span>
                    <span className="block font-medium">{d.title}</span>
                    <span className="text-sm text-ink-soft">
                      v{d.version} · issued {formatDate(d.issue_date)}
                    </span>
                  </span>
                  <StatusBadge status={d.status} />
                </Link>
              </li>
            ))}
          </ul>
        </div>
        <div>
          <p className="eyebrow">Key dates</p>
          <h2 className="mt-2 font-serif text-3xl">Upcoming</h2>
          {upcoming.length === 0 ? (
            <p className="mt-8 border-y border-rule py-6 text-sm text-ink-soft">
              No upcoming dates are scheduled. Release dates, review windows and meetings will be
              listed here.
            </p>
          ) : (
            <ul className="mt-8 divide-y divide-rule border-y border-rule">
              {upcoming.map((d) => (
                <li key={d.id} className="py-4">
                  <p className="text-sm font-semibold">{formatDate(d.starts_on)}</p>
                  <p className="mt-1">{d.title}</p>
                  <p className="text-xs uppercase tracking-wider text-ink-soft">{d.kind}</p>
                </li>
              ))}
            </ul>
          )}
          <Link href="/news#dates" className="mt-4 inline-block text-sm underline underline-offset-4">
            Full calendar
          </Link>
        </div>
      </section>

      {/* News */}
      {news.length > 0 && (
        <section className="mx-auto max-w-6xl px-5 pb-20">
          <div className="flex items-end justify-between">
            <div>
              <p className="eyebrow">News &amp; notices</p>
              <h2 className="mt-2 font-serif text-3xl">Latest from IACA</h2>
            </div>
            <Link href="/news" className="text-sm underline underline-offset-4">
              All news
            </Link>
          </div>
          <div className="mt-8 grid gap-6 md:grid-cols-3">
            {news.map((n) => (
              <Link key={n.id} href={`/news/${n.slug}`} className="border border-rule bg-card p-6 hover:border-ink">
                <p className="text-xs uppercase tracking-wider text-ink-soft">
                  {n.kind} · {formatDate(n.published_at)}
                </p>
                <p className="mt-3 font-serif text-xl leading-snug">{n.title}</p>
                {n.excerpt && <p className="mt-3 text-sm leading-relaxed text-ink-soft">{n.excerpt}</p>}
              </Link>
            ))}
          </div>
        </section>
      )}

      {/* Position */}
      <section className="-mb-24 bg-ink text-white">
        <div className="mx-auto grid max-w-6xl gap-10 border-b border-white/10 px-5 py-16 md:grid-cols-[1fr_1.5fr]">
          <p className="eyebrow !text-[#d9a9a3]">Positioning statement</p>
          <div>
            <p className="font-serif text-2xl leading-relaxed">
              IACA is not a regulatory authority, marketplace or valuation body. Its role is
              framework-oriented and informational.
            </p>
            <Link href="/institutional-position" className="mt-6 inline-block text-sm underline underline-offset-4">
              Read the institutional position
            </Link>
          </div>
        </div>
      </section>
    </>
  );
}
