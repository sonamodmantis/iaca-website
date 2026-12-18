import type { Metadata } from "next";
import { connection } from "next/server";
import { Inter, Source_Serif_4 } from "next/font/google";
import "./globals.css";

const inter = Inter({ variable: "--font-inter", subsets: ["latin"] });
const serif = Source_Serif_4({ variable: "--font-serif-display", subsets: ["latin"] });

export const metadata: Metadata = {
  metadataBase: new URL(process.env.NEXT_PUBLIC_SITE_URL ?? "https://internationalartcustody.org"),
  title: {
    default: "International Art Custody Authority (IACA)",
    template: "%s · IACA",
  },
  description:
    "An independent, standards-oriented initiative promoting structured documentation and responsible stewardship of physical artworks across jurisdictions.",
  openGraph: {
    type: "website",
    siteName: "International Art Custody Authority",
    locale: "en_GB",
  },
  alternates: { types: { "application/rss+xml": [{ url: "/feed.xml", title: "IACA news and publications" }] } },
};

export default async function RootLayout({ children }: LayoutProps<"/">) {
  // Render per request so every page gets a fresh CSP nonce (see src/proxy.ts).
  await connection();
  return (
    <html lang="en" className={`${inter.variable} ${serif.variable} h-full antialiased`}>
      <body className="min-h-full flex flex-col font-sans">
        <a href="#main" className="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-white">
          Skip to content
        </a>
        {children}
      </body>
    </html>
  );
}
