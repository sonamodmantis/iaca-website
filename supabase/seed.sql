-- Starting content taken from the current internationalartcustody.org Revision Log.
insert into public.documents (code, title, category, summary, version, issue_date, status, change_note) values
 ('CGN-001', 'Intake Documentation Guidance', 'Custody Guidance Note',
  'Reference guidance for recording an artwork at the point of intake: description, medium, dimensions, attribution, visual record, custodian identity, intake date and condition summary.',
  '1.0', '2026-01-15', 'active', 'Initial issue.'),
 ('CGN-002', 'Transfer Protocol Reference', 'Custody Guidance Note',
  'Procedural reference for documenting a transfer of custody: transfer date, condition acknowledgment by the receiving custodian, jurisdiction and transport method.',
  '1.0', '2026-01-22', 'active', 'Initial issue.'),
 ('GOV-001', 'Governance Structure', 'Governance',
  'Describes the consultative advisory structure, role limitations and document control principles of IACA.',
  '1.0', '2026-02-01', 'active', 'Initial issue.')
on conflict (code, version) do nothing;
