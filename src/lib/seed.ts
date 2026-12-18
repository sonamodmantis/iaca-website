// Fallback content used only when Supabase is not configured (local preview).
import type { Doc, KeyDate, News } from "./types";

export const seedDocuments: Doc[] = [
  {
    id: "seed-cgn-001",
    code: "CGN-001",
    title: "Intake Documentation Guidance",
    category: "Custody Guidance Note",
    summary:
      "Reference guidance for recording an artwork at the point of intake: description, medium, dimensions, attribution, visual record, custodian identity, intake date and condition summary.",
    version: "1.0",
    issue_date: "2026-01-15",
    status: "active",
    change_note: "Initial issue.",
    file_path: null,
  },
  {
    id: "seed-cgn-002",
    code: "CGN-002",
    title: "Transfer Protocol Reference",
    category: "Custody Guidance Note",
    summary:
      "Procedural reference for documenting a transfer of custody: transfer date, condition acknowledgment by the receiving custodian, jurisdiction and transport method.",
    version: "1.0",
    issue_date: "2026-01-22",
    status: "active",
    change_note: "Initial issue.",
    file_path: null,
  },
  {
    id: "seed-gov-001",
    code: "GOV-001",
    title: "Governance Structure",
    category: "Governance",
    summary:
      "Describes the consultative advisory structure, role limitations and document control principles of IACA.",
    version: "1.0",
    issue_date: "2026-02-01",
    status: "active",
    change_note: "Initial issue.",
    file_path: null,
  },
];

export const seedNews: News[] = [];
export const seedDates: KeyDate[] = [];
