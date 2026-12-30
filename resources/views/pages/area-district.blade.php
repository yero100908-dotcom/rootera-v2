@extends('layouts.app')

@push('preloads')
    <link rel="preload" as="image" href="{{ $heroImage ?? asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}" type="image/webp" fetchpriority="high">
@endpush

@section('schema-markup')
<?php
$citySlug = (isset($city) && is_object($city) && isset($city->slug)) ? $city->slug : '';
$cityName = (isset($city) && is_object($city)) ? ($city->full_name ?? $city->name ?? 'Kota') : 'Kota';
$cityNameClean = (isset($city) && is_object($city)) ? ($city->name ?? $cityName) : $cityName;

$districtSlug = (isset($district) && is_object($district) && isset($district->slug)) ? $district->slug : '';
$districtName = (isset($district) && is_object($district)) ? ($district->name ?? 'Kecamatan') : 'Kecamatan';

$districtCanonical = url("/jasa-saluran-mampet/{$citySlug}/{$districtSlug}");
$cityPhone = (string) config('rootera.whatsapp_number', '6281385404000');
$cityBranchPhone = $cityPhone;
$cityProvName = (isset($city) && is_object($city) && isset($city->province) && is_object($city->province)) ? ($city->province->name ?? "Indonesia") : "Indonesia";
$isSumselArea = in_array($citySlug, ['palembang', 'banyuasin', 'ogan-ilir'], true)
    || (isset($city->province) && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'));

$districtLat = (isset($district) && !empty($district->latitude)) ? (float)$district->latitude : ((isset($city) && !empty($city->latitude)) ? (float)$city->latitude : -6.3275975);
$districtLng = (isset($district) && !empty($district->longitude)) ? (float)$district->longitude : ((isset($city) && !empty($city->longitude)) ? (float)$city->longitude : 106.8627125);

$hasVerifiedOffice = (bool) ($physicalHub['is_verified_office'] ?? false);
$mapsCidUrl = (string) config('seo.google_maps_cid_url', 'https://maps.google.com/?cid=16012437648585635749');
$instagramUrl = (string) config('seo.instagram_profile_url', 'https://www.instagram.com/rootera_plumbing/');

$districtAddress = $hasVerifiedOffice
  ? [
      "@type" => "PostalAddress",
      "streetAddress" => $physicalHub['street_address'] ?? $city->street_address,
      "addressLocality" => $districtName . ", " . $cityNameClean,
      "addressRegion" => $cityProvName,
      "postalCode" => (isset($district) && !empty($district->postal_code)) ? $district->postal_code : ((isset($city) && !empty($city->postal_code)) ? $city->postal_code : "10000"),
      "addressCountry" => "ID"
    ]
  : [
      "@type" => "PostalAddress",
      "addressLocality" => $districtName . ", " . $cityNameClean,
      "addressRegion" => $cityProvName,
      "addressCountry" => "ID"
    ];

$districtCatalogItems = [
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Pelancaran Pipa Mampet " . $districtName,
          "description" => "Pelancaran saluran pipa tersumbat tanpa bongkar lantai."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Wastafel & Kitchen Sink Mampet " . $districtName,
          "description" => "Pelancaran kerak lemak jenuh dapur tanpa membongkar meja keramik."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Kloset WC & Toilet Tersumbat " . $districtName,
          "description" => "Penanganan WC meluap tersumbat tanpa sedot tinja."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Floor Drain & Got Pembuangan " . $districtName,
          "description" => "Pembersihan rontokan rambut, gumpalan sabun & endapan pasir."
        ]
      ],
];

if (! $isSumselArea) {
    $districtCatalogItems[] = [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Inspeksi Kamera CCTV Pipa " . $districtName,
          "description" => "Pemeriksaan visual internal pipa dengan kamera endoskopi waterproof 1080p."
        ]
    ];
}

