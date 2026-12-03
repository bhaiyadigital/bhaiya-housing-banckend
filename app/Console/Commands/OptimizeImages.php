<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;

/**
 * Creates smaller WebP copies of the large images used by the content table and points the records
 * at them, then writes the small card/thumbnail copy of every main image and the phone copy of
 * every project's top photo. Original files are kept, and the old values are written to a backup file.
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
        {--apply : Write the WebP files and update the database (without it nothing changes)}
        {--restore= : Put back the old image paths from a backup file}';

    protected $description = 'Make large content images lighter (WebP, max 1920px)';

    /** @var array<string,string|null> source path => new path (null when it is left alone) */
    private array $done = [];

    private int $before = 0;
    private int $after = 0;

    public function handle(): int
    {
        if ($file = $this->option('restore')) {
            return $this->restore($file);
        }

        // the same command object is reused when called twice in one process
        $this->done = [];
        $this->before = $this->after = 0;

        $apply = (bool) $this->option('apply');
        $backup = [];
        $changes = [];

        foreach (Content::query()->orderBy('id')->get() as $content) {
            $new = [];

            $path = $content->getRawOriginal('img_path');
            if ($path && ($replacement = $this->convert($path, $apply))) {
                $new['img_path'] = $replacement;
            }

            $paths = json_decode((string) $content->getRawOriginal('img_paths'), true);
            if (is_array($paths)) {
                $updated = array_map(
                    fn($p) => is_string($p) ? ($this->convert($p, $apply) ?? $p) : $p,
                    $paths
                );
                if ($updated !== $paths) {
                    $new['img_paths'] = json_encode($updated);
                }
            }

            if ($new) {
                $backup[$content->id] = array_intersect_key($content->getRawOriginal(), $new);
                $changes[$content->id] = $new;
            }
        }

        $count = count(array_filter($this->done));
        if ($count === 0) {
            $this->info('No large images to replace.');
            $this->smallCopies($apply, $changes);
            $this->mobileCopies($apply, $changes);

            return self::SUCCESS;
        }

        $this->info(sprintf(
            '%d images, %.1f MB -> %.1f MB, used by %d records.',
            $count,
            $this->before / 1048576,
            $this->after / 1048576,
            count($changes)
        ));

        if (!$apply) {
            $this->smallCopies(false, $changes);
            $this->mobileCopies(false, $changes);
            $this->warn('Dry run: nothing was changed. Run with --apply to save.');

            return self::SUCCESS;
        }

        $backupFile = storage_path('app/image-paths-backup-' . date('Ymd-His') . '.json');
        file_put_contents($backupFile, json_encode($backup, JSON_PRETTY_PRINT));

        foreach ($changes as $id => $values) {
            Content::query()->whereKey($id)->toBase()->update($values + ['updated_at' => now()]);
        }

        $this->info('Saved. Old paths: ' . $backupFile);
        $this->smallCopies(true, $changes);
        $this->mobileCopies(true, $changes);

        return self::SUCCESS;
    }

    /** Writes (or, in a dry run, counts) the card/thumbnail copies that are still missing. */
    private function smallCopies(bool $apply, array $changes): void
    {
        $count = $bytes = 0;

        foreach (Content::query()->orderBy('id')->get() as $content) {
            $path = ltrim((string) ($changes[$content->id]['img_path'] ?? $content->getRawOriginal('img_path')), '/');
            // in a dry run the replacement does not exist yet, so measure the current file
            if (!$apply) {
                $path = ltrim((string) $content->getRawOriginal('img_path'), '/');
            }

            $small = ImageOptimizer::smallName($path);
            if ($small === $path || !is_file(public_path($path)) || is_file(public_path($small))) {
                continue;
            }

            if ($apply) {
                $written = ImageOptimizer::makeSmall($path);
                $target = public_path($small);
            } else {
                $target = tempnam(sys_get_temp_dir(), 'opt');
                $written = ImageOptimizer::toWebp(public_path($path), $target, ImageOptimizer::SMALL_WIDTH,
                    ImageOptimizer::SMALL_HEIGHT, ImageOptimizer::SMALL_QUALITY, ImageOptimizer::SMALL_MIN_BYTES);
            }

            if ($written) {
                $count++;
                $bytes += filesize($target);
            }
            if (!$apply) {
                @unlink($target);
            }
        }

        $this->info(sprintf('%s%d small card copies %s (%.1f MB).', $apply ? '' : 'Up to ', $count, $apply ? 'written' : 'would be written', $bytes / 1048576));
    }

    /** Writes (or counts) the missing phone copies of the photo at the top of each project page. */
    private function mobileCopies(bool $apply, array $changes): void
    {
        $count = $bytes = 0;

        foreach (Content::query()->where('type', 'project')->orderBy('id')->get() as $content) {
            // in a dry run the replacement does not exist yet, so measure the current file
            $json = $apply ? ($changes[$content->id]['img_paths'] ?? null) : null;
            $paths = json_decode((string) ($json ?? $content->getRawOriginal('img_paths')), true);
            $path = is_array($paths) ? (array_values($paths)[0] ?? null) : null;
            if (!is_string($path) || !is_file(public_path(ltrim($path, '/'))) || ImageOptimizer::mobile($path)) {
                continue;
            }

            $target = $apply ? null : tempnam(sys_get_temp_dir(), 'opt');
            if (ImageOptimizer::makeMobile($path, $target)) {
                $count++;
                $bytes += filesize($target ?? public_path(ImageOptimizer::mobileName(ltrim($path, '/'))));
            }
            if ($target) {
                @unlink($target);
            }
        }

        $this->info(sprintf('%s%d phone copies of project top photos %s (%.1f MB).', $apply ? '' : 'Up to ', $count, $apply ? 'written' : 'would be written', $bytes / 1048576));
    }

    /** Returns the new relative path, or null when the file should stay as it is. */
    private function convert(string $path, bool $apply): ?string
    {
        if (array_key_exists($path, $this->done)) {
            return $this->done[$path];
        }

        $relative = ltrim($path, '/');
        // files made by this tool are left alone, so running it again changes nothing
        if (!preg_match('/\.(jpe?g|jfif|png|webp)$/i', $relative) || preg_match('/-(opt|w\d+|mh\d+)\.webp$/i', $relative)
            || !is_file(public_path($relative))) {
            return $this->done[$path] = null;
        }

        $newRelative = preg_replace('/\.(jpe?g|jfif|png|webp)$/i', '', $relative) . '-opt.webp';
        $target = $apply ? public_path($newRelative) : tempnam(sys_get_temp_dir(), 'opt');

        if (!ImageOptimizer::toWebp(public_path($relative), $target)) {
            if (!$apply) {
                @unlink($target);
            }

            return $this->done[$path] = null;
        }

        $this->before += filesize(public_path($relative));
        $this->after += filesize($target);
        $this->line(sprintf('  %s  %d KB -> %d KB', $relative, filesize(public_path($relative)) / 1024, filesize($target) / 1024));

        if (!$apply) {
            @unlink($target);
        }

        return $this->done[$path] = (str_starts_with($path, '/') ? '/' : '') . $newRelative;
    }

    private function restore(string $file): int
    {
        $backup = is_file($file) ? json_decode(file_get_contents($file), true) : null;
        if (!is_array($backup)) {
            $this->error('Backup file not found or not readable: ' . $file);

            return self::FAILURE;
        }

        foreach ($backup as $id => $values) {
            Content::query()->whereKey($id)->toBase()->update($values);
        }

        $this->info(count($backup) . ' records restored.');

        return self::SUCCESS;
    }
}
