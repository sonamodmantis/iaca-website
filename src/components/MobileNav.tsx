"use client";
import Link from "next/link";
import { useState } from "react";

export function MobileNav({ items }: { items: { href: string; label: string }[] }) {
  const [open, setOpen] = useState(false);
  return (
    <div className="shrink-0 xl:hidden">
      <button
        aria-expanded={open}
        aria-label="Menu"
        onClick={() => setOpen((o) => !o)}
        className="border border-ink px-3 py-1.5 text-sm"
      >
        {open ? "Close" : "Menu"}
      </button>
      {open && (
        <nav className="absolute left-0 right-0 top-full border-b border-rule bg-paper px-5 py-4 shadow-sm">
          {items.map((n) => (
            <Link
              key={n.href}
              href={n.href}
              onClick={() => setOpen(false)}
              className="block border-b border-rule py-3 last:border-0"
            >
              {n.label}
            </Link>
          ))}
        </nav>
      )}
    </div>
  );
}
