import Link from "next/link";
import { formatDate, getKeyDates, getNews, todayISO } from "@/lib/data";
import { PageHeader } from "@/components/PageHeader";

export const metadata = { title: "News & Key Dates" };
export const dynamic = "force-dynamic";

export default async function NewsPage() {
  const [news, dates] = await Promise.all([getNews(), getKeyDates()]);
  const today = todayISO();
  const upcoming = dates.filter((d) => (d.ends_on ?? d.starts_on) >= today);
  const past = dates.filter((d) => (d.ends_on ?? d.starts_on) < today).reverse();

  return (
    <>
      <PageHeader
        eyebrow="News & Key Dates"
        title="Notices, releases and the IACA calendar."
        intro="Announcements of new and revised publications, program notices, and the dates of upcoming releases, review windows and meetings."
      />
      <div className="mx-auto grid max-w-6xl gap-14 px-5 py-12 lg:grid-cols-[1.5fr_1fr]">
        <section>
          <div className="flex items-baseline justify-between">
            <h2 className="font-serif text-2xl">News &amp; notices</h2>
            <a href="/feed.xml" className="text-sm underline underline-offset-4">RSS feed</a>
          </div>
          {news.length === 0 ? (
            <p className="mt-6 border-y border-rule py-6 text-ink-soft">No news has been published yet.</p>
          ) : (
            <ul className="mt-6 divide-y divide-rule border-y border-rule">
              {news.map((n) => (
                <li key={n.id} className="py-6">
                  <p className="text-xs uppercase tracking-wider text-ink-soft">
                    {n.kind} · {formatDate(n.published_at)}
                  </p>
                  <Link href={`/news/${n.slug}`} className="mt-2 block font-serif text-xl hover:text-accent">
                    {n.title}
                  </Link>
                  {n.excerpt && <p className="mt-2 text-ink-soft">{n.excerpt}</p>}
                </li>
              ))}
            </ul>
          )}
        </section>
        <section id="dates" className="scroll-mt-28">
          <h2 className="font-serif text-2xl">Upcoming dates</h2>
          <DateList items={upcoming} empty="No upcoming dates are scheduled." />
          {past.length > 0 && (
            <>
              <h3 className="mt-10 text-sm font-semibold uppercase tracking-wider text-ink-soft">Past</h3>
              <DateList items={past.slice(0, 10)} empty="" muted />
            </>
          )}
        </section>
      </div>
    </>
  );
}

function DateList({
  items,
  empty,
  muted,
}: {
  items: Awaited<ReturnType<typeof getKeyDates>>;
  empty: string;
  muted?: boolean;
}) {
  if (items.length === 0) return <p className="mt-6 border-y border-rule py-6 text-ink-soft">{empty}</p>;
  return (
    <ul className={`mt-6 divide-y divide-rule border-y border-rule ${muted ? "opacity-70" : ""}`}>
      {items.map((d) => (
        <li key={d.id} className="grid grid-cols-[88px_1fr] gap-4 py-4">
          <div className="text-sm">
            <p className="font-semibold">{formatDate(d.starts_on)}</p>
            {d.ends_on && d.ends_on !== d.starts_on && (
              <p className="text-ink-soft">to {formatDate(d.ends_on)}</p>
            )}
          </div>
          <div>
            <p className="text-xs uppercase tracking-wider text-accent">{d.kind}</p>
            <p className="mt-1 font-medium">{d.title}</p>
            {d.description && <p className="mt-1 text-sm text-ink-soft">{d.description}</p>}
            {d.link && (
              <a href={d.link} className="mt-1 inline-block text-sm underline underline-offset-4">
                Details
              </a>
            )}
          </div>
        </li>
      ))}
    </ul>
  );
}
