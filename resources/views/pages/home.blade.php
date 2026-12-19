@extends('layouts.app')

@section('schema-markup')
<?php
$homeSchema = [
  "@context" => "https://schema.org",
  "@graph" => [
    [
      "@type" => ["Plumber", "LocalBusiness"],
      "@id" => url('/') . '#organization',
      "name" => "Rootera Plumbing",
      "alternateName" => ["Rootera", "Rootera Plumbing Indonesia", "Jasa Saluran Pipa Mampet Rootera"],
      "url" => url('/'),
      "logo" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
      "image" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
      "description" => "Layanan profesional spesialis jasa saluran pipa mampet tanpa bongkar, hydro-jetting pipa industri, dan perbaikan pipa tersumbat bergaransi resmi 30 hari dengan SLA ketibaan teknisi di bawah 30 menit.",
      "telephone" => "+6281385404000",
      "priceRange" => "$$",
      "currenciesAccepted" => "IDR",
      "paymentAccepted" => "Cash, Bank Transfer, QRIS",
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
      "hasMap" => "https://maps.app.goo.gl/gDmjvDa9RYJ66MvR8",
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
        ["@type" => "AdministrativeArea", "name" => "DKI Jakarta"],
        ["@type" => "AdministrativeArea", "name" => "Jakarta Timur"],
        ["@type" => "AdministrativeArea", "name" => "Jakarta Selatan"],
        ["@type" => "AdministrativeArea", "name" => "Jakarta Barat"],
        ["@type" => "AdministrativeArea", "name" => "Jakarta Utara"],
        ["@type" => "AdministrativeArea", "name" => "Jakarta Pusat"],
        ["@type" => "AdministrativeArea", "name" => "Tangerang"],
        ["@type" => "AdministrativeArea", "name" => "Tangerang Selatan"],
        ["@type" => "AdministrativeArea", "name" => "Bekasi"],
        ["@type" => "AdministrativeArea", "name" => "Depok"],
        ["@type" => "AdministrativeArea", "name" => "Bogor"],
        ["@type" => "AdministrativeArea", "name" => "Semarang"],
        ["@type" => "AdministrativeArea", "name" => "Provinsi Lampung (15 Kota & Kabupaten)"],
        ["@type" => "AdministrativeArea", "name" => "Bandar Lampung"],
        ["@type" => "AdministrativeArea", "name" => "Metro"],
        ["@type" => "AdministrativeArea", "name" => "Lampung Selatan"],
        ["@type" => "AdministrativeArea", "name" => "Lampung Tengah"],
        ["@type" => "AdministrativeArea", "name" => "Lampung Timur"],
        ["@type" => "AdministrativeArea", "name" => "Pringsewu"],
        ["@type" => "AdministrativeArea", "name" => "Pesawaran"],
        ["@type" => "AdministrativeArea", "name" => "Provinsi Sumatera Selatan"],
        ["@type" => "AdministrativeArea", "name" => "Palembang"],
        ["@type" => "AdministrativeArea", "name" => "Banyuasin"],
        ["@type" => "AdministrativeArea", "name" => "Ogan Ilir"]
      ],
      "sameAs" => [
        "https://www.youtube.com/@RooteraPlumbing",
        "https://www.instagram.com/rootera_plumbing/",
        "https://www.tiktok.com/@rooteraplumbing.id",
        "https://x.com/RooteraPlumbing",
        "https://www.linkedin.com/in/rooteraplumbing/",
        "https://id.pinterest.com/rooteraplumbing/",
        "https://www.facebook.com/people/Jasa-Saluran-Pipa-Mampet/61591857691922/",
        "https://maps.google.com/?cid=16012437648585635749"
      ],
      "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "5.0",
        "reviewCount" => "120",
        "bestRating" => "5",
        "worstRating" => "1"
      ],
      "hasOfferCatalog" => [
        "@type" => "OfferCatalog",
        "name" => "Layanan Spesialis Pipa & Sanitasi Tanpa Bongkar",
        "itemListElement" => [
          [
            "@type" => "Offer",
            "itemOffered" => [
              "@type" => "Service",
              "name" => "Jasa Saluran Pipa Mampet Tanpa Bongkar",
              "description" => "Pelancaran wastafel, kran, floor drain, dan WC kloset mampet menggunakan mesin Spiral Rotary Cable Ridgid profesional tanpa membongkar struktur keramik. Bergaransi resmi 30 hari tuntas & SLA ketibaan teknisi < 30 menit."
            ]
          ],
          [
            "@type" => "Offer",
            "itemOffered" => [
              "@type" => "Service",
              "name" => "Jasa Pembersihan Hydro-Jetting Pipa Industri & Restoran",
              "description" => "Pembersihan kerak minyak encer, sisa lemak membatu, dan lumpur keras pipa restoran dan komersial dengan semprotan air bertekanan tinggi hingga 300 Bar. Bergaransi 30 hari dan pembersihan menyeluruh tanpa bahan kimia korosif."
            ]
          ]
        ]
      ]
    ],
    [
      "@type" => "Service",
      "serviceType" => "Jasa Saluran Pipa Mampet",
      "name" => "Jasa Saluran Pipa Mampet & Pelancar Wastafel WC Tersumbat - Rootera Plumbing",
      "provider" => [
        "@id" => url('/') . '#organization'
      ],
      "areaServed" => ["Jabodetabek", "Semarang", "Seluruh Provinsi Lampung (15 Kota/Kabupaten)", "Palembang Raya (Sumatera Selatan)"],
      "description" => "Layanan darurat 24 jam pelancaran saluran pipa mampet tanpa bongkar keramik bergaransi tuntas 30 hari dengan peralatan mesin Spiral Rotary Ridgid & Hydro Jetting 300 Bar. Response time teknisi tiba di lokasi kurang dari 30 menit. Pengerjaan ulang tanpa biaya jika masalah sumbatan berulang dalam masa garansi."
    ],
    [
      "@type" => "FAQPage",
      "mainEntity" => [
        [
          "@type" => "Question",
          "name" => "Berapa lama proses pengerjaan jasa saluran pipa mampet Rootera Plumbing?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Estimasi pengerjaan pelancar saluran mampet oleh teknisi Rootera Plumbing berkisar 1 hingga 2 jam menggunakan teknologi mesin rotasi mekanis Spiral Rotary Rigid tanpa membongkar lantai atau keramik."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Berapa SLA ketibaan teknisi Rootera Plumbing ke lokasi pelanggan?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Teknisi Rootera Plumbing siap meluncur dengan SLA kedatangan rata-rata di bawah 30 menit untuk area Jabodetabek, Semarang, dan Provinsi Lampung, serta 45-60 menit untuk Palembang Raya (Sumatera Selatan) setelah pemesanan dikonfirmasi."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Apakah metode pelancaran Rootera Plumbing aman untuk jalur pipa PVC?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Sangat aman. Rootera Plumbing menggunakan kombinasi fleksibel Spiral Rotary Cable dan Hydro-Jetting air bertekanan tinggi (tanpa kimia asam korosif), sehingga aman 100% dari risiko pipa pecah atau melar."
          ]
        ],
        [
          "@type" => "Question",
          "name" => "Bagaimana ketentuan garansi layanan pipa mampet di Rootera Plumbing?",
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => "Semua pekerjaan perbaikan saluran mampet di Rootera Plumbing dilindungi garansi resmi 30 hari. Jika pipa mampet kembali dalam masa garansi, teknisi kami akan datang dan mengerjakan ulang tanpa biaya tambahan."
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
{{-- 1. ULTRA MODERN HIGH-IMPACT HERO SECTION --}}
{{-- ========================================================================= --}}
<section class="relative overflow-hidden bg-[#0b132b] text-white pt-20 pb-8 md:pt-28 md:pb-16 lg:pt-32" aria-label="Hero Section">
    
    {{-- Responsive Hero Background Image Layer --}}
    <div style="position: absolute; inset: 0; z-index: 0; pointer-events: none;">
        <picture style="width: 100%; height: 100%; display: block;">
            <source media="(max-width: 767px)" srcset="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-mobile.webp') }}" type="image/webp">
            <source media="(min-width: 768px)" srcset="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}" type="image/webp">
            <img src="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}" alt="Banner Jasa Saluran Pipa Mampet Profesional Rootera Plumbing" loading="eager" fetchpriority="high" decoding="async" width="1920" height="960" style="width: 100%; height: 100%; object-fit: cover; object-position: center;" />
        </picture>
        {{-- High-Contrast Dark Gradient Overlay --}}
        <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(11, 19, 43, 0.94) 0%, rgba(15, 23, 42, 0.85) 45%, rgba(6, 20, 52, 0.70) 100%);"></div>
    </div>

    {{-- Dynamic Ambient Light Orbs --}}
    <div style="position: absolute; top: -150px; left: 50%; transform: translateX(-50%); width: 900px; height: 500px; background: radial-gradient(circle, rgba(16, 185, 129, 0.16) 0%, rgba(6, 20, 52, 0) 70%); pointer-events: none; z-index: 1;"></div>
    <div style="position: absolute; bottom: 0; right: 0; width: 500px; height: 500px; background: radial-gradient(circle, rgba(6, 182, 212, 0.14) 0%, rgba(6, 20, 52, 0) 70%); pointer-events: none; z-index: 1;"></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-center">
            
            {{-- HERO LEFT: TEXT & CTA --}}
            <div class="lg:col-span-7">
                {{-- Glowing Capsule Badge --}}
                <div class="inline-flex items-center gap-1.5 bg-white/5 border border-emerald-500/30 text-emerald-400 px-3 py-1 md:px-4 md:py-1.5 rounded-full text-[11px] md:text-[0.82rem] font-bold uppercase tracking-wider mb-2.5 md:mb-6 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-emerald-500 shadow-sm animate-pulse"></span>
                    <span>✨ JASA SALURAN MAMPET TANPA BONGKAR NO. 1 JAKARTA</span>
                </div>

                {{-- Dual-tone Headline --}}
                <h1 class="text-[22px] sm:text-2xl md:text-[clamp(2.1rem,4.5vw,3.3rem)] font-extrabold text-white leading-[1.25] md:leading-[1.18] mb-2.5 md:mb-5 tracking-tight">
                    Jasa Saluran Mampet &amp; Tukang Pipa Tersumbat Jakarta<br class="hidden sm:inline">
                    <span style="background: linear-gradient(90deg, #10b981, #06b6d4, #f59e0b); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tanpa Bongkar Keramik &amp; Bergaransi</span>
                </h1>

                {{-- Subheadline --}}
                <p class="text-slate-200/90 text-xs sm:text-sm md:text-[1.08rem] leading-relaxed md:leading-[1.65] mb-4 md:mb-8 max-w-2xl">
                    Solusi profesional <strong>jasa saluran mampet</strong> tercepat di Jakarta &amp; Jabodetabek. Kami melayani perbaikan <strong>wastafel berlemak, WC kloset meluap, floor drain kamar mandi, dan got tersumbat</strong> menggunakan mesin <strong>Spiral Rotary Cable Rigid</strong> tanpa bongkar keramik &amp; bergaransi tuntas 30 hari.
                </p>

                {{-- CTA Action Buttons --}}
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 mt-6 md:mt-0 mb-3 md:mb-10">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya butuh bantuan darurat pelancaran pipa mampet.') }}" target="_blank" rel="noopener noreferrer" class="hover:bg-emerald-600 hover:scale-105 min-h-[44px] md:min-h-[48px] bg-emerald-500 text-white font-extrabold text-xs sm:text-sm py-3 px-4 md:py-3.5 md:px-7 rounded-xl inline-flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/25 transition-all text-decoration-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        Hubungi Teknisi WA 24 Jam
                    </a>
                    <a href="{{ route('layanan') }}" class="hover:bg-white/20 min-h-[44px] md:min-h-[48px] bg-white/10 border border-white/20 text-white font-bold text-xs sm:text-sm py-3 px-4 md:py-3.5 md:px-7 rounded-xl inline-flex items-center justify-center gap-2 backdrop-blur-md transition-all text-decoration-none">
                        Lihat Katalog Layanan &amp; Tarif →
                    </a>
                </div>
            </div>

            {{-- HERO RIGHT: FLOATING VISUAL CARD & TRUST BADGES --}}
            <div class="lg:col-span-5 relative hidden md:block">
                <div style="position: relative; border-radius: 24px; overflow: hidden; border: 2px solid rgba(255,255,255,0.18); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); background: #0f172a; cursor: pointer;" onclick="openHomeMediaModal('video', '{{ asset('videos/dokumentasi/video-inspeksi-cctv-wastafel.mp4') }}', 'Inspeksi Kamera CCTV Saluran Wastafel Mampet')">
                    <picture>
                        <source srcset="{{ asset('images/dokumentasi/teknisi-apd-lengkap-sink-pabrik-makanan.webp') }}" type="image/webp">
                        <img src="{{ asset('images/dokumentasi/teknisi-apd-lengkap-sink-pabrik-makanan.webp') }}" alt="Teknisi APD Lengkap Rootera Plumbing Penanganan Saluran Sink Mampet" loading="lazy" decoding="async" width="600" height="380" style="width: 100%; height: 380px; object-fit: cover; display: block;" />
                    </picture>
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(6,20,52,0.85) 0%, rgba(6,20,52,0.3) 60%); display: flex; flex-direction: column; justify-content: flex-end; padding: 1.5rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background: #dc2626; color: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(220, 38, 38, 0.7);" class="animate-pulse">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="margin-left: 2px;"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                            <div>
                                <span style="background: #dc2626; color: #fff; font-size: 0.7rem; font-weight: 800; padding: 0.15rem 0.5rem; border-radius: 4px; text-transform: uppercase;">▶ VIDEO INSPEKSI CCTV</span>
                                <p style="color: #fff; font-size: 0.88rem; font-weight: 700; margin: 0.15rem 0 0;">Klik Putar Bukti Inspeksi CCTV Saluran</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Floating Badge 1 --}}
                <div class="absolute -top-4 -right-4 bg-[#0B2545]/80 border border-white/15 backdrop-blur-md p-3 sm:px-4 sm:py-3 rounded-2xl shadow-2xl items-center gap-2.5 z-10 transform-gpu hidden sm:flex">
                    <span class="text-xl shrink-0">⭐</span>
                    <div>
                        <div class="font-extrabold text-xs sm:text-sm text-white">5.0 / 5.0 Rating</div>
                        <div class="text-[11px] text-slate-300 font-medium">120+ Ulasan Asli Google Maps</div>
                    </div>
                </div>

                {{-- Floating Badge 2 --}}
                <div class="absolute -bottom-5 -left-4 bg-[#0B2545]/80 border border-emerald-500/30 backdrop-blur-md p-3 sm:px-4 sm:py-3 rounded-2xl shadow-2xl items-center gap-2.5 z-10 transform-gpu hidden sm:flex">
                    <span class="text-xl shrink-0">⏱️</span>
                    <div>
                        <div class="font-extrabold text-xs sm:text-sm text-emerald-400">Respon &lt; 30 Menit</div>
                        <div class="text-[11px] text-slate-300 font-medium">Teknisi Standby Jabodetabek</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- LIVE COUNTER METRIC BAR --}}
        <div class="mt-6 md:mt-16 pt-6 md:pt-10 border-t border-white/10 grid grid-cols-3 gap-2.5 sm:gap-6 text-center">
            <div class="py-3 px-2 sm:p-5 rounded-2xl bg-[#0B2545]/70 border border-white/15 backdrop-blur-md shadow-2xl transition-all duration-300 hover:border-emerald-400/40 hover:bg-[#0B2545]/90 transform-gpu">
                <div class="text-lg sm:text-2xl md:text-3xl font-extrabold text-emerald-400 leading-none mb-1">15.000+</div>
                <div class="text-[10px] sm:text-xs text-slate-200 font-semibold">Saluran Mampet Tuntas</div>
            </div>
            <div class="py-3 px-2 sm:p-5 rounded-2xl bg-[#0B2545]/70 border border-white/15 backdrop-blur-md shadow-2xl transition-all duration-300 hover:border-amber-400/40 hover:bg-[#0B2545]/90 transform-gpu">
                <div class="text-lg sm:text-2xl md:text-3xl font-extrabold text-amber-400 leading-none mb-1">30 Hari</div>
                <div class="text-[10px] sm:text-xs text-slate-200 font-semibold">Garansi Penuh</div>
            </div>
            <div class="py-3 px-2 sm:p-5 rounded-2xl bg-[#0B2545]/70 border border-white/15 backdrop-blur-md shadow-2xl transition-all duration-300 hover:border-cyan-400/40 hover:bg-[#0B2545]/90 transform-gpu">
                <div class="text-lg sm:text-2xl md:text-3xl font-extrabold text-cyan-400 leading-none mb-1">Tanpa Bongkar</div>
                <div class="text-[10px] sm:text-xs text-slate-200 font-semibold">Mesin Drain Cleaner</div>
            </div>
        </div>

    </div>