$districtBusinessSchema = [
  "@type" => ["Plumber", "LocalBusiness", "EmergencyService"],
  "@id" => $districtCanonical . "#organization",
  "name" => "Rootera Plumbing - Jasa Perbaikan & Tukang Pipa Mampet " . $districtName,
  "alternateName" => ["Rootera " . $districtName, "Jasa Perbaikan Pipa Mampet " . $districtName, "Tukang Pipa Mampet " . $districtName],
  "description" => $seo['description'] ?? "Pusat layanan pelancaran saluran pipa mampet 24 jam di Kecamatan {$districtName}, {$cityNameClean} bergaransi resmi.",
  "url" => $districtCanonical,
  "hasMap" => $mapsCidUrl,
  "sameAs" => [
    $mapsCidUrl,
    $instagramUrl
  ],
  "telephone" => "+" . $cityPhone,
  "logo" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
  "image" => $seo['og_image'] ?? asset('images/JnJ.webp'),
  "paymentAccepted" => "Cash, Transfer Bank, QRIS",
  "parentOrganization" => [
    "@type" => "Organization",
    "name" => "J&J GROUP",
    "url" => url('/')
  ],
  "areaServed" => [
    [
      "@type" => "AdministrativeArea",
      "name" => "Kecamatan " . $districtName,
      "containedInPlace" => [
        "@type" => "City",
        "name" => $cityNameClean
      ]
    ],
    [
      "@type" => "City",
      "name" => $cityNameClean
    ]
  ],
  "openingHoursSpecification" => [
    [
      "@type" => "OpeningHoursSpecification",
      "dayOfWeek" => ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
      "opens" => "00:00",
      "closes" => "23:59"
    ]
  ],
  "geo" => [
    "@type" => "GeoCoordinates",
    "latitude" => $districtLat,
    "longitude" => $districtLng
  ],
  "address" => $districtAddress,
  "hasOfferCatalog" => [
    "@type" => "OfferCatalog",
    "name" => "Katalog Layanan Pipa Mampet Kecamatan " . $districtName,
    "itemListElement" => $districtCatalogItems
  ]
];

$ratingCfg = config('seo.aggregate_rating', []);
if (!empty($ratingCfg['emit_on_city_district'])) {
    $districtBusinessSchema['aggregateRating'] = [
        "@type" => "AggregateRating",
        "ratingValue" => (string) ($ratingCfg['rating_value'] ?? '4.9'),
        "reviewCount" => (string) ($ratingCfg['review_count'] ?? '120'),
        "bestRating" => (string) ($ratingCfg['best_rating'] ?? '5'),
        "worstRating" => (string) ($ratingCfg['worst_rating'] ?? '1'),
    ];
}

$districtBreadcrumbs = [
  "@type" => "BreadcrumbList",
  "@id" => $districtCanonical . "#breadcrumb",
  "itemListElement" => [
    [
      "@type" => "ListItem",
      "position" => 1,
      "name" => "Beranda",
      "item" => url('/')
    ],
    [
      "@type" => "ListItem",
      "position" => 2,
      "name" => "Area Layanan",
      "item" => route('area-layanan')
    ],
    [
      "@type" => "ListItem",
      "position" => 3,
      "name" => $cityNameClean,
      "item" => url("/jasa-saluran-mampet/{$citySlug}")
    ],
    [
      "@type" => "ListItem",
      "position" => 4,
      "name" => "Kecamatan " . $districtName,
      "item" => $districtCanonical
    ]
  ]
];

// Structured FAQ Data: 2 hyper-local district FAQs + 3 relevant DB FAQs (synced between HTML & JSON-LD)
$districtLandmarksRaw = collect($district->landmarks ?? [])
    ->map(fn($lm) => is_array($lm) ? trim((string) ($lm['name'] ?? ($lm['title'] ?? ''))) : trim((string) $lm))
    ->filter()
    ->take(3)
    ->values()
    ->all();
$districtFirstIssue = collect($district->typical_issues ?? [])
    ->filter(fn($it) => !empty($it))
    ->first();
$districtIssueText = is_array($districtFirstIssue)
    ? trim((string) ($districtFirstIssue['issue'] ?? ($districtFirstIssue['title'] ?? '')))
    : trim((string) $districtFirstIssue);
$districtSolutionText = is_array($districtFirstIssue)
    ? trim((string) ($districtFirstIssue['solution'] ?? ($districtFirstIssue['detail'] ?? ($districtFirstIssue['description'] ?? ''))))
    : '';
$districtLandmarkSnippet = !empty($districtLandmarksRaw)
    ? ' termasuk kawasan ' . implode(', ', $districtLandmarksRaw)
    : '';
$hubNameText = isset($physicalHub['name']) ? $physicalHub['name'] : "posko armada {$cityNameClean}";

