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
            'hasMap' => 'https://www.google.com/maps/search/Century+Trade+Center+House+23+Levels+5+8+Road+17+Banani+C+A+Dhaka+1213/@23.7688503,90.388813,20928m/data=!3m1!1e3?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D',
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
            'hasMap' => 'https://www.google.com/maps/search/Sandwip+Bhaban+28+A+3+Level+6+Toynbee+Circular+Road+Motijheel+C+A+Dhaka+1000/@23.731206,90.4160445,1308m/data=!3m1!1e3?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D',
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
            'hasMap' => 'https://www.google.com/maps/place/Akhtaruzzaman+Center/@22.3272985,91.8125538,661m/data=!3m2!1e3!4b1!4m6!3m5!1s0x30acd943ee33bfbd:0x8b2a75916c11fdb5!8m2!3d22.3272985!4d91.8125538!16s%2Fg%2F11ff0xk565?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D',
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
        [
            '@type' => 'ContactPoint',
            'contactType' => 'WhatsApp',
            'telephone' => '+880 1938-886333',
            'url' => 'https://wa.me/8801938886333',
            'areaServed' => 'BD',
            'availableLanguage' => ['en', 'bn'],
        ],
    ],
    'sameAs' => ['https://www.facebook.com/bhaiyahousingbd', 'https://www.instagram.com/bhaiyahousingbd', 'https://www.youtube.com/@bhaiyahousingltd.6218', 'https://wa.me/8801938886333'],
    'areaServed' => [
        '@type' => 'Country',
        'name' => 'Bangladesh',
    ],
    'knowsAbout' => ['Residential real estate development', 'Commercial real estate development', 'Apartment sales', 'Land development', 'Property management'],
    'employee' => [
        ['@type' => 'Person', 'name' => 'Maroof Sattar Ali', 'jobTitle' => 'Chairman'],
        ['@type' => 'Person', 'name' => 'Rashedul Islam Rashed', 'jobTitle' => 'Managing Director'],
        ['@type' => 'Person', 'name' => 'M. O. Quashem Rajib', 'jobTitle' => 'Director'],
        ['@type' => 'Person', 'name' => 'Md. Suzaul Hasan', 'jobTitle' => 'Director'],
        ['@type' => 'Person', 'name' => 'Dewan Habibul Hasan', 'jobTitle' => 'Director'],
        ['@type' => 'Person', 'name' => 'Md. Zamal Mahmood Siddiq', 'jobTitle' => 'Director'],
        ['@type' => 'Person', 'name' => 'Kayes Ahmed Salim', 'jobTitle' => 'Director'],
        ['@type' => 'Person', 'name' => 'Chowdhury Mahmud Ali', 'jobTitle' => 'Executive Director'],
        ['@type' => 'Person', 'name' => 'Anwar Shadat Abu Md. Fuad', 'jobTitle' => 'Executive Director'],
        ['@type' => 'Person', 'name' => 'Mohammed Forhad Uddin', 'jobTitle' => 'Deputy Director'],
        ['@type' => 'Person', 'name' => 'T. M. Reza Latif', 'jobTitle' => 'Assistant Director'],
        ['@type' => 'Person', 'name' => 'Md Serajul Haque', 'jobTitle' => 'Advisor'],
        ['@type' => 'Person', 'name' => 'Shamim Khan', 'jobTitle' => 'Project Director'],
        ['@type' => 'Person', 'name' => 'Md. Alamgir Patwary', 'jobTitle' => 'Chief Operating Officer'],
        ['@type' => 'Person', 'name' => 'Engr. Dewan Moshiur Rahman', 'jobTitle' => 'General Manager, Construction & Engineering'],
        ['@type' => 'Person', 'name' => 'Md. Safiqul Islam', 'jobTitle' => 'Senior Deputy General Manager, Accounts & Finance'],
        ['@type' => 'Person', 'name' => 'Md. Amran Hossain Suzon', 'jobTitle' => 'Senior Assistant General Manager, Legal & Logistics'],
        ['@type' => 'Person', 'name' => 'Md. Ariful Islam', 'jobTitle' => 'Senior Manager, Land & Logistics'],
        ['@type' => 'Person', 'name' => 'Md. Faruque Hossain', 'jobTitle' => 'Manager, Logistics'],
        ['@type' => 'Person', 'name' => 'Md. Shohel Rana', 'jobTitle' => 'Assistant Director'],
    ],
    'makesOffer' => [
        [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => 'Residential Property Development',
                'description' => 'Thoughtfully planned apartments and homes built with modern design, sound construction and long-term value.',
            ],
        ],
        [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => 'Commercial Property Development',
                'description' => 'Office and commercial spaces designed with sophistication, functionality and prestige for modern businesses.',
            ],
        ],
    ],
];
