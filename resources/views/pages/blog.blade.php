@extends('layouts.app')

@section('schema-markup')
<?php
$itemListElements = [];
if (isset($articles) && $articles->count() > 0) {
    foreach ($articles as $index => $art) {
        $itemListElements[] = [
            "@type" => "ListItem",
            "position" => $index + 1,
            "url" => route('blog.show', $art->slug),
            "name" => $art->clean_title,
            "item" => [
                "@type" => "BlogPosting",
                "headline" => $art->clean_title,
                "description" => Str::limit($art->excerpt ?? '', 150),
                "url" => route('blog.show', $art->slug),
                "datePublished" => $art->published_at?->toIso8601String() ?: now()->toIso8601String(),
                "image" => [$art->thumbnail_url],
                "author" => [
                    "@type" => "Organization",
                    "name" => "Rootera Plumbing",
                    "url" => url('/')
                ]
            ]
        ];
    }
}

$blogSchema = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => ["CollectionPage", "Blog"],
            "@id" => ($seo['canonical'] ?? url()->current()) . "#blog",
            "url" => $seo['canonical'] ?? url()->current(),
            "name" => $seo['title'] ?? "Portal Berita & Panduan Plumbing Indonesia | Rootera Plumbing",
            "description" => $seo['description'] ?? "Portal berita plumbing modern, artikel teknis sanitasi rumah & komersial B2B, komparasi material, serta video tutorial dari teknisi profesional Rootera.",
            "publisher" => [
                "@type" => "Organization",
                "name" => "Rootera Plumbing",
                "url" => url('/'),
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp')
                ]
            ],
            "mainEntity" => [
                "@type" => "ItemList",
                "numberOfItems" => count($itemListElements),
                "itemListElement" => $itemListElements
            ]
        ],
        [
            "@type" => "BreadcrumbList",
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
                    "name" => "Rootera News & Tech",
                    "item" => route('blog')
                ]
            ]
        ]
    ]
];
?>
<script type="application/ld+json">
{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

{{-- EDITORIAL CONTENT HUB HERO SECTION --}}
<section class="bg-slate-50 text-slate-900 pt-12 pb-14 md:pt-16 md:pb-16 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- PORTAL HEADER --}}
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-slate-200 pb-6 mb-8 md:mb-10">
            <div>
                <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 px-3.5 py-1 rounded-full text-xs font-bold text-emerald-700 uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span>Sanitation &amp; Plumbing Journal</span>
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                    Jurnal Teknik Sanitasi &amp; <span class="text-emerald-700">Investigasi Saluran Pipa</span>
                </h1>
            </div>
            <p class="text-slate-600 text-xs sm:text-sm max-w-md text-left md:text-right leading-relaxed font-medium">
                Wawasan investigasi lapangan, regulasi limbah komersial B2B PT Jawa Jaya Group, dan panduan pencegahan sumbatan perpipaan dari teknisi Rootera Plumbing.
            </p>
        </div>

        {{-- BENTO GRID HERO LAYOUT (8 COLS : 4 COLS) --}}
        @if(isset($headline) && $headline)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">

            {{-- SISI KIRI: HEADLINE UTAMA --}}
            <div class="lg:col-span-8 flex flex-col">
                <div class="bg-white border border-slate-200 hover:border-emerald-600 rounded-2xl overflow-hidden flex flex-col justify-between group h-full transition-colors">

                    {{-- MEDIA CONTAINER --}}
                    <div class="relative bg-slate-900 aspect-[16/10] sm:aspect-[16/9] overflow-hidden">
                        <a href="{{ route('blog.show', $headline->slug) }}" class="block w-full h-full">
                            <img src="{{ $headline->thumbnail_url }}" alt="{{ $headline->thumbnail_alt ?: $headline->clean_title }}" width="960" height="540" loading="eager" fetchpriority="high" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        {{-- BADGES --}}
                        <div class="absolute top-4 left-4 flex gap-2 flex-wrap z-10">
                            <span class="bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                                Headline Utama
                            </span>
                            <span class="bg-slate-900 text-slate-100 border border-slate-700 text-xs font-semibold px-3 py-1 rounded-md">
                                {{ $headline->category ?? 'Tips Rumah' }}
                            </span>
                        </div>

                        {{-- READ TIME & VIEWS OVERLAY --}}
                        <div class="absolute bottom-4 right-4 flex gap-2 z-10 text-xs font-bold">
                            <span class="bg-slate-900 text-white px-2.5 py-1 rounded-md">
                                {{ $headline->reading_time }} mnt baca
                            </span>
                            <span class="bg-slate-900 text-emerald-300 px-2.5 py-1 rounded-md">
                                {{ $headline->views }} views
                            </span>
                        </div>

                        @if($headline->youtube_video_id || $headline->post_type === 'video_guide')
                        <a href="{{ route('blog.show', $headline->slug) }}" aria-label="Tonton video {{ $headline->clean_title }}" class="absolute inset-0 flex items-center justify-center z-20">
                            <div class="w-16 h-16 rounded-full bg-rose-600 text-white flex items-center justify-center group-hover:scale-105 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 ml-1 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </a>
                        @endif
                    </div>

                    {{-- HEADLINE BODY --}}
                    <div class="p-6 sm:p-8 flex flex-col justify-between flex-grow bg-white border-t border-slate-200">
                        <div>
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold mb-3">
                                <span>{{ $headline->published_at?->translatedFormat('d F Y') }}</span>
                                <span>&bull;</span>
                                <span class="text-emerald-700 font-bold">{{ $headline->author ?: 'Redaksi Rootera' }}</span>
                            </div>

                            <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-900 leading-snug mb-3 group-hover:text-emerald-700 transition-colors font-['Plus_Jakarta_Sans',sans-serif]">
                                <a href="{{ route('blog.show', $headline->slug) }}" class="no-underline text-inherit">
                                    {{ $headline->clean_title }}
                                </a>
                            </h2>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6 line-clamp-3">
                                {{ Str::limit($headline->excerpt, 180) }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                            <span class="text-xs font-bold text-slate-600">Tim Riset Sanitasi Rootera</span>
                            <a href="{{ route('blog.show', $headline->slug) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-colors no-underline">
                                <span>Baca Artikel Utama</span>
                                <svg class="w-4 h-4 fill-none stroke-current shrink-0" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- SISI KANAN: SIDE HEADLINES --}}
            <div class="lg:col-span-4 flex flex-col gap-4">

                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-xs sm:text-sm font-extrabold tracking-wider text-slate-900 uppercase flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        <span>Highlight Redaksi</span>
                    </h2>
                    <span class="text-[11px] text-slate-500 font-bold">Trending Pilihan</span>
                </div>

                @foreach($sideHeadlines->take(2) as $side)
                <article class="group flex-1 bg-white border border-slate-200 hover:border-emerald-600 rounded-2xl p-4 sm:p-5 transition-colors flex flex-col justify-between">
                    <div>
                        <a href="{{ route('blog.show', $side->slug) }}" class="w-full aspect-[16/9] bg-slate-900 rounded-xl overflow-hidden relative block mb-3.5">
                            <img src="{{ $side->thumbnail_url }}" alt="{{ $side->thumbnail_alt ?: $side->clean_title }}" width="480" height="270" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                            <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded bg-slate-900 text-emerald-300 border border-slate-700">
                                    {{ $side->category ?? 'Tips Rumah' }}
                                </span>
                            </div>

                            <div class="absolute bottom-2.5 right-2.5 text-[10px] font-bold bg-slate-900 text-white px-2 py-0.5 rounded">
                                {{ $side->reading_time }} mnt
                            </div>

                            @if($side->youtube_video_id || $side->post_type === 'video_guide')
                            <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center">
                                <span class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs">▶</span>
                            </div>
                            @endif
                        </a>

                        <div class="flex items-center gap-2 text-[11px] text-slate-500 font-semibold mb-1.5">
                            <span>{{ $side->published_at?->translatedFormat('d M Y') }}</span>
                            <span>&bull;</span>
                            <span>{{ $side->views }} views</span>
                        </div>

                        <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition-colors line-clamp-2 leading-snug font-['Plus_Jakarta_Sans',sans-serif]">
                            <a href="{{ route('blog.show', $side->slug) }}" class="no-underline text-inherit">
                                {{ $side->clean_title }}
                            </a>
                        </h3>
                    </div>

                    <div class="pt-3 mt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500 text-[11px]">{{ $side->author ?: 'Tim Rootera' }}</span>
                        <a href="{{ route('blog.show', $side->slug) }}" class="text-emerald-700 font-bold flex items-center gap-1 no-underline text-[11px]">
                            <span>Baca</span>
                            <span aria-hidden="true">-&gt;</span>
                        </a>
                    </div>
                </article>
                @endforeach

            </div>

        </div>
        @endif

    </div>
