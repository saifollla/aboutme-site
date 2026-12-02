<?php
declare(strict_types=1);

/** Escape for HTML output (XSS protection, R-04). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Translate a key into the current language; {placeholders} are replaced and escaped by the caller. */
function t(string $key, array $params = []): string
{
    return I18n::t($key, $params);
}

/** Translate and escape in one go. */
function te(string $key, array $params = []): string
{
    return e(I18n::t($key, $params));
}

function owner_name(): string
{
    $names = config('owner_name', []);
    return $names[I18n::lang()] ?? ($names['en'] ?? 'Me');
}

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        return true;
    }
    return (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

/** Build an internal URL that keeps the current language in the query (?lang=xx). */
function url(string $path, array $query = []): string
{
    $query = array_merge(['lang' => I18n::lang()], $query);
    $fragment = '';
    if (($pos = strpos($path, '#')) !== false) {
        $fragment = substr($path, $pos);
        $path = substr($path, 0, $pos);
    }
    return $path . '?' . http_build_query($query) . $fragment;
}

function redirect(string $location, int $status = 303): void
{
    header('Location: ' . $location, true, $status);
    exit;
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/** IPs are never stored in clear text (NFR-04): salted SHA-256. */
function ip_hash(): string
{
    return hash('sha256', config('ip_salt', '') . '|' . client_ip());
}

function send_security_headers(): void
{
    $csp = implode('; ', [
        "default-src 'self'",
        "img-src 'self' data:",
        "style-src 'self'",
        "script-src 'self'",
        "font-src 'self'",
        "connect-src 'self'",
        "frame-src https://open.spotify.com",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ]);
    header('Content-Security-Policy: ' . $csp);
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: DENY');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

/** Private pages must never be cached (AC-10: Back button after logout). */
function no_store(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate, private');
    header('Pragma: no-cache');
    header('Expires: 0');
}

/* ---------- Flash messages and old form input (Post/Redirect/Get) ---------- */

function flash(string $key, $value = null)
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $v = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $v;
}

function str_len(string $s): int
{
    return mb_strlen($s, 'UTF-8');
}

/** Trimmed POST string, normalised line endings. */
function post_str(string $key): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) {
        return '';
    }
    return trim(str_replace("\r\n", "\n", $v));
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Render an inline SVG icon from the sprite in partials/icons.php. */
function icon(string $name, string $class = 'icon'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"></use></svg>';
}

/** Only allow redirects back to our own pages (prevents open redirect). */
function safe_next(?string $next): string
{
    $allowed = ['gallery' => '/gallery.php', 'admin' => '/admin/'];
    return $allowed[$next ?? ''] ?? '/gallery.php';
}

function abort(int $status, string $titleKey, string $textKey = ''): void
{
    http_response_code($status);
    $pageTitle = t($titleKey);
    $errorTitle = $titleKey;
    $errorText = $textKey;
    require APP_ROOT . '/partials/error_page.php';
    exit;
}

function site_url(): string
{
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? '');
    return (is_https() ? 'https://' : 'http://') . $host;
}

/** Return an asset URL with a cache-busting version (file modification time). */
function asset(string $path): string
{
    $file = APP_ROOT . '/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return '/' . ltrim($path, '/') . '?v=' . $v;
}
