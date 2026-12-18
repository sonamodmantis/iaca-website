import Link from "next/link";
import { MobileNav } from "./MobileNav";
import { NavLinks } from "./NavLinks";

export const primaryNav = [
  { href: "/about", label: "About" },
  { href: "/custody-framework", label: "Custody Framework" },
  { href: "/publications", label: "Publications" },
  { href: "/reference-index", label: "Reference Index" },
  { href: "/documentation-alignment-program", label: "Alignment Program" },
  { href: "/news", label: "News & Dates" },
  { href: "/contact", label: "Contact" },
];

export function Logo() {
  return (
    <Link href="/" className="flex min-w-0 items-center gap-3 xl:shrink-0" aria-label="IACA home">
      <span className="grid h-10 w-10 shrink-0 place-items-center border border-ink font-serif text-[0.95rem] font-semibold tracking-wide">
        IA
      </span>
      <span className="leading-tight">
        <span className="block font-serif text-[0.98rem] font-semibold leading-snug sm:whitespace-nowrap sm:text-[1.05rem]">
          International Art Custody Authority
        </span>
        <span className="hidden text-[0.68rem] uppercase tracking-[0.16em] text-ink-soft sm:block">
          IACA · Documentation &amp; Stewardship
        </span>
      </span>
    </Link>
  );
}

export function SiteHeader() {
  return (
    <header className="border-b border-rule bg-paper/95 backdrop-blur sticky top-0 z-30">
      <div className="mx-auto flex max-w-6xl items-center justify-between gap-6 px-5 py-4">
        <Logo />
        <nav aria-label="Main" className="hidden xl:flex items-center gap-5 text-[0.86rem]">
          <NavLinks items={primaryNav} />
        </nav>
        <MobileNav items={primaryNav} />
      </div>
    </header>
  );
}
