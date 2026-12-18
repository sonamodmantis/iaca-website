import Link from "next/link";
import { LoginForm, ResetForm } from "./LoginForm";

export const metadata = { title: "Admin sign in", robots: { index: false } };

export default async function Login({ searchParams }: PageProps<"/admin/login">) {
  const { e, forgot } = await searchParams;
  return (
    <div className="grid min-h-screen place-items-center px-5">
      <div className="w-full max-w-sm border border-rule bg-card p-8">
        <p className="eyebrow">IACA</p>
        <h1 className="mt-2 font-serif text-2xl">Content administration</h1>
        {e === "config" && (
          <p className="mt-4 text-sm text-accent">
            The database is not connected. Set NEXT_PUBLIC_SUPABASE_URL and NEXT_PUBLIC_SUPABASE_ANON_KEY.
          </p>
        )}
        {e === "forbidden" && (
          <p className="mt-4 text-sm text-accent">This account is not an administrator.</p>
        )}
        {e === "link" && (
          <p className="mt-4 text-sm text-accent">That link is invalid or has expired. Request a new one.</p>
        )}
        {forgot ? (
          <>
            <ResetForm />
            <Link href="/admin/login" className="mt-4 inline-block text-sm underline underline-offset-4">Back to sign in</Link>
          </>
        ) : (
          <>
            <LoginForm />
            <Link href="/admin/login?forgot=1" className="mt-4 inline-block text-sm underline underline-offset-4">Forgot password?</Link>
          </>
        )}
      </div>
    </div>
  );
}