$hyperLocalFaqAnswer2 = $districtIssueText !== ''
    ? "Di Kecamatan {$districtName}, {$cityNameClean}, keluhan yang paling sering ditangani tim kami adalah: {$districtIssueText}. " . ($districtSolutionText !== '' ? $districtSolutionText : 'Penanganan dilakukan secara mekanis dengan mesin rotary spiral RIDGID dan hydro-jetting tanpa membongkar keramik.')
    : "Di Kecamatan {$districtName}, {$cityNameClean}" . (!empty($district->soil_water_profile) ? ' (' . lcfirst(rtrim((string) $district->soil_water_profile, '.')) . ')' : '') . ", masalah umum meliputi wastafel berlemak, floor drain tersumbat rambut/sabun, serta drainase utama yang lambat surut. Seluruhnya ditangani mekanis tanpa bongkar lantai (bukan sedot WC).";

$hyperLocalFaqs = [
    [
        'question' => "Berapa lama estimasi teknisi tiba di area Kecamatan {$districtName}{$districtLandmarkSnippet}?",
        'answer'   => "Armada teknisi Rootera disiagakan dari {$hubNameText} dengan estimasi kedatangan " . ($district->estimated_arrival ?? '20-35 Menit') . " ke seluruh wilayah Kecamatan {$districtName}, {$cityNameClean}{$districtLandmarkSnippet} setelah konfirmasi jadwal via WhatsApp 24 jam."
    ],
    [
        'question' => "Apa penyebab saluran mampet yang paling sering ditemui di Kecamatan {$districtName}?",
        'answer'   => $hyperLocalFaqAnswer2,
    ],
];

$dbFaqItems = collect($faqs ?? [])
    ->reject(function ($f) use ($isSumselArea) {
        $q = strtolower(strip_tags((string) ($f->question ?? '')));
        $a = strtolower(strip_tags((string) ($f->answer ?? '')));
        if ($isSumselArea && (str_contains($q, 'cctv') || str_contains($q, 'kamera') || str_contains($a, 'cctv') || str_contains($a, 'kamera'))) {
            return true;
        }
        return false;
    })
    ->take(3)
    ->map(fn($f) => [
        'question' => trim(strip_tags((string) $f->question)),
        'answer'   => trim(strip_tags((string) $f->answer)),
    ])
    ->filter(fn($f) => $f['question'] !== '' && $f['answer'] !== '')
    ->values()
    ->all();

$districtFaqs = array_merge($hyperLocalFaqs, $dbFaqItems);

$faqSchemaEntities = [];
foreach ($districtFaqs as $fItem) {
    $faqSchemaEntities[] = [
        "@type" => "Question",
        "name" => strip_tags($fItem['question']),
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => strip_tags($fItem['answer'])
        ]
    ];
}

$districtFaqSchema = [
    "@type" => "FAQPage",
    "@id" => $districtCanonical . "#faq",
    "mainEntity" => $faqSchemaEntities
];

