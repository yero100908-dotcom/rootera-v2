@extends('layouts.app')

@php
    $rawWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $waPhone = ($rawWa !== '' && $rawWa !== '6281300000000') ? $rawWa : '6281385404000';
    $displayPhone = '+' . $waPhone;

    $isSumselArea = $city && (
        in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'))
    );
    $problemHaystack = strtolower(($problemSlug ?? '') . ' ' . ($sanitizedTitle ?? '') . ' ' . ($problemInfo['category_slug'] ?? ''));
    $isCctvProblem = str_contains($problemHaystack, 'cctv') || str_contains($problemHaystack, 'kamera') || str_contains($problemHaystack, 'inspeksi');

    $hasRealPhysicalBranch = $city && is_object($city)
        && (bool) ($city->has_physical_branch ?? false)
        && !empty($city->street_address)
        && !str_contains((string) $city->street_address, '(Pos Cabang');
@endphp

@section('schema-markup')
<?php
$locName = $locationLabel ?? ($city ? $city->full_name : "Pulau Jawa, Lampung & Palembang");

$faqData = [
    [
        'question' => "Apakah penanganan {$sanitizedTitle} di {$locName} ini membongkar lantai keramik?",
        'answer' => "Tidak. Teknisi Rootera Plumbing menggunakan teknologi mekanis spiral rotary Ridgid dan Hydro-Jetting tanpa bongkar, sehingga keramik dan dinding bangunan Anda tetap utuh dan bersih."
    ],
    [
        'question' => "Berapa lama estimasi pengerjaan hingga saluran pipa kembali normal?",
        'answer' => "Pengerjaan rata-rata membutuhkan waktu 1 hingga 2 jam tergantung tingkat keparahan sumbatan atau kondisi jaringan pipa."
    ],
    $isCctvProblem ? [
        'question' => "Apa hasil yang diperoleh dari layanan {$sanitizedTitle} di {$locName}?",
        'answer' => "Pelanggan memperoleh rekaman video HD hasil inspeksi lorong pipa beserta laporan audit titik sumbatan atau kerusakan secara akurat tanpa pembongkaran."
    ] : [
        'question' => "Apakah pengerjaan ini bergaransi resmi?",
        'answer' => "Ya, seluruh pengerjaan pelancaran saluran residensial dilengkapi garansi tuntas 30 hari kalender. Jika terjadi mampet kembali dalam masa garansi, teknisi kami melakukan pengerjaan ulang gratis."
    ],
    [
        'question' => "Berapa estimasi biaya layanan di Rootera Plumbing?",
        'answer' => "Biaya transparan mulai dari Rp 300.000 hingga Rp 450.000 untuk rumah tinggal. Tanpa biaya tersembunyi, pembayaran dilakukan setelah pengerjaan selesai."
    ]
];

$faqSchemaItems = [];
foreach ($faqData as $f) {
    $faqSchemaItems[] = [
        "@type" => "Question",
        "name" => $f['question'],
        "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => $f['answer']
        ]
    ];
}

$businessNode = [
    "@type" => ["Plumber", "LocalBusiness", "EmergencyService"],
    "@id" => url()->current() . "#service",
    "name" => "Rootera Plumbing - Solusi " . $sanitizedTitle . " di " . $locName,
    "url" => url()->current(),
    "telephone" => $displayPhone,
    "priceRange" => "Rp 300.000 - Rp 500.000",
    "image" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    "logo" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    "description" => $isCctvProblem
        ? "Layanan " . $sanitizedTitle . " di " . $locName . " menggunakan kamera endoskopi HD tanpa bongkar ubin."
        : "Layanan spesialis " . $sanitizedTitle . " terdekat di " . $locName . " 24 jam bergaransi tuntas tanpa bongkar ubin (bukan sedot WC).",
    "areaServed" => [
        "@type" => "AdministrativeArea",
        "name" => $locName
    ],
    "parentOrganization" => [
        "@type" => "Organization",
        "name" => "PT Jawa Jaya Group (J&J Group)",
        "url" => url('/profil')
    ],
    "hasOfferCatalog" => [
        "@type" => "OfferCatalog",
        "name" => "Katalog Layanan Pelancaran Pipa Mampet",
        "itemListElement" => [
            [
                "@type" => "Offer",
                "itemOffered" => [
                    "@type" => "Service",
                    "name" => $sanitizedTitle . " Residensial",
                    "description" => "Penanganan saluran pipa rumah tinggal tanpa bongkar keramik."
                ],
                "priceCurrency" => "IDR",
                "price" => (string) (preg_replace('/[^0-9]/', '', (string) ($problemInfo['price_home'] ?? '300000')) ?: '300000')
            ],
            [
                "@type" => "Offer",
                "itemOffered" => [
                    "@type" => "Service",
                    "name" => $sanitizedTitle . " Komersial B2B",
                    "description" => "Hydro-jetting tekanan tinggi & kontrak maintenance gedung/resto."
                ],
                "availability" => "https://schema.org/InStock"
            ]
        ]
    ]
];

