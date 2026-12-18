import Link from "next/link";
import { Notice, PageHeader } from "@/components/PageHeader";

export const metadata = { title: "Custody Framework (ICF)" };

const modules = [
  {
    n: 1,
    title: "Artwork Intake Documentation",
    intro: "When an artwork enters custody, the intake record should include:",
    items: [
      "Description of the artwork",
      "Medium",
      "Dimensions",
      "Artist attribution, if applicable",
      "Visual record (photographs)",
      "Identity of the custodian",
      "Date of intake",
      "Condition summary",
    ],
    doc: "CGN-001",
  },
  {
    n: 2,
    title: "Condition Reporting Reference",
    intro: "A condition report should address:",
    items: [
      "Surface integrity",
      "Structural stability",
      "Frame status, if applicable",
      "Environmental observations",
      "Signed acknowledgment",
    ],
  },
  {
    n: 3,
    title: "Transfer of Custody Protocol",
    intro: "Each transfer of custody should record:",
    items: [
      "Date of transfer",
      "Condition acknowledgment by the receiving custodian",
      "Jurisdiction of the transfer",
      "Reference to the transport method",
    ],
    doc: "CGN-002",
  },
  {
    n: 4,
    title: "Storage & Handling Principles",
    intro: "Custodians are encouraged to maintain:",
    items: [
      "Stable environmental conditions",
      "Controlled humidity",
      "Secure access",
      "Minimal handling",
      "Professional packaging",
    ],
  },
  {
    n: 5,
    title: "Cross-Border Documentation Reference",
    intro: "For international movement, documentation should state:",
    items: [
      "Origin of the movement",
      "Jurisdictional location",
      "Transfer acknowledgment",
      "Custodian responsibility at each stage",
    ],
  },
];

export default function Framework() {
  return (
    <>
      <PageHeader
        eyebrow="IACA Custody Framework (ICF)"
        title="Five modules for documenting an artwork's custody."
        intro="The ICF is structured reference guidance for the stewardship of physical artworks and for clarity in custody documentation."
      />
      <div className="mx-auto max-w-6xl px-5 py-12">
        <nav className="mb-12 flex flex-wrap gap-2 text-sm">
          {modules.map((m) => (
            <a key={m.n} href={`#module-${m.n}`} className="border border-rule bg-card px-3 py-1.5 hover:border-ink">
              Module {m.n}
            </a>
          ))}
        </nav>
        <div className="space-y-6">
          {modules.map((m) => (
            <section
              key={m.n}
              id={`module-${m.n}`}
              className="grid scroll-mt-28 gap-8 border border-rule bg-card p-8 md:grid-cols-[200px_1fr]"
            >
              <div>
                <p className="font-mono text-sm text-accent">Module {m.n}</p>
                {m.doc && (
                  <Link href={`/publications/${m.doc}`} className="mt-3 inline-block text-sm underline underline-offset-4">
                    Guidance note {m.doc}
                  </Link>
                )}
              </div>
              <div>
                <h2 className="font-serif text-2xl">{m.title}</h2>
                <p className="mt-3 text-ink-soft">{m.intro}</p>
                <ul className="mt-4 grid gap-x-8 gap-y-2 sm:grid-cols-2">
                  {m.items.map((i) => (
                    <li key={i} className="flex gap-3 text-[0.95rem]">
                      <span className="mt-[0.65em] h-px w-3 shrink-0 bg-accent" />
                      {i}
                    </li>
                  ))}
                </ul>
              </div>
            </section>
          ))}
        </div>
        <div className="mt-12 max-w-3xl">
          <Notice>
            The framework is informational. It is not a regulatory or enforcement mechanism, and it
            does not replace legal, customs or institutional obligations in any jurisdiction.
          </Notice>
        </div>
      </div>
    </>
  );
}
