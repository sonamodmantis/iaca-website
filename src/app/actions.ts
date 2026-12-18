"use server";

import { clean, isEmail, looksLikeBot, rateLimit } from "@/lib/security";
import { createServiceClient } from "@/lib/supabase/service";

export type FormState = { ok: boolean; message: string } | null;

const NOT_CONNECTED = "This form is not connected yet. Please email info@internationalartcustody.org instead.";
const FAILED = "Something went wrong. Please try again, or email info@internationalartcustody.org.";
const TOO_MANY = "Too many submissions from your connection. Please try again later.";

export async function submitContact(_prev: FormState, fd: FormData): Promise<FormState> {
  // Pretend success to bots so they don't adapt.
  if (looksLikeBot(fd)) return { ok: true, message: "Thank you. Your message has been received." };

  const row = {
    name: clean(fd.get("name"), 200),
    email: clean(fd.get("email"), 320).toLowerCase(),
    organisation: clean(fd.get("organisation"), 300) || null,
    topic: clean(fd.get("topic"), 100) || "General",
    message: clean(fd.get("message"), 5000),
  };
  if (!row.name || !isEmail(row.email) || row.message.length < 10)
    return { ok: false, message: "Please give your name, a valid email and a message of at least 10 characters." };

  const sb = createServiceClient();
  if (!sb) return { ok: false, message: NOT_CONNECTED };
  if (!(await rateLimit("contact", 5, 3600))) return { ok: false, message: TOO_MANY };

  const { error } = await sb.from("contact_messages").insert(row);
  if (error) return { ok: false, message: FAILED };
  return { ok: true, message: "Thank you. Your message has been received." };
}

export async function submitDapApplication(_prev: FormState, fd: FormData): Promise<FormState> {
  if (looksLikeBot(fd)) return { ok: true, message: "Your application has been received." };

  const row = {
    institution: clean(fd.get("institution"), 300),
    contact_name: clean(fd.get("contact_name"), 200),
    email: clean(fd.get("email"), 320).toLowerCase(),
    country: clean(fd.get("country"), 100) || null,
    documentation_overview: clean(fd.get("documentation_overview"), 10000),
  };
  if (!row.institution || !row.contact_name || !isEmail(row.email) || row.documentation_overview.length < 30)
    return {
      ok: false,
      message: "Please complete all required fields. The documentation overview needs at least 30 characters.",
    };
  if (fd.get("ack") !== "on")
    return { ok: false, message: "Please confirm you understand the scope of the program." };

  const sb = createServiceClient();
  if (!sb) return { ok: false, message: NOT_CONNECTED };
  if (!(await rateLimit("dap", 3, 86400))) return { ok: false, message: TOO_MANY };

  const { data, error } = await sb.from("dap_applications").insert(row).select("reference").single();
  if (error) return { ok: false, message: FAILED };
  return {
    ok: true,
    message: `Your application has been received. Your reference is ${data.reference}. Please keep it for your records. IACA will contact you by email.`,
  };
}
