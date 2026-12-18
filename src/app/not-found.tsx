import Link from "next/link";

export default function NotFound() {
  return (
    <div className="grid min-h-[60vh] place-items-center px-5 text-center">
      <div>
        <p className="eyebrow">404</p>
        <h1 className="mt-3 font-serif text-3xl">Page not found</h1>
        <Link href="/" className="btn mt-6">Go to the homepage</Link>
      </div>
    </div>
  );
}
