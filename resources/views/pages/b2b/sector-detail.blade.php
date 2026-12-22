@extends('layouts.app')

@section('schema-markup')
<?php
$sectorSlug = (isset($sector) && is_object($sector) && isset($sector->slug)) ? $sector->slug : '';
$sectorName = (isset($sector) && is_object($sector) && isset($sector->sector_name)) ? $sector->sector_name : 'Komersial';
$sectorDesc = (isset($sector) && is_object($sector) && isset($sector->short_description)) ? $sector->short_description : 'Layanan B2B Plumbing & Maintenance Kontrak Industri';
$sectorCityName = (isset($city) && is_object($city)) ? (' di ' . ($city->full_name ?? $city->name)) : '';
$sectorCanonical = url("/sektor-plumbing/{$sectorSlug}" . (isset($city) && is_object($city) && isset($city->slug) ? "/{$city->slug}" : ''));

$b2bOffers = [
    [
        '@type' => 'Offer',
        'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Kontrak Preventive Maintenance Plumbing Sektor ' . $sectorName,
            'description' => 'Pemeliharaan berkala sistem saluran pipa, riser vertikal, dan drainase gedung komersial.',
        ],
    ],
    [
        '@type' => 'Offer',
        'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Pembersihan Hydro Jetting 300 Bar & Grease Trap Sektor ' . $sectorName,
            'description' => 'Pembersihan gumpalan lemak beku dan limbah cair restoran/kafe dengan tekanan tinggi.',
        ],
    ],
    [
        '@type' => 'Offer',
        'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Layanan Plumbing Berbadan Hukum dengan Faktur Pajak PPN 11%',
            'description' => 'Penyediaan invoice resmi PT Jawa Jaya Group lengkap untuk kebutuhan finance korporat.',
        ],
    ],
];

$areaServedList = [];
if (isset($city) && is_object($city)) {
    $areaServedList[] = [
        '@type' => 'City',
        'name' => $city->full_name ?? $city->name,
    ];
    if (isset($city->districts)) {
        foreach ($city->districts->take(10) as $dist) {
            $areaServedList[] = [
                '@type' => 'AdministrativeArea',
                'name' => 'Kecamatan ' . $dist->name . ', ' . $city->name,
            ];
        }
    }
} else {
    $areaServedList[] = ['@type' => 'Place', 'name' => 'Pulau Jawa'];
    $areaServedList[] = ['@type' => 'AdministrativeArea', 'name' => 'Lampung'];
    $areaServedList[] = ['@type' => 'City', 'name' => 'Palembang'];
}

$mainB2BEntity = [
    '@type' => ['Plumber', 'LocalBusiness'],
    '@id' => $sectorCanonical . '#b2b-service',
    'name' => 'Rootera B2B Plumbing Sektor ' . $sectorName . $sectorCityName,
    'serviceType' => 'Commercial Plumbing & Maintenance',
    'description' => $sectorDesc,
    'url' => $sectorCanonical,
    'telephone' => config('rootera.telephone', '+6281385404000'),
    'image' => $sector->image_url ?? asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    'logo' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    'provider' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'url' => url('/'),
        'logo' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
        'telephone' => config('rootera.telephone', '+6281385404000'),
    ],
    'areaServed' => $areaServedList,
    'hasOfferCatalog' => [
        '@type' => 'OfferCatalog',
        'name' => 'Katalog Layanan B2B Commercial Plumbing ' . $sectorName,
        'itemListElement' => $b2bOffers,
    ],
];

$breadcrumbItems = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan B2B Komersial', 'item' => route('b2b.index')],
    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Sektor ' . $sectorName, 'item' => url("/sektor-plumbing/{$sectorSlug}")],
];

if (isset($city) && is_object($city)) {
    $breadcrumbItems[] = [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => $city->full_name ?? $city->name,
        'item' => $sectorCanonical,
    ];
}

