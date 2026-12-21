@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('meta_keywords', $seo['keywords'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$personSchemas = [];
foreach ($teamMembers ?? [] as $member) {
    $personSchemas[] = [
        '@type' => 'Person',
        '@id' => url('/tentang-kami') . '#person-' . \Illuminate\Support\Str::slug($member['name']),
        'name' => $member['name'],
        'jobTitle' => $member['role'],
        'description' => ($member['quote'] ?? '') . ' - ' . ($member['specialization'] ?? $member['role']),
        'image' => $member['image'] ?? '',
        'worksFor' => ['@id' => url('/') . '#organization'],
        'knowsAbout' => $member['knows_about'] ?? ['Drain Cleaning', 'Plumbing Maintenance'],
    ];
}

$aboutSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    '@id' => url('/tentang-kami') . '#webpage',
    'url' => url('/tentang-kami'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'mainEntity' => [
        '@type' => ['Plumber', 'LocalBusiness', 'Organization'],
        '@id' => url('/') . '#organization',
        'name' => 'Rootera Plumbing',
        'legalName' => 'PT Jawa Jaya Group',
        'foundingDate' => '2026-07-01',
        'founder' => [
            '@type' => 'Person',
            'name' => 'Rafael Abimanyu',
            'jobTitle' => 'Founder & Lead Operations Specialist',
        ],
        'parentOrganization' => [
            '@type' => 'Organization',
            'name' => 'PT Jawa Jaya Group',
        ],
        'url' => url('/'),
        'logo' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
        'telephone' => '+6281385404000',
        'priceRange' => 'Rp 300.000 - Rp 2.500.000',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo',
            'addressLocality' => 'Kota Jakarta Timur',
            'addressRegion' => 'DKI Jakarta',
            'postalCode' => '13770',
            'addressCountry' => 'ID',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -6.327526,
            'longitude' => 106.862779,
        ],
        'areaServed' => [
            ['@type' => 'Place', 'name' => 'Pulau Jawa'],
            ['@type' => 'AdministrativeArea', 'name' => 'Jabodetabek'],
            ['@type' => 'City', 'name' => 'Semarang'],
            ['@type' => 'AdministrativeArea', 'name' => 'Provinsi Lampung'],
            ['@type' => 'City', 'name' => 'Palembang'],
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '00:00',
            'closes' => '23:59',
        ],
        'sameAs' => [
            'https://rooteraplumbing.id',
            'https://www.instagram.com/rootera_plumbing/',
            'https://www.tiktok.com/@rooteraplumbing.id',
            'https://www.facebook.com/people/Jasa-Saluran-Pipa-Mampet/61591857691922/',
            'https://www.youtube.com/@RooteraPlumbing',
        ],
        'employee' => $personSchemas,
    ],
];

$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($aboutSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<div class="w-full overflow-x-hidden">
    {{-- 1. HERO HEADER --}}
    <section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
                <span class="text-[#94A3B8]">/</span>
                <span class="text-[#0F172A] font-semibold">Tentang Kami</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                        Divisi Teknis PT Jawa Jaya Group (PT J&amp;J Group)
                    </p>
                    <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                        Spesialis Pelancaran Pipa &amp; Drainase Tanpa Bongkar
                    </h1>
                    <p class="text-base sm:text-lg text-[#475569] leading-relaxed mb-6">
                        Rootera Plumbing menggabungkan mesin spiral elektrik RIDGID, Hydro-Jetting hingga 300 Bar, dan kamera inspeksi pipa untuk mengatasi saluran mampet serta pembersihan gutter di hunian maupun komersial — <strong>bukan layanan sedot WC</strong>.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi perbaikan saluran pipa mampet.') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm rounded-lg transition-colors min-h-[44px]">
                            <span>Konsultasi via WhatsApp 24 Jam</span>
                        </a>
                        <a href="#expert-team"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#0F172A] font-semibold text-sm rounded-lg border border-[#E2E8F0] transition-colors min-h-[44px]">
                            <span>Lihat Struktur Tim Rootera</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 grid grid-cols-2 gap-3">
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#0F172A]">15.000+</div>
                        <div class="text-xs font-semibold text-[#0F172A] mt-1">Pekerjaan Selesai</div>
                        <div class="text-[11px] text-[#475569]">Rumah, Resto &amp; Industri</div>
                    </div>
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#059669]">4.9 / 5.0</div>
                        <div class="text-xs font-semibold text-[#0F172A] mt-1">Rating Kepuasan</div>
                        <div class="text-[11px] text-[#475569]">1.200+ Ulasan Pelanggan</div>
                    </div>
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#0F172A]">50+</div>
                        <div class="text-xs font-semibold text-[#0F172A] mt-1">Teknisi Ber-SOP K3</div>
                        <div class="text-[11px] text-[#475569]">APD &amp; Sterilisasi Alat</div>
                    </div>
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#0F172A]">Pulau Jawa</div>
                        <div class="text-xs font-semibold text-[#0F172A] mt-1">+ Lampung &amp; Palembang</div>
                        <div class="text-[11px] text-[#475569]">Cabang Harian &amp; Proyek B2B</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SEJARAH & PT JAWA JAYA GROUP --}}
    <section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]" aria-labelledby="history-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 sm:p-10">
                <div class="mb-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">Sejarah &amp; Entitas Korporasi</p>
                    <h2 id="history-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                        Komitmen Teknis di Bawah Naungan PT Jawa Jaya Group (J&amp;J Group)
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-6 rounded-xl">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-3">
                            Titik Mula Dedikasi &amp; Visi Pendiri
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-3">
                            Didirikan pada <strong>1 Juli 2026</strong> dan diprakarsai oleh <strong>Rafael Abimanyu</strong>, Rootera Plumbing hadir membawa standar baru penanganan saluran pipa mampet tanpa membongkar keramik serta dengan transparansi biaya yang jelas di muka.
                        </p>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Pengalaman langsung menangani meja layanan pelanggan hingga pekerjaan teknis di lapangan mendorong Rootera berfokus pada metode mekanis yang menjaga struktur bangunan tetap utuh.
                        </p>
                    </div>

                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-6 rounded-xl">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-3">
                            Kekuatan Logistik PT Jawa Jaya Group
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-3">
                            Dengan pengalaman lebih dari satu dekade dalam manajemen layanan teknis di Indonesia, <strong>PT Jawa Jaya Group (J&amp;J Group)</strong> mendukung armada Rootera Plumbing dengan dukungan mesin terstandar, kepatuhan K3, serta ekspansi operasional seluruh Pulau Jawa ditambah cabang siaga di Lampung dan Palembang.
                        </p>
                        <p class="text-xs sm:text-sm text-[#0F172A] font-medium leading-relaxed border-l-4 border-[#059669] pl-3">
                            Dukungan holding memastikan transparansi harga, ketersediaan faktur pajak B2B, dan konsistensi mutu pengerjaan.
                        </p>
                    </div>
                </div>

                <div class="pt-6 border-t border-[#E2E8F0]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#475569] mb-4">Kanal Resmi &amp; Media Sosial</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                        <a href="https://rooteraplumbing.id" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">Website</span>
                            <span class="text-xs font-bold text-[#0F172A] truncate block mt-0.5">rooteraplumbing.id</span>
                        </a>
                        <a href="https://wa.me/6281385404000" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">WhatsApp 24 Jam</span>
                            <span class="text-xs font-bold text-[#059669] truncate block mt-0.5">0813-8540-4000</span>
                        </a>
                        <a href="https://www.instagram.com/rootera_plumbing/" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">Instagram</span>
                            <span class="text-xs font-bold text-[#0F172A] truncate block mt-0.5">@rootera_plumbing</span>
                        </a>
                        <a href="https://www.tiktok.com/@rooteraplumbing.id" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">TikTok</span>
                            <span class="text-xs font-bold text-[#0F172A] truncate block mt-0.5">@rooteraplumbing.id</span>
                        </a>
                        <a href="https://www.facebook.com/people/Jasa-Saluran-Pipa-Mampet/61591857691922/" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">Facebook</span>
                            <span class="text-xs font-bold text-[#0F172A] truncate block mt-0.5">Rootera Plumbing</span>
                        </a>
                        <a href="https://www.youtube.com/@RooteraPlumbing" target="_blank" rel="noopener noreferrer" class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] p-3 rounded-lg transition-colors">
                            <span class="text-[10px] uppercase font-bold text-[#475569] block">YouTube</span>
                            <span class="text-xs font-bold text-[#0F172A] truncate block mt-0.5">@RooteraPlumbing</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. VISI & MISI KORPORAT --}}
    <section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]" aria-labelledby="brand-vision-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Filosofi &amp; Landasan Layanan</p>
                <h2 id="brand-vision-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                    Visi &amp; Misi Korporat Rootera Plumbing
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
                <div class="md:col-span-5 bg-[#0F172A] text-white rounded-xl p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Visi Utama Brand</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-white mt-2 mb-4">
                            Standar Layanan Sanitasi Tanpa Bongkar
                        </h3>
                        <blockquote class="text-sm text-slate-200 italic leading-relaxed bg-slate-800/80 p-4 rounded-lg border-l-4 border-[#059669]">
                            &ldquo;Menjadi standar layanan perbaikan saluran pipa dan drainase di Indonesia dengan etika kerja transparan, alat terkalibrasi ramah bangunan, dan hasil yang teruji langsung.&rdquo;
                        </blockquote>
                    </div>
                    <p class="mt-6 pt-4 border-t border-slate-800 text-xs font-semibold text-emerald-400">
                        Standar Mutu PT Jawa Jaya Group
                    </p>
                </div>

                <div class="md:col-span-7 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-6 sm:p-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">4 Pilar Operasional</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-[#0F172A] mt-1 mb-5">Misi Korporat Rootera</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                            <div class="font-bold text-[#0F172A] text-sm mb-1">1. Preservasi Bangunan</div>
                            <p class="text-xs text-[#475569] leading-relaxed">
                                Mengutamakan solusi mekanis fleksibel dan inspeksi visual tanpa membongkar keramik atau merusak lantai properti.
                            </p>
                        </div>
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                            <div class="font-bold text-[#0F172A] text-sm mb-1">2. Transparansi Biaya</div>
                            <p class="text-xs text-[#475569] leading-relaxed">
                                Menghilangkan estimasi abu-abu melalui tarif yang disampaikan di muka, diagnosa faktual, dan bukti invoice.
                            </p>
                        </div>
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                            <div class="font-bold text-[#0F172A] text-sm mb-1">3. Respon Cabang Terukur</div>
                            <p class="text-xs text-[#475569] leading-relaxed">
                                Armada tim siaga harian di Jabodetabek, Semarang, Lampung, dan Palembang untuk penanganan cepat 24 jam.
                            </p>
                        </div>
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                            <div class="font-bold text-[#0F172A] text-sm mb-1">4. Edukasi Perawatan</div>
                            <p class="text-xs text-[#475569] leading-relaxed">
                                Memberikan panduan pencegahan kerak lemak dan pengendapan kepada pemilik hunian maupun dapur restoran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. STRUKTUR TIM & ARMADA --}}
    <section id="expert-team" class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]" aria-labelledby="team-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Tim &amp; Hierarki Karyawan</p>
                    <h2 id="team-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                        Struktur Tim Ahli &amp; Armada Lapangan
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="filterTeam('all')" id="tab-all" class="team-tab-btn px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#059669] text-white min-h-[40px]">
                        Semua Tim
                    </button>
                    <button type="button" onclick="filterTeam('pimpinan')" id="tab-pimpinan" class="team-tab-btn px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] border border-[#E2E8F0] hover:bg-slate-100 min-h-[40px]">
                        Pimpinan
                    </button>
                    <button type="button" onclick="filterTeam('staf-cs')" id="tab-staf-cs" class="team-tab-btn px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] border border-[#E2E8F0] hover:bg-slate-100 min-h-[40px]">
                        Staf &amp; CS
                    </button>
                    <button type="button" onclick="filterTeam('teknisi')" id="tab-teknisi" class="team-tab-btn px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] border border-[#E2E8F0] hover:bg-slate-100 min-h-[40px]">
                        Teknisi Lapangan
                    </button>
                </div>
            </div>

            <div id="team-showcase-container" class="space-y-10">
                {{-- TIER 1 --}}
                <div id="tier-pimpinan-wrapper" class="team-tier-block">
                    <div class="flex items-center gap-2.5 mb-5 pb-2 border-b border-[#E2E8F0]">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#0F172A] text-white">Tier 1</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A]">Founder &amp; Executive Leader</h3>
                    </div>

                    @foreach($teamMembers as $member)
                        @if(($member['tier'] ?? 0) === 1)
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col md:flex-row">
                            <div class="w-full md:w-72 aspect-[4/5] bg-slate-100 shrink-0">
                                <img src="{{ $member['image'] }}"
                                     alt="{{ $member['alt'] ?? $member['name'] }}"
                                     width="320"
                                     height="400"
                                     loading="eager"
                                     class="w-full h-full object-cover object-top">
                            </div>
                            <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0] mb-2">
                                        {{ $member['badge'] ?? 'FOUNDER & EXECUTIVE LEADER' }}
                                    </span>
                                    <h4 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-extrabold text-[#0F172A]">
                                        {{ $member['name'] }}
                                    </h4>
                                    <p class="text-sm font-semibold text-[#059669] mt-0.5">{{ $member['role'] }}</p>

                                    @if(!empty($member['experience']))
                                    <p class="text-xs font-medium text-[#475569] mt-2">{{ $member['experience'] }}</p>
                                    @endif

                                    @if(!empty($member['quote']))
                                    <blockquote class="text-xs sm:text-sm text-[#475569] italic leading-relaxed border-l-4 border-[#059669] pl-3 my-4 bg-[#F8FAFC] p-3.5 rounded-r-lg">
                                        &ldquo;{{ $member['quote'] }}&rdquo;
                                    </blockquote>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <span class="text-xs text-[#475569] font-medium">
                                        {{ $member['certification'] ?? 'Sertifikasi K3 & Technical Specialist' }}
                                    </span>
                                    @if(!empty($member['slug']))
                                    <a href="{{ route('tentang-kami.team-member', $member['slug']) }}"
                                       class="inline-flex items-center justify-center gap-2 text-xs sm:text-sm font-semibold py-2.5 px-5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white transition-colors min-h-[44px]">
                                        <span>Profil &amp; Biografi Lengkap</span> &rarr;
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>

                {{-- TIER 2 --}}
                <div id="tier-staf-cs-wrapper" class="team-tier-block">
                    <div class="flex items-center gap-2.5 mb-5 pb-2 border-b border-[#E2E8F0]">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#0F172A] text-white">Tier 2</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A]">Staf Kantor &amp; Customer Service</h3>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($teamMembers as $member)
                            @if(($member['tier'] ?? 0) === 2)
                            <div class="team-card bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-3 sm:p-4 text-center flex flex-col justify-between">
                                <div>
                                    <div class="aspect-[4/5] overflow-hidden rounded-lg bg-slate-100 border border-[#E2E8F0] relative">
                                        <img src="{{ $member['image'] }}"
                                             alt="{{ $member['alt'] ?? $member['name'] }}"
                                             width="320"
                                             height="400"
                                             loading="lazy"
                                             class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="mt-3">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#059669] block">
                                            {{ $member['badge'] ?? 'Staff Support' }}
                                        </span>
                                        <h4 class="font-['Plus_Jakarta_Sans',sans-serif] text-sm sm:text-base font-bold text-[#0F172A] truncate mt-0.5">
                                            {{ $member['name'] }}
                                        </h4>
                                        <p class="text-xs text-[#475569] truncate">{{ $member['role'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- TIER 3 --}}
                <div id="tier-teknisi-wrapper" class="team-tier-block">
                    <div class="flex items-center gap-2.5 mb-5 pb-2 border-b border-[#E2E8F0]">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#0F172A] text-white">Tier 3</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A]">Teknisi Armada Lapangan (24 Jam)</h3>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($teamMembers as $member)
                            @if(($member['tier'] ?? 0) === 3)
                            <div class="team-card bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between p-3">
                                <div>
                                    <div class="aspect-[4/5] overflow-hidden bg-slate-100 rounded-lg border border-[#E2E8F0]">
                                        <img src="{{ $member['image'] }}"
                                             alt="{{ $member['alt'] ?? $member['name'] }}"
                                             width="320"
                                             height="400"
                                             loading="lazy"
                                             class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="pt-3 pb-2">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#059669] block">
                                            {{ $member['badge'] ?? 'Teknisi' }}
                                        </span>
                                        <h4 class="font-['Plus_Jakarta_Sans',sans-serif] text-sm font-bold text-[#0F172A] leading-tight mt-0.5">
                                            {{ $member['name'] }}
                                        </h4>
                                        <p class="text-xs text-[#475569] mt-0.5 truncate">{{ $member['role'] }}</p>
                                        <div class="mt-1 text-[11px] text-[#0F172A] font-medium truncate">Area: {{ $member['area'] ?? 'Operasional' }}</div>
                                    </div>
                                </div>

                                <button type="button"
                                        onclick="openTechnicianModal({{ json_encode($member) }})"
                                        class="w-full py-2 px-3 bg-[#F8FAFC] hover:bg-[#059669] text-[#0F172A] hover:text-white font-semibold text-xs rounded-lg border border-[#E2E8F0] transition-colors min-h-[40px]">
                                    <span>Lihat Keahlian</span>
                                </button>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TECHNICIAN MODAL --}}
    <div id="tech-modal" class="fixed inset-0 z-50 bg-slate-950/70 hidden flex items-center justify-center p-4" onclick="closeTechnicianModal(event)">
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl max-w-md w-full overflow-hidden relative text-[#0F172A]" onclick="event.stopPropagation()">
            <button type="button" onclick="closeTechnicianModal()" class="absolute top-3 right-3 text-[#475569] hover:text-[#0F172A] w-8 h-8 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg flex items-center justify-center font-bold">
                &times;
            </button>

            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 rounded-lg overflow-hidden bg-slate-100 border border-[#E2E8F0] shrink-0">
                        <img id="modal-img" src="" alt="Teknisi Saluran Pipa Rootera Plumbing" width="64" height="64" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="min-w-0">
                        <span id="modal-badge" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0]"></span>
                        <div id="modal-name" class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mt-1 truncate"></div>
                        <p id="modal-role" class="text-xs text-[#475569] font-medium truncate"></p>
                        <p id="modal-area" class="text-xs text-[#059669] font-semibold mt-0.5 truncate"></p>
                    </div>
                </div>

                <div class="space-y-3 bg-[#F8FAFC] p-4 rounded-xl border border-[#E2E8F0] text-xs sm:text-sm">
                    <div>
                        <span class="text-[#475569] uppercase tracking-wider text-[10px] font-bold block">Keahlian &amp; Spesialisasi</span>
                        <p id="modal-spec" class="text-[#0F172A] font-medium mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[#475569] uppercase tracking-wider text-[10px] font-bold block">Alat &amp; Sertifikasi K3</span>
                        <p id="modal-cert" class="text-[#059669] font-semibold mt-0.5"></p>
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-2.5">
                    <a id="modal-wa-btn" href="#" target="_blank" rel="noopener" class="flex-1 bg-[#059669] hover:bg-[#047857] text-white font-semibold py-3 px-4 rounded-lg text-center text-xs sm:text-sm transition-colors flex items-center justify-center min-h-[44px]">
                        <span>Panggil Teknisi via WA</span>
                    </a>
                    <button type="button" onclick="closeTechnicianModal()" class="py-3 px-4 bg-[#F8FAFC] hover:bg-slate-200 text-[#0F172A] border border-[#E2E8F0] font-semibold rounded-lg text-xs min-h-[44px]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function filterTeam(category) {
        document.querySelectorAll('.team-tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#059669]', 'text-white');
            btn.classList.add('bg-[#FFFFFF]', 'text-[#0F172A]', 'border', 'border-[#E2E8F0]');
        });

        const activeBtn = document.getElementById('tab-' + category);
        if (activeBtn) {
            activeBtn.classList.remove('bg-[#FFFFFF]', 'text-[#0F172A]', 'border', 'border-[#E2E8F0]');
            activeBtn.classList.add('bg-[#059669]', 'text-white');
        }

        const tierPimpinan = document.getElementById('tier-pimpinan-wrapper');
        const tierStaf = document.getElementById('tier-staf-cs-wrapper');
        const tierTeknisi = document.getElementById('tier-teknisi-wrapper');

        tierPimpinan.style.display = (category === 'all' || category === 'pimpinan') ? 'block' : 'none';
        tierStaf.style.display = (category === 'all' || category === 'staf-cs') ? 'block' : 'none';
        tierTeknisi.style.display = (category === 'all' || category === 'teknisi') ? 'block' : 'none';
    }

    function openTechnicianModal(member) {
        document.getElementById('modal-img').src = member.image;
        document.getElementById('modal-img').alt = member.alt || (member.name + ' - Teknisi Saluran Pipa Rootera Plumbing');
        document.getElementById('modal-name').innerText = member.name;
        document.getElementById('modal-role').innerText = member.role;
        document.getElementById('modal-badge').innerText = member.badge || 'Teknisi Certified';
        document.getElementById('modal-area').innerText = 'Area: ' + (member.area || 'Operasional');
        document.getElementById('modal-spec').innerText = member.specialization || 'Pelancaran Saluran Air Mampet';
        document.getElementById('modal-cert').innerText = member.certification || 'Sertifikasi K3 Plumbing';

        const waText = encodeURIComponent('Halo Rootera, saya ingin panggil teknisi ' + member.name + ' (' + member.role + ') untuk lokasi saya.');
        document.getElementById('modal-wa-btn').href = 'https://wa.me/6281385404000?text=' + waText;

        document.getElementById('tech-modal').classList.remove('hidden');
    }

    function closeTechnicianModal() {
        document.getElementById('tech-modal').classList.add('hidden');
    }
    </script>

    {{-- 5. 4 PILAR UNGGULAN --}}
    <section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]" aria-labelledby="values-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Keunggulan Layanan</p>
                <h2 id="values-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                    4 Pilar Utama Rootera Plumbing
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($advantages as $adv)
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-[11px] uppercase font-bold tracking-wider px-2.5 py-0.5 rounded bg-white border border-[#E2E8F0] text-[#059669] mb-3">
                            {{ $adv['badge'] }}
                        </span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mb-2">{{ $adv['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">{{ $adv['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. SUB-HALAMAN INFORMASI --}}
    <section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]" aria-labelledby="subpages-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Dokumentasi &amp; Legalitas</p>
                <h2 id="subpages-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                    Pelajari Kredibilitas &amp; Standar Layanan Kami
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <a href="{{ route('tentang-kami.profil') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            Profil Perusahaan (PT Jawa Jaya Group)
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Ringkasan resmi entitas perusahaan, cakupan Pulau Jawa, Lampung &amp; Palembang, alur kerja K3, dan kontak B2B.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Buka Profil &rarr;</div>
                </a>

                <a href="{{ route('tentang-kami.peralatan-teknologi') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            Peralatan &amp; Teknologi Modern
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Spesifikasi Mesin Ridgid Amerika, Kamera CCTV Inspeksi Pipa, dan Hydro-Jetting 300 Bar.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Lihat Spesifikasi &rarr;</div>
                </a>

                <a href="{{ route('tentang-kami.portofolio-klien') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            Klien &amp; Portofolio B2B
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Rekam jejak pengerjaan di restoran, mall, gedung perkantoran, hingga kawasan industri.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Lihat Portofolio B2B &rarr;</div>
                </a>

                <a href="{{ route('garansi') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            Garansi Pelancaran 30 Hari
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Ketentuan SOP klaim garansi 30 hari, syarat pengecualian, dan prinsip Tuntas Baru Bayar.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Kebijakan Garansi &rarr;</div>
                </a>

                <a href="{{ route('tentang-kami.sop-sanitasi-k3') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            SOP Sanitasi &amp; K3
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Protokol APD teknisi, sterilisasi mesin 3 tahap, dan daftar periksa kebersihan area kerja.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Lihat Protokol K3 &rarr;</div>
                </a>

                <a href="{{ route('faq.index') }}" class="group bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] p-6 rounded-xl transition-colors flex flex-col justify-between">
                    <div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] group-hover:text-[#059669] mb-2">
                            FAQ / Pusat Bantuan
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                            Jawaban ringkas mengenai estimasi biaya, jangkauan wilayah, waktu respon, dan pembayaran.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-[#059669]">Buka Pusat Bantuan &rarr;</div>
                </a>
            </div>
        </div>
    </section>

    {{-- 7. WORKSHOP OPERASIONAL --}}
    <section class="py-12 sm:py-16 bg-[#FFFFFF]" aria-labelledby="workshop-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 space-y-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Pusat Logistik &amp; Kantor Pusat</p>
                        <h2 id="workshop-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                            Workshop &amp; Hub Operasional Utama
                        </h2>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Pusat pemeliharaan mesin spiral elektrik, unit hydro-jetting, serta koordinasi logistik teknisi Rootera Plumbing (PT Jawa Jaya Group).
                        </p>

                        <div class="space-y-3">
                            <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                                <h3 class="text-xs uppercase tracking-wider font-bold text-[#059669]">Alamat Kantor Pusat</h3>
                                <p class="text-sm font-bold text-[#0F172A] mt-1">Rootera Plumbing - Jasa Saluran Pipa Mampet</p>
                                <p class="text-xs text-[#475569] mt-0.5 leading-snug">
                                    Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo, Kota Jakarta Timur, DKI Jakarta 13770
                                </p>
                            </div>

                            <div class="bg-[#FFFFFF] border border-[#E2E8F0] p-4 rounded-xl">
                                <h3 class="text-xs uppercase tracking-wider font-bold text-[#0F172A]">Operasional &amp; Cakupan</h3>
                                <p class="text-sm font-semibold text-[#0F172A] mt-1">Operasional 24 Jam Nonstop (Senin – Minggu)</p>
                                <p class="text-xs text-[#475569] mt-0.5 leading-snug">
                                    Cabang siaga Jabodetabek, Semarang, Lampung, dan Palembang Raya, plus layanan proyek PT Jawa Jaya Group di seluruh Pulau Jawa.
                                </p>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="https://maps.google.com/?cid=16012437648585635749"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 w-full sm:w-auto bg-[#0F172A] hover:bg-[#059669] text-white font-semibold text-xs sm:text-sm py-3 px-6 rounded-lg transition-colors min-h-[44px]">
                                <span>Buka Petunjuk Arah Google Maps</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <x-google-map-embed height="h-[280px] sm:h-[340px] md:h-[380px]" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. CTA KONVERSI --}}
    <section class="py-12 sm:py-16 bg-[#0F172A] text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-3">Respon Darurat 24 Jam</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white mb-3">
                Butuh Bantuan Saluran Air Mampet Hari Ini?
            </h2>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mb-6 leading-relaxed">
                Konsultasikan kendala pipa rumah, restoran, kantor, atau pabrik Anda bersama tim Rootera Plumbing tanpa harus membongkar lantai.
            </p>
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya mau panggil teknisi pipa mampet.') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3.5 px-7 rounded-lg transition-colors min-h-[44px]">
                <span>Panggil Teknisi via WhatsApp (+62 813-8540-4000)</span>
            </a>
        </div>
    </section>
</div>
@endsection
