<?php
declare(strict_types=1);

/**
 * Database: a single SQLite file kept in a private data folder.
 * No MySQL setup is needed. The file name contains a random part so it cannot be guessed.
 */

/** Folders where the data folder may live, in order of preference. */
function data_dir_candidates(): array
{
    if (CONFIG_DATA_DIR) return [rtrim((string)CONFIG_DATA_DIR, '/\\')];
    return [dirname(ROOT) . '/iaca-data', APP . '/data'];
}

/** The data folder in use, or null before setup. */
function data_dir(bool $refresh = false): ?string
{
    static $dir = false;
    if ($dir !== false && !$refresh) return $dir;
    $dir = null;
    foreach (data_dir_candidates() as $c) {
        if (@is_dir($c) && db_file_in($c)) {
            $dir = $c;
            break;
        }
    }
    return $dir;
}

function db_file_in(string $dir): ?string
{
    $files = glob($dir . '/iaca-*.sqlite') ?: [];
    return $files[0] ?? null;
}

function db_path(): ?string
{
    $d = data_dir();
    return $d ? db_file_in($d) : null;
}

function is_installed(): bool
{
    return db_path() !== null;
}

/** Make a folder private: deny web access even if it ends up inside the website folder. */
function protect_dir(string $dir): void
{
    if (!is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "# Private: never served to visitors\n<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Order allow,deny\n  Deny from all\n</IfModule>\n");
    }
    if (!is_file($dir . '/index.html')) @file_put_contents($dir . '/index.html', '');
}

/**
 * Create the data folder and an empty database. Returns the folder path, or throws
 * with a plain-language message if nothing is writable.
 */