</section>

{{-- ========================================================================= --}}
{{-- 2. INTERACTIVE SERVICE MATRIX (LAYANAN SOLUTIF) --}}
{{-- ========================================================================= --}}
@include('sections.home.services', ['serviceCategories' => $serviceCategories])

{{-- ========================================================================= --}}
{{-- 3. KEUNGGULAN TEKNOLOGI & PROTOKOL PENGERJAAN (WHY US) --}}
{{-- ========================================================================= --}}
@include('sections.home.why-us')

{{-- ========================================================================= --}}
{{-- 4. AREA JANGKAUAN LAYANAN (COVERAGE HUBS) --}}
{{-- ========================================================================= --}}
@include('sections.home.areas', ['serviceAreas' => $serviceAreas, 'cities' => $cities ?? null])

{{-- ========================================================================= --}}
{{-- 5. CLIENT & B2B PARTNER MARQUEE (ENTERPRISE TRUST) --}}
{{-- ========================================================================= --}}
@include('sections.home.partners', ['partners' => $partners])

{{-- ========================================================================= --}}
{{-- 6. VIDEO & BUKTI PENGERJAAN RIIL (INTERACTIVE SHOWCASE) --}}
{{-- ========================================================================= --}}
@include('sections.home.gallery-preview', ['hybridGalleries' => $hybridGalleries ?? null, 'galleryPhotos' => $galleryPhotos])

