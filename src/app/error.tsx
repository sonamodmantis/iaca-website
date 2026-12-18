"use client";

export default function Error({ reset }: { error: Error; reset: () => void }) {
  return (
    <div className="grid min-h-[60vh] place-items-center px-5 text-center">
      <div>
        <h1 className="font-serif text-3xl">Something went wrong</h1>
        <p className="mt-3 text-ink-soft">Please try again. If the problem continues, contact info@internationalartcustody.org.</p>
        <button onClick={reset} className="btn mt-6">Try again</button>
      </div>
    </div>
  );
}
