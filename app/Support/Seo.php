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

    /**
     * The page's own title without the brand: the admin's meta title, otherwise the record title.
     * The brand is added by pageTitle(), so the format is the same on every page.
     */
    public static function title($record): string
    {
        return self::firstCore([$record->meta_title ?? null, $record->title ?? null]) ?? '';
    }

    /** The first candidate that still has text once the brand is removed, or null. */
    public static function firstCore(array $values): ?string
    {
        foreach ($values as $value) {
            if (($core = self::stripBrand(self::text($value))) !== '') {
                return $core;
            }
        }

        return null;
    }

    /** Removes "| Bhaiya Housing" style segments and a title that is only the brand. */
    private static function stripBrand(string $title): string
    {
        $parts = array_map('trim', explode('|', $title));
        if (count($parts) > 1) {
            $parts = array_values(array_filter($parts, fn($part) => $part !== '' && !preg_match('/bhaiya\s+housing/i', $part)));
            $title = implode(' | ', $parts);
        }

        return preg_match('/^bhaiya\s+housing(\s+ltd\.?)?$/i', $title) ? '' : $title;
    }

    /**
     * Home: "Bhaiya Housing Ltd. | Real Estate Company in Bangladesh".
     * Every other page: "Residential & Commercial Projects in Bangladesh | Bhaiya Housing Ltd.".
     */
    public static function pageTitle(string $core, bool $home): string
    {
        if ($home) {
            return 'Bhaiya Housing Ltd. | ' . ($core !== '' ? $core : 'Real Estate Company in Bangladesh');
        }

        return $core === '' ? 'Bhaiya Housing Ltd.' : $core . ' | Bhaiya Housing Ltd.';
    }

    /**
     * WebPage block for every public page. $type is WebPage, AboutPage or ContactPage.
     * The home page also names the organization as its main entity.
     */
    public static function webPage(string $name, string $description, string $type = 'WebPage', bool $home = false): array
    {
        $homeUrl = url('/') . '/';

        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => $type,
            '@id' => url()->current() . '#webpage',
            'url' => url()->current(),
            'name' => $name,
            'description' => self::limit($description),
            'isPartOf' => ['@id' => $homeUrl . '#website'],
            'publisher' => ['@id' => $homeUrl . '#organization'],
            'inLanguage' => 'en',
            'mainEntity' => $home ? ['@id' => $homeUrl . '#organization'] : null,
        ]);
    }

    /**
     * Blocks that share an @id describe one entity, so they become one block with all their
     * properties and a list of types, e.g. ["WebPage", "AboutPage"]. When both define a
     * property, the first block's value is kept.
     */
    public static function mergeSameId(array $blocks): array
    {
        $merged = [];
        $index = [];
        foreach ($blocks as $block) {
            $id = $block['@id'] ?? null;
            if ($id === null || !isset($index[$id])) {
                if ($id !== null) {
                    $index[$id] = count($merged);
                }
                $merged[] = $block;
                continue;
            }

            $i = $index[$id];
            $types = array_values(array_unique(array_merge((array) $merged[$i]['@type'], (array) $block['@type'])));
            $merged[$i] = array_merge($block, $merged[$i]);
            $merged[$i]['@type'] = count($types) === 1 ? $types[0] : $types;
        }

        return $merged;
    }

    /** RealEstateListing for a project details page; the project itself is the about entity. */
    public static function realEstateListing($project): array
    {
        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            '@id' => url()->current() . '#listing',
            'url' => url()->current(),
            'name' => self::text($project->title),
            'description' => self::limit(self::projectDescription($project)),
            'about' => ['@id' => url()->current() . '#project'],
            'isPartOf' => ['@id' => url('/') . '/#website'],
        ]);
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
            '@id' => url()->current() . '#project',
            'name' => self::text($project->title),
            'description' => self::limit(self::projectDescription($project)),
            'url' => url()->current(),
            'image' => array_values(array_unique(array_filter($images))),
            'brand' => ['@id' => url('/') . '/#organization'],
            'address' => self::projectAddress($project->location),
            'containsPlace' => self::withoutConflicts(self::units(self::extra($project)['size'] ?? null), $project),
            'amenityFeature' => self::amenities($project),
        ]);
    }

    /** The text of the nearest element before this one that has text; $skip passes over that many. */
    private static function textBefore(\DOMNode $node, int $skip = 0): string
    {
        while ($node = $node->previousSibling) {
            if (($text = self::text($node->textContent)) !== '' && $skip-- === 0) {
                return $text;
            }
        }

        return '';
    }

    private static function extra($record): array
    {
        $extra = $record->extra;
        if (is_string($extra)) {
            $extra = json_decode($extra, true);
        }

        return is_array($extra) ? $extra : [];
    }

    /**
     * Splits a written address such as "..., Banani C/A, Dhaka-1213." into street, city and
     * post code. Only what is written in the address is used.
     */
    private static function addressParts(string $location): array
    {
        $rest = rtrim($location, ' .,');
        $postCode = null;
        if (preg_match('/^(.*[A-Za-z])[\s\-–]+(\d{4})$/u', $rest, $m)) {
            [, $rest, $postCode] = $m;
        }

        $parts = array_map('trim', explode(',', $rest));
        $city = end($parts);
        if ($city === '' || preg_match('/\d/', $city)) {
            $city = null;
        }
        $street = $city !== null && count($parts) > 1 ? implode(', ', array_slice($parts, 0, -1)) : null;

        return [$street, $city, $postCode];
    }

    private static function projectAddress($location): ?array
    {
        if (!$address = self::address($location)) {
            return null;
        }
        [, $city, $postCode] = self::addressParts($address['streetAddress']);

        return self::clean($address + ['addressLocality' => $city, 'postalCode' => $postCode]);
    }

    /**
     * One Accommodation for each line of the project's Size field ("Type A - 1506 sq. ft.").
     * A line without exactly one size (or one from-to range) is left out.
     * The admin has no bedroom field, so no bedroom count is given.
     */
    private static function units($sizes): array
    {
        $units = [];
        foreach ((array) $sizes as $line) {
            $line = self::text($line);
            if (preg_match('/katha|sq\.?\s*m\b|sqm/i', $line)) {
                continue;
            }
            preg_match_all('/(?<![\d.])(\d{1,2},\d{3}|\d{3,5})(?![\d.]\d)/', $line, $m, PREG_OFFSET_CAPTURE);
            $found = $m[1];
            $numbers = array_map(fn($n) => (int) str_replace(',', '', $n[0]), $found);

            if (count($numbers) === 1) {
                $size = ['value' => $numbers[0]];
            } elseif (count($numbers) === 2 && preg_match('/\d\s*(-|–|to)\s*\d/u', $line)) {
                $size = ['minValue' => min($numbers), 'maxValue' => max($numbers)];
            } else {
                continue;
            }

            // the words before the number name the unit type, e.g. "Type A" or "Duplex"
            $label = trim(substr($line, 0, $found[0][1]), " \t-:–");
            $units[] = self::clean([
                '@type' => 'Accommodation',
                'name' => $label,
                'floorSize' => ['@type' => 'QuantitativeValue'] + $size + ['unitCode' => 'FTK'],
            ]);
        }

        return $units;
    }

    /**
     * Drops a size when the project text gives a slightly different figure for it
     * (2,148 in the Size field and 2,128 in the description), as it is not known which is right.
     */
    private static function withoutConflicts(array $units, $project): array
    {
        $text = self::text(implode(' ', [$project->meta_description, $project->body, $project->body_2,
            $project->body_3, $project->body_4]));
        preg_match_all('/(?<![\d.])(\d{1,2},\d{3}|\d{3,5})\s*(?:sq|square)/i', $text, $m);
        $written = array_map(fn($n) => (int) str_replace(',', '', $n), $m[1]);

        $known = [];
        foreach ($units as $unit) {
            array_push($known, ...array_values(array_filter($unit['floorSize'], 'is_int')));
        }
        $others = array_diff($written, $known);

        return array_values(array_filter($units, function ($unit) use ($others) {
            foreach (array_filter($unit['floorSize'], 'is_int') as $size) {
                foreach ($others as $other) {
                    if (abs($other - $size) <= $size * 0.02) {
                        return false;
                    }
                }
            }

            return true;
        }));
    }

    /**
     * Lists in the project text that are introduced as facilities or amenities.
     * Room lists and construction or fitting specifications are not amenities.
     */
    private static function amenities($project): array
    {
        $extra = self::extra($project);
        $html = '';
        foreach (['body' => 'status_body', 'body_2' => 'status_body_2', 'body_4' => 'status_body_4'] as $field => $flag) {
            // a box switched off in the admin is not on the page
            if (($extra[$flag] ?? '1') != '0') {
                $html .= (string) $project->$field;
            }
        }
        if (stripos($html, '<li') === false) {
            return [];
        }

        $document = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $names = [];
        foreach ((new \DOMXPath($document))->query('//ul|//ol') as $list) {
            $heading = self::textBefore($list);
            // a longer sentence may sit between the heading and its list
            if (mb_strlen($heading) > 120) {
                $heading = self::textBefore($list, 1);
            }
            if (mb_strlen($heading) > 120
                || !preg_match('/facilit|amenit/i', $heading)
                || preg_match('/bed ?room|electric|water|construction|material|nearby/i', $heading)) {
                continue;
            }
            foreach ($list->getElementsByTagName('li') as $item) {
                // drop icons in front and punctuation at the end
                $name = rtrim(preg_replace('/^[^\p{L}\p{N}]+/u', '', self::text($item->textContent)), ' .;,');
                if ($name !== '' && mb_strlen($name) <= 100) {
                    $names[mb_strtolower($name)] = $name;
                }
            }
        }

        return array_map(
            fn($name) => ['@type' => 'LocationFeatureSpecification', 'name' => $name, 'value' => true],
            array_values($names)
        );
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
            '@id' => url()->current() . '#event',
            'name' => self::text($event->title),
            'description' => self::limit(self::firstText($event->meta_description, $event->body)),
            'url' => url()->current(),
            'image' => array_map(fn($url) => str_replace(' ', '%20', $url), array_values(array_filter($images))),
            // the saved time is Dhaka time at the venue
            'startDate' => self::dhakaTime($event->start_date),
            'endDate' => self::dhakaTime($event->end_date),
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'eventStatus' => self::isFuture($event->start_date) ? 'https://schema.org/EventScheduled' : null,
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
            '@id' => url()->current() . '#jobposting',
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
        $company = config('organization.name', self::BRAND);

        return $offices->map(function ($office) use ($company) {
            $title = self::text($office->title);
            $location = self::text($office->location);
            [$street, $city, $postCode] = self::addressParts($location);

            return self::clean([
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                '@id' => url('/office-locations') . '#' . Str::slug($title),
                'name' => $company . ' — ' . $title,
                'url' => url()->current(),
                'telephone' => config('organization.telephone') ?: self::text($office->short),
                'address' => $location === '' ? null : self::clean([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $street ?? $location,
                    'addressLocality' => $street === null ? null : $city,
                    'postalCode' => $street === null ? null : $postCode,
                    'addressCountry' => 'BD',
                ]),
                'geo' => self::officeGeo($title),
                'hasMap' => self::text($office->url),
                'image' => asset(self::LOGO),
                'parentOrganization' => ['@type' => 'Organization', '@id' => url('/') . '/#organization'],
            ]);
        })->values()->all();
    }

    /** Coordinates are kept with the company facts and matched by the office name. */
    private static function officeGeo(string $title): ?array
    {
        foreach (config('organization.location', []) as $place) {
            if ($title !== '' && Str::endsWith(Str::lower($place['name']), Str::lower($title))) {
                return $place['geo'] ?? null;
            }
        }

        return null;
    }

    private static function article(string $type, $record, $published, ?string $description): array
    {
        return self::clean([
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => self::text($record->title),
            'description' => self::limit($description),
            // search engines may not read .jfif, so its WebP copy is used when there is one
            'image' => $record->img_path ? [asset(preg_match('/\.jfif$/i', $record->img_path)
                ? ImageOptimizer::small($record->img_path)
                : $record->img_path)] : null,
            'datePublished' => self::date($published, 'Y-m-d'),
            'dateModified' => self::date($record->updated_at, 'Y-m-d'),
            '@id' => url()->current() . '#' . Str::lower($type),
            'mainEntityOfPage' => ['@id' => url()->current() . '#webpage'],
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
            ['@type' => ['Organization', 'RealEstateAgent'], 'image' => asset(self::LOGO)],
            config('organization', [])
        );
    }

    /** Home page only. The site has no search page, so there is no SearchAction. */
    public static function website(): array
    {
        $home = url('/') . '/';

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $home . '#website',
            'url' => $home,
            'name' => self::BRAND,
            'publisher' => ['@id' => $home . '#organization'],
        ];
    }

    /** The entries of a listing page; each item is ['name' => ..., 'url' => ...]. */
    public static function itemList($items): ?array
    {
        $elements = [];
        foreach ($items as $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => count($elements) + 1,
                'name' => self::text($item['name']),
                'url' => url($item['url']),
            ];
        }

        return $elements === [] ? null : [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            '@id' => url()->current() . '#itemlist',
            'itemListElement' => $elements,
        ];
    }

    public static function collectionPage(string $name, $items): ?array
    {
        if (!$list = self::itemList($items)) {
            return null;
        }
        unset($list['@context']);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => url()->current() . '#webpage',
            'name' => $name,
            'url' => url()->current(),
            'mainEntity' => $list,
        ];
    }

    /** JSON-LD never uses the www address, whichever address the visitor came through. */
    public static function withoutWww(string $json): string
    {
        return str_replace('://www.bhaiyahousing.com', '://bhaiyahousing.com', $json);
    }

    /** Short form used inside other blocks. The shared @id ties it to the full company block. */
    private static function organization(): array
    {
        $home = url('/') . '/';
        $name = config('organization.name', self::BRAND);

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

        // "&amp;" becomes "&"; "<" and ">" stay encoded so that text never turns into a tag
        $html = preg_replace_callback('/&#?\w+;/', function ($m) {
            $char = html_entity_decode($m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');

            return $char === '<' || $char === '>' ? $m[0] : str_replace("\u{00A0}", ' ', $char);
        }, $html);

        return self::text($html) === '' ? '' : trim($html);
    }

    private static function dhakaTime($value): ?string
    {
        $local = self::date($value, 'Y-m-d\TH:i:s');

        return $local === null ? null : $local . '+06:00';
    }

    private static function isFuture($value): bool
    {
        $time = self::dhakaTime($value);

        return $time !== null && \Carbon\Carbon::parse($time)->isFuture();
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
