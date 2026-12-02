<?php
declare(strict_types=1);

/**
 * Server-side translation (DD-17). Order of language choice:
 * ?lang= in URL → "lang" cookie → browser Accept-Language → English.
 * Adding a language = adding lang/xx.json and its code to SUPPORTED (NFR-07).
 */
final class I18n
{
    public const SUPPORTED = ['kk', 'ru', 'en'];
    public const FALLBACK = 'en';

    private static string $lang = self::FALLBACK;
    private static array $dict = [];
    private static array $fallbackDict = [];

    public static function init(): void
    {
        $lang = null;
        $fromUrl = $_GET['lang'] ?? null;
        if (is_string($fromUrl) && in_array($fromUrl, self::SUPPORTED, true)) {
            $lang = $fromUrl;
            if (($_COOKIE['lang'] ?? '') !== $lang) {
                setcookie('lang', $lang, [
                    'expires'  => time() + 365 * 24 * 3600,
                    'path'     => '/',
                    'secure'   => is_https(),
                    'httponly' => false,
                    'samesite' => 'Lax',
                ]);
            }
        } elseif (in_array($_COOKIE['lang'] ?? '', self::SUPPORTED, true)) {
            $lang = $_COOKIE['lang'];
        } else {
            $lang = self::fromAcceptLanguage($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
        }
        self::$lang = $lang ?? self::FALLBACK;
        self::$dict = self::load(self::$lang);
        self::$fallbackDict = self::$lang === self::FALLBACK ? self::$dict : self::load(self::FALLBACK);
    }

    private static function fromAcceptLanguage(string $header): ?string
    {
        $best = null;
        $bestQ = 0.0;
        foreach (explode(',', $header) as $part) {
            $bits = explode(';q=', trim($part));
            $code = strtolower(substr(trim($bits[0]), 0, 2));
            $q = isset($bits[1]) ? (float) $bits[1] : 1.0;
            if (in_array($code, self::SUPPORTED, true) && $q > $bestQ) {
                $best = $code;
                $bestQ = $q;
            }
        }
        return $best;
    }

    private static function load(string $lang): array
    {
        $file = APP_ROOT . '/lang/' . $lang . '.json';
        $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        return is_array($data) ? $data : [];
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    public static function raw(string $key)
    {
        if (array_key_exists($key, self::$dict)) {
            return self::$dict[$key];
        }
        if (array_key_exists($key, self::$fallbackDict)) {
            error_log('[i18n] missing key "' . $key . '" in ' . self::$lang);
            return self::$fallbackDict[$key];
        }
        error_log('[i18n] missing key "' . $key . '"');
        return $key;
    }

    public static function t(string $key, array $params = []): string
    {
        $value = self::raw($key);
        if (is_array($value)) {
            $value = $value['other'] ?? reset($value);
        }
        return self::fill((string) $value, $params);
    }

    /** "5 months" with the correct grammatical form for each language. */
    public static function plural(string $key, int $n): string
    {
        $forms = self::raw($key);
        if (!is_array($forms)) {
            return $n . ' ' . $forms;
        }
        $cat = self::pluralCategory($n);
        $word = $forms[$cat] ?? $forms['other'] ?? $forms['many'] ?? reset($forms);
        return $n . ' ' . $word;
    }

    /** CLDR plural rules for integers. Kazakh does not change the noun after numbers. */
    public static function pluralCategory(int $n): string
    {
        switch (self::$lang) {
            case 'ru':
                $m10 = $n % 10;
                $m100 = $n % 100;
                if ($m10 === 1 && $m100 !== 11) {
                    return 'one';
                }
                if ($m10 >= 2 && $m10 <= 4 && ($m100 < 12 || $m100 > 14)) {
                    return 'few';
                }
                return 'many';
            case 'en':
                return $n === 1 ? 'one' : 'other';
            default:
                return 'other';
        }
    }

    private static function fill(string $text, array $params): string
    {
        foreach ($params as $k => $v) {
            $text = str_replace('{' . $k . '}', (string) $v, $text);
        }
        return $text;
    }

    /** Same page, different language (keeps other query parameters). */
    public static function switchUrl(string $lang): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $query = $_GET;
        unset($query['sent']);
        $query['lang'] = $lang;
        return $path . '?' . http_build_query($query);
    }
}
