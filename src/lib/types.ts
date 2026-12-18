export type DocStatus = "draft" | "active" | "superseded" | "withdrawn";

export type Doc = {
  id: string;
  code: string;
  title: string;
  category: string;
  summary: string | null;
  version: string;
  issue_date: string;
  status: DocStatus;
  change_note: string | null;
  file_path: string | null;
  created_at?: string;
};

export type News = {
  id: string;
  slug: string;
  title: string;
  excerpt: string | null;
  body: string;
  kind: string;
  published: boolean;
  published_at: string;
};

export type KeyDate = {
  id: string;
  title: string;
  description: string | null;
  kind: string;
  starts_on: string;
  ends_on: string | null;
  link: string | null;
  published: boolean;
};

export type CdriRecord = {
  id: string;
  urn: string;
  event_type: string;
  event_date: string;
  jurisdiction: string | null;
  submitting_party: string | null;
  framework_module: string | null;
  summary: string | null;
  is_public: boolean;
  created_at?: string;
};

export type DapStatus = "submitted" | "under_review" | "aligned" | "not_aligned" | "withdrawn";

export type DapApplication = {
  id: string;
  reference: string;
  institution: string;
  contact_name: string;
  email: string;
  country: string | null;
  documentation_overview: string;
  status: DapStatus;
  reviewer_notes: string | null;
  statement_issued_on: string | null;
  statement_expires_on: string | null;
  created_at: string;
};

export type ContactMessage = {
  id: string;
  name: string;
  email: string;
  organisation: string | null;
  topic: string;
  message: string;
  handled: boolean;
  created_at: string;
};

export const DOC_CATEGORIES = [
  "Custody Guidance Note",
  "Documentation Template",
  "Handling Advisory Note",
  "Record-Keeping Reference Model",
  "Governance",
] as const;

export const CDRI_EVENT_TYPES = [
  "Intake",
  "Condition Report",
  "Transfer of Custody",
  "Storage",
  "Cross-Border Movement",
] as const;

export const DATE_KINDS = ["Release", "Consultation", "Meeting", "Deadline", "Milestone"] as const;
export const NEWS_KINDS = ["News", "Notice", "Release"] as const;

export type AdvisoryMember = {
  id: string;
  slug: string;
  name: string;
  role: string | null;
  affiliation: string | null;
  expertise: string | null;
  country: string | null;
  bio: string;
  photo_path: string | null;
  linkedin_url: string | null;
  sort_order: number;
  published: boolean;
};

export const EXPERTISE_AREAS = [
  "Conservation",
  "Documentation systems",
  "Archival methodology",
  "Logistics and custody management",
  "Institutional recordkeeping",
] as const;
