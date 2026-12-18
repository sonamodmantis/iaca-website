export function PageHeader({
  eyebrow,
  title,
  intro,
}: {
  eyebrow?: string;
  title: string;
  intro?: React.ReactNode;
}) {
  return (
    <section className="border-b border-rule">
      <div className="mx-auto max-w-6xl px-5 pb-12 pt-16">
        {eyebrow && <p className="eyebrow">{eyebrow}</p>}
        <h1 className="mt-3 max-w-3xl font-serif text-4xl leading-tight md:text-5xl">{title}</h1>
        {intro && <div className="mt-5 max-w-2xl text-lg leading-relaxed text-ink-soft">{intro}</div>}
      </div>
    </section>
  );
}

export function Prose({ children, aside }: { children: React.ReactNode; aside?: React.ReactNode }) {
  return (
    <div className="mx-auto grid max-w-6xl gap-12 px-5 py-12 lg:grid-cols-[1fr_280px]">
      <article className="prose-iaca max-w-3xl">{children}</article>
      {aside && <aside className="space-y-6 lg:pt-10">{aside}</aside>}
    </div>
  );
}

export function Notice({ children }: { children: React.ReactNode }) {
  return (
    <div className="h-fit border-l-2 border-accent bg-accent-soft px-5 py-4 text-sm leading-relaxed text-ink">
      {children}
    </div>
  );
}

export function StatusBadge({ status }: { status: string }) {
  const map: Record<string, string> = {
    active: "bg-[#e5f0e8] text-ok",
    aligned: "bg-[#e5f0e8] text-ok",
    superseded: "bg-[#f3ead9] text-warn",
    withdrawn: "bg-[#eee] text-ink-soft",
    draft: "bg-[#eee] text-ink-soft",
    submitted: "bg-[#e7ecf4] text-ink",
    under_review: "bg-[#f3ead9] text-warn",
    not_aligned: "bg-[#eee] text-ink-soft",
  };
  return (
    <span
      className={`inline-block rounded-sm px-2 py-0.5 text-[0.7rem] font-semibold uppercase tracking-wider ${map[status] ?? "bg-[#eee]"}`}
    >
      {status.replace("_", " ")}
    </span>
  );
}