$graphSchema = [
  "@context" => "https://schema.org",
  "@graph" => [
    $districtBusinessSchema,
    $districtBreadcrumbs,
    $districtFaqSchema
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($graphSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

{{-- ========================================================================= --}}
{{-- 1. HERO SECTION (SPLIT MODERN & DISTRICT BADGES)                          --}}
{{-- ========================================================================= --}}
<section class="relative bg-white text-slate-900 pt-24 pb-16 sm:pt-28 sm:pb-20 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-5">
            <x-breadcrumbs :items="[
                ['name' => 'Beranda', 'url' => url('/')],
                ['name' => 'Area Layanan', 'url' => route('area-layanan')],
                ['name' => $cityNameClean, 'url' => url('/jasa-saluran-mampet/' . $citySlug)],
                ['name' => $districtName, 'url' => '']
            ]" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            {{-- Left Column: Copywriting & CTA --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-bold mb-5">
                    <span class="inline-block rounded-full h-2 w-2 bg-emerald-600"></span>
                    <span>Posko Armada Terdekat: Kecamatan {{ $districtName }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight mb-4 text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                    {!! $heroHeadline ?? ("Jasa Perbaikan & Tukang Pipa Mampet <span class='text-emerald-700'>" . $districtName . "</span>, " . $cityNameClean . " — Tanpa Bongkar") !!}
                </h1>

                <p class="text-slate-600 text-sm sm:text-base lg:text-lg leading-relaxed mb-6 max-w-2xl">
                    {!! $heroSubtitle ?? ("Layanan darurat tukang pipa mampet profesional di <strong>Kecamatan " . $districtName . ", " . $cityNameClean . "</strong> di bawah operasional PT Jawa Jaya Group. Mengatasi wastafel buntu, kloset WC, floor drain kamar mandi &amp; got tersumbat <strong>tanpa bongkar lantai</strong> dengan mesin rigid spiral modern (bukan sedot WC).") !!}
                </p>

                {{-- Quick Metrics Bar --}}
                <div class="grid grid-cols-3 gap-3 mb-4 max-w-xl">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <div class="text-base sm:text-xl font-extrabold text-emerald-700 font-['Plus_Jakarta_Sans',sans-serif]">{{ $estimatedArrival ?? ($district->estimated_arrival ?? '20-35 Mnt') }}</div>
                        <div class="text-[10px] sm:text-xs text-slate-600 font-medium">Estimasi Tiba Teknisi</div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <div class="text-base sm:text-xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">Non-Destruktif</div>
                        <div class="text-[10px] sm:text-xs text-slate-600 font-medium">Tanpa Bongkar Lantai</div>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <div class="text-base sm:text-xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">30 Hari</div>
                        <div class="text-[10px] sm:text-xs text-slate-600 font-medium">Garansi Pelancaran</div>
                    </div>
                </div>

                {{-- SXO Emergency Live Trust Strip --}}
                <div class="flex flex-wrap items-center gap-y-2 gap-x-4 mb-8 text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 max-w-xl">
                    <div class="flex items-center gap-1.5 font-medium">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Armada Siaga Posko <strong>{{ $districtName }}</strong></span>
                    </div>
                    <div class="flex items-center gap-1.5 font-medium">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Respon Darurat 24 Jam</span>
                    </div>
                    <div class="flex items-center gap-1.5 font-medium">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Tanpa Bongkar Keramik &amp; Tuntas Baru Bayar</span>
                    </div>
                </div>

                {{-- CTA Group --}}
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3">
                    <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh jasa pelancaran saluran pipa mampet di area Kecamatan ' . $districtName . ', ' . $cityNameClean . '. Bisa panggil teknisi sekarang?') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        <span>Panggil Teknisi {{ $districtName }} (24 Jam)</span>
                    </a>

                    <a href="tel:+{{ $cityBranchPhone }}"
                       class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2 shrink-0" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>Telepon CS</span>
                    </a>

                    <a href="#layanan-terpadu"
                       class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-slate-50 text-slate-800 font-semibold text-xs sm:text-sm px-5 py-3.5 rounded-lg border border-slate-300 transition-colors">
                        <span>Pilihan Layanan &darr;</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: Visual Showcase (Clean Framed Photograph + Architectural Caption) --}}
            <div class="lg:col-span-5 mt-6 lg:mt-0">
                <figure class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                    <img src="{{ $heroImage ?? asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}"
                         alt="Teknisi Rootera Plumbing Kecamatan {{ $districtName }}"
                         width="600"
                         height="440"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async"
                         class="w-full h-[320px] sm:h-[380px] object-cover">
                    <figcaption class="px-4 py-3 bg-white border-t border-slate-200 flex items-center justify-between gap-3 text-xs text-slate-600">
                        <span class="font-semibold text-slate-900">Posko Siaga {{ $districtName }}, {{ $cityNameClean }}</span>
                        <span class="text-slate-500">PT Jawa Jaya Group</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 1.5. GEO DIRECT ANSWER & TABEL PERBANDINGAN METODE                        --}}
{{-- ========================================================================= --}}
<x-method-comparison-table
    :areaName="'Kecamatan ' . $districtName . ', ' . $cityNameClean"
    :estimatedArrival="$estimatedArrival ?? ($district->estimated_arrival ?? '20–35 Menit')"
    :excludeCctv="$isSumselArea"
/>

