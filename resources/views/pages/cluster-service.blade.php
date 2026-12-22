@extends('layouts.app')

{{--
    cluster-service.blade.php
    ==========================
    Hyper-local pSEO intersection page: Cluster × ServiceCategory (Editorial & Architectural Utility).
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
    $leadShowcase = $projectShowcases->first();
    $csHeroImg = $leadShowcase
        ? $leadShowcase->after_image_url
        : asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp');
    $csHeroAlt = $leadShowcase
        ? $leadShowcase->image_alt
        : ($category->name . ' di ' . $cluster->name);
@endphp

{{-- ══ 1. ASYMMETRIC ARCHITECTURAL SPLIT HERO ════════════════════════════ --}}
<section class="bg-white text-slate-900 pt-24 pb-12 sm:pt-28 sm:pb-16 px-4 sm:px-6 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm text-slate-600 mb-6">
            <a href="{{ route('home') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Beranda</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ url('/area-perumahan/' . $cluster->slug) }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">{{ $cluster->name }}</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-900 font-semibold" aria-current="page">{{ $category->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span>{{ $category->name }} &middot; {{ $cluster->name }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-[-0.03em] leading-[1.12] mb-5 font-['Plus_Jakarta_Sans',sans-serif]">
                    {!! $heroHeadline ?? "Jasa {$category->name} di <span class='text-emerald-700'>{$cluster->name}</span>" !!}
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed mb-6">
                    @if(!$isCctv)
                        {!! $heroSubtitle ?? ("Rootera Plumbing (PT Jawa Jaya Group) menyediakan layanan <strong>{$category->name}</strong> di kawasan <strong>{$cluster->name}</strong>, " . ($cluster->city->name ?? '') . " tanpa bongkar keramik (bukan sedot WC).") !!}
                    @else
                        Rootera Plumbing (PT Jawa Jaya Group) menyediakan layanan <strong>{{ $category->name }}</strong> di kawasan <strong>{{ $cluster->name }}</strong>, {{ $cluster->city->name ?? '' }}. Penelusuran visual jalur pipa menggunakan kamera endoskopi HD tanpa membongkar lantai disertai laporan titik masalah.
                    @endif
                </p>

                @if(!empty($copyAliases) && count($copyAliases) > 0)
                <div class="mb-7 flex flex-wrap gap-2 items-center">
                    <span class="font-mono text-[11px] text-slate-500 font-bold uppercase tracking-wider">Lingkup Masalah:</span>
                    @foreach($copyAliases as $aliasKeyword)
                    <span class="bg-slate-50 text-slate-700 text-xs px-3 py-1 rounded-md border border-slate-200 font-medium">
                        {{ $aliasKeyword }}
                    </span>
                    @endforeach
                </div>
                @endif

                <div class="flex flex-col sm:flex-row flex-wrap gap-3 items-stretch sm:items-center">
                    <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+{{ urlencode($category->name) }}+di+{{ urlencode($cluster->name) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
                       id="cs-hero-wa-cta">
                        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        <span>Konsultasi Gratis via WhatsApp</span>
                    </a>
                    <a href="tel:{{ $clusterDisplayPhone }}"
                       class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
                       id="cs-hero-call-cta">
                        <svg class="w-4 h-4 fill-none stroke-current shrink-0" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>{{ $clusterDisplayPhone }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <figure class="rounded-xl overflow-hidden border border-slate-200 bg-white m-0">
                    <img src="{{ $csHeroImg }}"
                         alt="{{ $csHeroAlt }}"
                         width="640"
                         height="480"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async"
                         class="w-full aspect-[4/3] object-cover bg-slate-100 block"
                         onerror="this.src='{{ asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}'">
                    <figcaption class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 text-xs text-slate-600">
                        <span class="font-semibold text-slate-900 truncate">{{ $category->name }}</span>
                        <span class="font-mono text-[11px] text-emerald-700 font-bold shrink-0">{{ $cluster->short_name ?? $cluster->name }}</span>
                    </figcaption>
                </figure>
            </div>
        </div>

    </div>
</section>

{{-- ══ 2. ARCHITECTURAL SPECIFICATION STRIP ══════════════════════════════ --}}
<section class="bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
            <div class="py-5 pr-4 lg:pr-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">01 / ESTIMASI TIBA</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">{{ $cluster->estimated_arrival ?? '20–40 Menit' }}</div>
                <div class="text-xs text-slate-600 mt-0.5">Jadwal area {{ $cluster->short_name ?? $cluster->name }}</div>
            </div>
            <div class="py-5 pl-4 lg:px-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">02 / METODE</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">{{ $isCctv ? 'Endoskopi HD' : 'Tanpa Bongkar Keramik' }}</div>
                <div class="text-xs text-slate-600 mt-0.5">{{ $isCctv ? 'Audit jalur visual presisi' : 'Spiral RIDGID & hydro-jet' }}</div>
            </div>
            <div class="py-5 pr-4 lg:px-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">03 / {{ $isCctv ? 'OUTPUT' : 'JAMINAN' }}</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">{{ $isCctv ? 'Video & Titik Masalah' : 'Garansi Pelancaran 30 Hari' }}</div>
                <div class="text-xs text-slate-600 mt-0.5">{{ $isCctv ? 'Laporan pemeriksaan internal' : 'Tuntas baru bayar' }}</div>
            </div>
            <div class="py-5 pl-4 lg:pl-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">04 / PENGELOLA</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">PT Jawa Jaya Group</div>
                <div class="text-xs text-slate-600 mt-0.5">Bukan layanan sedot WC</div>
            </div>
        </div>
    </div>
</section>

{{-- ══ 3. MAIN CONTENT + ARCHITECTURAL SIDEBAR ═══════════════════════════ --}}
<div class="bg-white py-12 sm:py-16 px-4 sm:px-6 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- ── MAIN COLUMN (8 cols) ─────────────────────────────── --}}
            <div class="lg:col-span-8 space-y-10">

                {{-- Technical Overview --}}
                <div class="bg-slate-50 rounded-xl p-6 sm:p-8 border border-slate-200">
                    <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Spesifikasi Pekerjaan</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                        {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        {{ $category->description ?? "Layanan {$category->name} mekanis di kawasan {$cluster->name} tanpa pembongkaran lantai keramik (bukan layanan sedot WC)." }}
                    </p>

                    @if($category->price_description ?? $category->price_min ?? null)
                    <div class="mt-6 p-4 bg-white rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Transparansi Tarif</div>
                            <div class="text-sm text-slate-800 font-semibold mt-0.5">{{ $category->price_description ?? 'Estimasi tarif disampaikan setelah pemeriksaan awal di lokasi.' }}</div>
                        </div>
                        <span class="text-xs font-bold text-slate-500 shrink-0">Bebas Biaya Tersembunyi</span>
                    </div>
                    @endif
                </div>

                {{-- Project Gallery --}}
                @if($projectShowcases->count() > 0)
                <div>
                    <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1.5">Dokumentasi Lapangan</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                        Portofolio {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <p class="text-slate-600 text-sm mb-5">Dokumentasi pengerjaan lapangan oleh teknisi resmi PT Jawa Jaya Group:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($projectShowcases as $showcase)
                        <article class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">
                            <div>
                                <img src="{{ $showcase->after_image_url }}"
                                     alt="{{ $showcase->image_alt }}"
                                     class="w-full aspect-[16/10] object-cover bg-slate-200 border-b border-slate-200 block"
                                     width="480"
                                     height="300"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.src='{{ asset('images/ridgid.webp') }}'">
                                <div class="p-4">
                                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1">{{ $showcase->title }}</h3>
                                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                        {{ $showcase->description }}
                                    </p>
                                </div>
                            </div>
                            @if($showcase->tool_used)
                            <div class="px-4 py-2.5 border-t border-slate-200 bg-white text-xs text-emerald-700 font-semibold">
                                Perangkat: {{ $showcase->tool_used }}
                            </div>
                            @endif
                        </article>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Deep Slate SOP Contrast Band --}}
                <div class="bg-slate-900 text-white rounded-xl p-6 sm:p-8 border border-slate-800">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-slate-800">
                        <div>
                            <p class="font-mono text-[11px] font-bold text-emerald-400 uppercase tracking-wider">Standar Operasional &amp; Cakupan</p>
                            <h2 class="text-lg sm:text-xl font-extrabold text-white mt-1 font-['Plus_Jakarta_Sans',sans-serif]">
                                SOP {{ $category->name }} Rootera Plumbing
                            </h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-300">PT Jawa Jaya Group</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs sm:text-sm">
                        <div class="bg-slate-800/70 border border-slate-700 rounded-lg p-4">
                            <div class="font-mono text-[11px] text-emerald-400 font-bold mb-1">01 / PEMERIKSAAN</div>
                            <div class="font-bold text-white mb-1">Cek Jalur &amp; Estimasi</div>
                            <p class="text-slate-300 text-xs leading-relaxed">Penilaian titik sumbatan serta kesepakatan tarif sebelum alat dijalankan.</p>
                        </div>
                        <div class="bg-slate-800/70 border border-slate-700 rounded-lg p-4">
                            <div class="font-mono text-[11px] text-emerald-400 font-bold mb-1">02 / EKSEKUSI</div>
                            <div class="font-bold text-white mb-1">Non-Destruktif K3</div>
                            <p class="text-slate-300 text-xs leading-relaxed">Pengerjaan bersih memakai pelindung lantai tanpa soda api korosif.</p>
                        </div>
                        <div class="bg-slate-800/70 border border-slate-700 rounded-lg p-4">
                            <div class="font-mono text-[11px] text-emerald-400 font-bold mb-1">03 / CAKUPAN</div>
                            <div class="font-bold text-white mb-1">Cabang &amp; Pulau Jawa</div>
                            <p class="text-slate-300 text-xs leading-relaxed">Siaga harian di Jabodetabek, Semarang, Lampung, Palembang serta proyek Pulau Jawa.</p>
                        </div>
                    </div>
                </div>

                {{-- FAQ --}}
                @if($faqs->count() > 0)
                <div>
                    <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1.5">Pertanyaan Umum</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                        FAQ: {{ $category->name }} di {{ $cluster->name }}
                    </h2>
                    <div class="space-y-3" x-data="{ openFaq: 0 }">
                        @foreach($faqs as $i => $faq)
                        <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button"
                                    class="w-full text-left px-5 py-4 flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 cursor-pointer"
                                    @click="openFaq = openFaq === {{ $i }} ? -1 : {{ $i }}"
                                    :aria-expanded="openFaq === {{ $i }} ? 'true' : 'false'">
                                <span>{{ $faq->question }}</span>
                                <span class="w-7 h-7 rounded-lg shrink-0 flex items-center justify-center text-sm font-bold transition-colors border"
                                      :class="openFaq === {{ $i }} ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200'"
                                      x-text="openFaq === {{ $i }} ? '−' : '+'">+</span>
                            </button>
                            <div class="px-5 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-200 pt-3 bg-white"
                                 x-show="openFaq === {{ $i }}"
                                 x-collapse>
                                {!! nl2br(e(strip_tags($faq->answer))) !!}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            {{-- ── ARCHITECTURAL SIDEBAR (4 cols) ─────────────────────── --}}
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                {{-- Quick Contact --}}
                <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                    <div class="font-mono text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-4">Reservasi Cepat</div>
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
                    <div class="mt-4 pt-3 border-t border-slate-200 text-xs text-slate-600 flex items-center justify-between">
                        <span>Estimasi Tiba:</span>
                        <strong class="text-emerald-700">{{ $cluster->estimated_arrival ?? '20–40 Menit' }}</strong>
                    </div>
                </div>

                {{-- Other Services Index in Cluster --}}
                <div class="bg-white rounded-xl p-6 border border-slate-200">
                    <div class="font-mono text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-3">Layanan Lain di {{ $cluster->short_name ?? $cluster->name }}</div>
                    <div class="divide-y divide-slate-100">
                        @foreach($visibleSidebarCategories->take(10) as $cat)
                        <a href="{{ url("/area-perumahan/{$cluster->slug}/{$cat->slug}") }}"
                           class="flex items-center justify-between gap-2 px-2.5 py-2.5 text-xs sm:text-sm font-semibold transition-colors {{ $cat->id === $category->id ? 'text-emerald-700 font-bold bg-emerald-50 rounded-md px-3' : 'text-slate-700 hover:text-slate-900' }}"
                           id="cs-nav-{{ $cat->slug }}">
                            <span>{{ $cat->name }}</span>
                            <span class="font-mono text-[11px] {{ $cat->id === $category->id ? 'text-emerald-700' : 'text-slate-400' }}">0{{ $loop->iteration }}</span>
                        </a>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200">
                        <a href="{{ url('/area-perumahan/' . $cluster->slug) }}"
                           class="block text-center text-xs text-slate-700 hover:text-emerald-700 font-bold">
                            &larr; Kembali ke Kawasan {{ $cluster->name }}
                        </a>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</div>

{{-- ══ 4. CTA BAND (MERGES INTO #0F172A FOOTER) ══════════════════════════ --}}
<section class="py-14 px-4 sm:px-6 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-xl sm:text-3xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
            Siap Tangani {{ $category->name }} di {{ $cluster->name }}
        </h2>
        <p class="text-slate-300 text-sm sm:text-base mb-7 max-w-xl mx-auto">
            @if(!$isCctv)
                Respons {{ $cluster->estimated_arrival ?? '20–40 menit' }} &middot; Garansi Pelancaran 30 Hari &middot; Tanpa Bongkar Keramik
            @else
                Respons {{ $cluster->estimated_arrival ?? '20–40 menit' }} &middot; Rekaman Video HD &amp; Laporan Titik Masalah &middot; Tanpa Bongkar
            @endif
        </p>
        <div class="flex flex-col sm:flex-row flex-wrap gap-3 justify-center">
            <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+{{ urlencode($category->name) }}+di+{{ urlencode($cluster->name) }}"
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-7 py-3.5 rounded-lg transition-colors text-sm sm:text-base"
               id="cs-bottom-wa-cta">
                Chat WhatsApp Sekarang
            </a>
            <a href="tel:{{ $clusterDisplayPhone }}"
               class="inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-bold px-7 py-3.5 rounded-lg transition-colors text-sm sm:text-base">
                {{ $clusterDisplayPhone }}
            </a>
        </div>
    </div>
</section>

@endsection
