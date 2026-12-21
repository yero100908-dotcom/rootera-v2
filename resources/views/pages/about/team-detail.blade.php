@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$personSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    '@id' => url('/tentang-kami/tim/' . ($member['slug'] ?? 'rafael-abimanyu')) . '#person',
    'name' => $member['name'] ?? 'Rafael Abimanyu',
    'jobTitle' => $member['role'] ?? 'Founder & Lead Operations Specialist',
    'description' => $member['bio'] ?? 'Founder & Lead Operations Specialist Rootera Plumbing.',
    'image' => $member['image'] ?? asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    'url' => url()->current(),
    'worksFor' => [
        '@type' => 'Plumber',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'url' => url('/'),
    ],
    'knowsAbout' => $member['knows_about'] ?? [
        'Saluran Air Mampet',
        'Teknologi Pelancaran Pipa Tanpa Bongkar',
        'High-Pressure Hydro Jetting',
        'Inspeksi Pipa CCTV',
    ],
    'contactPoint' => [
        '@type' => 'ContactPoint',
        'telephone' => '+6281385404000',
        'contactType' => 'customer service',
        'areaServed' => 'ID',
        'availableLanguage' => ['Indonesian'],
    ],
];

$breadcrumbsSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $member['name'] ?? 'Rafael Abimanyu', 'item' => url()->current()],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO SPLIT BIOGRAPHY --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-1.5 sm:gap-2 text-xs text-[#475569] mb-6 font-medium flex-wrap" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('tentang-kami') }}" class="hover:text-[#059669] transition-colors">Tentang Kami</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">{{ $member['name'] }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5 flex flex-col items-center lg:items-start">
                <div class="w-full max-w-[340px] aspect-[4/5] rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC]">
                    <img src="{{ $member['image'] }}"
                         alt="{{ $member['alt'] ?? $member['name'] }}"
                         width="340"
                         height="425"
                         loading="eager"
                         class="w-full h-full object-cover object-top">
                </div>
                <div class="mt-3 text-center lg:text-left">
                    <span class="inline-block px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0]">
                        {{ $member['badge'] ?? 'FOUNDER & EXECUTIVE LEADER' }}
                    </span>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">
                        Profil Pimpinan &amp; Otoritas Teknis
                    </p>
                    <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-2">
                        {{ $member['name'] }}
                    </h1>
                    <p class="text-base sm:text-lg font-semibold text-[#475569]">
                        {{ $member['role'] }} &mdash; Rootera Plumbing (PT Jawa Jaya Group)
                    </p>
                </div>

                @if(!empty($member['quote']))
                <blockquote class="text-sm sm:text-base text-[#0F172A] italic leading-relaxed bg-[#F8FAFC] p-5 rounded-xl border-l-4 border-[#059669] border-y border-r border-[#E2E8F0]">
                    &ldquo;{{ $member['quote'] }}&rdquo;
                </blockquote>
                @endif

                <div class="grid grid-cols-3 gap-3 pt-1">
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl text-center">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#0F172A]">3+ Tahun</div>
                        <div class="text-[11px] sm:text-xs font-medium text-[#475569] mt-1">Pengalaman Lapangan</div>
                    </div>
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl text-center">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#059669]">1.000+</div>
                        <div class="text-[11px] sm:text-xs font-medium text-[#475569] mt-1">Kasus Pipa Selesai</div>
                    </div>
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl text-center">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-extrabold text-[#0F172A]">100%</div>
                        <div class="text-[11px] sm:text-xs font-medium text-[#475569] mt-1">Standar Mutu Rootera</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. BIOGRAFI --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]" aria-labelledby="bio-narrative-heading">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">Rekam Jejak &amp; Filosofi</p>
            <h2 id="bio-narrative-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                Perjalanan Pendiri: Mengakar dari Lapangan
            </h2>
            <p class="text-[#475569] text-sm mt-1.5">
                Pengalaman langsung di layanan customer service dan teknis lapangan membentuk standar kerja non-destruktif Rootera Plumbing.
            </p>
        </div>

        <div class="space-y-6">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 sm:p-8">
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-xl font-bold text-[#0F172A] mb-3">
                    1. {{ $member['bio_part1_title'] ?? 'Dari Meja Kantor hingga Saluran Lapangan' }}
                </h3>
                <div class="text-[#475569] text-sm sm:text-base leading-relaxed space-y-3">
                    @if(!empty($member['bio_part1']))
                        @foreach(explode("\n\n", $member['bio_part1']) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    @else
                        <p>
                            Keunggulan operasional Rafael Abimanyu tumbuh langsung dari praktik di lapangan. Mengawali peran dari meja administrasi dan customer service, ia mendengar langsung keluhan pelanggan mengenai pengerjaan bongkar lantai yang tidak perlu serta biaya tidak transparan.
                        </p>
                        <p>
                            Rafael kemudian turun langsung mengoperasikan mesin spiral RIDGID, menangani penumpukan lemak grease trap restoran komersial, hingga pipa saluran gedung bertingkat.
                        </p>
                    @endif
                </div>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 sm:p-8">
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-xl font-bold text-[#0F172A] mb-3">
                    2. {{ $member['bio_part2_title'] ?? 'Titik Balik Lahirnya Rootera Plumbing' }}
                </h3>
                <div class="text-[#475569] text-sm sm:text-base leading-relaxed space-y-3">
                    @if(!empty($member['bio_part2']))
                        @foreach(explode("\n\n", $member['bio_part2']) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    @else
                        <p>
                            Dari pengalaman di kantor dan lapangan tersebut, terlihat celah utama industri sanitasi: masyarakat membutuhkan penyedia jasa yang mengerti anatomi pipa modern, jujur soal biaya, dan menjaga struktur bangunan pelanggan.
                        </p>
                        <p>
                            Rootera Plumbing dibangun di bawah naungan PT Jawa Jaya Group dengan standar metode non-destruktif, armada terkalibrasi, dan protokol K3 yang terukur.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. VISI & MISI PRIBADI --}}
<section class="py-12 sm:py-16 bg-[#0F172A] text-white" aria-labelledby="personal-vm-heading">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Leadership Commitment</p>
            <h2 id="personal-vm-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white tracking-tight">
                Visi &amp; Misi Pribadi Pimpinan
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
            <div class="md:col-span-5 bg-slate-800/80 border border-slate-700 rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400 block mb-2">Visi Kepemimpinan</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-white mb-3">Transformasi Profesi Sanitasi</h3>
                    <blockquote class="text-slate-200 text-sm italic leading-relaxed bg-[#0F172A] p-4 rounded-lg border-l-4 border-[#059669]">
                        &ldquo;{{ $member['personal_vision'] ?? 'Membangun standar layanan teknisi drainase di Indonesia sebagai profesi rekayasa sanitasi yang presisi, terukur, dan dipercaya oleh hunian maupun pelaku usaha.' }}&rdquo;
                    </blockquote>
                </div>
            </div>

            <div class="md:col-span-7 bg-slate-800/80 border border-slate-700 rounded-xl p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Komitmen Operasional</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-white mt-1 mb-4">Misi Pribadi {{ $member['name'] }}</h3>
                <ul class="space-y-3">
                    @if(!empty($member['personal_mission']))
                        @foreach($member['personal_mission'] as $idx => $misiItem)
                        <li class="flex items-start gap-3 bg-[#0F172A] p-3.5 rounded-lg border border-slate-700">
                            <span class="w-6 h-6 rounded bg-[#059669] text-white flex items-center justify-center text-xs font-bold shrink-0">{{ $idx + 1 }}</span>
                            <span class="text-xs sm:text-sm text-slate-200 leading-relaxed">{{ $misiItem }}</span>
                        </li>
                        @endforeach
                    @else
                        <li class="flex items-start gap-3 bg-[#0F172A] p-3.5 rounded-lg border border-slate-700">
                            <span class="w-6 h-6 rounded bg-[#059669] text-white flex items-center justify-center text-xs font-bold shrink-0">1</span>
                            <span class="text-xs sm:text-sm text-slate-200 leading-relaxed">Mengawal SOP kerja setiap armada teknisi agar konsisten pada mutu dan keamanan pipa.</span>
                        </li>
                        <li class="flex items-start gap-3 bg-[#0F172A] p-3.5 rounded-lg border border-slate-700">
                            <span class="w-6 h-6 rounded bg-[#059669] text-white flex items-center justify-center text-xs font-bold shrink-0">2</span>
                            <span class="text-xs sm:text-sm text-slate-200 leading-relaxed">Memperluas jangkauan layanan pelancaran saluran tanpa bongkar di Pulau Jawa, Lampung, dan Palembang.</span>
                        </li>
                        <li class="flex items-start gap-3 bg-[#0F172A] p-3.5 rounded-lg border border-slate-700">
                            <span class="w-6 h-6 rounded bg-[#059669] text-white flex items-center justify-center text-xs font-bold shrink-0">3</span>
                            <span class="text-xs sm:text-sm text-slate-200 leading-relaxed">Membina teknisi lokal agar menguasai teknik diagnostik, sertifikasi K3, dan integritas pelayanan.</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 4. EXPERTISE & RELATED ARTICLES --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF]" aria-labelledby="expertise-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="text-xs font-bold text-[#059669] uppercase tracking-wider mb-1">Technical Competency</p>
            <h2 id="expertise-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mb-5">
                Keahlian Khusus &amp; Spesialisasi Teknis
            </h2>
            <div class="flex flex-wrap gap-2.5">
                @php
                    $expertiseList = $member['expertise_badges'] ?? [
                        'Diagnostic Plumbing Systems',
                        'High-Pressure Hydro-Jetting',
                        'CCTV Pipeline Inspection',
                        'Grease Trap Engineering',
                        'Sanitary Risk Assessment',
                    ];
                @endphp
                @foreach($expertiseList as $exp)
                <span class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0]">
                    {{ $exp }}
                </span>
                @endforeach
            </div>
        </div>

        @if(isset($relatedArticles) && count($relatedArticles) > 0)
        <div>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold text-[#059669] uppercase tracking-wider">Edukasi Teknis</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                        Artikel Edukasi Solusi Pipa Terkait
                    </h2>
                </div>
                <a href="{{ route('blog') }}" class="text-sm font-semibold text-[#059669] hover:text-[#047857]">
                    Lihat Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedArticles as $art)
                <a href="{{ route('blog.show', $art->slug) }}" class="group bg-[#F8FAFC] rounded-xl overflow-hidden border border-[#E2E8F0] hover:border-[#059669] transition-colors flex flex-col justify-between">
                    <div>
                        <div class="aspect-video overflow-hidden bg-slate-200 border-b border-[#E2E8F0]">
                            <img src="{{ $art->thumbnail_url }}" alt="{{ $art->clean_title }}" loading="lazy" width="400" height="225" class="w-full h-full object-cover">
                        </div>
                        <div class="p-5">
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-sm sm:text-base font-bold text-[#0F172A] group-hover:text-[#059669] transition-colors line-clamp-2 mb-2">
                                {{ $art->clean_title }}
                            </h3>
                            <p class="text-xs text-[#475569] line-clamp-2 leading-relaxed">
                                {{ $art->excerpt }}
                            </p>
                        </div>
                    </div>
                    <div class="px-5 pb-5 text-xs font-semibold text-[#059669]">
                        Baca Artikel &rarr;
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-10 pt-8 border-t border-[#E2E8F0]">
            <a href="{{ route('tentang-kami') }}#expert-team" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0F172A] hover:text-[#059669] bg-[#F8FAFC] px-5 py-3 rounded-lg border border-[#E2E8F0] transition-colors min-h-[44px]">
                &larr; <span>Kembali ke Halaman Tentang Kami &amp; Struktur Tim</span>
            </a>
        </div>
    </div>
</section>
@endsection
