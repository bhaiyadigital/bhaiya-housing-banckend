<?php

namespace App\Support;

/**
 * Makes smaller WebP copies of large JPG/PNG/WebP images. The original file is never changed here.
 */
class ImageOptimizer
{
    public const MAX_WIDTH = 1920;
    public const MAX_HEIGHT = 1920;
    public const QUALITY = 82;

    /** Files smaller than this are already light enough. */
    public const MIN_BYTES = 200 * 1024;

    /** Size of the extra copy used on cards and thumbnails. */
    public const SMALL_WIDTH = 800;
    public const SMALL_HEIGHT = 1000;
    public const SMALL_QUALITY = 78;
    public const SMALL_MIN_BYTES = 60 * 1024;

    /** Where the card/thumbnail copy of an image lives (relative path in, relative path out). */
    public static function smallName(string $path): string
    {
        return preg_replace('/\.(jpe?g|jfif|png|webp)$/i', '-$1-w' . self::SMALL_WIDTH . '.webp', $path);
    }

    /** The card/thumbnail copy when it exists, otherwise the image itself. */
    public static function small(?string $path): string
    {
        $path = ltrim((string) $path, '/');
        $small = self::smallName($path);

        return $small !== $path && is_file(public_path($small)) ? $small : $path;
    }

    /** Writes the card/thumbnail copy of an image under public/. True when one was written. */
    public static function makeSmall(string $path): bool
    {
        $path = ltrim($path, '/');
        $small = self::smallName($path);

        return $small !== $path && self::toWebp(
            public_path($path),
            public_path($small),
            self::SMALL_WIDTH,
            self::SMALL_HEIGHT,
            self::SMALL_QUALITY,
            self::SMALL_MIN_BYTES
        );
    }

    public static function deleteSmall(?string $path): void
    {
        $path = ltrim((string) $path, '/');
        $small = self::smallName($path);
        if ($small !== $path && is_file(public_path($small))) {
            @unlink(public_path($small));
        }
    }

    /**
     * @param  string  $source  Absolute path of a JPG, PNG or WebP
     * @param  string  $target  Absolute path of the WebP to write
     * @return bool    True only when a smaller WebP was written
     */
    public static function toWebp(
        string $source,
        string $target,
        int $maxWidth = self::MAX_WIDTH,
        int $maxHeight = self::MAX_HEIGHT,
        int $quality = self::QUALITY,
        int $minBytes = self::MIN_BYTES
    ): bool {
        if (!function_exists('imagewebp') || $source === $target || !is_file($source) || filesize($source) < $minBytes) {
            return false;
        }

        $info = @getimagesize($source);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return false;
        }
        // GD would keep only the first frame of an animated WebP
        if ($info[2] === IMAGETYPE_WEBP && str_contains((string) file_get_contents($source, false, null, 0, 64), 'ANIM')) {
            return false;
        }

        [$width, $height, $type] = $info;

        // GD keeps the whole picture in memory (about 5 bytes per pixel, twice while resizing).
        // Skip anything that would not fit instead of crashing the upload.
        if ($width * $height > 50_000_000) {
            return false;
        }
        $limit = ini_get('memory_limit');
        if ($limit !== '-1' && ini_parse_quantity($limit) < 512 * 1024 * 1024) {
            @ini_set('memory_limit', '512M');
        }

        $image = match ($type) {
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default => @imagecreatefromjpeg($source),
        };
        if (!$image) {
            return false;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        // Phone photos store their rotation in EXIF, which is lost in the new file.
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0);
                $width = imagesx($image);
                $height = imagesy($image);
            }
        }

        $scale = min(1, $maxWidth / $width, $maxHeight / $height);
        if ($scale < 1) {
            $newWidth = max(1, (int) round($width * $scale));
            $newHeight = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            $image = $resized;
        }

        $written = @imagewebp($image, $target, $quality);
        clearstatcache(true, $target);

        // compressing a WebP again at the same size is only worth it for a clear saving
        $limit = $type === IMAGETYPE_WEBP && $scale >= 1 ? filesize($source) * 0.8 : filesize($source);

        if (!$written || !is_file($target) || filesize($target) === 0 || filesize($target) >= $limit) {
            @unlink($target);

            return false;
        }

        return true;
    }
}
