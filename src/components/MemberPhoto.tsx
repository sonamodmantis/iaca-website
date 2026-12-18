import { publicFileUrl } from "@/lib/supabase/server";

export function MemberPhoto({ name, path, size = 72 }: { name: string; path: string | null; size?: number }) {
  const url = publicFileUrl(path);
  const initials = name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((w) => w[0]!.toUpperCase())
    .join("");
  return url ? (
    // eslint-disable-next-line @next/next/no-img-element
    <img src={url} alt={name} width={size} height={size} className="shrink-0 object-cover grayscale" style={{ width: size, height: size }} />
  ) : (
    <span
      className="grid shrink-0 place-items-center bg-ink font-serif text-white"
      style={{ width: size, height: size, fontSize: size / 2.8 }}
      aria-hidden
    >
      {initials}
    </span>
  );
}
