<?php
declare(strict_types=1);

/**
 * Re-encodes uploaded photos with GD. Re-encoding removes ALL metadata (EXIF, GPS location),
 * which protects against accidental location leaks (PE-01). Creates a full image and a thumbnail.
 */
final class PhotoProcessor
{
    public const MAX_BYTES = 8 * 1024 * 1024;
    public const FULL = 1600;
    public const THUMB = 600;

    /** @return array{name:string,width:int,height:int} */
    public static function store(array $file, string $dir): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Upload failed (no file or the file is too big for the server).');
        }
        if ($file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('File is larger than 8 MB.');
        }
        $info = @getimagesize($file['tmp_name']);
        $types = [IMAGETYPE_JPEG => 'jpeg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($types[$info[2]])) {
            throw new RuntimeException('Only JPEG, PNG or WebP images are allowed.');
        }
        if ($info[0] * $info[1] > 40_000_000) {
            throw new RuntimeException('Image resolution is too large.');
        }

        $src = match ($types[$info[2]]) {
            'jpeg' => imagecreatefromjpeg($file['tmp_name']),
            'png'  => imagecreatefrompng($file['tmp_name']),
            'webp' => imagecreatefromwebp($file['tmp_name']),
        };
        if (!$src) {
            throw new RuntimeException('Could not read the image.');
        }
        if ($types[$info[2]] === 'jpeg') {
            $src = self::fixOrientation($src, $file['tmp_name']);
        }

        if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
            throw new RuntimeException('Private storage folder is missing.');
        }
        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'jpg';
        $base = bin2hex(random_bytes(16));

        [$w, $h] = self::save($src, $dir . '/' . $base . '.' . $ext, self::FULL, $useWebp);
        self::save($src, $dir . '/' . $base . '_t.' . $ext, self::THUMB, $useWebp);
        imagedestroy($src);

        return ['name' => $base . '.' . $ext, 'width' => $w, 'height' => $h];
    }

    public static function delete(string $dir, string $name): void
    {
        if (!preg_match('/^[a-f0-9]{32}\.(webp|jpg)$/', $name)) {
            return;
        }
        foreach ([$name, preg_replace('/\.(webp|jpg)$/', '_t.$1', $name)] as $f) {
            if (is_file($dir . '/' . $f)) {
                @unlink($dir . '/' . $f);
            }
        }
    }

    /** @return array{0:int,1:int} */
    private static function save($src, string $path, int $max, bool $webp): array
    {
        $sw = imagesx($src);
        $sh = imagesy($src);
        $scale = min(1, $max / max($sw, $sh));
        $w = max(1, (int) round($sw * $scale));
        $h = max(1, (int) round($sh * $scale));
        $dst = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $sw, $sh);
        $ok = $webp ? imagewebp($dst, $path, 82) : imagejpeg($dst, $path, 85);
        imagedestroy($dst);
        if (!$ok) {
            throw new RuntimeException('Could not save the image.');
        }
        return [$w, $h];
    }

    private static function fixOrientation($img, string $file)
    {
        if (!function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($file);
        $o = (int) ($exif['Orientation'] ?? 1);
        $rotated = match ($o) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => null,
        };
        if ($rotated) {
            imagedestroy($img);
            return $rotated;
        }
        return $img;
    }
}
