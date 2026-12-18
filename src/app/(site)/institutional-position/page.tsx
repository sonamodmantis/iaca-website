import { PageHeader, Prose } from "@/components/PageHeader";

export const metadata = { title: "Institutional Position" };

export default function Position() {
  return (
    <>
      <PageHeader
        eyebrow="Institutional Position"
        title="What IACA is, and what it is not."
        intro="IACA is an independent, standards-oriented initiative. Its materials are informational and aim to encourage structured custody documentation and responsible stewardship of physical artworks."
      />
      <Prose>
        <h2>Non-regulatory position</h2>
        <p>
          IACA is not a government authority, regulator, enforcement body or certification issuer.
          Its framework has no statutory authority and is not legally binding.
        </p>
        <h2>No legal, financial or valuation services</h2>
        <p>IACA does not provide:</p>
        <ul>
          <li>Legal advice</li>
          <li>Financial guidance</li>
          <li>Artwork valuations</li>
          <li>Compliance certification</li>
          <li>Market regulation</li>
        </ul>
        <p>Users should consult qualified professionals in their own jurisdictions.</p>
        <h2>Jurisdictional responsibility</h2>
        <p>
          Local, national and international laws, including customs obligations, remain the
          responsibility of the relevant authorities and stakeholders. The framework does not
          replace or interpret those laws.
        </p>
        <h2>Use of materials</h2>
        <p>
          Published materials are for general reference only. Users apply the framework at their
          own discretion and responsibility.
        </p>
      </Prose>
    </>
  );
}
