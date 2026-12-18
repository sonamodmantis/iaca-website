import { redirect } from "next/navigation";
import { requireSession } from "@/lib/admin";
import { CodeForm } from "../security/MfaForms";

export const metadata = { title: "Verify sign-in", robots: { index: false } };

export default async function MfaPage() {
  const { aal, hasMfa } = await requireSession({ allowAal1: true });
  if (!hasMfa || aal === "aal2") redirect("/admin");
  return (
    <div className="grid min-h-screen place-items-center px-5">
      <div className="w-full max-w-sm border border-rule bg-card p-8">
        <p className="eyebrow">IACA admin</p>
        <h1 className="mt-2 font-serif text-2xl">Two-step verification</h1>
        <p className="mt-3 text-sm text-ink-soft">Enter the 6-digit code from your authenticator app.</p>
        <CodeForm />
      </div>
    </div>
  );
}
