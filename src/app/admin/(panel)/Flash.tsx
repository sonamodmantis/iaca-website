export async function Flash({ searchParams }: { searchParams: Promise<Record<string, string | string[] | undefined>> }) {
  const { msg, err } = await searchParams;
  if (!msg && !err) return null;
  return (
    <p className={`mb-6 border-l-2 px-4 py-3 text-sm ${err ? "border-accent bg-accent-soft" : "border-ok bg-[#e5f0e8]"}`}>
      {String(err ?? msg)}
    </p>
  );
}

export function H1({ children, sub }: { children: React.ReactNode; sub?: string }) {
  return (
    <div className="mb-8">
      <h1 className="font-serif text-3xl">{children}</h1>
      {sub && <p className="mt-2 max-w-2xl text-sm text-ink-soft">{sub}</p>}
    </div>
  );
}

export function Card({ title, children }: { title?: string; children: React.ReactNode }) {
  return (
    <section className="mb-8 border border-rule bg-card p-6">
      {title && <h2 className="mb-4 font-semibold">{title}</h2>}
      {children}
    </section>
  );
}
