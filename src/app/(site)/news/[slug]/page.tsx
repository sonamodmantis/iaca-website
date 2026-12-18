import Link from "next/link";
import { notFound } from "next/navigation";
import { formatDate, getNewsItem } from "@/lib/data";

export const dynamic = "force-dynamic";

export async function generateMetadata({ params }: PageProps<"/news/[slug]">) {
  const { slug } = await params;
  const n = await getNewsItem(slug);
  return { title: n?.title ?? "News", description: n?.excerpt ?? undefined };
}

export default async function NewsItem({ params }: PageProps<"/news/[slug]">) {
  const { slug } = await params;
  const n = await getNewsItem(slug);
  if (!n) notFound();
  return (
    <article className="mx-auto max-w-3xl px-5 py-14">
      <Link href="/news" className="text-sm underline underline-offset-4">All news</Link>
      <p className="mt-8 text-xs uppercase tracking-wider text-ink-soft">
        {n.kind} · {formatDate(n.published_at)}
      </p>
      <h1 className="mt-3 font-serif text-4xl leading-tight">{n.title}</h1>
      {n.excerpt && <p className="mt-5 text-lg text-ink-soft">{n.excerpt}</p>}
      <div className="prose-iaca mt-10">
        {n.body.split(/\n{2,}/).map((para, i) => (
          <p key={i}>{para}</p>
        ))}
      </div>
    </article>
  );
}
