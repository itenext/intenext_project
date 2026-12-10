<?php

return [
    'name'        => 'Intenext Solutions',
    'tagline'     => 'Technology. Creativity. Growth.',
    'positioning' => 'Your Technology Partner for a Digital Future.',
    'statement'   => 'Building Digital Bihar.',
    'established' => 2013,

    'phone'    => env('INTENEXT_PHONE'),
    'email'    => env('INTENEXT_EMAIL'),
    'whatsapp' => env('INTENEXT_WHATSAPP'), // digits only, with country code, e.g. 91XXXXXXXXXX
    'address'  => env('INTENEXT_ADDRESS', 'Patna, Bihar, India'),
    'map_embed' => env('INTENEXT_MAP_EMBED'), // src of the Google Maps "Embed a map" iframe
    'notify_email' => env('INTENEXT_NOTIFY_EMAIL', env('INTENEXT_EMAIL')), // new enquiry alerts go here

    'ga_id' => env('INTENEXT_GA_ID'),                       // Google Analytics 4 measurement ID, e.g. G-XXXXXXXXXX
    'gsc_verification' => env('INTENEXT_GSC_VERIFICATION'), // Search Console "HTML tag" content value
    'geo' => ['lat' => 25.6047518, 'lng' => 85.0872134],    // taken from your Google Maps embed

    'social' => [
        'Facebook'  => env('INTENEXT_FACEBOOK'),
        'Instagram' => env('INTENEXT_INSTAGRAM'),
        'LinkedIn'  => env('INTENEXT_LINKEDIN'),
        'YouTube'   => env('INTENEXT_YOUTUBE'),
    ],

    // Temporary static list. Replaced by the service_categories table in Phase 3.
    'services' => [
        ['name' => 'Software Development',      'slug' => 'software-development'],
        ['name' => 'Website Development',       'slug' => 'website-development'],
        ['name' => 'Digital Marketing',         'slug' => 'digital-marketing'],
        ['name' => 'Branding & Creative Studio', 'slug' => 'branding-creative-studio'],
        ['name' => 'Communication & Automation', 'slug' => 'communication-automation'],
        ['name' => 'E-Governance Solutions',    'slug' => 'e-governance-solutions'],
    ],
];
