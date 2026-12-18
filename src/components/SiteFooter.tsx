import Link from "next/link";

const cols = [
  {
    title: "Framework",
    links: [
      ["/custody-framework", "Custody Framework (ICF)"],
      ["/publications", "Publications"],
      ["/revision-log", "Revision Log"],
      ["/reference-index", "Reference Index (CDRI)"],
      ["/documentation-alignment-program", "Alignment Program (DAP)"],
    ],
  },
  {
    title: "Institution",
    links: [
      ["/about", "About IACA"],
      ["/advisory-structure", "Advisory Structure"],
      ["/institutional-position", "Institutional Position"],
      ["/news", "News & Key Dates"],
      ["/feed.xml", "RSS feed"],
      ["/contact", "Contact"],
    ],
  },
  {
    title: "Legal",
    links: [
      ["/privacy-policy", "Privacy Policy"],
      ["/terms-of-use", "Terms of Use"],
    ],
  },
];

export function SiteFooter() {
  const email = process.env.NEXT_PUBLIC_CONTACT_EMAIL ?? "info@internationalartcustody.org";
  const linkedin = process.env.NEXT_PUBLIC_LINKEDIN_URL;
  return (
    <footer className="mt-24 border-t border-rule bg-ink text-white/80">
      <div className="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
          <p className="font-serif text-lg text-white">International Art Custody Authority</p>
          <p className="mt-3 text-sm leading-relaxed">
            An independent, standards-oriented initiative promoting structured documentation and
            responsible stewardship of physical artworks across jurisdictions.
          </p>
          <p className="mt-4 text-sm">
            <a className="underline underline-offset-4" href={`mailto:${email}`}>
              {email}
            </a>
          </p>
          {linkedin && (
            <p className="mt-2 text-sm">
              <a className="underline underline-offset-4" href={linkedin} rel="noopener">
                LinkedIn
              </a>
            </p>
          )}
        </div>
        {cols.map((c) => (
          <div key={c.title}>
            <p className="text-xs uppercase tracking-[0.16em] text-white/50">{c.title}</p>
            <ul className="mt-4 space-y-2 text-sm">
              {c.links.map(([href, label]) => (
                <li key={href}>
                  <Link href={href} className="hover:text-white">
                    {label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        ))}
      </div>
      <div className="border-t border-white/10">
        <div className="mx-auto flex max-w-6xl flex-wrap justify-between gap-3 px-5 py-5 text-xs text-white/50">
          <p>© {new Date().getFullYear()} International Art Custody Authority. All materials are informational.</p>
          <p>IACA is not a regulatory, certification, valuation or enforcement body.</p>
        </div>
      </div>
    </footer>
  );
}
