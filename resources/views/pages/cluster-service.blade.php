@extends('layouts.app')

{{--
    cluster-service.blade.php
    ==========================
    Hyper-local pSEO intersection page: Cluster × ServiceCategory
    Route: /area-perumahan/{clusterSlug}/{categorySlug}
--}}

@section('meta_title', $metaTitle)
@section('meta_description', $metaDescription)
@section('canonical', $canonicalUrl)
@section('og_image', secure_url('images/og/rootera-default.jpg'))

@section('structured_data')
    @foreach($schemas as $schema)
        @if(!empty($schema))
        <script type="application/ld+json">
            {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
        @endif
    @endforeach
@endsection

@section('content')
@php
    $rawClusterWa = preg_replace('/[^0-9]/', '', (string) ($cluster->city->whatsapp_number ?? ''));
    $clusterWaNumber = ($rawClusterWa !== '' && $rawClusterWa !== '6281300000000') ? $rawClusterWa : '6281385404000';
    $clusterDisplayPhone = '+' . $clusterWaNumber;
    $catHaystack = strtolower(($category->slug ?? '') . ' ' . ($category->name ?? ''));
    $isCctv = str_contains($catHaystack, 'cctv') || str_contains($catHaystack, 'kamera') || str_contains($catHaystack, 'inspeksi');
    $isSumselCluster = isset($cluster->city) && (
        in_array($cluster->city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($cluster->city->province && str_contains(strtolower($cluster->city->province->slug ?? ''), 'sumatera-selatan'))
    );
    $visibleSidebarCategories = ($allCategories ?? collect())->when($isSumselCluster, function ($col) {
        return $col->reject(function ($cat) {
            $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
            return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
        });
    })->values();
@endphp

{{-- ══ HERO ══════════════════════════════════════════════════════════════ --}}
<section class="bg-white text-slate-900 pt-24 pb-12 sm:pt-28 sm:pb-16 px-4 sm:px-6 border-b border-slate-200">
    <div class="max-w-5xl mx-auto">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-slate-500 mb-5">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ url('/area-perumahan/' . $cluster->slug) }}" class="hover:text-emerald-700 transition-colors">{{ $cluster->name }}</a>
            <span>&rsaquo;</span>
            <span class="text-slate-900 font-bold">{{ $category->name }}</span>
        </nav>

        <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>{{ $category->name }}</span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
            {!! $heroHeadline ?? "Jasa {$category->name}<br>di {$cluster->name}" !!}
        </h1>

        <p class="text-base sm:text-lg text-slate-600 max-w-3xl leading-relaxed mb-7">
            @if(!$isCctv)
                {!! $heroSubtitle ?? ("Rootera Plumbing (PT Jawa Jaya Group) menyediakan layanan <strong>{$category->name}</strong> khusus untuk kawasan <strong>{$cluster->name}</strong>, " . ($cluster->city->name ?? '') . ". Teknisi terlatih, respons cepat " . ($cluster->estimated_arrival ?? '20–40 menit') . ", garansi pelancaran 30 hari.") !!}
            @else
                Rootera Plumbing (PT Jawa Jaya Group) menyediakan layanan <strong>{{ $category->name }}</strong> di kawasan <strong>{{ $cluster->name }}</strong>, {{ $cluster->city->name ?? '' }}. Pemeriksaan visual lorong pipa menggunakan kamera endoskopi HD tanpa membongkar lantai beserta laporan diagnostik titik sumbatan.
            @endif
        </p>

        @if(!empty($copyAliases) && count($copyAliases) > 0)
        <div class="mb-7 flex flex-wrap gap-2 items-center">
            <span class="text-xs text-slate-500 font-bold uppercase tracking-wider">Cakupan Masalah:</span>
            @foreach($copyAliases as $aliasKeyword)
            <span class="bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full border border-slate-200 font-medium">
                {{ $aliasKeyword }}
            </span>
            @endforeach
        </div>
        @endif

        <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+{{ urlencode($category->name) }}+di+{{ urlencode($cluster->name) }}"
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
               id="cs-hero-wa-cta">
                <span>Konsultasi Gratis Sekarang</span>
            </a>
            <a href="tel:{{ $clusterDisplayPhone }}"
               class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
               id="cs-hero-call-cta">
                <span>{{ $clusterDisplayPhone }}</span>
            </a>
        </div>

    </div>
</section>

{{-- ══ MAIN CONTENT + SIDEBAR ═══════════════════════════════════════════ --}}
<div class="bg-slate-50 py-12 sm:py-16 px-4 sm:px-6 border-b border-slate-200">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- ── MAIN COLUMN ──────────────────────────────────────── --}}
            <div class="lg:col-span-8 space-y-8">

                {{-- Category Description --}}
                <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                        {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        {{ $category->description ?? "Layanan {$category->name} profesional di kawasan {$cluster->name} tanpa bongkar keramik (bukan sedot WC)." }}
                    </p>

                    @if($category->price_description ?? $category->price_min ?? null)
                    <div class="mt-6 p-4 bg-emerald-50 rounded-lg border border-emerald-200">
                        <div class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-1">Estimasi Biaya</div>
                        <div class="text-sm text-emerald-900 font-semibold">{{ $category->price_description ?? 'Harga transparan sesuai pengecekan teknisi. Konsultasi gratis.' }}</div>
                    </div>
                    @endif
                </div>

                {{-- Project Gallery --}}
                @if($projectShowcases->count() > 0)
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                        Portofolio {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <p class="text-slate-600 text-sm mb-5">Dokumentasi pengerjaan nyata dari teknisi kami:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($projectShowcases as $showcase)
                        <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
                            <img src="{{ $showcase->after_image_url }}"
                                 alt="{{ $showcase->image_alt }}"
                                 class="w-full aspect-[4/3] object-cover bg-slate-100"
                                 width="400"
                                 height="300"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.src='{{ asset('images/ridgid.webp') }}'">
                            <div class="p-4">
                                <h3 class="font-bold text-sm text-slate-900 mb-1">{{ $showcase->title }}</h3>
                                @if($showcase->tool_used)
                                <div class="text-xs text-emerald-700 font-bold mb-1.5">{{ $showcase->tool_used }}</div>
                                @endif
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                    {{ $showcase->description }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- FAQ --}}
                @if($faqs->count() > 0)
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                        FAQ: {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <div class="space-y-3" x-data="{ openFaq: 0 }">
                        @foreach($faqs as $i => $faq)
                        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button"
                                    class="w-full text-left px-5 py-4 flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 cursor-pointer"
                                    @click="openFaq = openFaq === {{ $i }} ? -1 : {{ $i }}"
                                    :aria-expanded="openFaq === {{ $i }} ? 'true' : 'false'">
                                <span>{{ $faq->question }}</span>
                                <span class="w-7 h-7 rounded-full shrink-0 flex items-center justify-center text-sm font-bold transition-colors"
                                      :class="openFaq === {{ $i }} ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'"
                                      x-text="openFaq === {{ $i }} ? '−' : '+'">+</span>
                            </button>
                            <div class="px-5 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3"
                                 x-show="openFaq === {{ $i }}"
                                 x-collapse>
                                {!! nl2br(e(strip_tags($faq->answer))) !!}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Bottom CTA --}}
                <div class="bg-slate-900 text-white rounded-xl p-8 text-center border border-slate-800">
                    <h2 class="text-xl sm:text-2xl font-extrabold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                        Siap Tangani {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <p class="text-slate-300 text-sm mb-6">
                        @if(!$isCctv)
                            Respons {{ $cluster->estimated_arrival ?? '20–40 menit' }} &middot; Garansi Pelancaran 30 Hari &middot; Tanpa Bongkar
                        @else
                            Respons {{ $cluster->estimated_arrival ?? '20–40 menit' }} &middot; Rekaman Video HD &amp; Laporan Audit Pipa &middot; Tanpa Bongkar
                        @endif
                    </p>
                    <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+{{ urlencode($category->name) }}+di+{{ urlencode($cluster->name) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-7 py-3.5 rounded-lg transition-colors text-sm sm:text-base"
                       id="cs-bottom-wa-cta">
                        Chat WhatsApp Sekarang
                    </a>
                </div>

            </div>

            {{-- ── SIDEBAR ───────────────────────────────────────────── --}}
            <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">

                {{-- Quick Contact --}}
                <div class="bg-white rounded-xl p-6 border border-slate-200">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Hubungi Kami</div>
                    <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+di+{{ urlencode($cluster->name) }}+butuh+{{ urlencode($category->name) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="block bg-emerald-600 hover:bg-emerald-700 text-white text-center font-bold py-3 px-4 rounded-lg mb-2.5 text-sm transition-colors"
                       id="cs-sidebar-wa-cta">
                        Chat WhatsApp
                    </a>
                    <a href="tel:{{ $clusterDisplayPhone }}"
                       class="block bg-slate-900 hover:bg-slate-800 text-white text-center font-bold py-3 px-4 rounded-lg text-sm transition-colors"
                       id="cs-sidebar-call-cta">
                        {{ $clusterDisplayPhone }}
                    </a>
                    <div class="mt-4 text-xs text-slate-500 text-center">
                        Estimasi tiba: <strong class="text-emerald-700">{{ $cluster->estimated_arrival ?? '20-40 Menit' }}</strong>
                    </div>
                </div>

                {{-- Other Services in Cluster --}}
                <div class="bg-white rounded-xl p-6 border border-slate-200">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Layanan Lain di {{ $cluster->short_name ?? $cluster->name }}</div>
                    <div class="space-y-1">
                        @foreach($visibleSidebarCategories->take(10) as $cat)
                        <a href="{{ url("/area-perumahan/{$cluster->slug}/{$cat->slug}") }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ $cat->id === $category->id ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-100 hover:text-emerald-700' }}"
                           id="cs-nav-{{ $cat->slug }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $cat->id === $category->id ? 'bg-white' : 'bg-emerald-600' }} shrink-0"></span>
                            <span>{{ $cat->name }}</span>
                        </a>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ url('/area-perumahan/' . $cluster->slug) }}"
                           class="block text-center text-xs text-emerald-700 hover:text-emerald-800 font-bold">
                            &larr; Kembali ke {{ $cluster->name }}
                        </a>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</div>

@endsection
