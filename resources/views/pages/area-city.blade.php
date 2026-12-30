@extends('layouts.app')

@push('preloads')
    <link rel="preload" as="image" href="{{ $heroImage ?? asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}" type="image/webp" fetchpriority="high">
@endpush

@section('schema-markup')
<?php
$citySlug = (isset($city) && is_object($city) && isset($city->slug)) ? $city->slug : '';
$cityName = (isset($city) && is_object($city)) ? ($city->full_name ?? $city->name ?? 'Kota') : 'Kota';
$cityNameClean = (isset($city) && is_object($city)) ? ($city->name ?? $cityName) : $cityName;
$cityCanonical = url("/jasa-saluran-mampet/{$citySlug}");
$cityPhone = (string) config('rootera.whatsapp_number', '6281385404000');
$cityBranchPhone = $cityPhone;
$cityProvName = (isset($city) && is_object($city) && isset($city->province) && is_object($city->province)) ? ($city->province->name ?? "Indonesia") : "Indonesia";

$isLampungArea = ($citySlug === 'bandar-lampung' || (isset($city->province) && str_contains(strtolower($city->province->slug ?? ''), 'lampung')));
$isSemarangArea = ($citySlug === 'semarang' || (isset($city->province) && str_contains(strtolower($city->province->slug ?? ''), 'jawa-tengah')));
$isSumselArea = in_array($citySlug, ['palembang', 'banyuasin', 'ogan-ilir'], true)
    || (isset($city->province) && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'));

// City-specific fallback coordinate & address matrix for regional precision
$knownCityFallbacks = [
    'bandar-lampung' => [
        'street' => 'Jl. Danau Towuti No. 9',
        'locality' => 'Kedaton, Kota Bandar Lampung',
        'postal' => '35148',
        'lat' => -5.388639,
        'lng' => 105.265417,
    ],
    'semarang' => [
        'street' => 'Jl. Simpang Lima No. 1',
        'locality' => 'Semarang Tengah, Kota Semarang',
        'postal' => '50134',
        'lat' => -6.9902958,
        'lng' => 110.4227318,
    ],
    'surakarta' => [
        'street' => 'Jl. Slamet Riyadi',
        'locality' => 'Banjarsari, Kota Surakarta',
        'postal' => '57131',
        'lat' => -7.5666,
        'lng' => 110.8167,
    ],
    'surabaya' => [
        'street' => 'Jl. Pemuda',
        'locality' => 'Genteng, Kota Surabaya',
        'postal' => '60271',
        'lat' => -7.2575,
        'lng' => 112.7521,
    ],
    'bandung' => [
        'street' => 'Jl. Asia Afrika',
        'locality' => 'Sumur Bandung, Kota Bandung',
        'postal' => '40111',
        'lat' => -6.9175,
        'lng' => 107.6191,
    ],
    'yogyakarta' => [
        'street' => 'Jl. Malioboro',
        'locality' => 'Gedongtengen, Kota Yogyakarta',
        'postal' => '55271',
        'lat' => -7.7956,
        'lng' => 110.3695,
    ],
];

if (isset($knownCityFallbacks[$citySlug])) {
    $fallbackStreet = $knownCityFallbacks[$citySlug]['street'];
    $fallbackLocality = $knownCityFallbacks[$citySlug]['locality'];
    $fallbackPostal = $knownCityFallbacks[$citySlug]['postal'];
    $fallbackLat = $knownCityFallbacks[$citySlug]['lat'];
    $fallbackLng = $knownCityFallbacks[$citySlug]['lng'];
} else {
    $fallbackStreet = "Pusat Layanan Rootera " . $cityNameClean;
    $fallbackLocality = $cityNameClean . ", " . $cityProvName;
    $fallbackPostal = "10000";
    $fallbackLat = (isset($city) && !empty($city->latitude)) ? (float)$city->latitude : -6.3275975;
    $fallbackLng = (isset($city) && !empty($city->longitude)) ? (float)$city->longitude : 106.8627125;
}

$hasVerifiedOffice = (bool) ($physicalHub['is_verified_office'] ?? false);
$mapsCidUrl = (string) config('seo.google_maps_cid_url', 'https://maps.google.com/?cid=16012437648585635749');
$instagramUrl = (string) config('seo.instagram_profile_url', 'https://www.instagram.com/rootera_plumbing/');

$cityAddress = $hasVerifiedOffice
  ? [
      "@type" => "PostalAddress",
      "streetAddress" => $physicalHub['street_address'] ?? ((isset($city) && !empty($city->street_address)) ? $city->street_address : $fallbackStreet),
      "addressLocality" => (isset($city) && !empty($city->district_locality)) ? $city->district_locality : $fallbackLocality,
      "addressRegion" => $cityProvName,
      "postalCode" => (isset($city) && !empty($city->postal_code)) ? $city->postal_code : $fallbackPostal,
      "addressCountry" => "ID"
    ]
  : [
      "@type" => "PostalAddress",
      "addressLocality" => $cityNameClean,
      "addressRegion" => $cityProvName,
      "addressCountry" => "ID"
    ];

$areaServedList = [
  [
    "@type" => "City",
    "name" => $cityNameClean
  ]
];
if (isset($city) && is_object($city) && isset($city->districts) && count($city->districts) > 0) {
  foreach ($city->districts as $dst) {
    $areaServedList[] = [
      "@type" => "AdministrativeArea",
      "name" => "Kecamatan " . $dst->name,
      "containedInPlace" => [
        "@type" => "City",
        "name" => $cityNameClean
      ]
    ];
  }
}

$cityCatalogItems = [
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Pelancaran Pipa Mampet " . $cityNameClean,
          "description" => "Pelancaran pipa mampet tanpa bongkar keramik."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Wastafel & Kitchen Sink Mampet " . $cityNameClean,
          "description" => "Pelancaran kerak lemak jenuh dapur tanpa membongkar meja keramik."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Kloset WC & Toilet Tersumbat " . $cityNameClean,
          "description" => "Penanganan WC meluap tersumbat tanpa sedot tinja."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Floor Drain Kamar Mandi " . $cityNameClean,
          "description" => "Pembersihan rontokan rambut, gumpalan sabun & endapan pasir ubin."
        ]
      ],
      [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Pelancaran Pipa Utama, Got & Talang Air " . $cityNameClean,
          "description" => "Pembersihan pipa pembuangan utama, saluran got luar, serta talang air atap tanpa bongkar saluran."
        ]
      ],
];

