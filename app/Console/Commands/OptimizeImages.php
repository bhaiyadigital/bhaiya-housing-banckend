<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;

/**
 * Creates smaller WebP copies of the large JPG/PNG images used by the content table and points
 * the records at them. Original files are kept, and the old values are written to a backup file.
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
            $this->info('Nothing to optimize.');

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
            $this->warn('Dry run: nothing was changed. Run with --apply to save.');

            return self::SUCCESS;
        }

        $backupFile = storage_path('app/image-paths-backup-' . date('Ymd-His') . '.json');
        file_put_contents($backupFile, json_encode($backup, JSON_PRETTY_PRINT));

        foreach ($changes as $id => $values) {
            Content::query()->whereKey($id)->toBase()->update($values + ['updated_at' => now()]);
        }

        $this->info('Saved. Old paths: ' . $backupFile);

        return self::SUCCESS;
    }

    /** Returns the new relative path, or null when the file should stay as it is. */
    private function convert(string $path, bool $apply): ?string
    {
        if (array_key_exists($path, $this->done)) {
            return $this->done[$path];
        }

        $relative = ltrim($path, '/');
        if (!preg_match('/\.(jpe?g|png)$/i', $relative) || !is_file(public_path($relative))) {
            return $this->done[$path] = null;
        }

        $newRelative = preg_replace('/\.(jpe?g|png)$/i', '', $relative) . '-opt.webp';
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