if ($hasRealPhysicalBranch) {
    $businessNode['address'] = [
        "@type" => "PostalAddress",
        "streetAddress" => $city->street_address,
        "addressLocality" => $city->name,
        "addressRegion" => ($city->province && $city->province->name) ? $city->province->name : "Indonesia",
        "postalCode" => $city->postal_code ?? "10000",
        "addressCountry" => "ID"
    ];
}

$graphSchema = [
    "@context" => "https://schema.org",
    "@graph" => [
        $businessNode,
        [
            "@type" => "FAQPage",
            "@id" => url()->current() . "#faq",
            "mainEntity" => $faqSchemaItems
        ]
    ]
];
?>
<script type="application/ld+json">
{!! json_encode($graphSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
@php
    $waMsg = "Halo Rootera Plumbing, saya ingin konsultasi panggil teknisi untuk penanganan " . $sanitizedTitle . " di " . $locationLabel;
    $visibleGalleries = ($galleries ?? collect())->when($isSumselArea, function ($col) {
        return $col->reject(function ($g) {
            $h = strtolower(($g->title ?? '') . ' ' . ($g->category_label ?? '') . ' ' . ($g->slug ?? ''));
            return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
        });
    })->values();
@endphp

{{-- 1. HERO SECTION --}}
<section class="bg-white text-slate-900 pt-24 pb-14 sm:pt-28 sm:pb-16 border-b border-slate-200" aria-labelledby="page-title">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-800 text-xs font-bold uppercase tracking-wider mb-5">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>Respon Darurat 24 Jam Nonstop &middot; PT Jawa Jaya Group</span>
        </div>

        <h1 id="page-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight mb-4 max-w-4xl mx-auto font-['Plus_Jakarta_Sans',sans-serif]">
            Solusi {{ $sanitizedTitle }} di <span class="text-emerald-700">{{ $districtName ? $districtName . ', ' : '' }}{{ $city ? $city->full_name : 'Jabodetabek & Pulau Jawa' }}</span>
        </h1>

        <p class="text-slate-600 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto leading-relaxed mb-7">
            Penanganan spesialis saluran pipa &amp; drainase mampet (bukan sedot WC) menggunakan mesin rotasi kabel lentur &amp; hydro-jetting tanpa membongkar keramik atau merusak dinding rumah Anda.
        </p>

        {{-- 4 Horizontal Value Proposition Badges --}}
        <div class="flex flex-wrap justify-center items-center gap-2.5 mb-8">
            <span class="bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-semibold px-3.5 py-1.5 rounded-full">
                Tiba 30&ndash;45 Menit
            </span>
            @if(!$isCctvProblem)
            <span class="bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-semibold px-3.5 py-1.5 rounded-full">
                Garansi Pelancaran 30 Hari
            </span>
            @else
            <span class="bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-semibold px-3.5 py-1.5 rounded-full">
                Deteksi Visual 1080p HD
            </span>
            @endif
            <span class="bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-semibold px-3.5 py-1.5 rounded-full">
                Tanpa Bongkar Keramik
            </span>
            <span class="bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-semibold px-3.5 py-1.5 rounded-full">
                Biaya Transparan
            </span>
        </div>

        {{-- Direct CTA Buttons --}}
        <div class="flex flex-col sm:flex-row justify-center items-center gap-3 max-w-lg mx-auto">
            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waMsg) }}" target="_blank" rel="noopener"
               class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors flex items-center justify-center gap-2">
                <span>Panggil Teknisi (WhatsApp 24 Jam)</span>
            </a>
            <a href="tel:{{ $displayPhone }}"
               class="w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors flex items-center justify-center gap-2">
                <span>Telepon {{ $displayPhone }}</span>
            </a>
        </div>
    </div>
