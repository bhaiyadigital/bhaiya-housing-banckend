@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'image' => null,
    'pageKey' => 'home',
])

@php
    $pageMeta = $allMeta[$pageKey] ?? null;

    // Per-page defaults, used only when the admin has not set a meta title/description
    // for that page (Contents -> meta_info). Without these, every page without admin
    // meta fell back to the Home title and description (duplicate titles in search results).
    $pageDefaults = [
        'about'            => ['About Us | Bhaiya Housing', 'Learn about Bhaiya Housing, part of Bhaiya Group: our mission, vision, leadership and the values behind every home we build.'],
        'projects'         => ['Our Projects | Bhaiya Housing', 'Explore ongoing and upcoming residential and commercial projects by Bhaiya Housing in Dhaka.'],
        'career'           => ['Careers | Bhaiya Housing', 'Join the Bhaiya Housing team. See current job openings and apply online.'],
        'blog'             => ['Blog | Bhaiya Housing', 'Read the latest articles, news and real estate insights from Bhaiya Housing.'],
        'blogs'            => ['Blog | Bhaiya Housing', 'Read the latest articles, news and real estate insights from Bhaiya Housing.'],
        'event'            => ['News & Events | Bhaiya Housing', 'News, events and announcements from Bhaiya Housing.'],
        'events'           => ['News & Events | Bhaiya Housing', 'News, events and announcements from Bhaiya Housing.'],
        'customer'         => ['Contact Us as a Customer | Bhaiya Housing', 'Interested in a Bhaiya Housing apartment? Send us your enquiry and our team will get back to you.'],
        'contact'          => ['Contact Us as a Customer | Bhaiya Housing', 'Interested in a Bhaiya Housing apartment? Send us your enquiry and our team will get back to you.'],
        'landowner'        => ['Contact Us as a Landowner | Bhaiya Housing', 'Own land? Partner with Bhaiya Housing to turn your property into a landmark development.'],
        'concern'          => ['Our Concerns | Bhaiya Group', 'Explore the companies and ventures under the Bhaiya Group umbrella.'],
        'office-locations' => ['Office Locations | Bhaiya Housing', 'Find the Bhaiya Housing head office and corporate office in Dhaka, with address, phone and directions.'],
    ];
    $pageDefault = $pageDefaults[$pageKey] ?? null;

    // Admin text may already contain HTML entities (&amp;, &nbsp;) and tags. Decode it once here,
    // otherwise Blade escapes it a second time and "&amp;" shows up literally in search results.
    $plainText = fn($value) => trim(preg_replace('/[\s\x{00A0}]+/u', ' ',
        html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

    $displayTitle = $title ?? ($pageMeta->meta_title ?? ($pageDefault[0] ?? ($setting->meta_title ?? $setting->title)));

    $displayTitle = $plainText($displayTitle);

    $displayDesc = $plainText($description ?? ($pageMeta->meta_description ?? ($pageDefault[1] ?? ($setting->meta_description ?? 'Building dreams since 1972.'))));
    $displayKeywords = $keywords ?? ($pageMeta->meta_keywords ?? ($setting->meta_keywords ?? ''));

    $shareImage = $image ?? (isset($setting->img_path) ? asset($setting->img_path) : asset('assets/images/logo.png'));
    $socialUrls = isset($socials) ? $socials->pluck('url')->toArray() : [];
    $currentUrl = url()->current();

    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')]
    ];
    if ($pageKey !== 'home') {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $displayTitle, 'item' => $currentUrl];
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
        'organization' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['Organization', 'RealEstateBuilder'],
                    'name' => $setting->title ?? 'Bhaiya Housing Ltd.',
                    'url' => url('/'),
                    'logo' => asset($setting->img_path ?? 'assets/images/logo.png'),
                    'sameAs' => $socialUrls,
                    'founder' => [
                        '@type' => 'Person',
                        'name' => 'Maroof Sattar Ali',
                        'jobTitle' => 'Chairman',
                    ],
                    'parentOrganization' => ['@type' => 'Organization', 'name' => 'Bhaiya Group'],
                    'foundingDate' => '1972',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $plainText($setting->body ?? 'Century Trade Center, Banani'),
                        'addressLocality' => 'Dhaka',
                        'addressCountry' => 'BD',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => $setting->extra ?? '',
                        'contactType' => 'customer service',
                    ],
                ],
            ],
        ],
    ];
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
<script type="application/ld+json">{!! json_encode($schema['organization'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG) !!}</script>
