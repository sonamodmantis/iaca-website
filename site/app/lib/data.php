<?php
declare(strict_types=1);

const DOC_CATEGORIES = [
    'Custody Guidance Note',
    'Documentation Template',
    'Handling Advisory Note',
    'Record-Keeping Reference Model',
    'Governance',
    'White Paper',
    'Report',
];
const CDRI_EVENT_TYPES = ['Intake', 'Condition Report', 'Transfer of Custody', 'Storage', 'Cross-Border Movement'];
const DATE_KINDS = ['Release', 'Consultation', 'Meeting', 'Deadline', 'Milestone'];
const NEWS_KINDS = ['News', 'Notice', 'Release'];
const EXPERTISE_AREAS = [
    'Conservation',
    'Documentation systems',
    'Archival methodology',
    'Logistics and custody management',
    'Institutional recordkeeping',
];
const DOC_STATUSES = ['draft', 'active', 'superseded', 'withdrawn'];
const DAP_STATUSES = ['submitted', 'under_review', 'aligned', 'not_aligned', 'withdrawn'];

// ---------------------------------------------------------------- public reads

/** Published documents (all versions except drafts), by code then newest first. */
function get_documents(): array
{
    return rows("SELECT * FROM documents WHERE status <> 'draft' ORDER BY code, issue_date DESC, id DESC");
}

function get_document_versions(string $code): array
{
    return rows("SELECT * FROM documents WHERE status <> 'draft' AND code = ? COLLATE NOCASE ORDER BY issue_date DESC, id DESC", [$code]);
}

/** News visible to the public: published and not scheduled for later. */
function get_news(?int $limit = null): array
{
    $sql = 'SELECT * FROM news WHERE published = 1 AND published_at <= ? ORDER BY published_at DESC';
    if ($limit) $sql .= ' LIMIT ' . (int)$limit;
    return rows($sql, [now_utc()]);
}

function get_news_item(string $slug): ?array
{
    return row('SELECT * FROM news WHERE slug = ? AND published = 1 AND published_at <= ?', [$slug, now_utc()]);
}

function get_key_dates(): array
{
    return rows('SELECT * FROM key_dates WHERE published = 1 ORDER BY starts_on ASC');
}

function lookup_urn(string $urn): ?array
{
    return row('SELECT * FROM cdri_records WHERE urn = ? AND is_public = 1', [strtoupper(trim($urn))]);
}

/** Public check of an Alignment Statement. Exposes no personal data. */
function lookup_dap_statement(string $ref): ?array
{
    return row("SELECT reference, institution, status, statement_issued_on, statement_expires_on
                FROM dap_applications WHERE reference = ? AND status = 'aligned'", [strtoupper(trim($ref))]);
}

function get_advisory_members(): array
{
    return rows('SELECT * FROM advisory_members WHERE published = 1 ORDER BY sort_order, name');
}

function get_advisory_member(string $slug): ?array
{
    return row('SELECT * FROM advisory_members WHERE slug = ? AND published = 1', [$slug]);
}

function get_page(string $slug): ?array
{
    return row('SELECT * FROM pages WHERE slug = ? AND published = 1', [$slug]);
}

function footer_pages(): array
{
    if (!is_installed()) return [];
    try {
        return rows('SELECT slug, title FROM pages WHERE published = 1 AND show_in_footer = 1 ORDER BY sort_order, title');
    } catch (Throwable $e) {
        return [];
    }
}

/** Public URL of an uploaded file. */
function file_url(?string $path): ?string
{
    if (!$path) return null;
    return url('uploads/' . $path);
}

// ---------------------------------------------------------------- writes with rules

/** Save a document. When saved as active, older active versions of the same code become superseded. */
function save_document(?int $id, array $row): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $row['updated_at'] = now_utc();
        if ($id) {
            update('documents', $id, $row);
        } else {
            $row['created_at'] = now_utc();
            $id = insert('documents', $row);
        }
        if (($row['status'] ?? '') === 'active') {
            q("UPDATE documents SET status = 'superseded', updated_at = ? WHERE code = ? AND id <> ? AND status = 'active'",
                [now_utc(), $row['code'], $id]);
        }
        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}

/** Issue the next URN for the event's year: IACA-CDRI-YYYY-0001, -0002 ... */
function create_cdri(array $row): string
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $year = (int)substr($row['event_date'], 0, 4);
        q('INSERT OR IGNORE INTO cdri_counters (year, last_seq) VALUES (?, 0)', [$year]);
        q('UPDATE cdri_counters SET last_seq = last_seq + 1 WHERE year = ?', [$year]);
        $seq = (int)val('SELECT last_seq FROM cdri_counters WHERE year = ?', [$year]);
        $urn = sprintf('IACA-CDRI-%d-%04d', $year, $seq);
        $row['urn'] = $urn;
        $row['created_at'] = now_utc();
        insert('cdri_records', $row);
        $pdo->commit();
        return $urn;
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}

/** New DAP application. Returns its reference, e.g. DAP-2026-1A2B3C. */
function create_dap_application(array $row): string
{
    for ($i = 0; $i < 5; $i++) {
        $ref = 'DAP-' . gmdate('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        if (!val('SELECT 1 FROM dap_applications WHERE reference = ?', [$ref])) break;
    }
    insert('dap_applications', $row + [
        'reference' => $ref,
        'status' => 'submitted',
        'created_at' => now_utc(),
        'updated_at' => now_utc(),
    ]);
    return $ref;
}

/** Update review status. Aligned issues a statement (today unless a date is given), valid 12 months. */
function update_dap(int $id, string $status, ?string $notes, ?string $issued): void
{
    $app = row('SELECT * FROM dap_applications WHERE id = ?', [$id]);
    if (!$app) return;
    $issuedOn = $issued ?: $app['statement_issued_on'];
    if ($status === 'aligned' && !$issuedOn) $issuedOn = today();
    $expires = $issuedOn ? (new DateTime($issuedOn))->modify('+12 months')->format('Y-m-d') : null;
    update('dap_applications', $id, [
        'status' => $status,
        'reviewer_notes' => $notes,
        'statement_issued_on' => $issuedOn,
        'statement_expires_on' => $expires,
        'updated_at' => now_utc(),
    ]);
}