</section>

{{-- 2. GOOGLE DIRECT ANSWER / DIAGNOSTIC CARD --}}
<section class="py-10 sm:py-14 bg-slate-50 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="bg-white border border-slate-200 border-l-4 border-l-emerald-600 rounded-xl p-5 sm:p-6">
            <h2 class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1.5">Ringkasan Penanganan Teknis</h2>
            <p class="text-slate-800 text-sm sm:text-base leading-relaxed font-medium mb-4">
                Masalah <strong>{{ $sanitizedTitle }}</strong> di <strong>{{ $locationLabel }}</strong> paling sering disebabkan oleh penumpukan minyak lemak dapur, rontokan rambut di floor drain, atau sedimen kapur di belokan paralon PVC.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-200 text-xs font-bold text-slate-800">
                <div>
                    <span class="text-emerald-700">Metode:</span>
                    <span class="text-slate-600 font-semibold">Rotary &amp; Hydro-Jetting</span>
                </div>
                <div>
                    <span class="text-emerald-700">Waktu Pengerjaan:</span>
                    <span class="text-slate-600 font-semibold">1 &ndash; 2 Jam Tuntas</span>
                </div>
                <div>
                    <span class="text-emerald-700">Kimia Asam:</span>
                    <span class="text-slate-600 font-semibold">100% Bebas Soda Api</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. QUICK PROBLEM CARDS --}}
<section class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Klasifikasi Masalah</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">Jenis Pipa Mampet yang Sering Kami Tangani</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Pilih kategori masalah yang sesuai dengan kendala saluran air di lokasi Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-slate-50 hover:bg-white rounded-xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center text-xs font-bold mb-4">01</div>
                    <h3 class="font-bold text-base text-slate-900 mb-1.5">Wastafel Dapur Berlemak</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">Pengikisan kerak gumpalan minyak beku di leher angsa bak cuci piring tanpa membongkar meja dapur.</p>
                </div>
                <a href="{{ route('layanan.show', 'wastafel-mampet') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                    <span>Lihat Solusi Wastafel</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="bg-slate-50 hover:bg-white rounded-xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center text-xs font-bold mb-4">02</div>
                    <h3 class="font-bold text-base text-slate-900 mb-1.5">Floor Drain Kamar Mandi</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">Pembersihan rontokan rambut, gumpalan sabun, &amp; saringan drain menggenang di lantai mandi.</p>
                </div>
                <a href="{{ route('layanan.show', 'kamar-mandi-mampet') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                    <span>Lihat Solusi Floor Drain</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="bg-slate-50 hover:bg-white rounded-xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center text-xs font-bold mb-4">03</div>
                    <h3 class="font-bold text-base text-slate-900 mb-1.5">Kloset &amp; WC Toilet Meluap</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">Evakuasi sumbatan benda asing pada leher angsa WC duduk/jongkok secara higienis tanpa bongkar (bukan sedot WC).</p>
                </div>
                <a href="{{ route('layanan.show', 'wc-toilet-mampet') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                    <span>Lihat Solusi Kloset WC</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="bg-slate-50 hover:bg-white rounded-xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center text-xs font-bold mb-4">04</div>
                    <h3 class="font-bold text-base text-slate-900 mb-1.5">Got &amp; Talang Pembuangan</h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4">Pelancaran pipa induk pembuangan hujan, got perumahan, &amp; pengerukan bak kontrol sedimen.</p>
                </div>
                <a href="{{ route('layanan.show', 'got-saluran-pembuangan') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                    <span>Lihat Solusi Got &amp; Talang</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 4. ARMADA & PERALATAN KHUSUS --}}
