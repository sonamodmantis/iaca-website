<?php
declare(strict_types=1);

/**
 * Bulk import for the Reference Index: reads a CSV file, one custody event per row.
 * A row counts as already issued when a record has the same event type, event date and record ID
 * (the ID is kept in the summary as "Record <ID>."), so importing the same file twice is safe.
 */

const CDRI_IMPORT_MAX_ROWS = 300;
const CDRI_IMPORT_COLUMNS = [
    'record id' => 'record_id',
    'title' => 'title',
    'gallery status' => 'gallery_status',
    'event type' => 'event_type',
    'event date' => 'event_date',
    'jurisdiction' => 'jurisdiction',
    'submitting party' => 'submitting_party',
    'framework module' => 'framework_module',
    'summary' => 'summary',
];

/** Accepts 2026-12-30 or day-first 30/12/2026 (also with - or .). */
function cdri_import_date(string $v): ?string
{
    if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $v, $m)) [$y, $mo, $d] = [$m[1], $m[2], $m[3]];
    elseif (preg_match('~^(\d{1,2})[/.\-](\d{1,2})[/.\-](\d{4})$~', $v, $m)) [$y, $mo, $d] = [$m[3], $m[2], $m[1]];
    else return null;
    return checkdate((int)$mo, (int)$d, (int)$y) ? sprintf('%04d-%02d-%02d', $y, $mo, $d) : null;
}

/** @return array{rows: array<int, array<string, string>>, errors: string[]} */
function parse_cdri_csv(string $text): array
{
    $fail = fn(string $msg) => ['rows' => [], 'errors' => [$msg]];
    if (str_starts_with($text, "PK\x03\x04")) return $fail('This is an Excel file. Upload the CSV import file instead.');
    if (str_starts_with($text, "\xEF\xBB\xBF")) $text = substr($text, 3);
    if (!mb_check_encoding($text, 'UTF-8')) $text = mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
    if (str_contains($text, "\0")) return $fail('This file is not a CSV file.');

    // Excel uses ; instead of , in some countries.
    $first = strtok($text, "\r\n") ?: '';
    $sep = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
    $fh = fopen('php://temp', 'r+');
    fwrite($fh, $text);
    rewind($fh);
    $clean = fn(?string $s, int $max) => mb_substr(trim(preg_replace('/[\x00-\x1F\x7F\s]+/u', ' ', (string)$s) ?? ''), 0, $max);

    $map = [];
    foreach (fgetcsv($fh, null, $sep, '"', '') ?: [] as $i => $h) {
        $key = CDRI_IMPORT_COLUMNS[mb_strtolower($clean($h, 100))] ?? null;
        if ($key) $map[$i] = $key;
    }
    foreach (['record id', 'event type', 'event date'] as $need) {
        if (!in_array(CDRI_IMPORT_COLUMNS[$need], $map, true)) return $fail('The first row must have a column called "' . ucfirst($need) . '".');
    }

    $rows = [];
    $errors = [];
    $seen = [];
    $line = 1;
    while (($cells = fgetcsv($fh, null, $sep, '"', '')) !== false) {
        $line++;
        if (trim(implode('', array_map('strval', $cells))) === '') continue;
        if (count($rows) >= CDRI_IMPORT_MAX_ROWS) {
            $errors[] = 'The file has more than ' . CDRI_IMPORT_MAX_ROWS . ' rows. Split it into smaller files.';
            break;
        }
        $r = array_fill_keys(array_values(CDRI_IMPORT_COLUMNS), '');
        foreach ($map as $i => $key) $r[$key] = $clean($cells[$i] ?? '', $key === 'summary' ? 1900 : 200);
        $where = "Row $line" . ($r['record_id'] !== '' ? " ({$r['record_id']})" : '');
        $type = null;
        foreach (CDRI_EVENT_TYPES as $t) if (strcasecmp($t, $r['event_type']) === 0) $type = $t;
        $date = cdri_import_date($r['event_date']);
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._\/-]{2,59}$/', $r['record_id'])) $errors[] = "$where: the Record ID is missing or has unusual characters.";
        elseif (!$type) $errors[] = "$where: the event type must be one of: " . implode(', ', CDRI_EVENT_TYPES) . '.';
        elseif (!$date) $errors[] = "$where: the event date must look like 30/12/2026 or 2026-12-30.";
        elseif (isset($seen["{$r['record_id']}|$type|$date"])) $errors[] = "$where: this record is in the file twice.";
        else {
            $seen["{$r['record_id']}|$type|$date"] = true;
            $r['event_type'] = $type;
            $r['event_date'] = $date;
            if (!cdri_mentions($r['summary'], $r['record_id'])) $r['summary'] = trim($r['summary'] . " Record {$r['record_id']}.");
            $rows[] = $r;
        }
    }
    if (!$rows && !$errors) $errors[] = 'The file has no rows to import.';
    return ['rows' => $rows, 'errors' => $errors];
}

