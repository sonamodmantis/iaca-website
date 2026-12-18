import Link from "next/link";
import { notFound } from "next/navigation";
import { getAdvisoryMember } from "@/lib/data";
import { MemberPhoto } from "@/components/MemberPhoto";
import { Notice } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export async function generateMetadata({ params }: PageProps<"/advisory-structure/[slug]">) {
  const { slug } = await params;
  const m = await getAdvisoryMember(slug);
  return { title: m ? `${m.name}, Advisory Structure` : "Advisory member" };
}

export default async function MemberPage({ params }: PageProps<"/advisory-structure/[slug]">) {
  const { slug } = await params;
  const m = await getAdvisoryMember(slug);
  if (!m || !m.published) notFound();
  return (
    <div className="mx-auto max-w-4xl px-5 py-14">
      <Link href="/advisory-structure#members" className="text-sm underline underline-offset-4">
        Advisory Structure
      </Link>
      <div className="mt-8 flex flex-col gap-8 sm:flex-row">
        <MemberPhoto name={m.name} path={m.photo_path} size={160} />
        <div>
          <h1 className="font-serif text-4xl">{m.name}</h1>
          {m.role && <p className="mt-2 text-lg">{m.role}</p>}
          <p className="text-ink-soft">{[m.affiliation, m.country].filter(Boolean).join(", ")}</p>
          {m.expertise && <p className="mt-2 text-sm text-accent">{m.expertise}</p>}
          {m.linkedin_url && (
            <a href={m.linkedin_url} rel="noopener" className="mt-3 inline-block text-sm underline underline-offset-4">
              LinkedIn profile
            </a>
          )}
        </div>
      </div>
      <div className="prose-iaca mt-10">
        {m.bio.split(/\n{2,}/).filter(Boolean).map((p, i) => (
          <p key={i}>{p}</p>
        ))}
      </div>
      <div className="mt-10">
        <Notice>
          Advisory participation is consultative. It carries no decision-making, regulatory,
          certification or enforcement authority.
        </Notice>
      </div>
    </div>
  );
}