@if(isset($toolkitImages) && is_array($toolkitImages))
<section class="py-12 sm:py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Spesifikasi Alat Kerja</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">Armada Teknologi Pipa Bebas Bongkar</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Dukungan alat standar industri internasional untuk hasil pembersihan presisi tanpa bongkar keramik.</p>
        </div>

        <div class="grid grid-cols-1 {{ $isSumselArea ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-6">
            {{-- Tool 1: Rotary --}}
            <div class="bg-white rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden bg-slate-900">
                        <img src="{{ $toolkitImages['heavy_duty']['url'] ?? asset('images/JnJ.webp') }}" alt="Mesin Cable Spiral Rotary Ridgid" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-slate-900 mb-1">Ridgid Cable Spiral Rotary</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Kabel baja spiral lentur berputar kecepatan tinggi menembus &amp; memotong gumpalan kotoran di belokan pipa paralon.</p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-0">
                    <span class="inline-block bg-slate-100 text-slate-700 text-[11px] font-bold px-3 py-1 rounded-full">Residensial &amp; Komersial</span>
                </div>
            </div>

            {{-- Tool 2: Hydro Jetter --}}
            <div class="bg-white rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden bg-slate-900">
                        <img src="{{ $toolkitImages['hydro_jetting']['url'] ?? asset('images/JnJ.webp') }}" alt="High-Pressure Hydro Jetting System" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-slate-900 mb-1">Hydro-Jetting High Pressure</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Penyemprotan air tekanan tinggi hingga 300 Bar untuk mengikis total kerak minyak beku restoran &amp; industri.</p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-0">
                    <span class="inline-block bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold px-3 py-1 rounded-full">Kapasitas Industri B2B</span>
                </div>
            </div>

            {{-- Tool 3: CCTV Camera (Omitted in Sumsel / Palembang) --}}
            @if(!$isSumselArea)
            <div class="bg-white rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden bg-slate-900">
                        <img src="{{ $toolkitImages['cctv_camera']['url'] ?? asset('images/JnJ.webp') }}" alt="Kamera CCTV Endoskop Inspeksi Pipa" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-slate-900 mb-1">Kamera CCTV Endoskop Pipa</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">Deteksi visual langsung kondisi dalam dinding pipa untuk melacak titik pipa bocor/pecah tersembunyi.</p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-0">
                    <span class="inline-block bg-slate-100 border border-slate-200 text-slate-800 text-[11px] font-bold px-3 py-1 rounded-full">Inspeksi Visual HD</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- 5. GALERI DOKUMENTASI PENGERJAAN LAPANGAN --}}