{{-- ========================================================================= --}}
{{-- 7. ARTIKEL & E-LEARNING TERBARU --}}
{{-- ========================================================================= --}}
@include('sections.home.latest-articles', ['latestArticles' => $latestArticles])

{{-- ========================================================================= --}}
{{-- 8. LIVE GOOGLE REVIEWS & SOCIAL PROOF --}}
{{-- ========================================================================= --}}
@include('sections.home.testimonials')

{{-- ========================================================================= --}}
{{-- 9. FAQ ACCORDION --}}
{{-- ========================================================================= --}}
@include('sections.home.faq', ['faqs' => $faqs])

{{-- ========================================================================= --}}
{{-- 10. FLOATING EMERGENCY CALL BANNER --}}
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
    initSliderSync('services-slider-container', 'services-dots-container', 'w-6 bg-emerald-500', 'w-1.5 bg-slate-300');
    initSliderSync('whyus-slider-container', 'whyus-dots-container', 'w-6 bg-emerald-500', 'w-1.5 bg-slate-700');
    initSliderSync('areas-slider-container', 'areas-dots-container', 'w-5 bg-emerald-500', 'w-1.5 bg-slate-300');
    initSliderSync('articles-slider-container', 'articles-dots-container', 'w-6 bg-blue-600', 'w-1.5 bg-slate-300');
    initSliderSync('gallery-slider-container', 'gallery-dots-container', 'w-6 bg-emerald-500', 'w-1.5 bg-slate-300');
});
</script>

@endsection