</section>

{{-- MAIN NEWS SECTION --}}
<section class="py-10 sm:py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <h2 class="sr-only">Daftar Artikel dan Panduan Sanitasi</h2>

        {{-- FILTER BAR & PILAR CATEGORIES --}}
        <div class="bg-slate-50 rounded-2xl p-4 sm:p-6 border border-slate-200 mb-8 sm:mb-10 space-y-4">

            {{-- ROW 1: PILAR KATEGORI --}}
            <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4 border-b border-slate-200 pb-4">

                <div class="flex overflow-x-auto no-scrollbar gap-2 py-1 px-0.5 snap-x items-center" id="category-pills">
                    <a href="{{ route('blog', array_merge(request()->except('category', 'page'), ['category' => 'all'])) }}"
                       class="category-pill snap-start shrink-0 inline-flex items-center gap-1 px-3.5 py-2 rounded-full text-xs font-bold transition-colors no-underline {{ ($filterCategory ?? 'all') === 'all' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-600' }}">
                        <span>Semua ({{ array_sum($categoryCounts ?? []) }})</span>
                    </a>

                    @foreach($categories as $catKey => $catLabel)
                        <a href="{{ route('blog', array_merge(request()->except('category', 'page'), ['category' => $catKey])) }}"
                           class="category-pill snap-start shrink-0 inline-flex items-center gap-1 px-3.5 py-2 rounded-full text-xs font-bold transition-colors no-underline {{ ($filterCategory ?? '') === $catKey ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-emerald-600' }}">
                            <span>{{ $catLabel }} ({{ $categoryCounts[$catKey] ?? 0 }})</span>
                        </a>
                    @endforeach
                </div>

                {{-- SEARCH FORM --}}
                <form method="GET" action="{{ route('blog') }}" class="relative w-full lg:w-72 shrink-0">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari artikel, pipa, wastafel..."
                           class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 transition-colors bg-white">
                    <button type="submit" aria-label="Cari artikel" class="absolute right-3 top-1/2 -translate-y-1/2 bg-transparent border-none text-slate-500 hover:text-emerald-700 cursor-pointer p-1">
                        <svg class="w-4 h-4 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </button>
                </form>
            </div>

            {{-- ROW 2: CONTENT HUB TABS --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs pt-1">
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1 snap-x">
                    @php
                        $activeType = $filterPostType ?? request('type') ?? request('filter', 'all');
                        $hubTabs = [
                            'all'           => 'Semua',
                            'article'       => 'Edukasi Teknis',
                            'promo'         => 'Promo Khusus',
                            'news'          => 'Kabar Perusahaan',
                            'case_study'    => 'Studi Kasus B2B',
                            'press_release' => 'Press Release',
                            'video_guide'   => 'Video Panduan',
                        ];
                    @endphp

                    @foreach($hubTabs as $tabKey => $tabLabel)
                        @php
                            $isTabActive = ($activeType === $tabKey) || ($tabKey === 'video_guide' && $activeType === 'video');
                            $tabUrl = route('blog', array_merge(request()->except('type', 'filter', 'page'), ['type' => $tabKey]));
                            $count = $postTypeCounts[$tabKey] ?? null;
                        @endphp
                        <a href="{{ $tabUrl }}"
                           class="snap-start shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-bold transition-colors no-underline {{ $isTabActive ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-400 hover:text-slate-900' }}">
                            <span>{{ $tabLabel }}</span>
                            @if(isset($count))
                                <span class="text-[10px] px-1.5 py-0.5 rounded-full font-bold {{ $isTabActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $count }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>

                @if(!empty($search) || !empty($tag) || ($filterCategory ?? 'all') !== 'all' || ($activeType ?? 'all') !== 'all')
                <div class="shrink-0 self-end sm:self-auto">
                    <a href="{{ route('blog') }}" class="text-rose-600 font-bold hover:underline flex items-center gap-1 no-underline text-xs">
                        <span>&times; Reset Semua Filter</span>
                    </a>
                </div>
                @endif
            </div>

        </div>

        {{-- MAIN ARTICLES GRID --}}
        @if($articles->isEmpty())
        <div class="text-center py-12 px-4 bg-slate-50 rounded-2xl border border-slate-200 max-w-md mx-auto">
            <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-2">Tidak Ada Konten Ditemukan</h3>
            <p class="text-xs sm:text-sm text-slate-600 mb-4">Coba ubah filter tipe postingan, kata kunci pencarian, atau pilih kategori lainnya.</p>
            <a href="{{ route('blog') }}" class="inline-flex px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl no-underline transition-colors">Lihat Semua Konten</a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-12">
            @foreach($articles as $article)

            {{-- 1. KARTU PROMO KHUSUS --}}
            @if($article->isPromo())
            <article class="group bg-amber-50/40 border-2 border-amber-300 hover:border-amber-500 rounded-2xl overflow-hidden flex flex-col justify-between transition-colors">
                <div>
                    <a href="{{ route('blog.show', $article->slug) }}" class="relative aspect-[16/9] bg-slate-900 overflow-hidden block">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->thumbnail_alt ?: $article->clean_title }}" width="480" height="270" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        <div class="absolute top-3 left-3 flex gap-1.5 z-10 flex-wrap">
                            <span class="bg-rose-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                                Promo Khusus
                            </span>
                            @if($article->promo_end_date)
                                @if($article->promo_end_date->isPast())
                                    <span class="bg-rose-800 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                        Berakhir
                                    </span>
                                @elseif($article->promo_end_date->diffInHours(now()) <= 72)
                                    <span class="bg-amber-400 text-slate-900 text-[10px] font-bold px-2 py-0.5 rounded">
                                        Segera Berakhir
                                    </span>
                                @else
                                    <span class="bg-slate-900 text-amber-300 text-[10px] font-bold px-2 py-0.5 rounded">
                                        s/d {{ $article->promo_end_date->translatedFormat('d M') }}
                                    </span>
                                @endif
                            @endif
                        </div>

                        @if($article->promo_end_date && !$article->promo_end_date->isPast())
                        <div class="absolute bottom-0 inset-x-0 bg-slate-900/90 p-2.5 flex items-center justify-between text-white text-[10px] font-bold">
                            <span class="text-amber-300">Masa Berlaku Promo</span>
                            <span class="font-mono text-white">
                                {{ $article->promo_end_date->translatedFormat('d F Y, H:i') }} WIB
                            </span>
                        </div>
                        @endif
                    </a>

                    <div class="p-5">
                        <div class="flex items-center gap-2 text-[11px] text-amber-800 font-semibold mb-2">
                            <span>Penawaran Spesial</span>
                            <span>&bull;</span>
                            <span>{{ $article->views }} peminat</span>
                        </div>

                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-amber-800 transition-colors line-clamp-2 leading-snug mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                            <a href="{{ route('blog.show', $article->slug) }}" class="no-underline text-inherit">
                                {{ $article->clean_title }}
                            </a>
                        </h3>

                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed mb-3">
                            {{ Str::limit($article->excerpt, 115) }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-4 pt-3 border-t border-amber-200 flex items-center justify-between w-full bg-amber-50/70">
                    <span class="text-[11px] font-bold text-amber-900">Promo Diskon</span>
                    <a href="{{ route('blog.show', $article->slug) }}" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg flex items-center gap-1.5 transition-colors no-underline">
                        <span>Lihat Promo</span>
                        <svg class="w-3.5 h-3.5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </article>

            {{-- 2. KARTU STUDI KASUS & PORTOFOLIO B2B --}}
            @elseif($article->isCaseStudy())
            <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <a href="{{ route('blog.show', $article->slug) }}" class="relative aspect-[16/9] bg-slate-900 overflow-hidden block">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->thumbnail_alt ?: $article->clean_title }}" width="480" height="270" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        <div class="absolute top-3 left-3 flex gap-2 z-10">
                            <span class="bg-slate-900 text-emerald-300 border border-slate-700 text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                                Studi Kasus B2B
                            </span>
                        </div>

                        <div class="absolute bottom-3 right-3 bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded z-10">
                            {{ $article->reading_time }} mnt
                        </div>
                    </a>

                    <div class="p-5">
                        @if($article->client_name || $article->location_geo)
                        <div class="flex items-center gap-2 text-[11px] font-bold text-slate-800 bg-slate-50 px-3 py-1.5 rounded-lg mb-2.5 border border-slate-200 flex-wrap">
                            @if($article->client_name)
                                <span class="truncate font-bold text-slate-900">{{ $article->client_name }}</span>
                            @endif
                            @if($article->client_name && $article->location_geo)
                                <span class="text-slate-400">&bull;</span>
                            @endif
                            @if($article->location_geo)
                                <span class="text-slate-600 font-medium truncate">{{ $article->location_geo }}</span>
                            @endif
                        </div>
                        @endif

                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition-colors line-clamp-2 leading-snug mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                            <a href="{{ route('blog.show', $article->slug) }}" class="no-underline text-inherit">
                                {{ $article->clean_title }}
                            </a>
                        </h3>

                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed mb-3">
                            {{ Str::limit($article->excerpt, 120) }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-4 pt-3 border-t border-slate-100 flex items-center justify-between w-full bg-slate-50">
                    <span class="text-[11px] font-bold text-slate-700">Proyek Terverifikasi</span>
                    <a href="{{ route('blog.show', $article->slug) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 no-underline">
                        <span>Baca Studi Kasus</span>
                        <svg class="w-3.5 h-3.5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </article>

            {{-- 3. KARTU STANDAR EDUKASI / NEWS / PRESS RELEASE --}}
            @else
            <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <a href="{{ route('blog.show', $article->slug) }}" class="relative aspect-[16/9] bg-slate-900 overflow-hidden block">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->thumbnail_alt ?: $article->clean_title }}" width="480" height="270" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        <div class="absolute top-3 left-3 flex gap-2 z-10 flex-wrap">
                            @if($article->post_type === 'news')
                                <span class="bg-slate-900 text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                                    Kabar Perusahaan
                                </span>
                            @elseif($article->post_type === 'press_release')
                                <span class="bg-slate-900 text-emerald-300 text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                                    Press Release
                                </span>
                            @else
                                <span class="bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                                    {{ $article->category ?? 'Tips Rumah' }}
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-3 right-3 bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded z-10">
                            {{ $article->reading_time }} mnt
                        </div>

                        @if($article->youtube_video_id || $article->post_type === 'video_guide')
                        <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center">
                            <span class="w-10 h-10 rounded-full bg-rose-600 text-white flex items-center justify-center text-sm">▶</span>
                        </div>
                        @endif
                    </a>

                    <div class="p-5">
                        <div class="flex items-center gap-2 text-[11px] text-slate-500 font-medium mb-2">
                            <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                            <span>&bull;</span>
                            <span>{{ $article->views }} views</span>
                        </div>

                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition-colors line-clamp-2 leading-snug mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                            <a href="{{ route('blog.show', $article->slug) }}" class="no-underline text-inherit">
                                {{ $article->clean_title }}
                            </a>
                        </h3>

                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed mb-3">
                            {{ Str::limit($article->excerpt, 120) }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-4 pt-3 border-t border-slate-100 flex items-center justify-between w-full">
                    <span class="text-[11px] font-bold text-slate-500 truncate max-w-[140px]">
                        {{ $article->author ?: 'Tim Rootera' }}
                    </span>
                    <a href="{{ route('blog.show', $article->slug) }}" class="text-xs font-bold text-slate-900 hover:text-emerald-700 flex items-center gap-1 transition-colors no-underline shrink-0">
                        <span>Baca Selengkapnya</span>
                        <svg class="w-3.5 h-3.5 fill-none stroke-current" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </article>
            @endif

            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="flex justify-center mt-8">
            {{ $articles->appends(request()->query())->links() }}
        </div>
        @endif

        {{-- DEDICATED VIDEO SECTION --}}
        @if(isset($videoArticles) && $videoArticles->isNotEmpty())
        <div class="my-12 sm:my-16 bg-slate-900 border border-slate-800 rounded-2xl p-5 sm:p-8 md:p-10 text-white">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6 sm:mb-8 border-b border-slate-800 pb-4">
                <div>
                    <div class="inline-flex items-center gap-2 bg-rose-600/20 border border-rose-500/40 px-3 py-1 rounded-full text-[11px] font-bold text-rose-300 uppercase tracking-wider mb-1.5">
                        Rootera TV &bull; Video Tutorial
                    </div>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-white font-['Plus_Jakarta_Sans',sans-serif]">Panduan Visual &amp; Demo Lapangan</h2>
                </div>
                <a href="{{ route('blog', ['filter' => 'video']) }}" class="text-xs font-bold text-emerald-400 hover:text-emerald-300 flex items-center gap-1 no-underline">
                    <span>Lihat Semua Video Tutorial</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 no-scrollbar md:grid md:grid-cols-3 pb-2 md:pb-0">
                @foreach($videoArticles as $video)
                <div class="w-[260px] sm:w-[320px] md:w-auto shrink-0 snap-start bg-slate-800 border border-slate-700 hover:border-emerald-500 rounded-xl overflow-hidden transition-colors group">
                    <a href="{{ route('blog.show', $video->slug) }}" class="relative aspect-[16/9] block overflow-hidden bg-slate-900">
                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->thumbnail_alt ?: $video->clean_title }}" width="480" height="270" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center">
                            <div class="w-11 h-11 rounded-full bg-rose-600 text-white flex items-center justify-center group-hover:scale-105 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                        <span class="absolute bottom-2 right-2 bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                            {{ $video->views }} views
                        </span>
                    </a>
                    <div class="p-3.5">
                        <h3 class="text-xs sm:text-sm font-bold text-white group-hover:text-emerald-300 transition-colors line-clamp-2 leading-snug">
                            <a href="{{ route('blog.show', $video->slug) }}" class="no-underline text-inherit">
                                {{ $video->clean_title }}
                            </a>
                        </h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- BANNER KONSULTASI WHATSAPP --}}
        <div class="bg-slate-900 rounded-2xl p-6 sm:p-10 text-white border border-slate-800 flex flex-col lg:flex-row items-center justify-between gap-6 mt-12 mb-12 sm:mb-8">
            <div class="max-w-2xl text-center lg:text-left">
                <span class="bg-emerald-600/20 border border-emerald-500/40 text-emerald-300 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider inline-block mb-3">
                    Bantuan Layanan Darurat 24 Jam
                </span>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white leading-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                    Punya Masalah Saluran Air yang Membutuhkan Solusi Cepat?
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
                    Konsultasikan kendala saluran pipa &amp; drainase mampet tanpa bongkar (bukan sedot WC) bersama tim ahli Rootera Plumbing (PT Jawa Jaya Group) — siaga di Pulau Jawa, Lampung, dan Palembang.
                </p>
            </div>

            <div class="shrink-0 w-full lg:w-auto">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera CS, saya membaca portal blog & pengetahuan dan membutuhkan bantuan pelancaran pipa.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full lg:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-colors no-underline">
                    <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                    <span>Konsultasi Gratis via WhatsApp</span>
                </a>
            </div>
        </div>

    </div>
</section>
@endsection

@push('styles')
<style>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
@endpush
