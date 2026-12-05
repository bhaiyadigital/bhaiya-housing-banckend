<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Titles, descriptions and JSON-LD data for the public pages.
 * Everything is built from what is saved in the content table; a value that is missing is left out.
 */
class Seo
{
    private const BRAND = 'Bhaiya Housing';

    private const LOGO = 'bhaiya_housing_logo.svg';

    /** Admin text may contain tags and HTML entities. */
    public static function text($value): string
    {
        // keep a space where a block ends, otherwise "<p>One</p><p>Two</p>" becomes "OneTwo"
        $value = preg_replace('/<(br|\/p|\/div|\/li|\/h[1-6])\b[^>]*>/i', ' $0', (string) $value);

        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ',
            html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    /** The first value that still has text after cleaning, or null. */
    public static function firstText(...$values): ?string
    {
        foreach ($values as $value) {
            if (self::text($value) !== '') {
                return self::text($value);
            }
        }

        return null;
    }

    /** The admin's meta title as written; otherwise the record title with the brand added. */
    public static function title($record, string $suffix = self::BRAND): string
    {
        if ($custom = self::firstText($record->meta_title)) {
            return $custom;
        }

        $title = self::text($record->title);
        if ($title === '') {
            return $suffix;
        }

        // do not repeat the brand when the title already has it
        return Str::contains($title, 'Bhaiya Housing', true) ? $title : $title . ' | ' . $suffix;
    }

    /** The written description of a project, or a sentence made from its name, type and location. */
    public static function projectDescription($project): string
    {
        if ($written = self::firstText($project->meta_description, $project->body_3, $project->body_4)) {
            return $written;
        }

        $type = Str::lower(self::text($project->short));
        $location = rtrim(self::text($project->location), ' .,');

        return self::text($project->title) . ': '
            . (in_array($type, ['residential', 'commercial'], true) ? $type . ' ' : '')
            . 'project by ' . self::BRAND
            . ($location === '' ? '' : ' at ' . $location) . '.';
    }

    public static function project($project, array $images): array
    {
        $type = Str::lower(self::text($project->short));

        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => $type === 'residential' ? 'ApartmentComplex' : 'Place',
            'name' => self::text($project->title),
            'description' => self::limit(self::projectDescription($project)),
            'url' => url()->current(),
            'image' => array_values(array_unique(array_filter($images))),
            'address' => self::address($project->location),
        ]);
    }

    public static function blogPosting($blog): array
    {
        return self::article('BlogPosting', $blog, $blog->created_at,
            self::firstText($blog->meta_description, $blog->short, $blog->body));
    }

    public static function newsArticle($news): array
    {
        return self::article('NewsArticle', $news, $news->start_date ?: $news->created_at,
            self::firstText($news->meta_description, $news->body));
    }

    /** Google requires a date and a place for an event, so without them nothing is output. */
    public static function event($event, array $images): ?array
    {
        $address = self::address($event->location);
        if (!$event->start_date || !$address) {
            return null;
        }

        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => self::text($event->title),
            'description' => self::limit(self::firstText($event->meta_description, $event->body)),
            'url' => url()->current(),
            'image' => array_values(array_filter($images)),
            // the saved time is local time at the venue, so no time zone is added
            'startDate' => self::date($event->start_date, 'Y-m-d\TH:i'),
            'endDate' => self::date($event->end_date, 'Y-m-d\TH:i'),
            'location' => ['@type' => 'Place', 'name' => self::text($event->location), 'address' => $address],
            'organizer' => self::organization(),
        ]);
    }

    public static function jobPosting($job): array
    {
        $description = self::richText($job->body) ?: self::text($job->short);
        $kind = Str::lower(self::text($job->body_2));
        $employment = null;
        foreach (['full' => 'FULL_TIME', 'part' => 'PART_TIME', 'intern' => 'INTERN', 'contract' => 'CONTRACTOR'] as $word => $value) {
            if (str_contains($kind, $word)) {
                $employment = $value;
                break;
            }
        }
        $place = self::text($job->location);

        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => self::text($job->title),
            'description' => $description,
            'datePosted' => self::date($job->created_at, 'Y-m-d'),
            'employmentType' => $employment,
            'hiringOrganization' => self::organization(),
            'jobLocation' => $place === '' ? null : [
                '@type' => 'Place',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $place, 'addressCountry' => 'BD'],
            ],
            'url' => url()->current(),
        ]);
    }

    /** One LocalBusiness for each office on the office locations page. */
    public static function offices($offices): array
    {
        return $offices->map(fn($office) => self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => self::text($office->title),
            'url' => url()->current(),
            'telephone' => self::text($office->short),
            'address' => self::address($office->location),
            'hasMap' => self::text($office->url),
            'image' => asset(self::LOGO),
            'parentOrganization' => self::organization(),
        ]))->values()->all();
    }

    private static function article(string $type, $record, $published, ?string $description): array
    {
        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => self::text($record->title),
            'description' => self::limit($description),
            'image' => $record->img_path ? [asset($record->img_path)] : null,
            'datePublished' => self::date($published, 'Y-m-d'),
            'dateModified' => self::date($record->updated_at, 'Y-m-d'),
            'mainEntityOfPage' => url()->current(),
            'author' => self::organization(),
            'publisher' => self::organization(),
        ]);
    }

    /** The full company block printed on every public page; the facts are in config/organization.php. */
    public static function organizationSchema(): array
    {
        return array_merge(
            ['@context' => 'https://schema.org'],
            self::organization(),
            ['image' => asset(self::LOGO)],
            config('organization')
        );
    }

    /** Short form used inside other blocks. The shared @id ties it to the full company block. */
    private static function organization(): array
    {
        $home = url('/') . '/';
        $name = config('organization.name');

        return [
            '@type' => 'Organization',
            '@id' => $home . '#organization',
            'name' => $name,
            'url' => $home,
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $home . '#logo',
                'url' => asset(self::LOGO),
                'caption' => $name,
            ],
        ];
    }

    private static function address($location): ?array
    {
        $street = self::text($location);

        return $street === '' ? null : ['@type' => 'PostalAddress', 'streetAddress' => $street, 'addressCountry' => 'BD'];
    }

    /** Keeps paragraphs and lists, which Google allows in a job description, without any attributes. */
    private static function richText($html): string
    {
        $html = strip_tags((string) $html, ['p', 'br', 'ul', 'ol', 'li', 'b', 'strong', 'div']);
        $html = preg_replace('/<(\w+)\b[^>]*?(\/?)>/', '<$1$2>', $html);

        return self::text($html) === '' ? '' : trim($html);
    }

    private static function limit(?string $text): ?string
    {
        return $text === null ? null : Str::limit($text, 300);
    }

    private static function date($value, string $format): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($value)->format($format);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function clean(array $data): array
    {
        return array_filter($data, fn($value) => $value !== null && $value !== '' && $value !== []);
    }
}
