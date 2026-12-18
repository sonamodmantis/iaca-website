"use client";

import { useActionState, useState } from "react";
import { submitContact, submitDapApplication, type FormState } from "@/app/actions";

function Result({ state }: { state: FormState }) {
  if (!state) return null;
  return (
    <p
      role="status"
      className={`border-l-2 px-4 py-3 text-sm ${state.ok ? "border-ok bg-[#e5f0e8]" : "border-accent bg-accent-soft"}`}
    >
      {state.message}
    </p>
  );
}

function Honeypot() {
  // Hidden from people; bots tend to fill it. Also records when the form was shown.
  const [t] = useState(() => Date.now());
  return (
    <>
      <div className="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden>
        <label>
          Leave this empty
          <input type="text" name="website" tabIndex={-1} autoComplete="off" />
        </label>
      </div>
      <input type="hidden" name="_t" value={t} />
    </>
  );
}

export function ContactForm() {
  const [state, action, pending] = useActionState(submitContact, null);
  if (state?.ok) return <Result state={state} />;
  return (
    <form action={action} className="relative space-y-5">
      <Honeypot />
      <div className="grid gap-5 sm:grid-cols-2">
        <div>
          <label className="label" htmlFor="name">Name *</label>
          <input id="name" name="name" required maxLength={200} autoComplete="name" className="field" />
        </div>
        <div>
          <label className="label" htmlFor="email">Email *</label>
          <input id="email" name="email" type="email" required maxLength={320} autoComplete="email" className="field" />
        </div>
      </div>
      <div className="grid gap-5 sm:grid-cols-2">
        <div>
          <label className="label" htmlFor="organisation">Institution / organisation</label>
          <input id="organisation" name="organisation" maxLength={300} autoComplete="organization" className="field" />
        </div>
        <div>
          <label className="label" htmlFor="topic">Topic</label>
          <select id="topic" name="topic" className="field">
            <option>Custody framework clarification</option>
            <option>Documentation reference question</option>
            <option>Reference Index (CDRI)</option>
            <option>Alignment Program (DAP)</option>
            <option>Advisory communication</option>
            <option>General</option>
          </select>
        </div>
      </div>
      <div>
        <label className="label" htmlFor="message">Message *</label>
        <textarea id="message" name="message" rows={6} required minLength={10} maxLength={5000} className="field" />
      </div>
      <Result state={state} />
      <button className="btn" disabled={pending}>{pending ? "Sending…" : "Send message"}</button>
    </form>
  );
}

export function DapForm() {
  const [state, action, pending] = useActionState(submitDapApplication, null);
  if (state?.ok) return <Result state={state} />;
  return (
    <form action={action} className="relative space-y-5">
      <Honeypot />
      <div>
        <label className="label" htmlFor="institution">Institution *</label>
        <input id="institution" name="institution" required maxLength={300} autoComplete="organization" className="field" />
      </div>
      <div className="grid gap-5 sm:grid-cols-2">
        <div>
          <label className="label" htmlFor="contact_name">Contact name *</label>
          <input id="contact_name" name="contact_name" required maxLength={200} autoComplete="name" className="field" />
        </div>
        <div>
          <label className="label" htmlFor="email">Email *</label>
          <input id="email" name="email" type="email" required maxLength={320} autoComplete="email" className="field" />
        </div>
      </div>
      <div>
        <label className="label" htmlFor="country">Country / jurisdiction</label>
        <input id="country" name="country" maxLength={100} autoComplete="country-name" className="field" />
      </div>
      <div>
        <label className="label" htmlFor="documentation_overview">
          Overview of your documentation structure *
        </label>
        <textarea
          id="documentation_overview"
          name="documentation_overview"
          rows={6}
          required
          minLength={30}
          maxLength={10000}
          className="field"
          placeholder="Describe the records you keep for intake, condition, transfer, storage and cross-border movement."
        />
      </div>
      <label className="flex items-start gap-3 text-sm text-ink-soft">
        <input type="checkbox" name="ack" className="mt-1" />
        I understand that an Alignment Statement covers documentation structure only and is not a
        certification, compliance approval or endorsement.
      </label>
      <Result state={state} />
      <button className="btn" disabled={pending}>{pending ? "Submitting…" : "Submit application"}</button>
    </form>
  );
}