if (! $isSumselArea) {
    $cityCatalogItems[] = [
        "@type" => "Offer",
        "availability" => "https://schema.org/InStock",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Jasa Inspeksi Kamera CCTV Pipa " . $cityNameClean,
          "description" => "Pemeriksaan visual internal pipa dengan kamera endoskopi waterproof 1080p."
        ]
    ];
}

$cityBusinessSchema = [
  "@type" => ["Plumber", "LocalBusiness", "EmergencyService"],
  "@id" => $cityCanonical . "#organization",
  "name" => "Rootera Plumbing - Jasa Perbaikan & Tukang Pipa Mampet " . $cityNameClean,
  "alternateName" => ["Rootera " . $cityNameClean, "Jasa Perbaikan Pipa Mampet " . $cityNameClean, "Tukang Pipa Mampet " . $cityNameClean],
  "description" => $seo['description'] ?? "Pusat layanan perbaikan saluran pipa mampet 24 jam di {$cityNameClean} bergaransi resmi tanpa bongkar.",
  "url" => $cityCanonical,
  "hasMap" => $mapsCidUrl,
  "sameAs" => [
    $mapsCidUrl,
    $instagramUrl
  ],
  "telephone" => "+" . $cityBranchPhone,
  "logo" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
  "image" => $seo['og_image'] ?? asset('images/JnJ.webp'),
  "paymentAccepted" => "Cash, Transfer Bank, QRIS",
  "parentOrganization" => [
    "@type" => "Organization",
    "name" => "J&J GROUP",
    "url" => url('/')
  ],
  "areaServed" => $areaServedList,
  "openingHoursSpecification" => [
    [
      "@type" => "OpeningHoursSpecification",
      "dayOfWeek" => ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
      "opens" => "00:00",
      "closes" => "23:59"
    ]
  ],
  "hasOfferCatalog" => [
    "@type" => "OfferCatalog",
    "name" => "Katalog Layanan Pipa Mampet " . $cityNameClean,
    "itemListElement" => $cityCatalogItems
  ]
];

$latVal = (isset($city) && !empty($city->latitude)) ? (float)$city->latitude : $fallbackLat;
$lngVal = (isset($city) && !empty($city->longitude)) ? (float)$city->longitude : $fallbackLng;

$cityBusinessSchema["geo"] = [
  "@type" => "GeoCoordinates",
  "latitude" => $latVal,
  "longitude" => $lngVal
];
$cityBusinessSchema["address"] = $cityAddress;

$ratingCfg = config('seo.aggregate_rating', []);
if (!empty($ratingCfg['emit_on_city_district'])) {
    $cityBusinessSchema["aggregateRating"] = [
        "@type" => "AggregateRating",
        "ratingValue" => (string) ($ratingCfg['rating_value'] ?? '4.9'),
        "reviewCount" => (string) ($ratingCfg['review_count'] ?? '120'),
        "bestRating" => (string) ($ratingCfg['best_rating'] ?? '5'),
        "worstRating" => (string) ($ratingCfg['worst_rating'] ?? '1'),
    ];
}

$cityBreadcrumbs = [
  "@type" => "BreadcrumbList",
  "@id" => $cityCanonical . "#breadcrumb",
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
      "item" => $cityCanonical
    ]
  ]
];

// Structured FAQ Data for Rich Results Schema
$cityFaqs = [
    [
        'question' => 'Berapa lama estimasi teknisi tiba di lokasi ' . $cityNameClean . '?',
        'answer' => 'Teknisi Rootera disiagakan di pos respon armada ' . $cityNameClean . ' dengan estimasi kedatangan ' . ($city->estimated_arrival ?? '15-30 Menit') . ' setelah pemesanan dikonfirmasi via WhatsApp CS 24 jam.'
    ],
    [
        'question' => 'Apakah pengerjaan dilakukan tanpa bongkar ubin/keramik?',
        'answer' => 'Ya, pengerjaan dilakukan tanpa membongkar keramik. Kami menggunakan mesin rotary spiral baja Ridgid fleksibel buatan USA dan pemotong khusus yang mampu menembus lekukan pipa (P-Trap/S-Trap) serta mengikis kerak lemak jenuh tanpa merusak ubin lantai rumah Anda.'
    ],
    [
        'question' => 'Bagaimana ketentuan Garansi Resmi 30 Hari Rootera?',
        'answer' => 'Setiap pengerjaan pelancaran saluran dilengkapi nota garansi resmi. Jika dalam kurun waktu 30 hari saluran pada titik yang sama kembali tersumbat, teknisi kami datang ulang dan memperbaikinya tanpa biaya tambahan.'
    ],
    [
        'question' => 'Bagaimana sistem pembayaran setelah pengerjaan selesai?',
        'answer' => 'Sistem pembayaran menerapkan skema Tuntas Baru Bayar. Anda hanya membayar setelah saluran terbukti kembali mengalir lancar. Pembayaran dapat dilakukan via tunai atau transfer bank.'
    ],
    [
        'question' => 'Apakah Rootera melayani komersial, restoran, & pabrik di ' . $cityNameClean . '?',
        'answer' => 'Tentu saja. Kami melayani perumahan residensial, resto/cafe (pembersihan grease trap & lemak jenuh), apartemen, gedung perkantoran, hingga pabrik industri menggunakan teknologi Hydro-Jetting 300 Bar dengan fasilitas Faktur Pajak PPN 11%.'
    ]
];

