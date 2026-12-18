import { PageHeader, Prose } from "@/components/PageHeader";

export const metadata = { title: "Terms of Use" };

export default function Terms() {
  return (
    <>
      <PageHeader eyebrow="Legal" title="Terms of Use" intro="Effective 2026." />
      <Prose>
        <h2>Informational nature of materials</h2>
        <p>
          All materials on this site are informational. Nothing here is legal advice, financial
          advice, regulatory approval, certification or professional consultation. Seek professional
          guidance in your own jurisdiction.
        </p>
        <h2>No regulatory authority</h2>
        <p>
          IACA is an independent, standards-oriented initiative. It is not a government authority,
          regulator, certification issuer or enforcement agency. Using this site creates no
          regulatory or legal relationship.
        </p>
        <h2>Intellectual property</h2>
        <p>
          Unless stated otherwise, IACA owns the content of this site. Materials may not be
          reproduced, distributed or modified without prior written permission, except for
          informational reference.
        </p>
        <h2>Limitation of liability</h2>
        <p>
          IACA is not liable for direct, indirect, incidental or consequential losses arising from
          use of the materials, reliance on documentation guidance, or interpretation of framework
          references. Use is at your own discretion and risk.
        </p>
        <h2>External links</h2>
        <p>IACA does not control and is not responsible for external sites linked from this site.</p>
        <h2>Modifications</h2>
        <p>IACA may change these terms at any time. Continued use after a change means you accept the revised terms.</p>
        <h2>Governing principles</h2>
        <p>
          These terms are informational and reflect IACA&apos;s institutional position. They do not
          establish jurisdiction-specific legal agreements.
        </p>
      </Prose>
    </>
  );
}
