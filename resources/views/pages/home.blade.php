@extends('layouts.app')

@section('schema-markup')
<?php
$javaProvinceSlugs = ['dki-jakarta', 'banten', 'jawa-barat', 'jawa-tengah', 'di-yogyakarta', 'jawa-timur'];
$provincesCol = isset($areaProvinces) ? $areaProvinces : collect();
$javaProvinceCount = $provincesCol->whereIn('slug', $javaProvinceSlugs)->count() ?: 6;
$javaCityCount = $provincesCol->whereIn('slug', $javaProvinceSlugs)->sum('cities_count') ?: 119;
$lampungCityCount = (int) (optional($provincesCol->firstWhere('slug', 'lampung'))->cities_count ?? 15);
$sumselCityCount = (int) (optional($provincesCol->firstWhere('slug', 'sumatera-selatan'))->cities_count ?? 3);
$totalProvincesCount = $provincesCol->count() ?: 8;
$totalActiveCitiesCount = $provincesCol->sum('cities_count') ?: ($javaCityCount + $lampungCityCount + $sumselCityCount);

$mapsCidUrl = (string) config('seo.google_maps_cid_url', 'https://maps.google.com/?cid=16012437648585635749');
$ratingCfg = config('seo.aggregate_rating', []);
$homeBusinessSchema = [
      "@type" => ["Plumber", "LocalBusiness"],
      "@id" => url('/') . '#organization',
      "name" => "Rootera Plumbing",
      "alternateName" => ["Rootera", "Rootera Plumbing Indonesia", "PT Jawa Jaya Group Plumbing Division", "J&J Group Plumbing"],
      "url" => url('/'),
      "logo" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
      "image" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
      "description" => "Divisi spesialis pelancaran saluran pipa mampet & gutter tanpa bongkar di bawah naungan resmi PT Jawa Jaya Group (J&J Group). Cabang aktif & teknisi standby 24 jam se-Pulau Jawa (6 Provinsi, {$javaCityCount} Kota/Kabupaten dari Ujung Kulon hingga Banyuwangi), {$lampungCityCount} Kota/Kabupaten Lampung, dan Palembang Raya dengan mesin spiral RIDGID & hydro-jetting (bukan sedot WC).",
      "telephone" => config('rootera.telephone', '+6281385404000'),
      "paymentAccepted" => "Cash, Bank Transfer, QRIS",
      "parentOrganization" => [
        "@type" => "Organization",
        "name" => "PT Jawa Jaya Group (J&J Group)",
        "url" => url('/tentang-kami/holding-jj-group')
      ],
      "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => "Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo",
        "addressLocality" => "Jakarta Timur",
        "addressRegion" => "DKI Jakarta",
        "postalCode" => "13770",
        "addressCountry" => "ID"
      ],
      "geo" => [
        "@type" => "GeoCoordinates",
        "latitude" => -6.3275278,
        "longitude" => 106.8627778
      ],
      "hasMap" => $mapsCidUrl,
      "openingHoursSpecification" => [
        [
          "@type" => "OpeningHoursSpecification",
          "dayOfWeek" => [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday",
            "Sunday"
          ],
          "opens" => "00:00",
          "closes" => "23:59"
        ]
      ],
      "areaServed" => [
        ["@type" => "Place", "name" => "Pulau Jawa (Ujung Kulon hingga Banyuwangi)"],
        ["@type" => "AdministrativeArea", "name" => "DKI Jakarta (6 Wilayah)"],
        ["@type" => "AdministrativeArea", "name" => "Banten (8 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "Jawa Barat (27 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "Jawa Tengah (35 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "D.I. Yogyakarta (5 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "Jawa Timur (38 Kota & Kabupaten hingga Banyuwangi)"],
        ["@type" => "AdministrativeArea", "name" => "Provinsi Lampung (15 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "Provinsi Sumatera Selatan (Palembang, Banyuasin, Ogan Ilir)"]
      ],
      "sameAs" => [
        "https://www.youtube.com/@RooteraPlumbing",
        "https://www.instagram.com/rootera_plumbing/",
        "https://www.tiktok.com/@rooteraplumbing.id",
        "https://x.com/RooteraPlumbing",
        "https://www.linkedin.com/in/rooteraplumbing/",
        "https://id.pinterest.com/rooteraplumbing/",
        "https://www.facebook.com/people/Jasa-Saluran-Pipa-Mampet/61591857691922/",
        $mapsCidUrl
      ],
      "hasOfferCatalog" => [
        "@type" => "OfferCatalog",
        "name" => "Layanan Spesialis Saluran Pipa & Gutter Tanpa Bongkar",
        "itemListElement" => [
          [
            "@type" => "Offer",
            "itemOffered" => [
              "@type" => "Service",
              "name" => "Jasa Saluran Pipa Mampet Tanpa Bongkar",
              "description" => "Pelancaran wastafel, kitchen sink, floor drain, got/gutter, dan WC kloset tersumbat menggunakan mesin Spiral Rotary Cable RIDGID tanpa membongkar keramik. Bergaransi pengerjaan 30 hari."
            ]
          ],
          [
            "@type" => "Offer",
            "itemOffered" => [
              "@type" => "Service",
              "name" => "Jasa Pembersihan Hydro-Jetting Pipa Industri & Restoran",
              "description" => "Pembersihan kerak lemak dapur F&B dan endapan sedimen jaringan pipa komersial dengan semprotan air bertekanan hingga 300 Bar tanpa bahan kimia korosif."
            ]
          ]
        ]
      ]
];

if (!empty($ratingCfg['emit_on_home'])) {
    $homeBusinessSchema['aggregateRating'] = [
        "@type" => "AggregateRating",
        "ratingValue" => (string) ($ratingCfg['rating_value'] ?? '4.9'),
        "reviewCount" => (string) ($ratingCfg['review_count'] ?? '120'),
        "bestRating" => (string) ($ratingCfg['best_rating'] ?? '5'),
        "worstRating" => (string) ($ratingCfg['worst_rating'] ?? '1'),
    ];
}

$homeSchema = [
  "@context" => "https://schema.org",
  "@graph" => [
    $homeBusinessSchema,
    [
      "@type" => "Service",
      "serviceType" => "Jasa Saluran Pipa Mampet",
      "name" => "Jasa Saluran Pipa Mampet & Pelancaran Drainase Tanpa Bongkar — Rootera Plumbing (PT Jawa Jaya Group)",
      "provider" => [
        "@id" => url('/') . '#organization'
      ],
      "areaServed" => [
        "Pulau Jawa (6 Provinsi, {$javaCityCount} Kota & Kabupaten)",
        "Provinsi Lampung ({$lampungCityCount} Kota & Kabupaten)",
        "Palembang Raya ({$sumselCityCount} Wilayah Sumatera Selatan)"
      ],
      "description" => "Layanan pelancaran saluran pipa mampet & gutter tanpa bongkar keramik menggunakan mesin Spiral Rotary RIDGID & Hydro-Jetting 300 Bar dengan garansi pengerjaan pelancaran 30 hari. Bukan layanan sedot WC."
    ],
    [
      "@type" => "FAQPage",
      "mainEntity" => [
        [
          "@type" => "Question",
          "name" => "Berapa lama proses pengerjaan jasa saluran pipa mampet Rootera Plumbing?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Estimasi pengerjaan pelancaran saluran mampet oleh teknisi Rootera Plumbing berkisar 1 hingga 2 jam menggunakan mesin rotasi mekanis Spiral Rotary RIDGID tanpa membongkar lantai atau keramik."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Berapa estimasi kedatangan teknisi Rootera Plumbing ke lokasi?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Armada cabang aktif Rootera Plumbing standby 24 jam di {$javaProvinceCount} provinsi Pulau Jawa ({$javaCityCount} kota dan kabupaten dari Ujung Kulon hingga Banyuwangi), {$lampungCityCount} kota/kabupaten Lampung, dan Palembang Raya dengan estimasi kedatangan 20–60 menit sesuai jarak titik lokasi."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Apakah Rootera Plumbing melayani sedot WC atau pengurasan septic tank?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Tidak. Rootera Plumbing hanya berfokus pada pembersihan dan pelancaran saluran pipa tersumbat serta talang/gutter secara mekanis non-destruktif menggunakan mesin RIDGID dan hydro-jetting."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Bagaimana ketentuan garansi pengerjaan pelancaran pipa mampet di Rootera Plumbing?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Pekerjaan pelancaran saluran mampet dilindungi garansi pengerjaan 30 hari. Apabila sumbatan kembali muncul di titik saluran yang sama selama masa garansi, tim kami akan melakukan pengerjaan ulang tanpa biaya jasa tambahan."
          ]
        ]
      ]
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@section('content')

{{-- ========================================================================= --}}
{{-- 1. HERO SECTION — MODERN UTILITY & INDUSTRIAL PRECISION (LIGHT THEME) --}}
{{-- ========================================================================= --}}
<section class="bg-white border-b border-[#E2E8F0] pt-8 pb-12 sm:pt-12 sm:pb-16 lg:pt-14 lg:pb-20" aria-label="Hero Utama Rootera Plumbing">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            {{-- HERO LEFT: HEADLINE, TECHNICAL POSITIONING & CTA --}}
            <div class="lg:col-span-7 space-y-5">
                {{-- Architectural Overline Tag --}}
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#059669] shrink-0" aria-hidden="true"></span>
                    <span>PT Jawa Jaya Group · Spesialis Pipa &amp; Gutter Non-Destruktif</span>
                </div>

                {{-- Single H1 with Core Transactional Keywords & Nationwide Scope --}}
                <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight">
                    Jasa Saluran Pipa Mampet Tanpa Bongkar Keramik
                </h1>

                {{-- Direct, Technical Subheadline --}}
                <p class="text-sm sm:text-base text-[#475569] leading-relaxed max-w-2xl">
                    Layanan pelancaran wastafel berlemak, kloset WC tersumbat, floor drain kamar mandi, bak kontrol, dan talang gutter menggunakan mesin <strong class="text-[#0F172A] font-semibold">Spiral Rotary RIDGID</strong> dan <strong class="text-[#0F172A] font-semibold">Hydro-Jetting</strong> tanpa bongkar lantai. Cabang aktif &amp; teknisi standby 24 jam di bawah naungan <strong class="text-[#0F172A] font-semibold">PT Jawa Jaya Group</strong> mencakup seluruh <strong class="text-[#0F172A] font-semibold">Pulau Jawa ({{ $javaProvinceCount }} Provinsi, {{ $javaCityCount }} Kota/Kabupaten)</strong> dari Ujung Kulon hingga Banyuwangi, <strong class="text-[#0F172A] font-semibold">{{ $lampungCityCount }} wilayah Lampung</strong>, dan <strong class="text-[#0F172A] font-semibold">Palembang Raya</strong> (khusus pelancaran saluran—bukan sedot WC).
                </p>

                {{-- Primary & Secondary CTAs (Preserve GTM wa.me format) --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                    <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh bantuan darurat pelancaran pipa mampet.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 min-h-[46px] px-6 py-3 bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        <span>Hubungi Teknisi WA 24 Jam</span>
                    </a>
                    <a href="{{ route('layanan') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[46px] px-5 py-3 bg-white hover:bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] font-semibold text-sm rounded-lg transition-colors">
                        <span>Lihat Katalog Layanan &rarr;</span>
                    </a>
                </div>

                {{-- Technical Operational Facts Strip --}}
                <div class="pt-4 border-t border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-xs font-bold text-[#0F172A]">{{ $javaProvinceCount }} Provinsi Se-Pulau Jawa</div>
                        <div class="text-[11px] text-[#475569] mt-0.5">{{ $javaCityCount }} Kota/Kab aktif (Ujung Kulon – Alas Purwo)</div>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-xs font-bold text-[#0F172A]">Cabang Lampung &amp; Palembang</div>
                        <div class="text-[11px] text-[#475569] mt-0.5">{{ $lampungCityCount }} wilayah Lampung &amp; {{ $sumselCityCount }} wilayah Palembang Raya</div>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-xs font-bold text-[#0F172A]">Teknisi Standby 24 Jam</div>
                        <div class="text-[11px] text-[#475569] mt-0.5">Garansi pelancaran 30 hari &amp; bebas soda api</div>
                    </div>
                </div>
            </div>

            {{-- HERO RIGHT: PRELOADED FIELD PHOTOGRAPHY & VIDEO ACTION --}}
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC]">
                    <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden">
                        <picture class="w-full h-full block">
                            <source media="(max-width: 767px)" srcset="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-mobile.webp') }}" type="image/webp">
                            <source media="(min-width: 768px)" srcset="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}" type="image/webp">
                            <img src="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}"
                                 alt="Tim teknisi Rootera Plumbing menangani saluran pipa mampet tanpa bongkar keramik"
                                 loading="eager"
                                 fetchpriority="high"
                                 decoding="async"
                                 width="1920"
                                 height="960"
                                 class="w-full h-full object-cover object-center">
                        </picture>
                    </div>
                    <div class="p-4 sm:p-5 bg-white border-t border-[#E2E8F0] flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#0F172A] truncate">Dokumentasi Aksi Lapangan Rootera</p>
                            <p class="text-[11px] text-[#475569] mt-0.5 truncate">Standar APD K3 &amp; peralatan mekanis bebas bongkar</p>
                        </div>
                        <button type="button"
                                onclick="openHomeMediaModal('video', '{{ asset('videos/dokumentasi/video-inspeksi-cctv-wastafel.mp4') }}', 'Dokumentasi Pengerjaan Saluran Wastafel Mampet')"
                                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-semibold transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                            <span>Putar Video</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================================= --}}
{{-- 2. INTERACTIVE SERVICE MATRIX --}}
{{-- ========================================================================= --}}
@include('sections.home.services', ['serviceCategories' => $serviceCategories])

{{-- ========================================================================= --}}
{{-- 3. TEKNOLOGI & PROTOKOL PENGERJAAN --}}
{{-- ========================================================================= --}}
@include('sections.home.why-us')

{{-- ========================================================================= --}}
{{-- 4. AREA JANGKAUAN LAYANAN (CABANG HARIAN & JARINGAN PULAU JAWA) --}}
{{-- ========================================================================= --}}
@include('sections.home.areas', ['serviceAreas' => $serviceAreas, 'cities' => $cities ?? null, 'areaProvinces' => $areaProvinces ?? null])

{{-- ========================================================================= --}}
{{-- 5. MITRA & KLIEN B2B --}}
{{-- ========================================================================= --}}
@include('sections.home.partners', ['partners' => $partners])

{{-- ========================================================================= --}}
{{-- 6. BUKTI PENGERJAAN RIIL --}}
{{-- ========================================================================= --}}
@include('sections.home.gallery-preview', ['hybridGalleries' => $hybridGalleries ?? null, 'galleryPhotos' => $galleryPhotos])

{{-- ========================================================================= --}}
{{-- 7. ARTIKEL & PANDUAN TEKNIS --}}
{{-- ========================================================================= --}}
@include('sections.home.latest-articles', ['latestArticles' => $latestArticles])

{{-- ========================================================================= --}}
{{-- 8. ULASAN GOOGLE MAPS --}}
{{-- ========================================================================= --}}
@include('sections.home.testimonials')

{{-- ========================================================================= --}}
{{-- 9. FAQ --}}
{{-- ========================================================================= --}}
@include('sections.home.faq', ['faqs' => $faqs])

{{-- ========================================================================= --}}
{{-- 10. CTA BANNER DARURAT (#0F172A menyatu ke Footer) --}}
{{-- ========================================================================= --}}
@include('sections.home.cta-banner')

<script>
window.scrollToSliderItem = function(containerId, index) {
    const container = document.getElementById(containerId);
    if (!container) return;
    const items = container.children;
    if (items && items[index]) {
        items[index].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    }
};

window.initSliderSync = function(containerId, dotsContainerId, activeClass, inactiveClass) {
    const container = document.getElementById(containerId);
    const dotsContainer = document.getElementById(dotsContainerId);
    if (!container || !dotsContainer) return;

    const dots = dotsContainer.querySelectorAll('button');
    const items = container.children;
    if (!dots.length || !items.length) return;

    let ticking = false;
    container.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(function() {
                const containerRect = container.getBoundingClientRect();
                const containerCenter = containerRect.left + containerRect.width / 2;
                let closestIndex = 0;
                let minDistance = Infinity;

                Array.from(items).forEach((item, idx) => {
                    const itemRect = item.getBoundingClientRect();
                    const itemCenter = itemRect.left + itemRect.width / 2;
                    const distance = Math.abs(containerCenter - itemCenter);
                    if (distance < minDistance) {
                        minDistance = distance;
                        closestIndex = idx;
                    }
                });

                dots.forEach((dot, idx) => {
                    if (idx === closestIndex) {
                        dot.className = `transition-all duration-300 rounded-full h-1.5 ${activeClass}`;
                    } else {
                        dot.className = `transition-all duration-300 rounded-full h-1.5 ${inactiveClass}`;
                    }
                });

                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
};

document.addEventListener('DOMContentLoaded', function() {
    initSliderSync('services-slider-container', 'services-dots-container', 'w-6 bg-[#059669]', 'w-1.5 bg-slate-300');
    initSliderSync('whyus-slider-container', 'whyus-dots-container', 'w-6 bg-[#059669]', 'w-1.5 bg-slate-300');
    initSliderSync('areas-slider-container', 'areas-dots-container', 'w-5 bg-[#059669]', 'w-1.5 bg-slate-300');
    initSliderSync('articles-slider-container', 'articles-dots-container', 'w-6 bg-[#059669]', 'w-1.5 bg-slate-300');
    initSliderSync('gallery-slider-container', 'gallery-dots-container', 'w-6 bg-[#059669]', 'w-1.5 bg-slate-300');
});
</script>

@endsection
