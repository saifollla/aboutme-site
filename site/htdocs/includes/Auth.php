<?php
declare(strict_types=1);

/**
 * Authentication & authorisation (FR-04, FR-05, FR-08, NFR-05). Threat model: 01_requirements_specification.md §7.
 */
final class Auth
{
    public const IDLE_TIMEOUT = 30 * 60;      // 30 minutes of inactivity
    public const ABSOLUTE_TIMEOUT = 8 * 3600; // 8 hours max
    public const MAX_FAILS = 5;               // per username + IP
    public const FAIL_WINDOW = 15 * 60;       // 15 minutes
    public const USERNAME_RE = '/^[A-Za-z0-9_.]{3,30}$/';
    public const MIN_PASSWORD = 10;
    public const MAX_PASSWORD = 128;

    private static ?array $user = null;
    private static bool $loaded = false;
    private static bool $expired = false;

    /** @return string 'ok' | 'invalid' | 'blocked' */
    public static function attempt(string $username, string $password): string
    {
        if (RateLimiter::isBlocked('login', $username, self::MAX_FAILS, self::FAIL_WINDOW)) {
            return 'blocked';
        }
        $user = Db::one('SELECT * FROM users WHERE username = ?', [$username]);
        // Always run password_verify so response time doesn't reveal whether a username exists.
        $hash = $user['password_hash'] ?? '$2y$10$JoqjW7GG.bsYf5kjs9zDG.7Qs81vT8C7MJAUcwoXXiJf1eYWC5as.';
        $ok = password_verify($password, $hash) && $user !== null && (int) $user['is_active'] === 1;

        if (!$ok) {
            RateLimiter::hit('login', $username);
            return 'invalid';
        }

        RateLimiter::clear('login', $username);
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Db::exec('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        Db::exec('UPDATE users SET last_login_at = ? WHERE id = ?', [date('Y-m-d H:i:s'), $user['id']]);

        session_regenerate_id(true); // prevents session fixation
        $_SESSION['uid'] = (int) $user['id'];
        $_SESSION['login_at'] = time();
        $_SESSION['seen_at'] = time();
        unset($_SESSION['_csrf']);
        self::$user = $user;
        self::$loaded = true;
        return 'ok';
    }

    /** Current user or null. Enforces timeouts and "deactivated" status on every request (AC-10, AC-14). */
    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$user;
        }
        self::$loaded = true;
        if (empty($_SESSION['uid'])) {
            return null;
        }
        $now = time();
        if ($now - (int) ($_SESSION['seen_at'] ?? 0) > self::IDLE_TIMEOUT
            || $now - (int) ($_SESSION['login_at'] ?? 0) > self::ABSOLUTE_TIMEOUT) {
            self::$expired = true;
            self::logout();
            return null;
        }
        $user = Db::one('SELECT id, username, role, is_active FROM users WHERE id = ?', [(int) $_SESSION['uid']]);
        if ($user === null || (int) $user['is_active'] !== 1) {
            self::logout();
            return null;
        }
        $_SESSION['seen_at'] = $now;
        self::$user = $user;
        return $user;
    }

    /** Like user(), but never throws if the database is down (used by the public header). */
    public static function userSafe(): ?array
    {
        if (empty($_SESSION['uid'])) {
            return null;
        }
        try {
            return self::user();
        } catch (Throwable $e) {
            return null;
        }
    }

    public static function isOwner(): bool
    {
        $u = self::userSafe();
        return $u !== null && $u['role'] === 'owner';
    }

    /** For pages: redirect to login. */
    public static function requireLogin(string $next = 'gallery'): array
    {
        $user = self::user();
        if ($user === null) {
            if (self::$expired) {
                flash('notice', 'login.expired');
            }
            redirect(url('/login.php', ['next' => $next]));
        }
        return $user;
    }

    /** For admin pages: 403 for logged-in non-owners (AC-15). */
    public static function requireOwner(): array
    {
        $user = self::requireLogin('admin');
        if ($user['role'] !== 'owner') {
            abort(403, 'error.403.title', 'error.403.text');
        }
        return $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000, 'path' => $p['path'], 'secure' => $p['secure'],
                'httponly' => $p['httponly'], 'samesite' => $p['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        self::$user = null;
    }

    /** @return array<string> list of error translation keys (empty = success) */
    public static function register(string $code, string $username, string $password, string $password2): array
    {
        if (RateLimiter::isBlocked('register', 'any', 10, 3600, 10)) {
            return ['register.err.rate'];
        }
        $errors = [];
        if (!preg_match(self::USERNAME_RE, $username)) {
            $errors['username'] = 'register.err.username';
        }
        if (str_len($password) < self::MIN_PASSWORD || str_len($password) > self::MAX_PASSWORD) {
            $errors['password'] = 'register.err.password';
        } elseif (!hash_equals($password, $password2)) {
            $errors['password2'] = 'register.err.match';
        }
        $invite = Db::one(
            'SELECT id FROM invites WHERE code_hash = ? AND used_by IS NULL AND revoked = 0 AND expires_at > ?',
            [self::hashCode($code), date('Y-m-d H:i:s')]
        );
        if ($invite === null) {
            RateLimiter::hit('register', 'any');
            $errors['code'] = 'register.err.code';
        }
        if ($errors) {
            return $errors;
        }
        if (Db::one('SELECT id FROM users WHERE LOWER(username) = LOWER(?)', [$username])) {
            return ['username' => 'register.err.taken'];
        }

        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            // Consume the invite first; the WHERE makes it single-use even with two parallel requests.
            $used = Db::exec('UPDATE invites SET used_at = ? WHERE id = ? AND used_by IS NULL AND used_at IS NULL', [date('Y-m-d H:i:s'), $invite['id']]);
            if ($used !== 1) {
                $pdo->rollBack();
                return ['code' => 'register.err.code'];
            }
            $uid = Db::insert(
                'INSERT INTO users (username, password_hash, role, is_active, created_at) VALUES (?, ?, ?, 1, ?)',
                [$username, password_hash($password, PASSWORD_DEFAULT), 'friend', date('Y-m-d H:i:s')]
            );
            Db::exec('UPDATE invites SET used_by = ? WHERE id = ?', [$uid, $invite['id']]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        return [];
    }

    /** Invite codes are only stored as SHA-256 hashes; the clear code is shown once. */
    public static function createInvite(int $ownerId): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no 0/O/1/I confusion
        $raw = '';
        for ($i = 0; $i < 20; $i++) {
            $raw .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $code = implode('-', str_split($raw, 5)); // XXXXX-XXXXX-XXXXX-XXXXX
        Db::insert(
            'INSERT INTO invites (code_hash, created_by, created_at, expires_at, revoked) VALUES (?, ?, ?, ?, 0)',
            [self::hashCode($code), $ownerId, date('Y-m-d H:i:s'), date('Y-m-d H:i:s', time() + 7 * 86400)]
        );
        return $code;
    }

    public static function hashCode(string $code): string
    {
        return hash('sha256', strtoupper(str_replace([' ', '-'], '', trim($code))));
    }
}