@if($visibleGalleries->isNotEmpty())
<section class="py-12 md:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Dokumentasi Lapangan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">Bukti Aksi Pengerjaan Real di Lapangan</h2>
            </div>
            <a href="{{ route('galeri') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                <span>Lihat Semua Galeri</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="flex md:grid flex-nowrap overflow-x-auto md:overflow-x-visible sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 pb-4 md:pb-0 snap-x snap-mandatory -mx-4 px-4 md:mx-0 md:px-0">
            @foreach($visibleGalleries as $gal)
                @php
                    $galTitle = $gal->title ?? ('Pengerjaan ' . $sanitizedTitle);
                    $galCategory = $gal->category_label ?? 'Komersial';
                    $galLoc = $gal->location_tag ?? ($districtName ?? ($city->name ?? 'Jabodetabek'));
                    $galDesc = $gal->description ?? 'Pelancaran saluran pipa tersumbat tanpa bongkar keramik menggunakan mesin rotary & hydro jetting.';
                    $galImg = $gal->display_thumbnail ?? ($gal->image_url ?? asset('images/JnJ.webp'));
                    $galDetailUrl = !empty($gal->slug) ? route('galeri.show', $gal->slug) : route('galeri');
                    $galWaText = "Halo Rootera, saya ingin konsultasi pengerjaan serupa: " . $galTitle . " di " . $galLoc;
                @endphp
                <div class="flex-shrink-0 w-[82vw] sm:w-[280px] md:w-auto snap-center bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-emerald-600 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                            <img src="{{ $galImg }}" alt="Dokumentasi Pengerjaan {{ $galTitle }} di {{ $galLoc }}" class="w-full h-full object-cover" width="400" height="300" loading="lazy" decoding="async">

                            <span class="absolute top-3 left-3 bg-slate-900/90 border border-slate-700 text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">
                                {{ mb_strtoupper($galCategory) }}
                            </span>

                            <span class="absolute top-3 right-3 bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded truncate max-w-[120px]">
                                {{ $galLoc }}
                            </span>
                        </div>

                        <div class="p-4">
                            <h3 class="font-bold text-sm sm:text-base text-slate-900 line-clamp-2 mb-1.5 leading-snug">
                                {{ $galTitle }}
                            </h3>
                            <p class="text-slate-600 text-xs line-clamp-2 leading-relaxed">
                                {{ $galDesc }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 pt-0">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                            <a href="{{ $galDetailUrl }}" class="text-slate-700 hover:text-emerald-700 font-bold text-xs flex items-center gap-1">
                                <span>Studi Kasus</span>
                                <span>&rarr;</span>
                            </a>
                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($galWaText) }}" target="_blank" rel="noopener"
                               class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] px-3 py-1.5 rounded-lg transition-colors">
                                Konsultasi
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 6. PERBANDINGAN METODE (Rootera vs Konvensional) --}}
<section class="py-12 sm:py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Perbandingan Keamanan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">Mengapa Harus Hindari Soda Api &amp; Pembongkaran?</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Bandingkan efek metode konvensional dengan teknologi pelancaran mekanis modern Rootera.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Konvensional --}}
            <div class="bg-white rounded-xl border border-red-200 p-6 relative overflow-hidden">
                <span class="inline-block bg-red-50 text-red-700 border border-red-200 font-bold text-[11px] px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                    Cara Konvensional / Soda Api
                </span>
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Metode Berisiko &amp; Merusak Struktur</h3>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-700">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span><strong>Soda Api Melelehkan Pipa:</strong> Reaksi panas ekstrim membuat sambungan pipa PVC melengkung &amp; bocor di dalam tanah.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span><strong>Pembongkaran Keramik Mahal:</strong> Membongkar ubin lantai membutuhkan biaya tukang besar dan membuat rumah berdebu.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span><strong>Mampet Kembali Dalam Hitungan Hari:</strong> Kotoran tidak terkikis habis, hanya terdorong sementara ke belokan pipa.</span>
                    </li>
                </ul>
            </div>

            {{-- Rootera Modern --}}
            <div class="bg-slate-900 text-white rounded-xl border border-slate-800 p-6 relative overflow-hidden">
                <span class="inline-block bg-emerald-600 text-white font-bold text-[11px] px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                    Metode Rootera Plumbing
                </span>
                <h3 class="text-lg font-extrabold text-white mb-4">Mekanis Spiral &amp; Hydro-Jetting</h3>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-200">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span><strong>Bebas Bongkar Lantai:</strong> Pipa ditangani langsung dari lubang afur atau drain tanpa merusak ubin keramik.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span><strong>Dinding Pipa Bersih Tuntas:</strong> Kabel spiral rotary mengikis habis sisa lemak beku &amp; rontokan rambut hingga lancar.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @if(!$isCctvProblem)
                        <span><strong>Garansi Pelancaran 30 Hari:</strong> Jaminan pengerjaan ulang gratis jika saluran kembali tersumbat dalam masa garansi.</span>
                        @else
                        <span><strong>Laporan Visual HD Akurat:</strong> Deteksi titik sumbatan atau kebocoran dengan rekaman kamera endoskopi tanpa bongkar.</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 7. PUSAT EDUKASI & ARTIKEL MASALAH PIPA --}}
