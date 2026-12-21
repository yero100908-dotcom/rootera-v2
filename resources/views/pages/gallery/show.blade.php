@extends('layouts.app')

@php
    $projectIsCctv = ($project->category === 'cctv_inspection')
        || str_contains(strtolower(($project->title ?? '') . ' ' . ($project->category_label ?? '')), 'cctv')
        || str_contains(strtolower($project->title ?? ''), 'kamera');

    $plumbingSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Plumber',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'image' => $project->display_thumbnail,
        'url' => route('galeri.show', $project->slug),
        'telephone' => '+6281385404000',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Gg. Mawar No.6B.1, Cijantung',
            'addressLocality' => 'Jakarta Timur',
            'addressRegion' => 'DKI Jakarta',
            'postalCode' => '13770',
            'addressCountry' => 'ID',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -6.3134,
            'longitude' => 106.8625,
        ],
        'areaServed' => $project->related_area_name,
        'description' => $seo['description'] ?? $project->title,
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Beranda',
                'item' => route('home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Galeri & Dokumentasi',
                'item' => route('galeri'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $project->title,
                'item' => route('galeri.show', $project->slug),
            ],
        ],
    ];

    $faqSchema = [];
    if (!empty($project->faq_items)) {
        $mainEntity = [];
        foreach ($project->faq_items as $faq) {
            if ($projectIsCctv && str_contains(strtolower(($faq['q'] ?? '') . ' ' . ($faq['a'] ?? '')), 'garansi')) {
                continue;
            }
            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }
        if (!empty($mainEntity)) {
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $mainEntity,
            ];
        }
    }

    $videoSchema = [];
    if ($project->media_type === 'video' && $project->display_media) {
        $videoSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $project->title,
            'description' => $project->problem_statement ?? $project->title,
            'thumbnailUrl' => [$project->display_thumbnail],
            'contentUrl' => $project->display_media,
            'embedUrl' => route('galeri.show', $project->slug),
            'uploadDate' => $project->created_at ? $project->created_at->toIso8601String() : '2026-08-25T08:00:00+07:00',
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp')
                ]
            ]
        ];
    }

    $imageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ImageObject',
        'name' => $project->title,
        'description' => $seo['description'] ?? $project->title,
        'contentUrl' => $project->display_thumbnail,
        'url' => route('galeri.show', $project->slug),
        'author' => [
            '@type' => 'Organization',
            'name' => 'Rootera Plumbing (PT Jawa Jaya Group)'
        ]
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode($plumbingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

<script type="application/ld+json">
{!! json_encode($imageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

@if(!empty($faqSchema))
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif

@if(!empty($videoSchema))
<script type="application/ld+json">
{!! json_encode($videoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif
@endpush

@section('content')
{{-- FIELD ENGINEERING REPORT HERO HEADER --}}
<div class="bg-slate-50 text-slate-900 py-10 sm:py-14 border-b border-slate-200">
    <div class="container max-w-6xl mx-auto px-4 sm:px-6">
        {{-- BREADCRUMBS --}}
        <nav class="text-xs sm:text-sm text-slate-500 mb-4 sm:mb-6 flex flex-wrap items-center gap-2 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors no-underline">Beranda</a>
            <span class="text-slate-400">/</span>
            <a href="{{ route('galeri') }}" class="hover:text-emerald-700 transition-colors no-underline">Galeri Studi Kasus</a>
            <span class="text-slate-400">/</span>
            <span class="text-slate-900 font-semibold truncate max-w-[200px] sm:max-w-md">{{ $project->title }}</span>
        </nav>

        {{-- STATUS BADGES --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Laporan Inspeksi &amp; Lapangan Resmi</span>
            </span>
            <span class="bg-white border border-slate-200 text-slate-700 text-xs font-bold px-3 py-1 rounded-full">
                {{ $project->category_label }}
            </span>
            @if($projectIsCctv)
            <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full">
                Rekaman HD &amp; Laporan Diagnostik
            </span>
            @else
            <span class="bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                Garansi {{ $project->warranty_days ?? 30 }} Hari
            </span>
            @endif
            <span class="bg-white border border-slate-200 text-slate-700 text-xs font-medium px-3 py-1 rounded-full">
                Area: {{ $project->related_area_name }}
            </span>
            <span class="bg-white border border-slate-200 text-slate-700 text-xs font-medium px-3 py-1 rounded-full">
                Sektor: {{ $project->project_client_type }}
            </span>
        </div>

        {{-- TITLE & METADATA --}}
        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
            {{ $project->title }}
        </h1>

        <div class="text-xs sm:text-sm text-slate-600 flex flex-wrap items-center gap-4 sm:gap-6 font-medium">
            <span>
                Tanggal Pengerjaan: <strong class="text-slate-900">{{ $project->created_at ? $project->created_at->format('d F Y') : 'Terbaru' }}</strong>
            </span>
            <span>
                Verifikasi: <strong class="text-emerald-700">Tim Teknik Rootera Plumbing (PT Jawa Jaya Group)</strong>
            </span>
        </div>
    </div>
</div>

{{-- MAIN CONTENT SECTION --}}
<section class="py-8 sm:py-14 bg-white">
    <div class="container max-w-6xl mx-auto px-4 sm:px-6">

        {{-- VISUAL HUB: INTERACTIVE BEFORE-AFTER SLIDER / VIDEO PLAYER / FEATURED PHOTO --}}
        <div class="mb-8 sm:mb-12">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                    Bukti Visual &amp; Komparasi Pengerjaan
                </h2>
                <span class="text-xs text-slate-500 font-semibold hidden sm:block">
                    Terverifikasi Tanpa Merusak Keramik
                </span>
            </div>

            @if($project->media_type === 'video' && $project->display_media)
                <div class="relative aspect-video max-h-[540px] bg-slate-900 rounded-2xl overflow-hidden border border-slate-200 flex items-center justify-center">
                    <video controls playsinline preload="metadata" poster="{{ $project->display_thumbnail }}" title="{{ $project->title }} - Rootera Plumbing" class="w-full h-full object-contain">
                        <source src="{{ $project->display_media }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                </div>
            @elseif($project->display_before_image)
                <x-before-after-slider
                    :beforeImage="$project->display_before_image"
                    :afterImage="$project->display_thumbnail"
                    :title="$project->title"
                    aspectRatio="aspect-[16/10] sm:aspect-[16/9] max-h-[540px]" />
            @else
                <div class="relative aspect-[16/9] max-h-[540px] overflow-hidden bg-slate-900 rounded-2xl border border-slate-200 flex items-center justify-center">
                    <img src="{{ $project->display_thumbnail }}" alt="Dokumentasi Pekerjaan - {{ $project->title }}" title="{{ $project->title }} - Rootera Plumbing" width="960" height="540" class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        {{-- TECHNICAL PARAMETERS BOX --}}
        <div class="mb-8 sm:mb-12">
            <div class="bg-slate-50 text-slate-900 p-6 sm:p-8 rounded-2xl border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6 pb-4 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <h2 class="text-base sm:text-xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">Parameter Lapangan &amp; Spesifikasi Teknik</h2>
                    </div>
                    <span class="text-xs text-slate-500 font-semibold font-mono">
                        Kode Proyek: #RT-{{ str_pad($project->id, 5, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- METRIC 1: ALAT UTAMA --}}
                    <div class="bg-white border border-slate-200 p-4 rounded-xl">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Peralatan Utama</div>
                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-1">
                            {{ $project->tool_used ?: 'Mesin Spiral Rotary RIDGID' }}
                        </div>
                    </div>

                    {{-- METRIC 2: SPESIFIKASI PIPA & PANJANG --}}
                    <div class="bg-white border border-slate-200 p-4 rounded-xl">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Spesifikasi Pipa</div>
                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-1">
                            {{ $project->pipe_specs ?: 'Pipa PVC Standard' }}
                            @if($project->pipe_length)
                                <span class="block text-[11px] text-slate-500 font-medium mt-0.5">Panjang: {{ $project->pipe_length }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- METRIC 3: DURASI PENGERJAAN --}}
                    <div class="bg-white border border-slate-200 p-4 rounded-xl">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Durasi Pengerjaan</div>
                        <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-1">
                            {{ $project->completion_time ?: '30-45 Menit' }}
                        </div>
                    </div>

                    {{-- METRIC 4: STATUS MUTU / GARANSI (GUARD NON-GARANSI CCTV) --}}
                    @if($projectIsCctv)
                    <div class="bg-white border border-slate-200 p-4 rounded-xl">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Output Inspeksi</div>
                        <div class="text-xs sm:text-sm font-extrabold text-emerald-700 mt-1">
                            Rekaman HD &amp; Titik Lokasi
                        </div>
                    </div>
                    @else
                    <div class="bg-white border border-emerald-200 p-4 rounded-xl">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Garansi Resmi</div>
                        <div class="text-xs sm:text-sm font-extrabold text-emerald-700 mt-1">
                            Garansi {{ $project->warranty_days ?? 30 }} Hari
                        </div>
                    </div>
                    @endif
                </div>

                @if($project->cost_estimate)
                <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between text-xs sm:text-sm">
                    <span class="text-slate-600 font-medium">Estimasi Biaya Pengerjaan Transparan:</span>
                    <span class="font-extrabold text-emerald-700 text-sm sm:text-base">Rp {{ number_format($project->cost_estimate, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- ENGINEERING BREAKDOWN: PROBLEM vs SOLUTION --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 sm:mb-12">
            {{-- ANALISIS PENYEBAB & KENDALA SUMBATAN --}}
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 text-rose-700 font-bold text-xs uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                        Tantangan &amp; Kendala Lapangan
                    </div>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">Diagnosa Kasus Sumbatan Pipa</h2>
                    <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line mb-4">
                        {{ $project->problem_statement }}
                    </p>

                    @if($project->technical_diagnosis)
                    <div class="bg-amber-50 border border-amber-200 p-3.5 rounded-xl text-xs text-amber-900 leading-relaxed mb-4">
                        <span class="font-extrabold block mb-1">Diagnosa Lapangan:</span>
                        {{ $project->technical_diagnosis }}
                    </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 text-xs text-rose-800 bg-rose-50 border border-rose-200 p-3.5 rounded-xl font-medium">
                    <span class="font-bold">Risiko Jika Dibiarkan:</span> Meluap ke area lantai, merusak plafon atau ubin, serta memicu bau tak sedap.
                </div>
            </div>

            {{-- METODOLOGI SOLUSI & EKSEKUSI TANPA BONGKAR --}}
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        Metodologi &amp; Solusi Rekayasa
                    </div>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                        {{ $projectIsCctv ? 'Tindakan Inspeksi Diagnostik Non-Destruktif' : 'Tindakan Pelancaran Tanpa Bongkar' }}
                    </h2>
                    <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line mb-4">
                        {{ $project->solution_and_action }}
                    </p>

                    <div class="bg-emerald-50 border border-emerald-200 p-3.5 rounded-xl text-xs text-emerald-900 leading-relaxed mb-4">
                        <span class="font-extrabold block mb-1">{{ $projectIsCctv ? 'Hasil Inspeksi Kamera:' : 'Hasil Pembersihan:' }}</span>
                        {{ $projectIsCctv ? 'Titik lokasi sumbatan atau kerusakan pipa terdeteksi secara presisi melalui rekaman kamera endoskopi tanpa membongkar bangunan.' : 'Endapan lemak beku dan kotoran berhasil diurai tuntas. Saluran pipa kembali mengalir lancar dengan debit penuh.' }}
                    </div>
                </div>

                @if($projectIsCctv)
                <div class="pt-4 border-t border-slate-100 text-xs text-slate-700 bg-slate-50 border border-slate-200 p-3.5 rounded-xl font-medium">
                    <span class="font-bold">Output Diagnostik:</span> File video rekaman inspeksi &amp; rekomendasi tindakan teknis diserahkan langsung ke pemilik properti.
                </div>
                @else
                <div class="pt-4 border-t border-slate-100 text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 p-3.5 rounded-xl font-medium">
                    <span class="font-bold">Jaminan Mutu:</span> Bergaransi tertulis {{ $project->warranty_days ?? 30 }} hari. Bebas biaya panggil ulang jika titik pipa yang sama kembali mampet.
                </div>
                @endif
            </div>
        </div>

        {{-- CONTEXTUAL WHATSAPP BOOKING CTA BOX --}}
        <div class="bg-slate-900 text-white p-6 sm:p-10 rounded-2xl border border-slate-800 mb-8 sm:mb-12 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 bg-emerald-600/20 text-emerald-300 border border-emerald-500/30 text-xs font-bold px-3 py-1 rounded-full uppercase mb-3">
                    Konsultasi &amp; Penanganan Cepat 24 Jam
                </div>
                <h2 class="text-xl sm:text-3xl font-extrabold text-white leading-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                    Mengalami Masalah Saluran Pipa Serupa di {{ $project->related_area_name }}?
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    @if($projectIsCctv)
                        Hubungi tim teknisi Rootera Plumbing (PT Jawa Jaya Group). Penelusuran jalur &amp; deteksi titik masalah pipa secara visual tanpa bongkar ubin.
                    @else
                        Hubungi tim teknisi Rootera Plumbing (PT Jawa Jaya Group). Konsultasi gratis, pelancaran pipa &amp; drainase tanpa bongkar keramik (bukan sedot WC), dengan garansi pengerjaan {{ $project->warranty_days ?? 30 }} hari.
                    @endif
                </p>
            </div>

            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya membaca laporan studi kasus [' . $project->title . ']. Saya memiliki masalah saluran pipa serupa dan ingin konsultasi/panggil teknisi.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="shrink-0 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl transition-colors flex items-center gap-2 no-underline">
                <span>Panggil Teknisi Kasus Serupa</span>
                <span aria-hidden="true">-&gt;</span>
            </a>
        </div>

        {{-- STANDAR TEKNOLOGI & PERALATAN --}}
        <x-equipment-showcase class="mb-8 sm:mb-12" />

        {{-- INTERNAL LINK AREA --}}
        <div class="bg-slate-50 border border-slate-200 p-6 sm:p-8 rounded-2xl mb-8 sm:mb-12 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-1 font-['Plus_Jakarta_Sans',sans-serif]">
                        Butuh Teknisi Pelancar Pipa di Area {{ $project->related_area_name }}?
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur ke lokasi Anda di {{ $project->related_area_name }} untuk layanan saluran mampet tanpa bongkar{{ $projectIsCctv ? '.' : ' dengan garansi resmi 30 hari.' }}
                    </p>
                </div>
            </div>
            <a href="{{ $project->related_area_url }}" class="shrink-0 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl transition-colors flex items-center gap-1.5 no-underline">
                <span>Lihat Area {{ $project->related_area_name }}</span>
                <span aria-hidden="true">-&gt;</span>
            </a>
        </div>

        {{-- TAG WILAYAH & KATA KUNCI TERKAIT --}}
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 mb-8 sm:mb-12">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Tag Wilayah &amp; Layanan Terkait</h2>
            <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
                Eksplorasi jangkauan area &amp; layanan terkait di kawasan <span class="font-bold text-slate-900">{{ $project->related_area_name }}</span>:
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($project->popular_tags as $tag)
                <a href="{{ $tag['url'] }}" class="rounded-full border border-slate-200 bg-slate-50 text-slate-700 text-xs sm:text-sm font-medium px-3.5 py-1.5 hover:border-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors inline-flex items-center no-underline">
                    {{ $tag['label'] }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- FAQ RELEVAN ACCORDION --}}
        @if(!empty($project->faq_items))
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 mb-8 sm:mb-12">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif]">Pertanyaan Sering Diajukan (FAQ)</h2>
            <div class="space-y-3" id="faq-accordion">
                @foreach($project->faq_items as $index => $faq)
                @if($projectIsCctv && str_contains(strtolower(($faq['q'] ?? '') . ' ' . ($faq['a'] ?? '')), 'garansi'))
                    @continue
                @endif
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button type="button" onclick="toggleFaq({{ $index }})" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-slate-900 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                        <span>{{ $faq['q'] }}</span>
                        <span id="faq-icon-{{ $index }}" class="text-base font-semibold text-slate-500 ml-2">+</span>
                    </button>
                    <div id="faq-body-{{ $index }}" class="hidden p-4 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200 bg-white">
                        {{ $faq['a'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- RELATED PROJECTS --}}
        @if($relatedProjects->isNotEmpty())
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif]">Dokumentasi Proyek Terkait Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedProjects as $rel)
                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col h-full group">
                    <a href="{{ route('galeri.show', $rel->slug) }}" class="block aspect-[16/10] overflow-hidden relative bg-slate-900 no-underline">
                        <img src="{{ $rel->display_thumbnail }}" alt="{{ $rel->title }}" width="480" height="300" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </a>
                    <div class="p-4 flex flex-col flex-grow justify-between">
                        <h3 class="text-sm font-bold text-slate-900 line-clamp-2 mb-2 leading-snug group-hover:text-emerald-700 transition-colors">
                            <a href="{{ route('galeri.show', $rel->slug) }}" class="text-inherit no-underline">
                                {{ $rel->title }}
                            </a>
                        </h3>
                        <a href="{{ route('galeri.show', $rel->slug) }}" class="text-xs font-bold text-slate-700 hover:text-emerald-700 flex items-center gap-1 mt-auto no-underline">
                            <span>Laporan Teknis</span>
                            <span aria-hidden="true">-&gt;</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

{{-- STICKY FLOATING CTA (MOBILE-FRIENDLY) --}}
<div class="fixed bottom-4 left-4 right-4 z-40 md:hidden">
    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya membaca laporan studi kasus [' . $project->title . ']. Saya memiliki masalah saluran pipa serupa dan ingin konsultasi/panggil teknisi.') }}"
       target="_blank"
       rel="noopener noreferrer"
       class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 no-underline border border-emerald-500">
        <span>Konsultasi Kasus Serupa via WhatsApp</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
function toggleFaq(index) {
    const body = document.getElementById(`faq-body-${index}`);
    const icon = document.getElementById(`faq-icon-${index}`);

    if (body.classList.contains('hidden')) {
        body.classList.remove('hidden');
        icon.textContent = '-';
    } else {
        body.classList.add('hidden');
        icon.textContent = '+';
    }
}
</script>
@endpush
