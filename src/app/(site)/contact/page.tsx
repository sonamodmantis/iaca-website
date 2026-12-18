import { ContactForm } from "@/components/Forms";
import { Notice, PageHeader } from "@/components/PageHeader";

export const metadata = { title: "Contact" };

export default function Contact() {
  const email = process.env.NEXT_PUBLIC_CONTACT_EMAIL ?? "info@internationalartcustody.org";
  const phone = process.env.NEXT_PUBLIC_CONTACT_PHONE;
  return (
    <>
      <PageHeader
        eyebrow="Contact"
        title="Institutional communication"
        intro="IACA welcomes institutional inquiries about its custody framework and documentation references. Communication is limited to framework clarification and informational matters."
      />
      <div className="mx-auto grid max-w-6xl gap-14 px-5 py-12 lg:grid-cols-[1.4fr_1fr]">
        <div className="border border-rule bg-card p-8">
          <ContactForm />
        </div>
        <aside className="space-y-8">
          <div>
            <p className="eyebrow">Email</p>
            <a href={`mailto:${email}`} className="mt-2 block font-serif text-xl underline underline-offset-4">
              {email}
            </a>
            {phone && (
              <>
                <p className="eyebrow mt-6">Telephone</p>
                <p className="mt-2 font-serif text-xl">{phone}</p>
              </>
            )}
          </div>
          <div>
            <p className="eyebrow">We can help with</p>
            <ul className="mt-3 space-y-1 text-ink-soft">
              <li>Custody framework clarification</li>
              <li>Documentation reference questions</li>
              <li>Advisory communication</li>
            </ul>
          </div>
          <Notice>
            IACA does not provide artwork valuations, legal consultation, financial advice or
            regulatory services.
          </Notice>
        </aside>
      </div>
    </>
  );
}
