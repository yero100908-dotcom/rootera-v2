@extends('layouts.app')

@section('schema-markup')
<?php
$propSlug = (isset($property) && is_object($property) && isset($property->slug)) ? $property->slug : '';
$propName = (isset($property) && is_object($property) && isset($property->name)) ? $property->name : 'Properti';
$propDesc = (isset($property) && is_object($property) && isset($property->meta_description)) ? $property->meta_description : "Jasa pelancaran saluran pipa mampet untuk {$propName} pengerjaan tanpa bongkar keramik bergaransi 30 hari.";
$propCityName = (isset($city) && is_object($city)) ? (' di ' . ($city->full_name ?? $city->name)) : '';
$propCanonical = url("/solusi-properti/{$propSlug}" . (isset($city) && is_object($city) && isset($city->slug) ? "/{$city->slug}" : ''));

$propOffers = [
    [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'itemOffered' => [
            '@type' => 'Service',
            'name' => 'Jasa Pelancaran Pipa Mampet ' . $propName . $propCityName,
            'description' => 'Pengerjaan cepat tanpa bongkar keramik, respon siaga cabang, garansi 30 hari.',
        ],
    ],
];

$areaServedList = [];
if (isset($city) && is_object($city)) {
    $areaServedList[] = ['@type' => 'City', 'name' => $city->full_name ?? $city->name];
    if (isset($city->districts)) {
        foreach ($city->districts->take(10) as $dist) {
            $areaServedList[] = ['@type' => 'AdministrativeArea', 'name' => 'Kecamatan ' . $dist->name . ', ' . $city->name];
        }
    }
} else {
    $areaServedList[] = ['@type' => 'Place', 'name' => 'Pulau Jawa'];
    $areaServedList[] = ['@type' => 'AdministrativeArea', 'name' => 'Lampung'];
    $areaServedList[] = ['@type' => 'City', 'name' => 'Palembang'];
}

$mainPropEntity = [
    '@type' => ['Plumber', 'LocalBusiness', 'EmergencyService'],
    '@id' => $propCanonical . '#property-service',
    'name' => 'Jasa Pelancaran Saluran Mampet ' . $propName . $propCityName,
    'serviceType' => 'Emergency Drain Cleaning',
    'description' => $propDesc,
    'url' => $propCanonical,
    'telephone' => config('rootera.telephone', '+6281385404000'),
    'image' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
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
        'name' => 'Katalog Layanan Pipa Mampet ' . $propName,
        'itemListElement' => $propOffers,
    ],
];

$breadcrumbItems = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Solusi Properti', 'item' => route('property.index')],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $propName, 'item' => url("/solusi-properti/{$propSlug}")],
];

if (isset($city) && is_object($city)) {
    $breadcrumbItems[] = [
        '@type' => 'ListItem',
        'position' => 4,
        'name' => $city->full_name ?? $city->name,
        'item' => $propCanonical,
    ];
}

$propGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        $mainPropEntity,
        [
            '@type' => 'BreadcrumbList',
            '@id' => $propCanonical . '#breadcrumb',
            'itemListElement' => $breadcrumbItems,
        ],
        [
            '@type' => 'FAQPage',
            '@id' => $propCanonical . '#faq',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Berapa lama estimasi teknisi pelancar pipa mampet tiba di lokasi ' . $propName . $propCityName . '?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Teknisi siaga terdekat disiagakan dengan estimasi waktu tiba rata-rata 30-45 menit di wilayah cabang aktif setelah konfirmasi jadwal via WhatsApp.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Apakah pengerjaan saluran mampet di ' . $propName . ' membutuhkan pembongkaran lantai?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Tidak ada pembongkaran keramik. Kami menggunakan teknologi mesin spiral rotary Ridgid yang melancarkan saluran mampet tanpa merusak lantai atau ubin Anda.',
                    ],
                ],
            ],
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($propGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<?php
  $mediaService = app(\App\Services\MediaService::class);
?>

{{-- 1. HERO EMERGENCY SPLIT LAYOUT --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-8 pb-12 sm:pt-12 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-6 font-medium flex-wrap" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('property.index') }}" class="hover:text-[#059669] transition-colors">Solusi Properti</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ url('/solusi-properti/' . $propSlug) }}" class="hover:text-[#059669] transition-colors">{{ $propName }}</a>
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
            <div class="lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                    Siaga 24 Jam &middot; {{ $propName }} @if(isset($city)) &middot; {{ $city->full_name }} @endif
                </p>

                <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-4">
                    Jasa Pelancaran Saluran Mampet {{ $propName }} @if(isset($city)) di {{ $city->full_name }} @endif
                </h1>

                <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-6">
                    Pengerjaan cepat {{ $property->estimated_time ?? '1-2 Jam Selesai' }} melancarkan wastafel, kloset, dan floor drain (bukan sedot WC). <strong>Tanpa bongkar keramik</strong>, bergaransi pelancaran 30 hari, serta dukungan teknisi siaga dari PT Jawa Jaya Group.
                </p>

                <div class="flex flex-wrap gap-2 mb-7 text-xs font-semibold">
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Tiba 30-45 Menit (Cabang)</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Tanpa Bongkar Keramik</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] px-3 py-1.5 rounded-lg">Garansi 30 Hari</span>
                    <span class="bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1.5 rounded-lg">Estimasi Terbuka via WhatsApp</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk properti ' . $propName . (isset($city) ? ' di area ' . $city->full_name : '') . '.') }}"
                       target="_blank" rel="noopener"
                       class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-6 py-3.5 rounded-lg text-center flex items-center justify-center transition-colors min-h-[44px]">
                        <span>Konsultasi &amp; Estimasi via WhatsApp</span>
                    </a>
                    <a href="tel:{{ config('rootera.telephone', '+6281385404000') }}"
                       class="bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-sm px-6 py-3.5 rounded-lg text-center flex items-center justify-center transition-colors min-h-[44px]">
                        <span>Telepon {{ config('rootera.display_phone_intl', '+62 813-8540-4000') }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-[#F8FAFC] text-[#0F172A] rounded-xl p-6 border border-[#E2E8F0]">
                    <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-4 mb-4">
                        <div>
                            <span class="text-xs font-bold text-[#059669] uppercase tracking-wider">Pesan Instan</span>
                            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A]">Estimasi &amp; Booking Cepat</h2>
                        </div>
                        <span class="bg-emerald-50 border border-emerald-200 text-[#059669] text-[11px] font-bold px-2.5 py-1 rounded">
                            Respon &lt; 3 Mnt
                        </span>
                    </div>

                    <div class="space-y-2.5 text-xs mb-5">
                        <div class="bg-[#FFFFFF] p-3 rounded-lg border border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-[#475569] font-medium">Area Layanan</span>
                            <span class="font-bold text-[#0F172A]">{{ $city->full_name ?? 'Pulau Jawa, Lampung & Palembang' }}</span>
                        </div>
                        <div class="bg-[#FFFFFF] p-3 rounded-lg border border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-[#475569] font-medium">Estimasi Tiba</span>
                            <span class="font-bold text-[#059669]">30 – 45 Menit (Cabang)</span>
                        </div>
                        <div class="bg-[#FFFFFF] p-3 rounded-lg border border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-[#475569] font-medium">Jaminan Pekerjaan</span>
                            <span class="font-bold text-[#0F172A]">Garansi 30 Hari (Lancar Baru Bayar)</span>
                        </div>
                    </div>

                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo CS Rootera, saya butuh jadwal pemanggilan teknisi pipa mampet untuk ' . $propName . (isset($city) ? ' di ' . $city->full_name : '')) }}"
                       target="_blank" rel="noopener"
                       class="w-full bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3 rounded-lg text-center flex items-center justify-center transition-colors min-h-[44px]">
                        <span>Chat WhatsApp Siaga 24 Jam</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. MASALAH SPESIFIK PROPERTI --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Penanganan Spesifik</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                Kendala Saluran Mampet di {{ $propName }}
            </h2>
            <p class="text-[#475569] text-sm mt-1">Pilih titik masalah yang terjadi untuk konsultasi dan pengerjaan teknisi:</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">DAPUR &amp; SINK</span>
                    <h3 class="font-bold text-base text-[#0F172A] mt-1 mb-2">Wastafel &amp; Sink Lemak Beku</h3>
                    <p class="text-[#475569] text-xs leading-relaxed mb-4">Sumbatan gumpalan minyak goreng membeku pada leher angsa P-trap dapur {{ $propName }}.</p>
                </div>
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, wastafel dapur di ' . $propName . ' mampet. Mohon panggil teknisi.') }}" target="_blank" rel="noopener" class="bg-[#F8FAFC] hover:bg-[#059669] hover:text-white border border-[#E2E8F0] text-[#0F172A] font-semibold text-xs py-2.5 px-4 rounded-lg text-center transition-colors">
                    Panggil Teknisi Wastafel &rarr;
                </a>
            </div>

            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">KAMAR MANDI</span>
                    <h3 class="font-bold text-base text-[#0F172A] mt-1 mb-2">Kloset &amp; WC Meluap</h3>
                    <p class="text-[#475569] text-xs leading-relaxed mb-4">Air WC meluap lambat turun akibat sumbatan pada leher kloset atau percabangan pipa (tanpa sedot WC).</p>
                </div>
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, kloset WC di ' . $propName . ' mampet meluap. Mohon teknisi darurat.') }}" target="_blank" rel="noopener" class="bg-[#F8FAFC] hover:bg-[#059669] hover:text-white border border-[#E2E8F0] text-[#0F172A] font-semibold text-xs py-2.5 px-4 rounded-lg text-center transition-colors">
                    Panggil Teknisi Kloset &rarr;
                </a>
            </div>

            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">DRAINASE</span>
                    <h3 class="font-bold text-base text-[#0F172A] mt-1 mb-2">Floor Drain &amp; Got Mampet</h3>
                    <p class="text-[#475569] text-xs leading-relaxed mb-4">Saluran pembuangan kamar mandi atau got menggenang akibat gumpalan rambut, sabun, dan pasir.</p>
                </div>
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, floor drain kamar mandi di ' . $propName . ' mampet. Mohon teknisi datang.') }}" target="_blank" rel="noopener" class="bg-[#F8FAFC] hover:bg-[#059669] hover:text-white border border-[#E2E8F0] text-[#0F172A] font-semibold text-xs py-2.5 px-4 rounded-lg text-center transition-colors">
                    Panggil Teknisi Floor Drain &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 3. FIELD GALLERY --}}
