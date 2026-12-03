<?php

namespace App\Support;

/**
 * Makes a smaller WebP copy of a large JPG/PNG. The original file is never changed here.
 */
class ImageOptimizer
{
    public const MAX_WIDTH = 1920;
    public const MAX_HEIGHT = 1920;
    public const QUALITY = 82;

    /** Files smaller than this are already light enough. */
    public const MIN_BYTES = 200 * 1024;

    /**
     * @param  string  $source  Absolute path of a JPG or PNG
     * @param  string  $target  Absolute path of the WebP to write
     * @return bool    True only when a smaller WebP was written
     */
    public static function toWebp(string $source, string $target): bool
    {
        if (!function_exists('imagewebp') || !is_file($source) || filesize($source) < self::MIN_BYTES) {
            return false;
        }

        $info = @getimagesize($source);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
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

        $image = $type === IMAGETYPE_PNG ? @imagecreatefrompng($source) : @imagecreatefromjpeg($source);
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

        $scale = min(1, self::MAX_WIDTH / $width, self::MAX_HEIGHT / $height);
        if ($scale < 1) {
            $newWidth = max(1, (int) round($width * $scale));
            $newHeight = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            $image = $resized;
        }

        $written = @imagewebp($image, $target, self::QUALITY);
        clearstatcache(true, $target);

        if (!$written || !is_file($target) || filesize($target) === 0 || filesize($target) >= filesize($source)) {
            @unlink($target);

            return false;
        }

        return true;
    }
}
