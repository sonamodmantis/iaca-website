"use client";
import { useActionState } from "react";
import { requestPasswordReset, signIn } from "../actions";

export function LoginForm() {
  const [err, action, pending] = useActionState(signIn, null);
  return (
    <form action={action} className="mt-6 space-y-4">
      <div>
        <label className="label" htmlFor="email">Email</label>
        <input id="email" name="email" type="email" required autoComplete="username" className="field" />
      </div>
      <div>
        <label className="label" htmlFor="password">Password</label>
        <input id="password" name="password" type="password" required autoComplete="current-password" className="field" />
      </div>
      {err && <p className="text-sm text-accent">{err}</p>}
      <button className="btn w-full justify-center" disabled={pending}>
        {pending ? "Signing in…" : "Sign in"}
      </button>
    </form>
  );
}

export function ResetForm() {
  const [msg, action, pending] = useActionState(requestPasswordReset, null);
  return (
    <form action={action} className="mt-6 space-y-4">
      <div>
        <label className="label" htmlFor="reset-email">Admin email</label>
        <input id="reset-email" name="email" type="email" required autoComplete="username" className="field" />
      </div>
      {msg && <p className="text-sm text-ink-soft">{msg}</p>}
      <button className="btn w-full justify-center" disabled={pending}>
        {pending ? "Sending…" : "Send reset link"}
      </button>
    </form>
  );
}
