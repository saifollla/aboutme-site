<?php
declare(strict_types=1);

/**
 * Gatekeeper for private photos (FR-06, AC-09, AC-10, R-01).
 * Files in private_storage have no public URL; they are only streamed here after a session check.
 */
require __DIR__ . '/includes/bootstrap.php';

header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow');

$deny = static function (int $code): void {
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    exit($code === 404 ? 'Not found' : 'Forbidden');
};

try {
    $user = Auth::user();
} catch (Throwable $e) {
    $deny(403);
}
if ($user === null) {
    $deny(403);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    $deny(404);
}
$photo = Db::one('SELECT stored_name FROM photos WHERE id = ?', [$id]);
if (!$photo || !preg_match('/^[a-f0-9]{32}\.(webp|jpg)$/', $photo['stored_name'])) {
    $deny(404);
}

$name = $photo['stored_name'];
if (($_GET['size'] ?? '') === 'thumb') {
    $name = preg_replace('/\.(webp|jpg)$/', '_t.$1', $name);
}
$dir = rtrim((string) config('private_storage'), '/');
$path = $dir . '/' . $name;
if (!is_file($path)) {
    $deny(404);
}

header('Content-Type: ' . (str_ends_with($name, '.webp') ? 'image/webp' : 'image/jpeg'));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline');
readfile($path);