$faqSchemaEntities = [];
foreach ($cityFaqs as $fItem) {
    $faqSchemaEntities[] = [
        "@type" => "Question",
        "name" => strip_tags($fItem['question']),
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => strip_tags($fItem['answer'])
        ]
    ];
}

$cityFaqSchema = [
    "@type" => "FAQPage",
    "@id" => $cityCanonical . "#faq",
    "mainEntity" => $faqSchemaEntities
];

$graphSchema = [
  "@context" => "https://schema.org",
  "@graph" => [
    $cityBusinessSchema,
    $cityBreadcrumbs,
    $cityFaqSchema
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($graphSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

{{-- ========================================================================= --}}
{{-- 1. HERO SECTION (SPLIT MODERN & FLOATING TRUST BADGES)                     --}}
{{-- ========================================================================= --}}
<section class="relative bg-white text-slate-900 pt-24 pb-16 sm:pt-28 sm:pb-20 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-5">
            <x-breadcrumbs :items="[
                ['name' => 'Beranda', 'url' => url('/')],
                ['name' => 'Area Layanan', 'url' => route('area-layanan')],
                ['name' => $cityName, 'url' => '']
            ]" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            {{-- Left Column: Copywriting & CTA --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-bold mb-5">
                    <span class="inline-block rounded-full h-2 w-2 bg-emerald-600"></span>
                    <span>Posko Armada Terdekat: Wilayah {{ $cityNameClean }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight mb-4 text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                    {!! $heroHeadline ?? ("Jasa Perbaikan & Tukang Pipa Mampet <span class='text-emerald-700'>" . $cityName . "</span> 24 Jam Tanpa Bongkar") !!}
                </h1>

                <p class="text-slate-600 text-sm sm:text-base lg:text-lg leading-relaxed mb-6 max-w-2xl">
                    {!! $heroSubtitle ?? ("Layanan darurat tukang pipa mampet profesional untuk seluruh area <strong>" . $cityName . "</strong> di bawah naungan PT Jawa Jaya Group. Mengatasi wastafel buntu, kloset WC, floor drain kamar mandi, &amp; pipa got <strong>tanpa bongkar lantai</strong> dengan mesin rigid spiral modern (bukan sedot WC).") !!}
                </p>

                {{-- Quick Metrics Bar --}}
                <div class="grid grid-cols-3 gap-3 mb-4 max-w-xl">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                        <div class="text-base sm:text-xl font-extrabold text-emerald-700 font-['Plus_Jakarta_Sans',sans-serif]">{{ $city->estimated_arrival ?? '15-30 Mnt' }}</div>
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
                        <span>Posko Siaga Seluruh Kecamatan <strong>{{ $cityNameClean }}</strong></span>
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
                    <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera, saya butuh jasa pelancar pipa mampet di area ' . $cityName . '. Bisa panggil teknisi?') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        <span>Panggil Teknisi WA (24 Jam)</span>
                    </a>

                    <a href="tel:+{{ $cityBranchPhone }}"
                       class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2 shrink-0" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>Telepon Darurat</span>
                    </a>

                    <a href="#estimasi-biaya"
                       class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-slate-50 text-slate-800 font-semibold text-xs sm:text-sm px-5 py-3.5 rounded-lg border border-slate-300 transition-colors">
                        <span>Estimasi &amp; Posko &darr;</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: Visual Showcase (Clean Framed Photograph + Architectural Caption) --}}
            <div class="lg:col-span-5 mt-6 lg:mt-0">
                <figure class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                    <img src="{{ $heroImage ?? asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}"
                         alt="Teknisi Rootera Plumbing {{ $cityName }}"
                         width="600"
                         height="440"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async"
                         class="w-full h-[320px] sm:h-[380px] object-cover">
                    <figcaption class="px-4 py-3 bg-white border-t border-slate-200 flex items-center justify-between gap-3 text-xs text-slate-600">
                        <span class="font-semibold text-slate-900">Armada Teknis {{ $cityNameClean }}</span>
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
    :areaName="$cityName"
    :estimatedArrival="$city->estimated_arrival ?? '25–45 Menit'"
    :excludeCctv="$isSumselArea"
/>

{{-- ========================================================================= --}}
{{-- 2. ESTIMASI BIAYA & POPULAR HIGHLIGHT (PURE WHITE #FFFFFF)                --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-24 bg-white border-b border-slate-200" id="estimasi-biaya">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-emerald-700 font-bold text-xs tracking-widest uppercase bg-emerald-50 px-3.5 py-1.5 rounded-full border border-emerald-200">LAYANAN PELANCARAN SALURAN</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Cakupan Penanganan &amp; Konsultasi Layanan {{ $cityNameClean }}
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Estimasi biaya disesuaikan kondisi sumbatan di {{ $cityNameClean }} dan disepakati terbuka via WhatsApp sebelum pengerjaan dimulai tanpa biaya tersembunyi.
            </p>
        </div>

        {{-- 4 Service Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card 1: Wastafel / Kitchen Sink --}}
            <div class="bg-emerald-50/40 rounded-xl p-6 border-2 border-emerald-600 relative flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-emerald-700">01</span>
                    <span class="bg-emerald-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">Paling Sering</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-lg font-['Plus_Jakarta_Sans',sans-serif]">Wastafel &amp; Kitchen Sink</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Pelancaran kerak lemak jenuh dapur tanpa membongkar meja keramik.</p>
                    <div class="mt-4 pt-4 border-t border-emerald-200">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-emerald-700 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Wastafel & Kitchen Sink di area ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Card 2: Kloset WC & Toilet --}}
            <div class="bg-emerald-50/40 rounded-xl p-6 border-2 border-emerald-600 relative flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-emerald-700">02</span>
                    <span class="bg-slate-900 text-white text-[11px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">Siaga 24 Jam</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-lg font-['Plus_Jakarta_Sans',sans-serif]">Kloset WC &amp; Toilet</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Penanganan WC meluap / tersumbat pembalut &amp; tisu tanpa sedot tinja.</p>
                    <div class="mt-4 pt-4 border-t border-emerald-200">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-emerald-700 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Kloset WC & Toilet di area ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Card 3: Floor Drain Kamar Mandi --}}
            <div class="bg-white rounded-xl p-6 border border-slate-200 relative flex flex-col justify-between hover:border-emerald-600 transition-colors">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-slate-400">03</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-lg font-['Plus_Jakarta_Sans',sans-serif]">Floor Drain Kamar Mandi</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Pembersihan rontokan rambut, gumpalan sabun, &amp; endapan pasir ubin.</p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Floor Drain Kamar Mandi di area ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>

            {{-- Card 4: Pipa Utama, Got & Talang --}}
            <div class="bg-white rounded-xl p-6 border border-slate-200 relative flex flex-col justify-between hover:border-emerald-600 transition-colors">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-mono font-bold text-slate-400">04</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-lg font-['Plus_Jakarta_Sans',sans-serif]">Pipa Utama, Got &amp; Talang</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Pembersihan pipa pembuangan utama, saluran got luar, serta talang air atap dari endapan lumpur, pasir, dan daun kering tanpa bongkar saluran.</p>
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">Penentuan Biaya</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5">Konsultasi &amp; Estimasi via WhatsApp</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan Pipa Utama, Got & Talang di area ' . $cityNameClean . '.') }}"
                   target="_blank" rel="noopener"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-lg text-center transition-colors">
                    Cek Biaya via WhatsApp
                </a>
            </div>
        </div>

        {{-- Jaminan Teks Mikro --}}
        <div class="mt-10 text-center text-xs sm:text-sm text-slate-600 font-medium bg-slate-50 p-4 rounded-xl border border-slate-200 max-w-2xl mx-auto flex items-center justify-center gap-3 flex-wrap">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Biaya transparan di awal
            </span>
            <span class="text-slate-300">&bull;</span>
            <span>Tuntas baru bayar</span>
            <span class="text-slate-300">&bull;</span>
            <span>Garansi resmi 30 hari</span>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 2.5. SEKSI MULTI-SEKTOR PROPERTI                                         --}}
{{-- ========================================================================= --}}
<x-multi-sector-grid :locationName="$cityNameClean" :whatsappNumber="$cityPhone" />

