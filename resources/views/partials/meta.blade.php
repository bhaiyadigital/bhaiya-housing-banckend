@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'image' => null,
    'pageKey' => 'home',
    'record' => null,  // the page's own section record; its meta fields are used when Meta Info has none
    'crumb' => null,   // short name for the breadcrumb (detail pages pass the record title)
    'parent' => null,  // [name, url] of the section above a detail page
    'schemas' => [],   // extra JSON-LD blocks of this page
])

@php
    // other spellings of a slug that an admin is likely to use
    $slugAliases = ['concern' => 'concerns', 'office-locations' => 'office-location'];
    $pageMeta = $allMeta[$pageKey] ?? $allMeta[$slugAliases[$pageKey] ?? $pageKey] ?? null;

    // Per-page defaults, used only when the admin has not set a meta title/description
    // for that page (Contents -> meta_info). Without these, every page without admin
    // meta fell back to the Home title and description (duplicate titles in search results).
    // Titles here have no brand: pageTitle() adds "| Bhaiya Housing Ltd." (or the home format).
    $pageDefaults = [
        'about'            => ['About Us: Real Estate Developer in Dhaka', 'Learn about Bhaiya Housing, part of Bhaiya Group: our mission, vision, leadership and the values behind every home we build.'],
        'projects'         => ['Residential & Commercial Projects in Bangladesh', 'Explore ongoing and upcoming residential and commercial projects by Bhaiya Housing in Dhaka.'],
        'career'           => ['Career: Real Estate Jobs in Dhaka', 'Join the Bhaiya Housing team. See current job openings and apply online.'],
        'blog'             => ['Real Estate Blog Bangladesh: Apartment Guides', 'Read the latest articles, news and real estate insights from Bhaiya Housing.'],
        'blogs'            => ['Real Estate Blog Bangladesh: Apartment Guides', 'Read the latest articles, news and real estate insights from Bhaiya Housing.'],
        'event'            => ['News & Events', 'News, events and announcements from Bhaiya Housing.'],
        'events'           => ['News & Events', 'News, events and announcements from Bhaiya Housing.'],
        'customer'         => ['Contact Us: Buy an Apartment in Dhaka', 'Interested in a Bhaiya Housing apartment? Send us your enquiry and our team will get back to you.'],
        'contact'          => ['Contact Us: Buy an Apartment in Dhaka', 'Interested in a Bhaiya Housing apartment? Send us your enquiry and our team will get back to you.'],
        'landowner'        => ['Landowner Joint Venture in Dhaka', 'Own land? Partner with Bhaiya Housing to turn your property into a landmark development.'],
        'concern'          => ['Bhaiya Group Concerns & Ventures', 'Explore the companies and ventures under the Bhaiya Group umbrella.'],
        'office-locations' => ['Office Locations & Branches', 'Find the Bhaiya Housing head office and corporate office in Dhaka, with address, phone and directions.'],
    ];
    $pageDefault = $pageDefaults[$pageKey] ?? null;
    $isHome = $pageKey === 'home';

    // Admin text may already contain HTML entities (&amp;, &nbsp;) and tags. Decode it once here,
    // otherwise Blade escapes it a second time and "&amp;" shows up literally in search results.
    $plainText = fn($value) => \App\Support\Seo::text($value);

    // order: value passed by the page, Meta Info, the section record, the default above
    $recordTitle = \App\Support\Seo::firstText($record->meta_title ?? null);
    $recordDesc = \App\Support\Seo::firstText($record->meta_description ?? null);

    // a detail page passes its own title and never falls back to the section's title
    $titleCandidates = $title !== null
        ? [$title]
        : [$pageMeta->meta_title ?? null, $recordTitle, $pageDefault[0] ?? null, $setting?->meta_title, $setting?->title];
    $coreTitle = \App\Support\Seo::firstCore($titleCandidates) ?? '';
    $displayTitle = \App\Support\Seo::pageTitle($coreTitle, $isHome);

    $displayDesc = $plainText($description ?? ($pageMeta->meta_description ?? ($recordDesc ?? ($pageDefault[1] ?? ($setting->meta_description ?? 'Building dreams since 1972.')))));
    $displayKeywords = $keywords ?? ($pageMeta->meta_keywords ?? (\App\Support\Seo::firstText($record->meta_keywords ?? null) ?? ($setting->meta_keywords ?? '')));

    // Facebook, WhatsApp and others cannot show an SVG, so those fall back to a 1200x630 picture
    $shareImage = $image && !Str::endsWith(Str::lower($image), '.svg') ? $image : asset('assets/images/og-share.jpg');
    $currentUrl = url()->current();

    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')]
    ];
    if ($pageKey !== 'home') {
        if ($parent) {
            $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $parent[0], 'item' => $parent[1]];
        }
        $crumbNames = [
            'about' => 'About Us', 'projects' => 'Projects', 'career' => 'Career', 'blog' => 'Blog',
            'event' => 'News & Events', 'customer' => 'Contact as Customer', 'landowner' => 'Contact as Landowner',
            'concern' => 'Our Concerns', 'office-locations' => 'Office Locations',
        ];
        $crumbName = $plainText($crumb ?? ($crumbNames[$pageKey] ?? $coreTitle));
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => count($breadcrumbItems) + 1, 'name' => $crumbName, 'item' => $currentUrl];
    }

    $schema = [
        'page' => [
            'title' => $displayTitle,
            'description' => $displayDesc,
            'keywords' => $displayKeywords,
            'canonical' => $currentUrl,
        ],
        'openGraph' => [
            'type' => 'website',
            'title' => $displayTitle,
            'description' => $displayDesc,
            'url' => $currentUrl,
            'site_name' => $setting->title ?? 'Bhaiya Housing',
            'image' => $shareImage,
            'locale' => 'en_US',
        ],
        'twitter' => [
            'card' => 'summary_large_image',
            'title' => $displayTitle,
            'description' => $displayDesc,
            'image' => $shareImage,
        ],
        'breadcrumb' => [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ],
        // the full Organization block is on the home page only; other pages refer to it by @id
        'organization' => $isHome ? \App\Support\Seo::organizationSchema() : null,
    ];

    // every page gets a WebPage; about and contact pages also get their own page type
    $webPageSchemas = [\App\Support\Seo::webPage($displayTitle, $displayDesc, 'WebPage', $isHome)];
    $pageType = match ($pageKey) {
        'about' => 'AboutPage',
        'customer', 'contact', 'landowner' => 'ContactPage',
        default => null,
    };
    if ($pageType) {
        $webPageSchemas[] = \App\Support\Seo::webPage($displayTitle, $displayDesc, $pageType);
    }
