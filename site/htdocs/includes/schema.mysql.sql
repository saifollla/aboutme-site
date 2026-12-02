-- MySQL / MariaDB schema (InfinityFree). Run automatically by setup.php,
-- or import manually in phpMyAdmin.

CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('owner','friend') NOT NULL DEFAULT 'friend',
  is_active     TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    DATETIME     NOT NULL,
  last_login_at DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS invites (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  code_hash   CHAR(64)     NOT NULL UNIQUE,
  created_by  INT UNSIGNED NOT NULL,
  created_at  DATETIME     NOT NULL,
  expires_at  DATETIME     NOT NULL,
  used_by     INT UNSIGNED NULL,
  used_at     DATETIME     NULL,
  revoked     TINYINT(1)   NOT NULL DEFAULT 0,
  CONSTRAINT fk_inv_owner FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_inv_user  FOREIGN KEY (used_by)    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  scope        VARCHAR(16)  NOT NULL,
  attempt_key  VARCHAR(64)  NOT NULL,
  ip_hash      CHAR(64)     NOT NULL,
  attempted_at INT UNSIGNED NOT NULL,
  INDEX idx_attempts (scope, attempt_key, ip_hash, attempted_at),
  INDEX idx_attempts_ip (scope, ip_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS photos (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  stored_name VARCHAR(64)  NOT NULL UNIQUE,
  width       SMALLINT UNSIGNED NOT NULL,
  height      SMALLINT UNSIGNED NOT NULL,
  caption_kk  VARCHAR(200) NOT NULL DEFAULT '',
  caption_ru  VARCHAR(200) NOT NULL DEFAULT '',
  caption_en  VARCHAR(200) NOT NULL DEFAULT '',
  alt_kk      VARCHAR(200) NOT NULL,
  alt_ru      VARCHAR(200) NOT NULL,
  alt_en      VARCHAR(200) NOT NULL,
  sort_order  INT          NOT NULL DEFAULT 0,
  uploaded_at DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nickname      VARCHAR(50)   NOT NULL,
  body          TEXT          NOT NULL,
  reply_contact VARCHAR(100)  NULL,
  lang          CHAR(2)       NOT NULL,
  ip_hash       CHAR(64)      NOT NULL,
  created_at    DATETIME      NOT NULL,
  INDEX idx_msg_ip (ip_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
