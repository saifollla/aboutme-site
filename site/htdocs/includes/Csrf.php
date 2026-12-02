<?php
declare(strict_types=1);

/** Synchronizer-token CSRF protection for every POST form (NFR-05). */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(): bool
    {
        $sent = $_POST['_csrf'] ?? '';
        return is_string($sent) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $sent);
    }

    /** Stop the request if the token is missing or wrong. */
    public static function require(): void
    {
        if (!self::verify()) {
            http_response_code(400);
            exit('Invalid or expired form. Please go back, reload the page and try again.');
        }
    }
}
