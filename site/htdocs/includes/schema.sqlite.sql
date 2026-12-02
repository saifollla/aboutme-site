-- SQLite schema: only for testing on your own computer (same tables as schema.mysql.sql).

CREATE TABLE IF NOT EXISTS users (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  username      TEXT    NOT NULL UNIQUE,
  password_hash TEXT    NOT NULL,
  role          TEXT    NOT NULL DEFAULT 'friend' CHECK (role IN ('owner','friend')),
  is_active     INTEGER NOT NULL DEFAULT 1,
  created_at    TEXT    NOT NULL,
  last_login_at TEXT    NULL
);

CREATE TABLE IF NOT EXISTS invites (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code_hash   TEXT    NOT NULL UNIQUE,
  created_by  INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  created_at  TEXT    NOT NULL,
  expires_at  TEXT    NOT NULL,
  used_by     INTEGER NULL REFERENCES users(id) ON DELETE SET NULL,
  used_at     TEXT    NULL,
  revoked     INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS login_attempts (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  scope        TEXT    NOT NULL,
  attempt_key  TEXT    NOT NULL,
  ip_hash      TEXT    NOT NULL,
  attempted_at INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_attempts ON login_attempts (scope, attempt_key, ip_hash, attempted_at);

CREATE TABLE IF NOT EXISTS photos (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  stored_name TEXT    NOT NULL UNIQUE,
  width       INTEGER NOT NULL,
  height      INTEGER NOT NULL,
  caption_kk  TEXT    NOT NULL DEFAULT '',
  caption_ru  TEXT    NOT NULL DEFAULT '',
  caption_en  TEXT    NOT NULL DEFAULT '',
  alt_kk      TEXT    NOT NULL,
  alt_ru      TEXT    NOT NULL,
  alt_en      TEXT    NOT NULL,
  sort_order  INTEGER NOT NULL DEFAULT 0,
  uploaded_at TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  nickname      TEXT    NOT NULL,
  body          TEXT    NOT NULL,
  reply_contact TEXT    NULL,
  lang          TEXT    NOT NULL,
  ip_hash       TEXT    NOT NULL,
  created_at    TEXT    NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_msg_ip ON messages (ip_hash, created_at);
