import Link from "next/link";
import { requireSession } from "@/lib/admin";
import { EnrollMfa, PasswordForm } from "./MfaForms";

export const metadata = { title: "Account security", robots: { index: false } };
export const dynamic = "force-dynamic";

export default async function Security({ searchParams }: PageProps<"/admin/security">) {
  const { user, hasMfa } = await requireSession();
  const sp = await searchParams;
  return (
    <div className="mx-auto max-w-3xl px-5 py-12">
      <Link href="/admin" className="text-sm underline underline-offset-4">Back to admin</Link>
      <h1 className="mt-6 font-serif text-3xl">Account security</h1>
      <p className="mt-2 text-sm text-ink-soft">Signed in as {user.email}</p>

      {sp.mfa === "required" && (
        <p className="mt-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm">
          Two-step verification is required for admin accounts. Set it up below to continue.
        </p>
      )}
      {sp.set === "password" && (
        <p className="mt-6 border-l-2 border-accent bg-accent-soft px-4 py-3 text-sm">
          Choose a password for your account.
        </p>
      )}

      <section className="mt-8 border border-rule bg-card p-6">
        <h2 className="font-semibold">Password</h2>
        <div className="mt-4"><PasswordForm /></div>
      </section>

      <section className="mt-6 border border-rule bg-card p-6">
        <h2 className="font-semibold">Two-step verification</h2>
        {hasMfa ? (
          <p className="mt-3 text-sm text-ok">
            On. You&apos;ll be asked for a code from your authenticator app each time you sign in.
          </p>
        ) : (
          <>
            <p className="mt-2 mb-5 text-sm text-ink-soft">
              Protects the admin area even if your password is stolen. Strongly recommended.
            </p>
            <EnrollMfa />
          </>
        )}
      </section>
    </div>
  );
}