$b2bGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        $mainB2BEntity,
        [
            '@type' => 'BreadcrumbList',
            '@id' => $sectorCanonical . '#breadcrumb',
            'itemListElement' => $breadcrumbItems,
        ],
        [
            '@type' => 'FAQPage',
            '@id' => $sectorCanonical . '#faq',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Apakah Rootera menyediakan Invoice Resmi dan e-Faktur PPN 11% untuk sektor ' . $sectorName . '?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Ya, seluruh pengerjaan B2B untuk ' . $sectorName . ' dilengkapi invoice resmi PT Jawa Jaya Group (J&J Group) beserta e-Faktur Pajak PPN 11% untuk pembukuan finance perusahaan Anda.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Bagaimana mekanisme kontrak Preventive Maintenance saluran pipa di ' . $sectorName . '?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Kami menyediakan paket maintenance berkala (bulanan/triwulan) mencakup Hydro Jetting gumpalan lemak, pembersihan grease trap, dan penanganan pipa riser dengan jaminan SLA respon darurat 24 jam.',
                    ],
                ],
            ],
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($b2bGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
@php
    $isSumselB2b = isset($city) && $city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan');
@endphp

{{-- 1. HERO SECTION --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-8 pb-12 sm:pt-12 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-6 font-medium flex-wrap" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('b2b.index') }}" class="hover:text-[#059669] transition-colors">Layanan B2B Komersial</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ url('/sektor-plumbing/' . $sectorSlug) }}" class="hover:text-[#059669] transition-colors">Sektor {{ $sectorName }}</a>
            @if(isset($city) && is_object($city))
                @if(isset($city->province))
                    <span class="text-[#94A3B8]">/</span>
                    <span class="text-[#475569]">{{ $city->province->name }}</span>
                @endif
                <span class="text-[#94A3B8]">/</span>
                <span class="text-[#0F172A] font-semibold">{{ $city->full_name ?? $city->name }}</span>
            @endif
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                    Corporate B2B Solution &mdash; Sektor {{ $sectorName }} @if(isset($city)) &middot; {{ $city->full_name }} @endif
                </p>

                <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-4">
                    @if(isset($city))
                        Jasa Plumbing &amp; Kontrak Maintenance Sektor {{ $sectorName }} di {{ $city->full_name }}
                    @else
                        {{ $sector->hero_headline ?? ('Jasa Plumbing & Maintenance Sektor ' . $sectorName) }}
                    @endif
                </h1>

                <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-6 max-w-3xl">
                    {{ $sector->short_description ?? 'Layanan khusus pengelola kawasan bisnis, ruko, restoran, dan gedung bertingkat.' }} Dikerjakan oleh teknisi ahli <strong>Rootera Plumbing (PT Jawa Jaya Group)</strong> menggunakan teknologi Hydro-Jetting 300 Bar dan Rotary Cable tanpa merusak pipa (bukan sedot WC).
                </p>

                <div class="flex flex-wrap gap-2 mb-7 text-xs font-semibold">
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Invoice Resmi PPN 11%</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Hydro Jetting 300 Bar</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Kontrak Maintenance SLA</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] px-3 py-1.5 rounded-lg">Legalitas PT/CV Lengkap</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Corporate Sales Rootera B2B, kami ingin konsultasi / panggil teknisi untuk sektor ' . $sectorName . (isset($city) ? ' di ' . $city->full_name : '')) }}"
                       target="_blank" rel="noopener"
                       class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-6 py-3.5 rounded-lg text-center flex items-center justify-center transition-colors min-h-[44px]">
                        <span>Ajukan Proposal / Kontrak B2B (WA 24 Jam)</span>
                    </a>
                    <a href="{{ route('b2b.contract', $sectorSlug) }}"
                       class="bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-sm px-6 py-3.5 rounded-lg text-center flex items-center justify-center transition-colors min-h-[44px]">
                        <span>Pengajuan SLA &amp; Maintenance</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-[#F8FAFC] rounded-xl p-4 border border-[#E2E8F0]">
                    <div class="relative aspect-[4/3] rounded-lg overflow-hidden mb-4 bg-slate-100 border border-[#E2E8F0]">
                        <img src="{{ $sector->image_url ?? asset('images/JnJ.webp') }}"
                             alt="Plumbing Sektor {{ $sectorName }} Rootera B2B"
                             width="480"
                             height="360"
                             class="w-full h-full object-cover"
                             loading="eager"
                             decoding="async">
                    </div>
                    <div class="space-y-2 text-xs text-[#475569]">
                        <div class="flex justify-between items-center py-1.5 border-b border-[#E2E8F0]">
                            <span>Segmen Klien</span>
                            <span class="font-bold text-[#0F172A]">Estate &amp; Corporate B2B</span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#E2E8F0]">
                            <span>Kapasitas Pipa</span>
                            <span class="font-bold text-[#059669]">Induk 4" s.d. 12" Inch</span>
                        </div>
                        <div class="flex justify-between items-center py-1.5">
                            <span>Legalitas Pajak</span>
                            <span class="font-bold text-[#0F172A]">PT Jawa Jaya Group (PPN 11%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. SOP WORKFLOW --}}
<section class="py-12 sm:py-16 bg-[#0F172A] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-emerald-400 font-bold text-xs uppercase tracking-wider">SOP Kerjasama B2B</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white mt-1">
                Alur Kerja Sama Korporat Sektor {{ $sectorName }}
            </h2>
            <p class="text-slate-300 text-sm mt-2">Sistematis, terstruktur, dan dilengkapi berita acara dari survey hingga e-Faktur.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="bg-slate-800/80 rounded-xl p-6 border border-slate-700">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">1</span>
                <h3 class="font-bold text-white text-base mb-2">Konsultasi &amp; Survey</h3>
                <p class="text-slate-300 text-xs leading-relaxed">Tim teknis B2B melakukan audit jalur pipa, pengukuran diameter, dan identifikasi titik sumbatan.</p>
            </div>

            <div class="bg-slate-800/80 rounded-xl p-6 border border-slate-700">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">2</span>
                <h3 class="font-bold text-white text-base mb-2">Penawaran &amp; PO Resmi</h3>
                <p class="text-slate-300 text-xs leading-relaxed">Penerbitan Surat Penawaran Harga (SPH) resmi PT Jawa Jaya Group beserta rincian SLA kerja sama.</p>
            </div>

            <div class="bg-slate-800/80 rounded-xl p-6 border border-slate-700">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">3</span>
                <h3 class="font-bold text-white text-base mb-2">Eksekusi &amp; Berita Acara</h3>
                <p class="text-slate-300 text-xs leading-relaxed">Pengerjaan Hydro Jetting 300 Bar oleh teknisi ber-SOP K3 disertai Berita Acara Pengerjaan (BAP).</p>
            </div>

            <div class="bg-slate-800/80 rounded-xl p-6 border border-slate-700">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">4</span>
                <h3 class="font-bold text-white text-base mb-2">Invoice PPN 11% &amp; Garansi</h3>
                <p class="text-slate-300 text-xs leading-relaxed">Penerbitan e-Faktur Pajak PPN 11% resmi untuk finance perusahaan disertai garansi pemeliharaan.</p>
            </div>
        </div>
    </div>
</section>

{{-- 3. DOKUMENTASI PROYEK KOMERSIAL --}}
@if(isset($galleries) && $galleries->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Dokumentasi Lapangan</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                    Galeri Pengerjaan Sektor Komersial
                </h2>
            </div>
            <a href="{{ route('galeri') }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs sm:text-sm">
                Lihat Semua Dokumentasi &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($galleries as $gal)
                <?php
                    $galTitle = $gal->title ?? ('Pengerjaan Sektor ' . $sectorName);
                    $galCategory = $gal->category_label ?? (isset($sector) ? $sector->sector_name : 'Komersial');
                    $galLoc = $gal->location_tag ?? ($city->full_name ?? ($city->name ?? 'Jabodetabek'));
                    $galDesc = $gal->description ?? 'Pelancaran saluran pipa tersumbat tanpa bongkar keramik menggunakan mesin rotary & hydro jetting.';
                    $galImg = $gal->display_thumbnail ?? ($gal->image_url ?? asset('images/JnJ.webp'));
                    $galDetailUrl = !empty($gal->slug) ? route('galeri.show', $gal->slug) : route('galeri');
                    $waText = 'Halo Rootera, saya ingin konsultasi pengerjaan serupa: ' . $galTitle . ' di ' . $galLoc;
                ?>
                <div class="bg-[#F8FAFC] rounded-xl border border-[#E2E8F0] overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                            <img src="{{ $galImg }}"
                                 alt="Dokumentasi Pengerjaan {{ $galTitle }} di {{ $city->name ?? 'Indonesia' }}"
                                 width="400"
                                 height="300"
                                 class="w-full h-full object-cover"
                                 loading="lazy"
                                 decoding="async">
                            <span class="absolute top-2.5 left-2.5 bg-[#0F172A] text-white text-[10px] font-semibold px-2 py-0.5 rounded uppercase">
                                {{ mb_strtoupper($galCategory) }}
                            </span>
                            <span class="absolute top-2.5 right-2.5 bg-[#059669] text-white text-[10px] font-semibold px-2 py-0.5 rounded truncate max-w-[120px]">
                                {{ $galLoc }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-sm text-[#0F172A] line-clamp-2 mb-1.5 leading-snug">
                                {{ $galTitle }}
                            </h3>
                            <p class="text-[#475569] text-xs line-clamp-2 leading-relaxed">
                                {{ $galDesc }}
                            </p>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <div class="flex items-center justify-between border-t border-[#E2E8F0] pt-3 text-xs">
                            <a href="{{ $galDetailUrl }}" class="text-[#0F172A] hover:text-[#059669] font-semibold">
                                Studi Kasus &rarr;
                            </a>
                            <a href="https://wa.me/6281385404000?text={{ urlencode($waText) }}" target="_blank" rel="noopener" class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-[11px] px-3 py-1.5 rounded-lg transition-colors">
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

{{-- 4. INDUSTRIAL HEAVY EQUIPMENT --}}
<?php
  $mediaService = app(\App\Services\MediaService::class);
  $toolkitImages = $mediaService->getToolkitImages();
?>
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Peralatan Industri B2B</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                Armada Alat Berat Sektor {{ $sectorName }}
            </h2>
            <p class="text-[#475569] text-sm mt-1">Dukungan alat kapasitas industri untuk melancarkan saluran utama tanpa merusak bangunan.</p>
        </div>

        <div class="grid grid-cols-1 {{ $isSumselB2b ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-6">
            <div class="bg-[#FFFFFF] rounded-xl overflow-hidden border border-[#E2E8F0]">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100 border-b border-[#E2E8F0]">
                    <img src="{{ $toolkitImages['hydro_jetting']['url'] }}" alt="Hydro Jetting 300 Bar Sektor {{ $sectorName }}" width="480" height="360" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-base text-[#0F172A] mb-1">Hydro Jetting High Pressure 300 Bar</h3>
                    <p class="text-[#475569] text-xs leading-relaxed">Pengikisan gumpalan lemak beku dan limbah cair di pipa utama restoran, hotel, dan pabrik.</p>
                </div>
            </div>

            <div class="bg-[#FFFFFF] rounded-xl overflow-hidden border border-[#E2E8F0]">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100 border-b border-[#E2E8F0]">
                    <img src="{{ $toolkitImages['heavy_duty']['url'] }}" alt="Mesin Rooter Commercial Sektor {{ $sectorName }}" width="480" height="360" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-base text-[#0F172A] mb-1">Mesin Rooter Commercial Heavy-Duty</h3>
                    <p class="text-[#475569] text-xs leading-relaxed">Penembus sumbatan keras, kain, dan endapan di jaringan drainase gedung bertingkat maupun ruko.</p>
                </div>
            </div>

            @if(!$isSumselB2b)
            <div class="bg-[#FFFFFF] rounded-xl overflow-hidden border border-[#E2E8F0]">
                <div class="aspect-[4/3] overflow-hidden bg-slate-100 border-b border-[#E2E8F0]">
                    <img src="{{ $toolkitImages['cctv_camera']['url'] }}" alt="Kamera CCTV Pipa Sektor {{ $sectorName }}" width="480" height="360" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-base text-[#0F172A] mb-1">Inspeksi Kamera Endoskop CCTV Pipa</h3>
                    <p class="text-[#475569] text-xs leading-relaxed">Investigasi visual kondisi dalam pipa riser vertikal dan jaringan drainase sebelum perbaikan.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- 5. KNOWLEDGE BASE --}}
@if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">B2B Knowledge Base</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Artikel Edukasi Sanitasi Komersial</h2>
            </div>
            <a href="{{ route('blog') }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs sm:text-sm">
                Lihat Semua Artikel &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedArticles as $art)
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col">
                    <div class="aspect-video bg-slate-100 overflow-hidden relative border-b border-[#E2E8F0]">
                        <img src="{{ $art->thumbnail_url ?? asset('images/JnJ.webp') }}" alt="{{ $art->title }}" width="480" height="270" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[#475569] text-[11px] font-semibold">{{ $art->published_at ? $art->published_at->format('d M Y') : 'Terbaru' }}</span>
                            <h3 class="font-bold text-base text-[#0F172A] mt-1 mb-2 line-clamp-2">{{ $art->title }}</h3>
                            <p class="text-[#475569] text-xs line-clamp-3 leading-relaxed mb-4">{{ Str::limit(strip_tags($art->content), 120) }}</p>
                        </div>
                        <a href="{{ route('blog.show', $art->slug) }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs mt-auto">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 6. SUB-DISTRICT OR NETWORK GEO MESH --}}
@if(isset($city) && isset($city->districts) && $city->districts->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Sub-District Geo Mesh</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                Cakupan Layanan Sektor {{ $sectorName }} di Kecamatan {{ $city->name }}
            </h2>
            <p class="text-[#475569] text-sm mt-1">Pilih lokasi kecamatan operasional bisnis Anda:</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($city->districts as $dist)
                <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $dist->slug) }}"
                   class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] hover:text-[#059669] text-[#0F172A] font-semibold text-xs p-3 rounded-lg transition-colors flex items-center justify-between gap-2">
                    <span class="truncate">{{ $dist->name }}</span>
                    <span class="shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@elseif(isset($allCities) && $allCities->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Network Coverage</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                Cakupan Layanan Sektor {{ $sectorName }} di Kota Operasional
            </h2>
            <p class="text-[#475569] text-sm mt-1">Pilih kota lokasi properti bisnis Anda:</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($allCities as $c)
                <a href="{{ url('/sektor-plumbing/' . $sectorSlug . '/' . $c->slug) }}"
                   class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] hover:text-[#059669] text-[#0F172A] font-semibold text-xs p-3.5 rounded-lg transition-colors flex items-center justify-between gap-2">
                    <span class="truncate">{{ $sectorName }} {{ $c->name }}</span>
                    <span class="shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. CONSULTATION BANNER --}}
<section class="bg-[#0F172A] text-white py-14 px-4 text-center">
    <div class="max-w-3xl mx-auto space-y-4">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold">
            Butuh Penanganan Darurat atau Penawaran SLA Sektor {{ $sectorName }}?
        </h2>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto">
            Tim corporate sales Rootera Plumbing (PT Jawa Jaya Group) siap memproses survei lokasi, kontrak maintenance berkala, dan faktur pajak PPN 11%.
        </p>
        <div class="pt-3">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Corporate Sales Rootera (PT Jawa Jaya Group), kami butuh panggil teknisi / kontrak B2B untuk sektor ' . $sectorName) }}"
               target="_blank" rel="noopener"
               class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-8 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                <span>Hubungi Corporate Sales B2B (WhatsApp 24 Jam)</span>
            </a>
        </div>
    </div>
</section>
@endsection