@endphp

{{-- HTML Meta Tags --}}
<title>{{ $displayTitle }}</title>
<meta name="description" content="{{ Str::limit($displayDesc, 160) }}">
<meta name="keywords" content="{{ $displayKeywords }}">
<link rel="canonical" href="{{ $schema['page']['canonical'] }}">

{{-- Open Graph / Facebook --}}
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $displayTitle }}">
<meta property="og:description" content="{{ Str::limit($displayDesc, 160) }}">
<meta property="og:url" content="{{ $schema['openGraph']['url'] }}">
<meta property="og:site_name" content="{{ $schema['openGraph']['site_name'] }}">
<meta property="og:image" content="{{ $schema['openGraph']['image'] }}">

{{-- Twitter --}}
<meta name="twitter:card" content="{{ $schema['twitter']['card'] }}">
<meta name="twitter:title" content="{{ $schema['twitter']['title'] }}">
<meta name="twitter:description" content="{{ Str::limit($displayDesc, 160) }}">
<meta name="twitter:image" content="{{ $schema['twitter']['image'] }}">

{{-- JSON-LD Scripts --}}
<script type="application/ld+json">{!! json_encode($schema['breadcrumb'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
@if ($schema['organization'])
    <script type="application/ld+json">{!! \App\Support\Seo::withoutWww(json_encode($schema['organization'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG)) !!}</script>
@endif
@foreach (\App\Support\Seo::mergeSameId(array_filter(array_merge($webPageSchemas, $schemas))) as $block)
    <script type="application/ld+json">{!! \App\Support\Seo::withoutWww(json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE)) !!}</script>
@endforeach
