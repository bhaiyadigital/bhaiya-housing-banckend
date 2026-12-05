<?php

/*
 * Company facts for the Organization JSON-LD printed on every public page.
 * The @id, url, logo and image are added in App\Support\Seo from the site address.
 * After editing on the live server run: php artisan config:cache
 */

return [
    'name' => 'Bhaiya Housing Ltd.',
    'legalName' => 'Bhaiya Housing Ltd.',
    'alternateName' => 'Bhaiya Housing',
    'description' => 'Bhaiya Housing Ltd. is a Bangladesh-based real estate developer, established in 2011, creating premium residential and commercial properties. The company blends modern design, sound construction and transparent practices to deliver safe, functional and stylish spaces, with a focus on timely delivery and customer satisfaction.',
    'slogan' => 'Building dreams, creating spaces.',
    'foundingDate' => '2011',
    'foundingLocation' => [
        '@type' => 'Place',
        'name' => 'Dhaka, Bangladesh',
    ],
    'parentOrganization' => [
        '@type' => 'Organization',
        'name' => 'Bhaiya Group of Industries',
        'description' => 'One of Bangladesh\'s most prominent and diversified conglomerates, with a legacy spanning over 50 years and interests in food manufacturing, real estate, insurance and hospitality.',
        'founder' => ['@type' => 'Person', 'name' => 'Alhaj Maksud Ali'],
    ],
    'address' => [
        [
            '@type' => 'PostalAddress',
            'name' => 'Corporate Office',
            'streetAddress' => 'Century Trade Center, House # 23 (Levels 5–8), Road # 17, Banani C/A',
            'addressLocality' => 'Dhaka',
            'addressRegion' => 'Dhaka',
            'postalCode' => '1213',
            'addressCountry' => 'BD',
        ],
        [
            '@type' => 'PostalAddress',
            'name' => 'Head Office',
            'streetAddress' => 'Sandwip Bhaban, 28/A-3 (Level-6), Toynbee Circular Road, Motijheel C/A',
            'addressLocality' => 'Dhaka',
            'addressRegion' => 'Dhaka',
            'postalCode' => '1000',
            'addressCountry' => 'BD',
        ],
        [
            '@type' => 'PostalAddress',
            'name' => 'Chattogram Branch',
            'streetAddress' => 'Akhtaruzzaman Center, 6th Floor, 21/22 Agrabad C/A',
            'addressLocality' => 'Chattogram',
            'addressRegion' => 'Chattogram',
            'addressCountry' => 'BD',
        ],
    ],
    'location' => [
        [
            '@type' => 'Place',
            'name' => 'Bhaiya Housing — Corporate Office',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Century Trade Center, House # 23 (Levels 5–8), Road # 17, Banani C/A',
                'addressLocality' => 'Dhaka',
                'postalCode' => '1213',
                'addressCountry' => 'BD',
            ],
            'telephone' => '+880 1938-886333',
            'hasMap' => 'https://maps.app.goo.gl/LgR8QE79TjrNYRSR6',
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 23.7688503,
                'longitude' => 90.388813,
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '10:00',
                'closes' => '18:00',
            ],
        ],
        [
            '@type' => 'Place',
            'name' => 'Bhaiya Housing — Head Office',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Sandwip Bhaban, 28/A-3 (Level-6), Toynbee Circular Road, Motijheel C/A',
                'addressLocality' => 'Dhaka',
                'postalCode' => '1000',
                'addressCountry' => 'BD',
            ],
            'telephone' => '+880 1938-886333',
            'hasMap' => 'https://maps.app.goo.gl/XhMJ2Tg7AUBtXd5V6',
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 23.731206,
                'longitude' => 90.4160445,
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '10:00',
                'closes' => '18:00',
            ],
        ],
        [
            '@type' => 'Place',
            'name' => 'Bhaiya Housing — Chattogram Branch',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Akhtaruzzaman Center, 6th Floor, 21/22 Agrabad C/A',
                'addressLocality' => 'Chattogram',
                'addressCountry' => 'BD',
            ],
            'telephone' => '+880 1938-886333',
            'hasMap' => 'https://maps.app.goo.gl/BBg4wFL4Df5XeQpz7',
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 22.3272985,
                'longitude' => 91.8125538,
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '10:00',
                'closes' => '18:00',
            ],
        ],
    ],
    'telephone' => '+880 1938-886333',
    'email' => 'info@bhaiyahousing.com',
    'contactPoint' => [
        [
            '@type' => 'ContactPoint',
            'contactType' => 'sales',
            'telephone' => '+880 1938-886333',
            'email' => 'info@bhaiyahousing.com',
            'areaServed' => 'BD',
            'availableLanguage' => ['en', 'bn'],
        ],
        [
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'telephone' => '+880 1938-886333',
            'email' => 'info@bhaiyahousing.com',
            'areaServed' => 'BD',
            'availableLanguage' => ['en', 'bn'],
        ],
    ],
    'sameAs' => ['https://www.facebook.com/bhaiyahousingbd', 'https://www.instagram.com/bhaiyahousingbd', 'https://www.youtube.com/@BhaiyaHousingLimitedBD'],
    'areaServed' => [
        '@type' => 'Country',
        'name' => 'Bangladesh',
    ],
    'knowsAbout' => ['Residential real estate development', 'Commercial real estate development', 'Apartment sales', 'Land development', 'Property management'],
];
