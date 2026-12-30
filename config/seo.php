<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Tier-1 Priority City Slugs (Crawl Budget & Indexation Whitelist)
    |--------------------------------------------------------------------------
    | Exact active `cities.slug` values verified from database.
    | Used by PropertyTypeController, CommercialSectorController,
    | SitemapController, GenerateSitemapCommand, and AreaServiceController
    | to concentrate crawl budget and internal link equity on core revenue hubs.
    */
    'dki_jakarta_slugs' => [
        'jakarta-pusat',
        'jakarta-utara',
        'jakarta-barat',
        'jakarta-selatan',
        'jakarta-timur',
    ],

    'bodetabek_slugs' => [
        'bogor',
        'kabupaten-bogor',
        'depok',
        'tangerang',
        'kabupaten-tangerang',
        'tangerang-selatan',
        'bekasi',
        'kabupaten-bekasi',
    ],

    'major_java_and_branch_slugs' => [
        'bandung',
        'semarang',
        'yogyakarta',
        'surakarta',
        'surabaya',
        'bandar-lampung',
        'palembang',
    ],

    'tier1_city_slugs' => [
        // DKI Jakarta (5)
        'jakarta-pusat',
        'jakarta-utara',
        'jakarta-barat',
        'jakarta-selatan',
        'jakarta-timur',

        // Bodetabek (8)
        'bogor',
        'kabupaten-bogor',
        'depok',
        'tangerang',
        'kabupaten-tangerang',
        'tangerang-selatan',
        'bekasi',
        'kabupaten-bekasi',

        // Kota Besar Pulau Jawa & Cabang Aktif (7)
        'bandung',
        'semarang',
        'yogyakarta',
        'surakarta',
        'surabaya',
        'bandar-lampung',
        'palembang',
    ],

    /*
    |--------------------------------------------------------------------------
    | Blog Internal Link Targets (Money Pages: DKI Jakarta + Core Bodetabek)
    |--------------------------------------------------------------------------
    */
    'blog_target_city_slugs' => [
        'jakarta-selatan',
        'jakarta-timur',
        'jakarta-barat',
        'jakarta-pusat',
        'jakarta-utara',
        'tangerang-selatan',
        'bekasi',
        'depok',
    ],

    /*
    |--------------------------------------------------------------------------
    | Centralized Business Entity & Schema Constants
    |--------------------------------------------------------------------------
    */
    'google_maps_cid_url' => 'https://maps.google.com/?cid=16012437648585635749',

    'instagram_profile_url' => 'https://www.instagram.com/rootera_plumbing/',

    'aggregate_rating' => [
        // Set to true ONLY when genuine, visible user reviews match this exact value on the page.
        // Kept false for programmatic city/district/service pages to comply with Google Review Snippet policies.
        'emit_on_home'          => true,
        'emit_on_city_district' => false,
        'rating_value'          => '4.9',
        'review_count'          => '120',
        'best_rating'           => '5',
        'worst_rating'          => '1',
    ],
];
