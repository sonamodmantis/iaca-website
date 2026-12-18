"use client";

import { useActionState, useState, useTransition } from "react";
import { changePassword, startMfaEnroll, verifyMfa, type EnrollState } from "../actions";

export function CodeForm({ factorId }: { factorId?: string }) {
  const [err, action, pending] = useActionState(verifyMfa, null);
  return (
    <form action={action} className="mt-5 space-y-3">
      {factorId && <input type="hidden" name="factorId" value={factorId} />}
      <label className="label" htmlFor="code">Verification code</label>
      <input
        id="code"
        name="code"
        inputMode="numeric"
        autoComplete="one-time-code"
        pattern="[0-9 ]{6,7}"
        maxLength={7}
        required
        className="field font-mono text-lg tracking-[0.3em]"
      />
      {err && <p className="text-sm text-accent">{err}</p>}
      <button className="btn w-full justify-center" disabled={pending}>
        {pending ? "Checking…" : "Verify"}
      </button>
    </form>
  );
}

export function EnrollMfa() {
  const [state, setState] = useState<EnrollState>(null);
  const [pending, start] = useTransition();
  if (!state?.factorId)
    return (
      <div>
        <button className="btn" disabled={pending} onClick={() => start(async () => setState(await startMfaEnroll()))}>
          {pending ? "Preparing…" : "Set up authenticator app"}
        </button>
        {state?.error && <p className="mt-3 text-sm text-accent">{state.error}</p>}
      </div>
    );
  return (
    <div className="grid gap-6 sm:grid-cols-[200px_1fr]">
      {/* eslint-disable-next-line @next/next/no-img-element */}
      <img src={state.qr} alt="QR code for your authenticator app" width={200} height={200} className="border border-rule bg-white p-2" />
      <div className="text-sm">
        <p>Scan this code with Google Authenticator, Microsoft Authenticator, 1Password or a similar app.</p>
        <p className="mt-3 text-ink-soft">Can&apos;t scan? Enter this key manually:</p>
        <p className="mt-1 break-all font-mono text-xs">{state.secret}</p>
        <CodeForm factorId={state.factorId} />
      </div>
    </div>
  );
}

export function PasswordForm() {
  const [msg, action, pending] = useActionState(changePassword, null);
  return (
    <form action={action} className="grid max-w-md gap-3">
      <div>
        <label className="label" htmlFor="password">New password (12+ characters)</label>
        <input id="password" name="password" type="password" minLength={12} required autoComplete="new-password" className="field" />
      </div>
      <div>
        <label className="label" htmlFor="confirm">Repeat new password</label>
        <input id="confirm" name="confirm" type="password" minLength={12} required autoComplete="new-password" className="field" />
      </div>
      {msg && <p className={`text-sm ${msg === "Password updated." ? "text-ok" : "text-accent"}`}>{msg}</p>}
      <div><button className="btn" disabled={pending}>{pending ? "Saving…" : "Save password"}</button></div>
    </form>
  );
}