{{-- ========================================================================= --}}
{{-- 2.6. PROFIL TEKNIS WILAYAH & STANDAR LAYANAN LOKAL KOTA                   --}}
{{-- ========================================================================= --}}
@if(!empty($areaTechnicalIntro) || !empty($valueProps))
<section class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        @if(!empty($areaTechnicalIntro))
        <div class="bg-slate-50 rounded-xl p-6 sm:p-8 border border-slate-200">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-3">
                Analisis Teknis Wilayah {{ $cityNameClean }}
            </span>
            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Karakteristik Saluran Pipa &amp; Penanganan di {{ $city->full_name ?? $cityNameClean }}
            </h2>
            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                {!! $areaTechnicalIntro !!}
            </p>
        </div>
        @endif

        @if(!empty($valueProps) && is_array($valueProps))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($valueProps as $prop)
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200">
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
@endif

{{-- ========================================================================= --}}
{{-- 3. MENGAPA PILIH ROOTERA (COMPACT 2x2 MOBILE GRID & DUAL-TONE SVG)       --}}
{{-- ========================================================================= --}}
<section class="py-12 sm:py-20 bg-[#F8FAFC] border-b border-slate-200" id="keunggulan-utama">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs tracking-widest uppercase border border-emerald-200 mb-2.5">
                KEUNGGULAN UTAMA
            </span>
            <h2 class="text-xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Mengapa Warga {{ $cityNameClean }} Memilih Rootera Plumbing?
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm md:text-base mt-2 leading-relaxed max-w-2xl mx-auto">
                Standar kerja profesional bergaransi resmi dengan jaminan keamanan struktur bangunan tanpa membongkar lantai keramik.
            </p>
        </div>

        {{-- 4 Core Pillars Grid (2x2 on Mobile, 4-col on Desktop) --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4 md:gap-6">
            {{-- Card 1: Tanpa Bongkar Keramik --}}
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="bg-emerald-50 text-emerald-700 rounded-xl w-11 h-11 flex items-center justify-center flex-shrink-0 mb-3 sm:mb-4 border border-emerald-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-none stroke-current stroke-[1.75]" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Tanpa Bongkar Keramik
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-snug">
                        Metode kabel spiral fleksibel mengikuti belokan pipa tanpa merusak ubin keramik.
                    </p>
                </div>
                <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-emerald-700 uppercase tracking-wider">Tanpa Merusak Ubin</span>
                </div>
            </div>

            {{-- Card 2: Garansi Resmi 30 Hari --}}
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="bg-slate-100 text-slate-900 rounded-xl w-11 h-11 flex items-center justify-center flex-shrink-0 mb-3 sm:mb-4 border border-slate-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-none stroke-current stroke-[1.75]" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Garansi 30 Hari
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-snug">
                        @if(!$isSumselArea)
                            Jaminan pelancaran tuntas 30 hari kalender (khusus pekerjaan pelancaran saluran, tidak berlaku pada layanan inspeksi kamera CCTV).
                        @else
                            Jaminan pelancaran tuntas 30 hari kalender untuk seluruh pekerjaan pembersihan &amp; pelancaran saluran.
                        @endif
                    </p>
                </div>
                <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-slate-900 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-900 uppercase tracking-wider">Garansi Resmi 30 Hari</span>
                </div>
            </div>

            {{-- Card 3: Respon Cepat --}}
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="bg-slate-100 text-slate-900 rounded-xl w-11 h-11 flex items-center justify-center flex-shrink-0 mb-3 sm:mb-4 border border-slate-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-none stroke-current stroke-[1.75]" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Respon Cepat
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-snug">
                        Tim teknisi terdekat di wilayah {{ $cityNameClean }} menjadwalkan kedatangan 24 jam nonstop.
                    </p>
                </div>
                <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider">Armada Siaga 24 Jam</span>
                </div>
            </div>

            {{-- Card 4: Bebas Soda Api --}}
            <div class="bg-white rounded-xl p-4 sm:p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="bg-emerald-50 text-emerald-700 rounded-xl w-11 h-11 flex items-center justify-center flex-shrink-0 mb-3 sm:mb-4 border border-emerald-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-none stroke-current stroke-[1.75]" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.4 19 2c1 2 2 4.1 2 7 0 4.4-3.6 8-8 8-1.2 0-2.3-.3-3.3-.9L11 20z"></path>
                            <path d="M12 10a6 6 0 0 0-4 5"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        0% Kimia Korosif
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-snug">
                        Tanpa soda api atau zat kimia berbahaya yang melunakkan dan merusak sambungan pipa PVC.
                    </p>
                </div>
                <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-emerald-700 uppercase tracking-wider">Aman untuk Pipa PVC</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 4. KATALOG MESIN BENTO GRID (DEEP SLATE INDUSTRIAL THEME)                 --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-20 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-emerald-400 font-bold text-xs tracking-widest uppercase bg-slate-800 px-3.5 py-1.5 rounded-full border border-slate-700">ALAT &amp; TEKNOLOGI MODERN</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Armada &amp; Mesin Spesialis Plumbing di {{ $cityNameClean }}
            </h2>
            <p class="text-slate-300 text-sm sm:text-base mt-2">
                Peralatan standar industri Amerika dan Eropa yang menjamin kekuatan pelancaran tanpa pembongkaran pipa.
            </p>
        </div>

        {{-- Bento Grid Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Bento 1 --}}
            <div class="lg:col-span-2 bg-slate-800/70 border border-slate-700 p-7 rounded-xl flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <span class="text-xs font-bold bg-emerald-600 text-white px-3 py-1 rounded-full uppercase tracking-wider">Sorotan Tekanan Tinggi</span>
                    <span class="text-xs font-semibold text-emerald-400 bg-slate-900 px-3 py-1 rounded-full border border-slate-700">Tanpa Bongkar Keramik</span>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-3 font-['Plus_Jakarta_Sans',sans-serif]">Mesin Hydro-Jetting High-Pressure (300 Bar)</h3>
                    <p class="text-slate-300 text-xs sm:text-sm leading-relaxed max-w-xl mb-6">
                        Penyemprotan jet air bertekanan ultra-tinggi hingga 300 Bar yang mampu mengikis kerak lemak jenuh membatu, endapan sedimen semen, dan lumpur pekat di pipa drainase restoran &amp; pabrik {{ $cityNameClean }}.
                    </p>
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-700 text-center">
                        <div class="p-3 bg-slate-900 rounded-lg border border-slate-700">
                            <div class="text-lg font-bold text-emerald-400">300 Bar</div>
                            <div class="text-[10px] text-slate-400">Tekanan Air</div>
                        </div>
                        <div class="p-3 bg-slate-900 rounded-lg border border-slate-700">
                            <div class="text-lg font-bold text-emerald-400">50 Meter</div>
                            <div class="text-[10px] text-slate-400">Jangkauan Selang</div>
                        </div>
                        <div class="p-3 bg-slate-900 rounded-lg border border-slate-700">
                            <div class="text-lg font-bold text-emerald-400">100% Clean</div>
                            <div class="text-[10px] text-slate-400">Pengikis Lemak</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bento 2: Mesin Ridgid --}}
            <div class="bg-slate-800/70 border border-slate-700 p-6 rounded-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-300 bg-slate-900 px-2.5 py-1 rounded border border-slate-700">ROTARY CABLE</span>
                        <span class="text-[10px] font-bold text-emerald-400 bg-slate-900 px-2.5 py-1 rounded-full border border-slate-700">Tanpa Bongkar</span>
                    </div>
                    <h3 class="font-extrabold text-white text-lg mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Mesin Cable Spiral Ridgid USA</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Kabel baja fleksibel Ridgid K-50/K-60 yang berotasi kecepatan tinggi menembus lekukan pipa P-Trap &amp; menghancurkan sumbatan rambut/kain.
                    </p>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-700 text-[11px] text-emerald-400 font-semibold">
                    Rotasi Presisi Anti-Pecah Pipa
                </div>
            </div>

            {{-- Bento 3: Kamera CCTV Endoskopi --}}
            @if(!$isSumselArea)
            <div class="bg-slate-800/70 border border-slate-700 p-6 rounded-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-300 bg-slate-900 px-2.5 py-1 rounded border border-slate-700">PIPELINE CCTV</span>
                        <span class="text-[10px] font-bold text-emerald-400 bg-slate-900 px-2.5 py-1 rounded-full border border-slate-700">Diagnostik Visual</span>
                    </div>
                    <h3 class="font-extrabold text-white text-lg mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Kamera CCTV Pipeline 1080p</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Endoskopi mikro waterproof berlampu LED melacak lokasi pasti titik sumbatan &amp; keretakan pipa secara real-time di layar monitor.
                    </p>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-700 text-[11px] text-emerald-400 font-semibold">
                    Hasil Rekaman HD &amp; Audit Titik Pipa
                </div>
            </div>
            @endif

            {{-- Bento 4: Floor Protection Kit --}}
            <div class="{{ $isSumselArea ? 'lg:col-span-3' : 'lg:col-span-2' }} bg-slate-800/70 border border-slate-700 p-6 rounded-xl flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-extrabold text-white text-lg font-['Plus_Jakarta_Sans',sans-serif]">Floor Protection &amp; Anti-Spill Kit</h3>
                    <span class="text-[10px] font-bold text-emerald-400 bg-slate-900 px-2.5 py-1 rounded-full border border-slate-700">Standar Kebersihan K3</span>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Setiap teknisi dilengkapi pelindung alas sepatu (footwear covers), terpal penahan cipratan air limbah, serta cairan disinfektan agar area kerja kembali bersih pasca-kerja.
                </p>
                <div class="text-[11px] text-slate-400 flex flex-wrap items-center gap-4 border-t border-slate-700 pt-3">
                    <span>&bull; Footwear Boots Protect</span>
                    <span>&bull; Terpal Splash Shield</span>
                    <span>&bull; Karbol Sanitasi</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 5. INTERACTIVE BEFORE / AFTER SHOWCASE                                    --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-24 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-emerald-700 font-bold text-xs tracking-widest uppercase bg-emerald-50 px-3.5 py-1.5 rounded-full border border-emerald-200">BUKTI PENGERJAAN NYATA</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Hasil Pengerjaan Sebelum vs Sesudah Hydro-Jetting
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Visual komparasi nyata pipa tersumbat kerak lemak jenuh yang kembali bersih dan mengalir lancar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            {{-- BEFORE Card --}}
            <div class="bg-rose-50/40 p-6 rounded-xl border border-rose-200">
                <div class="inline-flex items-center gap-2 bg-rose-700 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider mb-4">
                    <span>Kondisi Awal (Mampet Total)</span>
                </div>
                <div class="rounded-lg overflow-hidden mb-4 border border-rose-200">
                    <img src="{{ asset('images/dokumentasi/kondisi-pipa-lemak-resto-mall-tersumbat.webp') }}"
                         alt="Sebelum Hydro Jetting Rootera Plumbing"
                         width="600"
                         height="224"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-56 object-cover">
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Pipa Jenuh Kerak Lemak &amp; Endapan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Air buangan meluap ke lantai wastafel &amp; timbul aroma menyengat akibat tumpukan minyak membatu.</p>
            </div>

            {{-- AFTER Card --}}
            <div class="bg-emerald-50/40 p-6 rounded-xl border-2 border-emerald-600">
                <div class="inline-flex items-center gap-2 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider mb-4">
                    <span>Hasil Akhir (Aliran Lancar)</span>
                </div>
                <div class="rounded-lg overflow-hidden mb-4 border border-emerald-200">
                    <img src="{{ asset('images/dokumentasi/after-gutter-resto-bersih-rootera.webp') }}"
                         alt="Sesudah Hydro Jetting Rootera Plumbing"
                         width="600"
                         height="224"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-56 object-cover">
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Pipa Plong &amp; Dinding Pipa Bersih</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Kerak lemak terkikis habis oleh semprotan Hydro-jetting 300 Bar. Air mengalir deras tanpa hambatan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 5.2. KOMPARASI VISUAL (ROOTERA VS TUKANG PIPA TRADISIONAL)                --}}
{{-- ========================================================================= --}}
<section class="py-16 sm:py-24 bg-slate-900 text-white relative overflow-hidden border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-emerald-400 font-bold text-xs tracking-widest uppercase bg-slate-800 px-3.5 py-1.5 rounded-full border border-slate-700">KOMPARASI KUALITAS</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mt-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Rootera Plumbing vs Tukang Saluran Tradisional
            </h2>
            <p class="text-slate-300 text-xs sm:text-sm mt-2">
                Mengapa pemilik rumah, resto, &amp; gedung di {{ $cityNameClean }} memilih standar profesional Rootera.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            {{-- Rootera Column --}}
            <div class="bg-slate-800/80 border border-emerald-600 rounded-xl p-6 sm:p-8 relative">
                <div class="inline-flex items-center gap-2 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider mb-6">
                    STANDAR ROOTERA PLUMBING
                </div>
                <ul class="space-y-4 text-xs sm:text-sm">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <strong class="text-white">Tanpa Bongkar Keramik:</strong>
                            <span class="text-slate-300 block">Kabel spiral Ridgid USA meluncur ikuti P-Trap tanpa merusak ubin.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <strong class="text-white">Garansi Resmi 30 Hari:</strong>
                            <span class="text-slate-300 block">Gratis perbaikan ulang jika mampet kembali dalam masa garansi.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <strong class="text-white">Alat Heavy-Duty Hydro Jetting:</strong>
                            <span class="text-slate-300 block">Tekanan 300 Bar merontokkan kerak lemak jenuh hingga bersih menyeluruh.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <strong class="text-white">0% Soda Api (Aman untuk Pipa PVC):</strong>
                            <span class="text-slate-300 block">Tanpa bahan kimia korosif yang melunakkan &amp; memecahkan pipa.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <strong class="text-white">Transparan &amp; Faktur PPN 11%:</strong>
                            <span class="text-slate-300 block">Sistem Tuntas Baru Bayar &amp; kuitansi resmi untuk perumahan maupun B2B.</span>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Traditional Column --}}
            <div class="bg-slate-800/40 border border-slate-700 rounded-xl p-6 sm:p-8">
                <div class="inline-flex items-center gap-2 bg-slate-800 text-rose-300 border border-rose-500/30 text-xs font-bold px-3 py-1 rounded uppercase tracking-wider mb-6">
                    TUKANG KONVENSIONAL
                </div>
                <ul class="space-y-4 text-xs sm:text-sm text-slate-400">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <strong class="text-slate-300">Sering Membongkar Keramik:</strong>
                            <span class="block">Biaya perbaikan keramik mahal &amp; merusak estetika kamar mandi.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <strong class="text-slate-300">Tanpa Garansi Tertulis:</strong>
                            <span class="block">Mampet ulang beberapa hari kemudian dikenakan biaya penuh dari awal.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <strong class="text-slate-300">Alat Manual Seadanya:</strong>
                            <span class="block">Kawat biasa / bambu tidak mampu mengikis lemak jenuh membatu.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <strong class="text-slate-300">Sering Memakai Soda Api:</strong>
                            <span class="block">Risiko pipa PVC melengkung, bocor ke plafon, atau tersumbat parah.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <strong class="text-slate-300">Tarif Berubah di Lapangan:</strong>
                            <span class="block">Harga awal murah namun membengkak tanpa nota resmi PT.</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 5.5. DOKUMENTASI PROYEK & BLOG EDUKASI LOKAL                              --}}
{{-- ========================================================================= --}}
<div class="bg-slate-100 py-16 border-b border-slate-200">
    <x-media-documentation :relatedArticles="$relatedArticles ?? $articles ?? collect()" :projectShowcases="$projectShowcases ?? collect()" :locationName="$cityNameClean" :excludeCctv="$isSumselArea" />