@if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
<section class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Pusat Edukasi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">Artikel &amp; Panduan Perawatan Pipa</h2>
            </div>
            <a href="{{ route('blog') }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                <span>Lihat Artikel Lainnya</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($relatedArticles as $art)
                <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block mb-2">Artikel Edukasi</span>
                        <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-2 line-clamp-2 hover:text-emerald-700 transition-colors">
                            <a href="{{ route('blog.show', $art->slug) }}">{{ $art->title }}</a>
                        </h3>
                        <p class="text-slate-600 text-xs sm:text-sm line-clamp-3 leading-relaxed mb-4">
                            {{ Str::limit($art->excerpt, 110) }}
                        </p>
                    </div>
                    <a href="{{ route('blog.show', $art->slug) }}" class="text-emerald-700 hover:text-emerald-800 font-bold text-xs flex items-center gap-1">
                        <span>Baca Selengkapnya</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 8. SUB-DISTRICT GEO MESH / JANGKAUAN WILAYAH SEKITAR --}}
@if((isset($neighborDistricts) && $neighborDistricts->isNotEmpty()) || (isset($allCities) && $allCities->isNotEmpty()))
<section class="py-12 sm:py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-1 font-['Plus_Jakarta_Sans',sans-serif]">
                Jangkauan Area Teknisi di Sekitar {{ $locationLabel }}
            </h2>
            <p class="text-slate-600 text-xs sm:text-sm mb-6">Unit teknisi terdekat siap siaga meluncur ke lokasi Anda dengan estimasi waktu tempuh (ETA) efisien:</p>

            {{-- Neighbor Districts --}}
            @if(isset($neighborDistricts) && $neighborDistricts->isNotEmpty() && isset($city))
            <div class="mb-8">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-3">Kecamatan Terdekat di {{ $city->full_name }}</span>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach($neighborDistricts as $sib)
                        @php
                            $targetUrl = url('/jasa-saluran-mampet/' . $city->slug . '/' . $sib->slug);
                        @endphp
                        <a href="{{ $targetUrl }}" class="bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-600 text-slate-800 hover:text-emerald-700 p-3 rounded-lg text-xs font-bold transition-colors flex items-center justify-between group min-h-[44px]">
                            <div class="flex flex-col truncate">
                                <span class="truncate">{{ $sib->name }}</span>
                                <span class="text-[10px] text-emerald-700 font-semibold">Response ~ 20-30m</span>
                            </div>
                            <span class="text-emerald-700 shrink-0 ml-1">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- City Full Names --}}
            @if(isset($allCities) && $allCities->isNotEmpty())
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-3">Kota &amp; Kabupaten Operasional Utama</span>
                <div class="flex flex-wrap gap-2">
                    @foreach($allCities as $c)
                        @php
                            $isTargetSumsel = in_array($c->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
                                || ($c->province && str_contains(strtolower($c->province->slug ?? ''), 'sumatera-selatan'));
                        @endphp
                        @if(!($isCctvProblem && $isTargetSumsel))
                        <a href="{{ url('/solusi/' . $problemSlug . '/' . $c->slug) }}" class="bg-slate-50 hover:bg-slate-100 border border-slate-200 hover:border-emerald-600 text-slate-700 hover:text-slate-900 px-3.5 py-2 rounded-full text-xs font-semibold transition-colors inline-flex items-center min-h-[36px]">
                            <span>{{ $sanitizedTitle }} {{ $c->full_name }}</span>
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- 9. FAQ AKORDEON INTERAKTIF --}}
<section class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Pertanyaan Umum</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 font-['Plus_Jakarta_Sans',sans-serif]">FAQ Penanganan {{ $sanitizedTitle }}</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Jawaban resmi mengenai metode pengerjaan tanpa bongkar, estimasi biaya, &amp; standar layanan.</p>
        </div>

        <div class="space-y-3">
            @foreach($faqData as $idx => $faq)
                <details class="group bg-slate-50 rounded-xl border border-slate-200 p-5" {{ $idx === 0 ? 'open' : '' }}>
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-sm sm:text-base text-slate-900 list-none">
                        <span>{{ $faq['question'] }}</span>
                        <span class="ml-2 shrink-0 rounded-full bg-white p-1 text-slate-700 group-open:-rotate-180 transition duration-300 border border-slate-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-slate-600 text-xs sm:text-sm leading-relaxed border-t border-slate-200 pt-3">
                        {{ $faq['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@endsection