/** True when the text says "Record <ID>" for exactly this ID (not a longer one that starts the same). */
function cdri_mentions(?string $text, string $recordId): bool
{
    return (bool)preg_match('/\bRecord ' . preg_quote($recordId, '/') . '(?![A-Za-z0-9_\/-])/', (string)$text);
}

/** The number already issued for this row, or null. */
function cdri_issued_for(array $r): ?array
{
    $found = rows('SELECT id, urn, is_public, summary FROM cdri_records WHERE event_type = ? AND event_date = ? AND instr(summary, ?) > 0 ORDER BY id',
        [$r['event_type'], $r['event_date'], $r['record_id']]);
    foreach ($found as $f) if (cdri_mentions($f['summary'], $r['record_id'])) return $f;
    return null;
}

/** Issue numbers for the rows, all or none, in file order. Returns how many were issued. */
function import_cdri_rows(array $rows, bool $public): int
{
    $pdo = db();
    $pdo->exec('BEGIN IMMEDIATE'); // a second click waits here, then finds the rows already issued
    try {
        $n = 0;
        foreach ($rows as $r) {
            if (cdri_issued_for($r)) continue;
            $year = (int)substr($r['event_date'], 0, 4);
            q('INSERT OR IGNORE INTO cdri_counters (year, last_seq) VALUES (?, 0)', [$year]);
            q('UPDATE cdri_counters SET last_seq = last_seq + 1 WHERE year = ?', [$year]);
            insert('cdri_records', [
                'urn' => sprintf('IACA-CDRI-%d-%04d', $year, (int)val('SELECT last_seq FROM cdri_counters WHERE year = ?', [$year])),
                'event_type' => $r['event_type'],
                'event_date' => $r['event_date'],
                'jurisdiction' => or_null($r['jurisdiction']),
                'submitting_party' => or_null($r['submitting_party']),
                'framework_module' => or_null($r['framework_module']),
                'summary' => $r['summary'],
                'is_public' => $public ? 1 : 0,
                'created_at' => now_utc(),
            ]);
            $n++;
        }
        $pdo->exec('COMMIT');
        return $n;
    } catch (Throwable $ex) {
        $pdo->exec('ROLLBACK');
        throw $ex;
    }
}

/** CSV of the imported rows with their issued numbers, for the person's own register. */
function cdri_import_csv(array $rows): string
{
    $fh = fopen('php://temp', 'r+');
    fwrite($fh, "\xEF\xBB\xBF");
    // A cell that starts with = + - or @ would run as a formula in Excel.
    $safe = fn(string $s) => preg_match('/^[=+\-@]/', $s) ? "'" . $s : $s;
    fputcsv($fh, ['Record ID', 'Title', 'Website number (URN)', 'Event type', 'Event date', 'Shown on website'], ',', '"', '');
    foreach ($rows as $r) {
        $f = cdri_issued_for($r);
        fputcsv($fh, array_map($safe, [$r['record_id'], $r['title'], $f['urn'] ?? 'Not issued', $r['event_type'], $r['event_date'], $f ? ($f['is_public'] ? 'Yes' : 'No') : '']), ',', '"', '');
    }
    rewind($fh);
    return (string)stream_get_contents($fh);
}
