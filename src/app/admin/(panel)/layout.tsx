import Link from "next/link";
import { requireAdmin } from "@/lib/admin";
import { signOut } from "../actions";

export const metadata = { title: "Admin", robots: { index: false } };
export const dynamic = "force-dynamic";

const nav = [
  ["/admin", "Overview"],
  ["/admin/documents", "Publications"],
  ["/admin/news", "News"],
  ["/admin/dates", "Key dates"],
  ["/admin/advisory", "Advisory members"],
  ["/admin/cdri", "Reference Index"],
  ["/admin/applications", "DAP applications"],
  ["/admin/messages", "Messages"],
];

export default async function AdminLayout({ children }: { children: React.ReactNode }) {
  const { user } = await requireAdmin();
  return (
    <div className="flex min-h-screen flex-col md:flex-row">
      <aside className="border-b border-rule bg-ink text-white/80 md:w-60 md:border-b-0 md:border-r">
        <div className="p-5">
          <Link href="/" className="font-serif text-lg text-white">IACA admin</Link>
          <p className="mt-1 truncate text-xs text-white/50">{user.email}</p>
        </div>
        <nav className="flex gap-1 overflow-x-auto px-3 pb-3 text-sm md:flex-col">
          {nav.map(([href, label]) => (
            <Link key={href} href={href} className="whitespace-nowrap rounded-sm px-3 py-2 hover:bg-white/10 hover:text-white">
              {label}
            </Link>
          ))}
        </nav>
        <Link href="/admin/security" className="mx-6 block pb-2 text-xs underline underline-offset-4">Account security</Link>
        <form action={signOut} className="px-6 pb-6">
          <button className="text-xs underline underline-offset-4">Sign out</button>
        </form>
      </aside>
      <main className="flex-1 p-6 md:p-10">{children}</main>
    </div>
  );
}