{{-- ========================================================================= --}}
{{-- 2. KATALOG ALL-IN-ONE LAYANAN TERPADU KECAMATAN                           --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-24 bg-white border-b border-slate-200" id="layanan-terpadu">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-emerald-700 font-bold text-xs tracking-widest uppercase bg-emerald-50 px-3.5 py-1.5 rounded-full border border-emerald-200">LAYANAN ALL-IN-ONE TERPADU</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Solusi Sanitasi &amp; Pipa Mampet di {{ $districtName }}
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Seluruh masalah saluran air hunian, ruko, restoran, &amp; gedung di {{ $districtName }} ditangani tuntas tanpa bongkar lantai.
            </p>
        </div>

        {{-- Grid Kartu Layanan Terpadu --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Kartu 1: Wastafel & Kitchen Sink --}}
            <div class="bg-emerald-50/40 rounded-xl p-6 border-2 border-emerald-600 relative flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-emerald-700">01</span>
                    <span class="bg-emerald-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">Sering Dipesan</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-xl font-['Plus_Jakarta_Sans',sans-serif]">Wastafel &amp; Kitchen Sink</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Pelancaran bekuan lemak jenuh dapur, sisa makanan, dan kerak minyak di leher angsa P-trap tanpa bongkar meja keramik di area {{ $districtName }}.
                    </p>
                    <div class="mt-4 pt-4 border-t border-emerald-200">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-emerald-700 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Wastafel & Kitchen Sink di Kecamatan ' . $districtName . ', ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Kartu 2: Kloset WC & Toilet --}}
            <div class="bg-emerald-50/40 rounded-xl p-6 border-2 border-emerald-600 relative flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-emerald-700">02</span>
                    <span class="bg-slate-900 text-white text-[11px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">Siaga 24 Jam</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-xl font-['Plus_Jakarta_Sans',sans-serif]">Kloset WC &amp; Toilet</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Penanganan WC tersumbat tisu, pembalut, atau benda asing meluap tanpa perlu sedot tinja. Pembersihan leher angsa aman untuk keramik.
                    </p>
                    <div class="mt-4 pt-4 border-t border-emerald-200">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-emerald-700 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Kloset WC & Toilet di Kecamatan ' . $districtName . ', ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Kartu 3: Floor Drain Kamar Mandi --}}
            <div class="bg-white rounded-xl p-6 border border-slate-200 relative flex flex-col justify-between hover:border-emerald-600 transition-colors">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-slate-400">03</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-xl font-['Plus_Jakarta_Sans',sans-serif]">Floor Drain Kamar Mandi</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Evakuasi gumpalan rambut tersangkut, kerak sabun membeku, dan pasir kapur di perangkap bau (odor trap) floor drain kamar mandi.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Floor Drain Kamar Mandi di Kecamatan ' . $districtName . ', ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Kartu 4: Pipa Utama, Got & Talang --}}
            <div class="bg-white rounded-xl p-6 border border-slate-200 relative flex flex-col justify-between hover:border-emerald-600 transition-colors">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-slate-400">04</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-xl font-['Plus_Jakarta_Sans',sans-serif]">Pipa Utama, Got &amp; Talang</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Pembersihan pipa drainase utama, saluran got luar, dan talang atap dari endapan tanah, pasir, daun gugur, dan sampah plastik.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Pipa Utama, Got & Talang di Kecamatan ' . $districtName . ', ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Kartu 5: Inspeksi Kamera CCTV Pipa --}}
            @if(!$isSumselArea)
            <div class="bg-white rounded-xl p-6 border border-slate-200 relative flex flex-col justify-between hover:border-emerald-600 transition-colors">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">Diagnostik Visual</div>
                    <h3 class="font-extrabold text-slate-900 text-xl font-['Plus_Jakarta_Sans',sans-serif]">Inspeksi Kamera CCTV Pipa</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Pemeriksaan visual internal pipa menggunakan kamera endoskopi waterproof 1080p untuk melacak titik pecah, kemiringan pipa, dan sumbatan tersembunyi.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">Laporan Video &amp; Audit Pipa</div>
                        <div class="text-2xl font-extrabold text-slate-900">Deteksi 1080p</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera, saya ingin pesan layanan Inspeksi CCTV Pipa di Kecamatan ' . $districtName . ', ' . $cityNameClean) }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-slate-900 text-white font-bold text-xs rounded-lg text-center hover:bg-emerald-600 transition-colors">
                    Pesan CCTV Pipa
                </a>
            </div>
            @endif

            {{-- Kartu 6: B2B Komersial & Hydro-Jetting --}}
            <div class="bg-slate-900 text-white rounded-xl p-6 border border-slate-800 relative flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Skala Komersial</div>
                    <h3 class="font-extrabold text-white text-xl font-['Plus_Jakarta_Sans',sans-serif]">Hydro-Jetting B2B Industri</h3>
                    <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                        Penyemprotan jet air 300 Bar untuk resto, ruko, hotel, &amp; pabrik di {{ $districtName }}. Dilengkapi fasilitas Faktur Pajak PPN 11%.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-800">
                        <div class="text-xs text-slate-400 font-medium">Komersial &amp; Pabrik</div>
                        <div class="text-2xl font-extrabold text-emerald-400">Hydro-Jetting 300 Bar</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera B2B, saya ingin konsultasi Hydro-Jetting untuk lokasi usaha di Kecamatan ' . $districtName . ', ' . $cityNameClean) }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-emerald-600 text-white font-bold text-xs rounded-lg text-center hover:bg-emerald-700 transition-colors">
                    Konsultasi B2B / Resto
                </a>
            </div>
        </div>

        {{-- Jaminan Teks Mikro --}}
        <div class="mt-10 text-center text-xs sm:text-sm text-slate-600 font-medium bg-slate-50 p-4 rounded-xl border border-slate-200 max-w-2xl mx-auto flex items-center justify-center gap-3 flex-wrap">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Pengerjaan Tanpa Bongkar Keramik
            </span>
            <span class="text-slate-300">&bull;</span>
            <span>Tuntas Baru Bayar</span>
            <span class="text-slate-300">&bull;</span>
            <span>Garansi Resmi 30 Hari</span>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 2.5. PROFIL TEKNIS LOKAL, KONTEN UNIK & CAKUPAN KELURAHAN KECAMATAN       --}}
{{-- ========================================================================= --}}
<?php
    $normalizedLandmarks = collect($district->landmarks ?? [])
        ->map(function ($lm) {
            if (is_array($lm)) {
                return trim((string) ($lm['name'] ?? ($lm['title'] ?? '')));
            }
            return trim((string) $lm);
        })
        ->filter()
        ->values()
        ->all();

    $typicalIssues = collect($district->typical_issues ?? [])
        ->filter(fn($item) => !empty($item))
        ->values()
        ->all();