@if(isset($galleries) && $galleries->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Action Field Proof</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                    Dokumentasi Aksi Teknisi di {{ $propName }}
                </h2>
            </div>
            <a href="{{ route('galeri') }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs sm:text-sm">
                Lihat Foto Lainnya &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($galleries as $gal)
                <?php
                    $galTitle = $gal->title ?? ('Pengerjaan Pipa ' . $propName);
                    $galCategory = $gal->category_label ?? ($property->name ?? 'Properti');
                    $galLoc = $gal->location_tag ?? ($city->full_name ?? ($city->name ?? 'Jabodetabek'));
                    $galDesc = $gal->description ?? 'Pelancaran saluran mampet tuntas tanpa membongkar keramik lantai lokasi Anda.';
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
                            <h3 class="font-bold text-sm text-[#0F172A] line-clamp-2 mb-1.5 leading-snug">{{ $galTitle }}</h3>
                            <p class="text-[#475569] text-xs line-clamp-2 leading-relaxed">{{ $galDesc }}</p>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <div class="flex items-center justify-between border-t border-[#E2E8F0] pt-3 text-xs">
                            <a href="{{ $galDetailUrl }}" class="text-[#0F172A] hover:text-[#059669] font-semibold">Studi Kasus &rarr;</a>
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

{{-- 4. FAQ ACCORDION --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">FAQ Pemilik &amp; Penyewa</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                Pertanyaan Umum Pipa Mampet {{ $propName }}
            </h2>
        </div>

        <div class="space-y-3">
            <details class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] p-5 group">
                <summary class="font-bold text-[#0F172A] text-sm sm:text-base cursor-pointer flex justify-between items-center list-none">
                    <span>Berapa estimasi waktu teknisi tiba di {{ $propName }}?</span>
                    <span class="text-[#059669] font-bold">+</span>
                </summary>
                <p class="text-[#475569] text-xs sm:text-sm mt-3 leading-relaxed border-t border-[#E2E8F0] pt-3">
                    Teknisi terdekat disiagakan dari posko armada cabang dengan estimasi waktu tiba rata-rata 30–45 menit setelah konfirmasi jadwal via WhatsApp.
                </p>
            </details>

            <details class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] p-5 group">
                <summary class="font-bold text-[#0F172A] text-sm sm:text-base cursor-pointer flex justify-between items-center list-none">
                    <span>Apakah ada garansi pengerjaan?</span>
                    <span class="text-[#059669] font-bold">+</span>
                </summary>
                <p class="text-[#475569] text-xs sm:text-sm mt-3 leading-relaxed border-t border-[#E2E8F0] pt-3">
                    Ya, seluruh pengerjaan pelancaran saluran dilengkapi garansi resmi 30 hari. Jika saluran mampet kembali dalam masa garansi di titik yang sama, teknisi kami mengerjakan ulang tanpa biaya tambahan.
                </p>
            </details>

            <details class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] p-5 group">
                <summary class="font-bold text-[#0F172A] text-sm sm:text-base cursor-pointer flex justify-between items-center list-none">
                    <span>Apakah pengerjaan merusak lantai keramik?</span>
                    <span class="text-[#059669] font-bold">+</span>
                </summary>
                <p class="text-[#475569] text-xs sm:text-sm mt-3 leading-relaxed border-t border-[#E2E8F0] pt-3">
                    Tidak. Kami menggunakan mesin spiral rotary Ridgid yang dimasukkan langsung melalui lubang pembuangan tanpa membongkar lantai keramik Anda.
                </p>
            </details>
        </div>
    </div>