</div>

{{-- ========================================================================= --}}
{{-- 6. TRUST SIGNAL SEKUNDER: POOL ARMADA & TRANSPARANSI HUB FISIK            --}}
{{-- ========================================================================= --}}
@if(isset($city) && $city->slug === 'bandar-lampung')
    <x-workshop-posko-bandar-lampung :city="$city" />
@endif

@if(isset($physicalHub))
<section class="py-12 sm:py-16 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-800/80 border border-slate-700 text-white rounded-xl p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3 max-w-3xl">
                    <div class="inline-flex items-center gap-2 bg-slate-900 text-emerald-400 border border-slate-700 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Transparansi Hub Penanggung Jawab Armada {{ $cityNameClean }}</span>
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
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $physicalHub['telephone']) }}?text={{ urlencode('Halo Rootera, saya butuh layanan teknisi di area ' . $physicalHub['target_location'] . ' disiagakan dari ' . $physicalHub['name']) }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-lg transition-colors text-center flex items-center justify-center gap-2 text-decoration-none">
                        <span>Panggil Armada WA (24 Jam) &rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif



{{-- ========================================================================= --}}
{{-- 7. FAQ & EDUKASI LOKAL (MODERN & MOBILE-FIRST ACCORDION)                  --}}
{{-- ========================================================================= --}}
@php
  if (!isset($cityFaqs) || empty($cityFaqs)) {
      $cityFaqs = [
          [
              'question' => 'Berapa lama estimasi teknisi tiba di lokasi ' . $cityNameClean . '?',
              'answer' => 'Teknisi Rootera disiagakan di pos respon armada <strong>' . $cityNameClean . '</strong> dengan estimasi kedatangan <strong>' . ($city->estimated_arrival ?? '15-30 Menit') . '</strong> setelah pemesanan dikonfirmasi via WhatsApp CS 24 jam.'
          ],
          [
              'question' => 'Apakah pengerjaan dilakukan tanpa bongkar ubin/keramik?',
              'answer' => 'Ya, <strong>tanpa bongkar keramik</strong>. Kami menggunakan mesin rotary spiral baja Ridgid fleksibel buatan USA &amp; pemotong khusus yang mampu menembus lekukan pipa (P-Trap/S-Trap), mengikis kerak lemak jenuh tanpa merusak ubin lantai rumah Anda.'
          ],
          [
              'question' => 'Bagaimana ketentuan Garansi Resmi 30 Hari Rootera?',
              'answer' => 'Setiap pengerjaan pelancaran saluran dilengkapi nota garansi resmi. Jika dalam kurun waktu <strong>30 Hari Garansi</strong> saluran pada titik yang sama kembali tersumbat, teknisi kami datang ulang dan memperbaikinya <strong>tanpa biaya tambahan</strong>.'
          ],
          [
              'question' => 'Bagaimana sistem pembayaran setelah pengerjaan selesai?',
              'answer' => 'Sistem pembayaran menerapkan skema <strong>Tuntas Baru Bayar</strong>. Anda hanya membayar setelah air saluran terbukti mengalir lancar kembali. Pembayaran dapat dilakukan via tunai atau transfer bank.'
          ],
          [
              'question' => 'Apakah Rootera melayani komersial, restoran, & pabrik di ' . $cityNameClean . '?',
              'answer' => 'Tentu saja. Kami melayani perumahan residensial, resto/cafe (pembersihan <i>grease trap</i> &amp; lemak jenuh), apartemen, gedung perkantoran, hingga pabrik industri menggunakan teknologi <strong>Hydro-Jetting 300 Bar</strong> dengan fasilitas <strong>Faktur Pajak PPN 11%</strong>.'
          ]
      ];
  }
@endphp
<section class="py-16 sm:py-24 bg-white border-b border-slate-200" id="faq-edukasi">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header FAQ --}}
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs tracking-widest uppercase border border-emerald-200 mb-3">
                BANTUAN &amp; JAWABAN CEPAT
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                FAQ Pelancaran Pipa Mampet {{ $cityNameClean }}
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-2.5 leading-relaxed">
                Pertanyaan yang paling sering diajukan pelanggan sebelum memesan teknisi di <strong>{{ $cityNameClean }}</strong>.
            </p>
        </div>

        {{-- Accordion Container --}}
        <div x-data="{ activeFaq: 0 }" class="space-y-3.5">
            @foreach($cityFaqs as $index => $faq)
            <div
                class="bg-white border transition-colors duration-200 rounded-xl overflow-hidden"
                :class="activeFaq === {{ $index }} ? 'border-l-4 border-l-emerald-600 border-emerald-500/80 bg-emerald-50/20' : 'border-slate-200 hover:border-slate-300'"
            >
                <button
                    @click="activeFaq = (activeFaq === {{ $index }} ? null : {{ $index }})"
                    class="w-full text-left px-4 py-4 sm:px-6 sm:py-5 min-h-[52px] flex items-center justify-between gap-4 transition-colors focus:outline-none cursor-pointer select-none"
                    :class="activeFaq === {{ $index }} ? 'bg-slate-50/70' : 'hover:bg-slate-50/50'"
                    :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'">

                    <div class="flex items-center gap-3 sm:gap-4 pr-2">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg shrink-0 flex items-center justify-center font-extrabold text-xs transition-colors"
                              :class="activeFaq === {{ $index }} ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'">
                            0{{ $index + 1 }}
                        </span>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug font-['Plus_Jakarta_Sans',sans-serif]">
                            {{ $faq['question'] }}
                        </h3>
                    </div>

                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center shrink-0 transition-transform duration-300 border border-slate-200"
                          :class="activeFaq === {{ $index }} ? 'rotate-180 bg-emerald-100 text-emerald-700 border-emerald-300' : ''">
                        <svg class="w-4 h-4 fill-current transition-transform" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </span>
                </button>

                <div x-show="activeFaq === {{ $index }}" x-collapse x-cloak class="px-4 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3.5 bg-white">
                    <p>{!! $faq['answer'] !!}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Micro-CTA Box di Bawah FAQ --}}
        <div class="mt-10 sm:mt-12 bg-slate-900 text-white rounded-xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 border border-slate-800">
            <div class="text-center md:text-left">
                <span class="inline-block text-xs font-bold text-emerald-400 uppercase tracking-wider bg-slate-800 px-3 py-1 rounded-full border border-slate-700 mb-2">KONSULTASI GRATIS 24 JAM</span>
                <h3 class="text-base sm:text-xl font-extrabold text-white font-['Plus_Jakarta_Sans',sans-serif]">
                    Masih punya pertanyaan lain seputar kondisi pipa Anda di {{ $cityNameClean }}?
                </h3>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Tim teknisi &amp; CS kami siap memberikan analisis &amp; estimasi biaya gratis secara langsung via WhatsApp.
                </p>
            </div>
            <a href="https://wa.me/{{ $cityPhone }}?text={{ urlencode('Halo Rootera, saya ada pertanyaan seputar kondisi pipa mampet di area ' . $cityNameClean) }}"
               target="_blank" rel="noopener"
               class="shrink-0 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-lg transition-colors min-h-[44px]">
                <span>Tanya Teknisi Langsung via WhatsApp &rarr;</span>
            </a>
        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 8. DIREKTORI KECAMATAN SIAGA (BOTTOM NAVIGATION)                          --}}
{{-- ========================================================================= --}}
<section class="py-12 sm:py-16 bg-slate-50 border-b border-slate-200" id="jangkauan-area">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-8">
            <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3.5 py-1 rounded-full text-xs font-bold mb-2 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Teknisi Siaga Hari Ini di {{ $cityNameClean }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                Direktori Kecamatan Siaga di {{ $cityNameClean }}
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1.5">
                Pilih kecamatan lokasi Anda untuk informasi armada terdekat, estimasi biaya, dan pemanggilan teknisi 24 jam:
            </p>
        </div>

        {{-- Interactive Chips --}}
        @if(isset($city->districts) && $city->districts->isNotEmpty())
        <div class="flex flex-wrap justify-center gap-2.5 max-w-5xl mx-auto mb-4">
            @foreach($city->districts as $distItem)
                <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $distItem->slug) }}"
                   class="bg-white border border-slate-200 hover:border-emerald-600 hover:bg-emerald-50/40 text-slate-800 hover:text-emerald-700 text-xs sm:text-sm font-bold px-4 py-2.5 rounded-lg transition-colors flex items-center gap-1.5">
                    <span>Kecamatan {{ $distItem->name }}</span>
                    <span class="text-emerald-700">&rarr;</span>
                </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 9. SEO SILO & REGIONAL INTERLINKING                                       --}}
{{-- ========================================================================= --}}
@php
    $uniqueSiblingCities = isset($siblingCities) ? $siblingCities->unique('slug') : collect();
@endphp

@if($uniqueSiblingCities->isNotEmpty())
<section class="py-12 bg-white border-b border-slate-200" id="area-sekitar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-base font-extrabold text-slate-900 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Layanan Pipa Mampet di Kota Sekitar {{ $cityNameClean }}</h2>
        <p class="text-xs text-slate-500 mb-4">Teknisi Rootera (PT Jawa Jaya Group) juga melayani wilayah tetangga di provinsi {{ $city->province->name ?? 'Indonesia' }}:</p>

        <div class="flex flex-wrap gap-2">
            @foreach($uniqueSiblingCities as $sib)
                <a href="{{ url('/jasa-saluran-mampet/' . $sib->slug) }}"
                   class="bg-slate-50 border border-slate-200 hover:border-emerald-600 hover:bg-emerald-50/40 py-2 px-3.5 rounded-lg text-xs font-semibold text-slate-800 transition-colors inline-flex items-center gap-1">
                    <span>Jasa Pipa {{ $sib->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Note: Redundant mobile CTA bar removed to avoid stacking with components.mobile-sticky-cta --}}

@endsection
