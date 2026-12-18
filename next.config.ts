import type { NextConfig } from "next";

// Security headers sent with every response. The Content-Security-Policy is set
// per request (with a nonce) in src/proxy.ts.
const securityHeaders = [
  { key: "Strict-Transport-Security", value: "max-age=63072000; includeSubDomains; preload" },
  { key: "X-Content-Type-Options", value: "nosniff" },
  { key: "X-Frame-Options", value: "DENY" },
  { key: "Referrer-Policy", value: "strict-origin-when-cross-origin" },
  { key: "Permissions-Policy", value: "camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()" },
  { key: "Cross-Origin-Opener-Policy", value: "same-origin" },
  { key: "X-DNS-Prefetch-Control", value: "off" },
];

const nextConfig: NextConfig = {
  poweredByHeader: false,
  turbopack: {
    rules: {
      "*.css": {
        loaders: ["@tailwindcss/turbopack"],
        as: "*.css",
      },
    },
  },
  experimental: {
    serverActions: { bodySizeLimit: "26mb" },
  },
  async headers() {
    return [{ source: "/:path*", headers: securityHeaders }];
  },
  async redirects() {
    // Keep old WordPress addresses working.
    return [
      { source: "/privacy-policy-2", destination: "/privacy-policy", permanent: true },
      { source: "/privacy-policy-2/", destination: "/privacy-policy", permanent: true },
      { source: "/custody-documentation-reference-index", destination: "/reference-index", permanent: true },
      { source: "/custody-documentation-reference-index/", destination: "/reference-index", permanent: true },
      { source: "/feed", destination: "/feed.xml", permanent: true },
    ];
  },
};

export default nextConfig;