?>
<section class="py-12 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
            <div class="flex items-center gap-3 mb-4">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                </span>
                <div>
                    <h2 class="font-extrabold text-slate-900 text-lg sm:text-xl font-['Plus_Jakarta_Sans',sans-serif]">
                        Profil Sanitasi &amp; Cakupan Layanan di Kecamatan {{ $districtName }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600">
                        Armada teknisi siaga melayani area rumah tinggal, ruko, apartemen, &amp; kawasan usaha di seluruh Kecamatan {{ $districtName }}, {{ $cityNameClean }}.
                    </p>
                </div>
            </div>

            @if(!empty($district->intro_override))
                <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed mb-4">
                    {!! str_contains($district->intro_override, '<') ? strip_tags($district->intro_override, '<p><br><strong><em><ul><li>') : nl2br(e($district->intro_override)) !!}
                </div>
            @endif

            @if(!empty($areaTechnicalIntro))
                <p class="text-sm sm:text-base text-slate-700 leading-relaxed mb-4">
                    {!! $areaTechnicalIntro !!}
                </p>
            @endif

            @if(!empty($district->soil_water_profile))
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 sm:p-5 mb-5">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-1">
                        Profil Kontur Tanah &amp; Karakter Air {{ $districtName }}
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        {{ $district->soil_water_profile }}
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-slate-100 text-xs text-slate-700 font-medium">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Area Pemukiman Warga</span>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Kompleks Perumahan</span>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Kawasan Ruko &amp; Kuliner</span>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Gedung &amp; Perkantoran</span>
                </div>
            </div>
        </div>

        @if(!empty($typicalIssues))
        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold text-xs uppercase tracking-wider mb-3">
                Kasus Tersumbat Khas di {{ $districtName }}
            </span>
            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                Diagnosa Penyebab Mampet yang Sering Ditangani di {{ $districtName }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($typicalIssues as $item)
                <div class="bg-slate-50 rounded-xl p-4 sm:p-5 border border-slate-200">
                    @if(is_array($item))
                        <h4 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5">
                            {{ $item['issue'] ?? ($item['title'] ?? 'Kendala Saluran Pipa') }}
                        </h4>
                        @if(!empty($item['detail']))
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-2">{{ $item['detail'] }}</p>
                        @endif
                        @if(!empty($item['solution']) || !empty($item['description']))
                            <p class="text-xs sm:text-sm text-emerald-700 font-semibold leading-relaxed">
                                Solusi Rootera: {{ $item['solution'] ?? $item['description'] }}
                            </p>
                        @endif
                    @else
                        <p class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed">{{ $item }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!empty($valueProps) && is_array($valueProps))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($valueProps as $prop)
            <div class="bg-white rounded-xl p-5 border border-slate-200">
                <div class="w-7 h-7 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold flex items-center justify-center mb-3">
                    0{{ $loop->iteration }}
                </div>
                <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    {{ $prop['title'] ?? '' }}
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    {{ $prop['desc'] ?? '' }}
                </p>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@if(!empty($normalizedLandmarks))
    <x-local-micro-mesh
        :locationShort="$locationShort ?? $districtName"
        :locationName="$locationName ?? ($districtName . ', ' . $cityNameClean)"
        :estimatedArrival="$estimatedArrival ?? ($physicalHub['estimated_arrival'] ?? 'Teknisi Siaga Hari Ini')"
        :dispatchHub="$dispatchHub ?? ($physicalHub['name'] ?? 'Pos Hub Armada Utama')"
        :landmarks="$normalizedLandmarks"
        :districtName="$districtName"
        :whatsappNumber="$cityPhone"
    />
@endif

{{-- ========================================================================= --}}
{{-- 2.8. DOKUMENTASI PROYEK & ARTIKEL LOKAL KECAMATAN                         --}}
{{-- ========================================================================= --}}
<div class="bg-slate-100 py-16 border-b border-slate-200">
    <x-media-documentation :relatedArticles="$relatedArticles ?? collect()" :projectShowcases="$projectShowcases ?? collect()" :locationName="$districtName" :excludeCctv="$isSumselArea" />
</div>

{{-- ========================================================================= --}}
{{-- 2.9. TRUST SIGNAL SEKUNDER: POOL ARMADA & TRANSPARANSI HUB FISIK          --}}
{{-- ========================================================================= --}}
@if($city && $city->slug === 'bandar-lampung')
    <x-workshop-posko-bandar-lampung :city="$city" :district="$district" />
@endif

@if(isset($physicalHub))
<section class="py-12 sm:py-16 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-800/80 border border-slate-700 text-white rounded-xl p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3 max-w-3xl">
                    <div class="inline-flex items-center gap-2 bg-slate-900 text-emerald-400 border border-slate-700 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Transparansi Hub Penanggung Jawab Kecamatan {{ $districtName }}</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white font-['Plus_Jakarta_Sans',sans-serif]">
                        {{ $physicalHub['name'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        @if(!empty($physicalHub['is_verified_office']))
                            <strong>Alamat Kantor / Workshop:</strong> {{ $physicalHub['full_address'] }}<br>
                        @else
                            <strong>Area Operasional:</strong> {{ $physicalHub['coverage_region'] }} (Armada Panggilan / Service Area Business)<br>
                        @endif
                        <strong>Radius Siaga Layanan:</strong> Hingga {{ $physicalHub['radius_km'] }} KM (Cakupan: {{ $physicalHub['coverage_region'] }})
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs text-slate-300 font-semibold">
                        <span>Estimasi Waktu Tempuh Armada:</span>
                        <span class="bg-slate-900 border border-slate-700 text-emerald-400 px-2.5 py-0.5 rounded font-bold">
                            {{ $physicalHub['estimated_arrival'] }} ke area {{ $physicalHub['target_location'] }}
                        </span>
                    </div>

                    {{-- Khusus Wilayah Jabodetabek: Wajib mencantumkan keterangan Kantor Pusat Operasional Cijantung --}}
                    @if(!empty($physicalHub['is_jabodetabek']))
                    <div class="mt-4 pt-3.5 border-t border-slate-700 flex flex-col sm:flex-row items-start sm:items-center gap-2 text-xs text-slate-300">
                        <div class="inline-flex items-center gap-1.5 font-bold text-emerald-400 shrink-0">
                            <span>Kantor Pusat Operasional:</span>
                        </div>
                        <div class="text-slate-300 leading-normal">
                            Cijantung, Pasar Rebo, Jakarta Timur <span class="text-slate-400 text-[11px]">(Gg. Mawar No.6B.1, Cijantung, Pasar Rebo, Jakarta Timur, DKI Jakarta 13770)</span>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="shrink-0 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $physicalHub['telephone']) }}?text={{ urlencode('Halo Rootera, saya butuh layanan teknisi di area Kecamatan ' . $districtName . ' disiagakan dari ' . $physicalHub['name']) }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-lg transition-colors text-center flex items-center justify-center gap-2">
                        Panggil Armada WA (24 Jam) &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ========================================================================= --}}
{{-- 3. SEKSI MULTI-SEKTOR PROPERTI                                         --}}
{{-- ========================================================================= --}}
<x-multi-sector-grid :locationName="$districtName" :whatsappNumber="$cityPhone" />

{{-- ========================================================================= --}}
{{-- 4. KEUNGGULAN UTAMA                                                       --}}
{{-- ========================================================================= --}}
<section class="py-12 sm:py-20 bg-[#F8FAFC] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs tracking-widest uppercase border border-emerald-200 mb-2.5">
                STANDAR KERJA PROFESIONAL
            </span>
            <h2 class="text-xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Mengapa Warga Kecamatan {{ $districtName }} Memilih Rootera?
            </h2>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4 md:gap-6">
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="inline-block font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded mb-3">01</span>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1">Tanpa Bongkar Keramik</h3>
                    <p class="text-xs text-slate-600">Kabel spiral Ridgid fleksibel menembus belokan pipa tanpa merusak ubin.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="inline-block font-mono text-xs font-bold text-slate-700 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded mb-3">02</span>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1">Garansi 30 Hari</h3>
                    <p class="text-xs text-slate-600">Jaminan tuntas. Jika mampet berulang pada titik sama, teknisi servis gratis.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="inline-block font-mono text-xs font-bold text-slate-700 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded mb-3">03</span>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1">Respon Cepat {{ $districtName }}</h3>
                    <p class="text-xs text-slate-600">Tim posko terdekat menjadwalkan kedatangan 24 jam nonstop ke lokasi Anda.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <span class="inline-block font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded mb-3">04</span>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1">0% Kimia Korosif</h3>
                    <p class="text-xs text-slate-600">Tanpa soda api keras yang dapat melunakkan dan merusak sambungan pipa PVC.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 5. BENTO GRID PERALATAN INDUSTRIAL                                        --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-20 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-emerald-400 font-bold text-xs tracking-widest uppercase bg-slate-800 px-3.5 py-1.5 rounded-full border border-slate-700">TEKNOLOGI MODERN</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Mesin Spesialis Pelancar Pipa di {{ $districtName }}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-slate-800/70 border border-slate-700 p-7 rounded-xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold bg-emerald-600 text-white px-3 py-1 rounded-full uppercase">Hydro-Jetting 300 Bar</span>
                    <h3 class="text-2xl font-extrabold text-white mt-4 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Penyemprotan Air Bertekanan Ultra-Tinggi</h3>
                    <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">Rontokkan kerak lemak membatu, endapan semen, dan lumpur pekat tanpa merusak dinding pipa PVC.</p>
                </div>
            </div>
            <div class="bg-slate-800/70 border border-slate-700 p-6 rounded-xl flex flex-col justify-between">
                <div>
                    <span class="inline-block text-[11px] font-bold text-emerald-400 bg-slate-900 border border-slate-700 px-2.5 py-1 rounded uppercase mb-3">Rotary Cable</span>
                    <h3 class="font-extrabold text-white text-lg mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">Mesin Cable Ridgid USA</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">Kabel spiral baja berputar cepat menghancurkan gumpalan rambut &amp; kain tersumbat.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 6. FAQ ACCORDION & EMERGENCY CTA                                          --}}
{{-- ========================================================================= --}}
<section class="py-16 bg-white border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
            <span class="text-emerald-700 font-bold text-xs tracking-widest uppercase bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">FAQ KECAMATAN {{ strtoupper($districtName) }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2 font-['Plus_Jakarta_Sans',sans-serif]">Pertanyaan Sering Diajukan</h2>
        </div>

        <div class="space-y-4">
            @foreach($districtFaqs as $dfaq)
            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                <h3 class="font-bold text-slate-900 text-base mb-2">{{ $dfaq['question'] }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $dfaq['answer'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 7. CAKUPAN KECAMATAN SEKITAR (INTERLINKING SPOKE MESH / BOTTOM NAVIGATION) --}}
{{-- ========================================================================= --}}
@if(isset($siblingDistricts) && count($siblingDistricts) > 0)
<section class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-8">
            <span class="text-emerald-700 font-bold text-xs tracking-widest uppercase bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">JARINGAN POSKO TERDEKAT</span>
            <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 mt-2 font-['Plus_Jakarta_Sans',sans-serif]">
                Area Kecamatan Tetangga di {{ $cityNameClean }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Armada teknisi Rootera (PT Jawa Jaya Group) juga siaga melayani kecamatan sekitar:</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
            @foreach($siblingDistricts as $sDist)
            <a href="{{ url('/jasa-saluran-mampet/' . $citySlug . '/' . $sDist->slug) }}"
               class="bg-white hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-slate-800 font-semibold text-xs p-3 rounded-lg border border-slate-200 text-center transition-colors truncate">
                {{ $sDist->name }}
            </a>
            @endforeach
        </div>

        <div class="mt-6 text-center">
            <a href="{{ url('/jasa-saluran-mampet/' . $citySlug) }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                &larr; Lihat Semua Kecamatan di {{ $cityNameClean }}
            </a>
        </div>
    </div>
</section>
@endif

@endsection