</section>

{{-- 5. RELATED ARTICLES --}}
@if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Panduan Perawatan</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Artikel Edukasi Pipa Mampet</h2>
            </div>
            <a href="{{ route('blog') }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs sm:text-sm">
                Lihat Artikel Panduan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedArticles as $art)
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col">
                    <div class="aspect-video bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                        <img src="{{ $art->thumbnail_url ?? asset('images/JnJ.webp') }}" alt="{{ $art->title }}" width="480" height="270" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[#475569] text-[11px] font-semibold">{{ $art->published_at ? $art->published_at->format('d M Y') : 'Terbaru' }}</span>
                            <h3 class="font-bold text-base text-[#0F172A] mt-1 mb-2 line-clamp-2">{{ $art->title }}</h3>
                            <p class="text-[#475569] text-xs line-clamp-3 leading-relaxed mb-4">{{ Str::limit(strip_tags($art->content), 120) }}</p>
                        </div>
                        <a href="{{ route('blog.show', $art->slug) }}" class="text-[#059669] hover:text-[#047857] font-semibold text-xs mt-auto">
                            Baca Panduan &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 6. SUB-DISTRICT OR CITY MESH --}}
@if(isset($city) && isset($city->districts) && $city->districts->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Sub-District Geo Mesh</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                Cakupan Layanan {{ $propName }} di Kecamatan {{ $city->name }}
            </h2>
            <p class="text-[#475569] text-sm mt-1">Pilih kecamatan Anda untuk detail wilayah:</p>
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
@elseif(isset($cities) && $cities->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Network Coverage</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                Cakupan Layanan {{ $propName }} di Kota Lainnya
            </h2>
            <p class="text-[#475569] text-sm mt-1">Pilih kota lokasi properti Anda:</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($cities as $c)
                <a href="{{ url('/solusi-properti/' . $propSlug . '/' . $c->slug) }}"
                   class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] hover:text-[#059669] text-[#0F172A] font-semibold text-xs p-3.5 rounded-lg transition-colors flex items-center justify-between gap-2">
                    <span class="truncate">{{ $propName }} {{ $c->name }}</span>
                    <span class="shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 7. CTA BANNER --}}
<section class="bg-[#0F172A] text-white py-14 px-4 text-center">
    <div class="max-w-3xl mx-auto space-y-4">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold">
            Butuh Panggil Teknisi Sekarang?
        </h2>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto">
            Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur ke {{ $propName }} @if(isset($city)) di {{ $city->full_name }} @endif dengan garansi pelancaran 30 hari dan ketentuan tuntas baru bayar.
        </p>
        <div class="pt-3 flex flex-col sm:flex-row gap-3 justify-center items-center">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saluran mampet di ' . $propName . (isset($city) ? ' di ' . $city->full_name : '') . ' butuh penanganan sekarang.') }}"
               target="_blank" rel="noopener"
               class="w-full sm:w-auto bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-7 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                <span>Panggil Teknisi WA (24 Jam)</span>
            </a>
            <a href="tel:+6281385404000"
               class="w-full sm:w-auto bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm px-7 py-3.5 rounded-lg border border-slate-700 inline-flex items-center justify-center transition-colors min-h-[44px]">
                <span>Telepon +62 813-8540-4000</span>
            </a>
        </div>
    </div>
</section>
@endsection