function create_data_store(): string
{
    foreach (data_dir_candidates() as $c) {
        if (!is_dir($c)) @mkdir($c, 0750, true);
        if (is_dir($c) && is_writable($c)) {
            protect_dir($c);
            @mkdir($c . '/sessions', 0700);
            protect_dir($c . '/sessions');
            $file = $c . '/iaca-' . bin2hex(random_bytes(8)) . '.sqlite';
            touch($file);
            @chmod($file, 0640);
            data_dir(true);
            return $c;
        }
    }
    throw new RuntimeException('Could not create a private data folder. In File Manager, make sure the folder "app/data" inside your website can be written to (permissions 755).');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $path = db_path();
    if (!$path) throw new RuntimeException('The site is not set up yet.');
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA busy_timeout = 5000');
    migrate($pdo);
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function rows(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function row(string $sql, array $params = []): ?array
{
    $r = q($sql, $params)->fetch();
    return $r === false ? null : $r;
}

function val(string $sql, array $params = []): mixed
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}

/** Insert a row and return its id. */
function insert(string $table, array $data): int
{
    $cols = array_keys($data);
    $sql = 'INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
    q($sql, array_values($data));
    return (int)db()->lastInsertId();
}

function update(string $table, int $id, array $data): void
{
    $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
    q("UPDATE $table SET $set WHERE id = ?", [...array_values($data), $id]);
}

/** Schema changes, applied once each, in order. Add new steps at the end for future updates. */
function migrations(): array
{
    return [
        1 => <<<SQL
CREATE TABLE IF NOT EXISTS meta (key TEXT PRIMARY KEY, value TEXT);
CREATE TABLE IF NOT EXISTS settings (key TEXT PRIMARY KEY, value TEXT NOT NULL DEFAULT '');

CREATE TABLE IF NOT EXISTS admins (
  id INTEGER PRIMARY KEY,
  email TEXT NOT NULL UNIQUE COLLATE NOCASE,
  password_hash TEXT,
  totp_secret TEXT,
  totp_last_step INTEGER NOT NULL DEFAULT 0,
  session_epoch INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL,
  last_login_at TEXT
);

CREATE TABLE IF NOT EXISTS admin_tokens (
  id INTEGER PRIMARY KEY,
  admin_id INTEGER NOT NULL REFERENCES admins(id) ON DELETE CASCADE,
  token_hash TEXT NOT NULL UNIQUE,
  purpose TEXT NOT NULL,
  expires_at INTEGER NOT NULL,
  used INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS documents (
  id INTEGER PRIMARY KEY,
  code TEXT NOT NULL,
  title TEXT NOT NULL,
  category TEXT NOT NULL,
  summary TEXT,
  version TEXT NOT NULL DEFAULT '1.0',
  issue_date TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'active' CHECK (status IN ('draft','active','superseded','withdrawn')),
  change_note TEXT,
  file_path TEXT,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL,
  UNIQUE (code, version)
);
CREATE INDEX IF NOT EXISTS documents_code_idx ON documents(code);

CREATE TABLE IF NOT EXISTS news (
  id INTEGER PRIMARY KEY,
  slug TEXT NOT NULL UNIQUE,
  title TEXT NOT NULL,
  excerpt TEXT,
  body TEXT NOT NULL DEFAULT '',
  kind TEXT NOT NULL DEFAULT 'News',
  published INTEGER NOT NULL DEFAULT 1,
  published_at TEXT NOT NULL,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS key_dates (
  id INTEGER PRIMARY KEY,
  title TEXT NOT NULL,
  description TEXT,
  kind TEXT NOT NULL DEFAULT 'Milestone',
  starts_on TEXT NOT NULL,
  ends_on TEXT,
  link TEXT,
  published INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS cdri_counters (year INTEGER PRIMARY KEY, last_seq INTEGER NOT NULL DEFAULT 0);

CREATE TABLE IF NOT EXISTS cdri_records (
  id INTEGER PRIMARY KEY,
  urn TEXT NOT NULL UNIQUE,
  event_type TEXT NOT NULL,
  event_date TEXT NOT NULL,
  jurisdiction TEXT,
  submitting_party TEXT,
  framework_module TEXT,
  summary TEXT,
  is_public INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS dap_applications (
  id INTEGER PRIMARY KEY,
  reference TEXT NOT NULL UNIQUE,
  institution TEXT NOT NULL,
  contact_name TEXT NOT NULL,
  email TEXT NOT NULL,
  country TEXT,
  documentation_overview TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'submitted' CHECK (status IN ('submitted','under_review','aligned','not_aligned','withdrawn')),
  reviewer_notes TEXT,
  statement_issued_on TEXT,
  statement_expires_on TEXT,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INTEGER PRIMARY KEY,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  organisation TEXT,
  topic TEXT NOT NULL DEFAULT 'General',
  message TEXT NOT NULL,
  handled INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS advisory_members (
  id INTEGER PRIMARY KEY,
  slug TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  role TEXT,
  affiliation TEXT,
  expertise TEXT,
  country TEXT,
  bio TEXT NOT NULL DEFAULT '',
  photo_path TEXT,
  linkedin_url TEXT,
  sort_order INTEGER NOT NULL DEFAULT 100,
  published INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS pages (
  id INTEGER PRIMARY KEY,
  slug TEXT NOT NULL UNIQUE,
  title TEXT NOT NULL,
  intro TEXT,
  description TEXT,
  body TEXT NOT NULL DEFAULT '',
  show_in_footer INTEGER NOT NULL DEFAULT 1,
  published INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 100,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS rate_hits (key TEXT NOT NULL, at INTEGER NOT NULL);
CREATE INDEX IF NOT EXISTS rate_hits_idx ON rate_hits(key, at);
SQL,
    ];
}

function migrate(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS meta (key TEXT PRIMARY KEY, value TEXT)');
    $current = (int)($pdo->query("SELECT value FROM meta WHERE key = 'schema_version'")->fetchColumn() ?: 0);
    $all = migrations();
    if ($current >= max(array_keys($all))) return;
    foreach ($all as $v => $sql) {
        if ($v <= $current) continue;
        $pdo->beginTransaction();
        try {
            $pdo->exec($sql);
            $pdo->prepare("INSERT OR REPLACE INTO meta (key, value) VALUES ('schema_version', ?)")
                ->execute([(string)$v]);
            if ($v === 1) seed_content($pdo);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}

/** Starting content, taken from the current internationalartcustody.org Revision Log. */
function seed_content(PDO $pdo): void
{
    $now = gmdate('Y-m-d H:i:s');
    $docs = [
        ['CGN-001', 'Intake Documentation Guidance', 'Custody Guidance Note',
            'Reference guidance for recording an artwork at the point of intake: description, medium, dimensions, attribution, visual record, custodian identity, intake date and condition summary.',
            '2026-01-15'],
        ['CGN-002', 'Transfer Protocol Reference', 'Custody Guidance Note',
            'Procedural reference for documenting a transfer of custody: transfer date, condition acknowledgment by the receiving custodian, jurisdiction and transport method.',
            '2026-01-22'],
        ['GOV-001', 'Governance Structure', 'Governance',
            'Describes the consultative advisory structure, role limitations and document control principles of IACA.',
            '2026-02-01'],
    ];
    $st = $pdo->prepare("INSERT OR IGNORE INTO documents (code, title, category, summary, version, issue_date, status, change_note, created_at, updated_at)
        VALUES (?, ?, ?, ?, '1.0', ?, 'active', 'Initial issue.', ?, ?)");
    foreach ($docs as $d) $st->execute([...$d, $now, $now]);
}

// ---------------------------------------------------------------- settings

function setting_defaults(): array
{
    return [
        'site_name' => 'International Art Custody Authority',
        'site_url' => '',
        'contact_email' => 'info@internationalartcustody.org',
        'contact_phone' => '',
        'linkedin_url' => '',
        'notify_email' => '',
        'meta_description' => 'An independent, standards-oriented initiative promoting structured documentation and responsible stewardship of physical artworks across jurisdictions.',
        'ga_id' => '',
        'google_verification' => '',
        'timezone' => 'UTC',
        'require_mfa' => '1',
    ];
}

function setting(string $key): string
{
    static $cache = null;
    if ($key === '__reset') {
        $cache = null;
        return '';
    }
    if ($cache === null) {
        $cache = setting_defaults();
        if (is_installed()) {
            try {
                foreach (rows('SELECT key, value FROM settings') as $r) $cache[$r['key']] = $r['value'];
            } catch (Throwable $e) {
                // fall back to defaults
            }
        }
    }
    return (string)($cache[$key] ?? '');
}

function save_setting(string $key, string $value): void
{
    q('INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)', [$key, $value]);
    setting('__reset');
}
