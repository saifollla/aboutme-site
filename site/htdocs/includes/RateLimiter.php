<?php
declare(strict_types=1);

/**
 * Counts failed attempts per scope (login/register) and blocks for a time window (R-02, AC-08).
 * IP addresses are stored only as salted hashes.
 */
final class RateLimiter
{
    /** Too many failures for this key + IP, or for this IP across all keys? */
    public static function isBlocked(string $scope, string $key, int $max, int $windowSeconds, int $maxPerIp = 20): bool
    {
        $since = time() - $windowSeconds;
        $ip = ip_hash();
        $byKey = (int) Db::value(
            'SELECT COUNT(*) FROM login_attempts WHERE scope = ? AND attempt_key = ? AND ip_hash = ? AND attempted_at > ?',
            [$scope, self::norm($key), $ip, $since]
        );
        if ($byKey >= $max) {
            return true;
        }
        $byIp = (int) Db::value(
            'SELECT COUNT(*) FROM login_attempts WHERE scope = ? AND ip_hash = ? AND attempted_at > ?',
            [$scope, $ip, $since]
        );
        return $byIp >= $maxPerIp;
    }

    public static function hit(string $scope, string $key): void
    {
        Db::exec(
            'INSERT INTO login_attempts (scope, attempt_key, ip_hash, attempted_at) VALUES (?, ?, ?, ?)',
            [$scope, self::norm($key), ip_hash(), time()]
        );
    }

    public static function clear(string $scope, string $key): void
    {
        Db::exec(
            'DELETE FROM login_attempts WHERE scope = ? AND attempt_key = ? AND ip_hash = ?',
            [$scope, self::norm($key), ip_hash()]
        );
    }

    /** Old rows are useless; keep the table small (data minimisation). */
    public static function purge(): void
    {
        Db::exec('DELETE FROM login_attempts WHERE attempted_at < ?', [time() - 86400]);
    }

    private static function norm(string $key): string
    {
        return mb_strtolower(mb_substr($key, 0, 64));
    }
}
