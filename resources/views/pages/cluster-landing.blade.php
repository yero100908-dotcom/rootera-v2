@extends('layouts.app')

{{--
    cluster-landing.blade.php
    ==========================
    Hyper-local pSEO landing page for residential clusters.
    Route: /area-perumahan/{clusterSlug}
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
    $isSumselCluster = isset($cluster->city) && (
        in_array($cluster->city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($cluster->city->province && str_contains(strtolower($cluster->city->province->slug ?? ''), 'sumatera-selatan'))
    );
    $visibleClusterCategories = ($categories ?? collect())->when($isSumselCluster, function ($col) {
        return $col->reject(function ($cat) {
            $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
            return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
        });
    })->values();
@endphp

{{-- ══ HERO ══════════════════════════════════════════════════════════════ --}}
<section class="bg-white text-slate-900 pt-24 pb-14 sm:pt-28 sm:pb-16 px-4 sm:px-6 border-b border-slate-200" itemscope itemtype="https://schema.org/Service">
    <div class="max-w-5xl mx-auto">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
            <span>&rsaquo;</span>
            @if(isset($cluster->city) && $cluster->city)
                <a href="{{ url('/jasa-saluran-mampet/' . $cluster->city->slug) }}" class="hover:text-emerald-700 transition-colors">{{ $cluster->city->name }}</a>
            @else
                <a href="{{ url('/jasa-saluran-mampet') }}" class="hover:text-emerald-700 transition-colors">Area Layanan</a>
            @endif
            <span>&rsaquo;</span>
            <span class="text-slate-900 font-bold">{{ $cluster->name }}</span>
        </nav>

        {{-- Tier badge --}}
        <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>Kawasan {{ ucfirst($cluster->tier ?? 'Residensial') }} &middot; {{ $cluster->city->name ?? 'Jaringan Layanan Rootera' }}</span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]" itemprop="name">
            Jasa Tukang Pipa &amp; Saluran Mampet<br>
            <span class="text-emerald-700">{{ $cluster->name }}</span>
        </h1>

        <p class="text-base sm:text-lg text-slate-600 max-w-3xl leading-relaxed mb-8" itemprop="description">
            @if($cluster->intro_override)
                {{ Str::words($cluster->intro_override, 35, '...') }}
            @else
                Rootera Plumbing (PT Jawa Jaya Group) melayani pelancaran saluran pipa &amp; drainase mampet tanpa bongkar di kawasan {{ $cluster->name }}, {{ $cluster->city->name ?? '' }} (bukan sedot WC). Teknisi terlatih, respons cepat, tarif transparan.
            @endif
        </p>

        <div class="flex flex-wrap gap-3 items-center">
            <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+jasa+pelancaran+pipa+mampet+di+{{ urlencode($cluster->name) }}"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
               target="_blank" rel="noopener noreferrer"
               id="cluster-hero-wa-cta">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="shrink-0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                <span>Chat WhatsApp Sekarang</span>
            </a>
            <a href="tel:{{ $clusterDisplayPhone }}"
               class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
               id="cluster-hero-call-cta">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" class="shrink-0"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                <span>{{ $clusterDisplayPhone }}</span>
            </a>
        </div>

        <div class="flex flex-wrap gap-x-6 gap-y-2 mt-8 pt-6 border-t border-slate-200 text-xs sm:text-sm text-slate-600 font-semibold">
            @if($cluster->estimated_arrival)
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Estimasi Tiba: {{ $cluster->estimated_arrival }}
            </span>
            @endif
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Rating 5.0 (120+ Ulasan)
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Garansi Pelancaran 30 Hari
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                Layanan 24 Jam / 7 Hari
            </span>
        </div>

    </div>
</section>

{{-- ══ INTRO & LANDMARKS ══════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

            {{-- Left: Full intro --}}
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                    Tentang Layanan di {{ $cluster->name }}
                </h2>
                <div class="text-slate-600 leading-relaxed text-sm sm:text-base space-y-3">
                    {!! nl2br(e($cluster->intro_override ?? "Rootera Plumbing di bawah naungan PT Jawa Jaya Group melayani seluruh kawasan {$cluster->name} dengan layanan pelancaran saluran pipa & drainase mampet 24 jam tanpa bongkar lantai (bukan sedot WC). Tim teknisi terlatih siap menangani pipa wastafel, floor drain kamar mandi, kloset, hingga talang hujan kapan pun dibutuhkan.")) !!}
                </div>

                @if(!empty($cluster->sub_clusters) && count($cluster->sub_clusters) > 0)
                <div class="mt-7">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Sub-Cluster yang Dilayani</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cluster->sub_clusters as $sub)
                        <span class="bg-white border border-slate-200 text-slate-700 px-3.5 py-1.5 rounded-full text-xs font-semibold">{{ $sub }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Landmarks + Developer info --}}
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                    Landmark Terdekat
                </h2>
                <p class="text-slate-600 text-sm mb-4">Area jangkauan teknisi kami di {{ $cluster->name }}:</p>

                @if(!empty($cluster->landmarks) && count($cluster->landmarks) > 0)
                <div class="flex flex-wrap gap-2.5">
                    @foreach($cluster->landmarks as $lm)
                    <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-full px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-slate-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                        <span>{{ $lm['name'] ?? $lm }}</span>
                        @if(!empty($lm['distance_km']))
                        <span class="text-slate-400 font-medium">{{ $lm['distance_km'] }} km</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Quick facts --}}
                <div class="mt-6 grid grid-cols-2 gap-4">
                    @if($cluster->developer)
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider mb-1">Developer</div>
                        <div class="font-bold text-slate-900 text-sm">{{ $cluster->developer }}</div>
                    </div>
                    @endif
                    @if($cluster->built_year)
                    <div class="bg-white rounded-xl p-4 border border-slate-200">
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider mb-1">Dibangun</div>
                        <div class="font-bold text-slate-900 text-sm">{{ $cluster->built_year }}</div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══ TYPICAL PLUMBING ISSUES ═══════════════════════════════════════════ --}}
@if(!empty($cluster->typical_issues) && count($cluster->typical_issues) > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                Masalah Plumbing Umum di {{ $cluster->short_name ?? $cluster->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                Berdasarkan pengalaman pengerjaan di kawasan ini, berikut kendala saluran pipa yang paling sering kami tangani:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($cluster->typical_issues as $issue)
            @php
                $severity = $issue['severity'] ?? 'high';
                $severityLabel = match($severity) { 'high' => 'Risiko Tinggi', 'medium' => 'Risiko Sedang', default => 'Risiko Rendah' };
                $borderAccent = match($severity) { 'medium' => 'border-l-amber-500', 'low' => 'border-l-emerald-600', default => 'border-l-red-500' };
                $tagStyle = match($severity) { 'medium' => 'bg-amber-50 text-amber-800 border-amber-200', 'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200', default => 'bg-red-50 text-red-700 border-red-200' };
            @endphp
            <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 border-l-4 {{ $borderAccent }}">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full border mb-3 {{ $tagStyle }}">
                    {{ $severityLabel }}
                </span>
                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $issue['issue'] ?? '' }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $issue['detail'] ?? $issue['solution'] ?? '' }}</p>
                @if(!empty($issue['frequency']))
                <div class="mt-3 pt-3 border-t border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    {{ match($issue['frequency']) {
                        'very_common' => 'Sangat Sering Ditemui',
                        'common'      => 'Sering Ditemui',
                        'seasonal'    => 'Musiman',
                        'occasional'  => 'Kadang-Kadang',
                        default       => ''
                    } }}
                </div>
                @endif
            </div>
            @endforeach
        </div>

    </div>
</section>
@endif

{{-- ══ SERVICES GRID ════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-5xl mx-auto">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                Layanan Plumbing di {{ $cluster->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                Pilih kategori layanan untuk melihat informasi penanganan spesifik di kawasan {{ $cluster->name }}:
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($visibleClusterCategories as $cat)
            <a href="{{ url("/area-perumahan/{$cluster->slug}/{$cat->slug}") }}"
               class="bg-white border border-slate-200 hover:border-emerald-600 rounded-xl p-5 text-center transition-colors flex flex-col items-center justify-between group"
               id="cluster-service-{{ $cat->slug }}">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-emerald-700 font-bold text-xs flex items-center justify-center mx-auto mb-3">
                        0{{ $loop->iteration }}
                    </div>
                    <h3 class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition-colors mb-1">{{ $cat->name }}</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ Str::limit($cat->description, 60) }}</p>
                </div>
            </a>
            @endforeach
        </div>

    </div>
</section>

{{-- ══ PROJECT GALLERY ══════════════════════════════════════════════════ --}}
@if($cluster->projectGalleries->count() > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto">

        <div class="mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                Portofolio Pengerjaan di {{ $cluster->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">Dokumentasi pengerjaan lapangan Rootera Plumbing di kawasan ini:</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($cluster->projectGalleries->take(6) as $gallery)
            <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200">
                <img src="{{ $gallery->after_image_url }}"
                     alt="{{ $gallery->image_alt }}"
                     class="w-full aspect-[4/3] object-cover bg-slate-200"
                     width="400"
                     height="300"
                     loading="lazy"
                     decoding="async"
                     onerror="this.src='{{ asset('images/ridgid.webp') }}'">
                <div class="p-5">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">{{ $gallery->title }}</h3>
                    @if($gallery->tool_used)
                    <div class="text-xs text-emerald-700 font-bold mb-1.5">{{ $gallery->tool_used }}</div>
                    @endif
                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">{{ $gallery->description }}</p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endif

{{-- ══ FAQ ══════════════════════════════════════════════════════════════ --}}
@if($faqs->count() > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-3xl mx-auto">

        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Pertanyaan Umum Seputar Plumbing di {{ $cluster->name }}
            </h2>
        </div>

        <div id="cl-faq-list" class="space-y-3" x-data="{ openFaq: 0 }">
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
</section>
@endif

{{-- ══ CTA BOX ════════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="bg-slate-900 text-white rounded-xl p-8 sm:p-12 text-center border border-slate-800">
            <h2 class="text-2xl sm:text-3xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Butuh Teknisi Pipa di {{ $cluster->name }}?
            </h2>
            <p class="text-slate-300 text-sm sm:text-base mb-7 max-w-xl mx-auto leading-relaxed">
                Tim Rootera (PT Jawa Jaya Group) siap tiba dalam {{ $cluster->estimated_arrival ?? '30–45 menit' }}. Konsultasi gratis dan estimasi biaya transparan via WhatsApp.
            </p>
            <div class="flex flex-wrap gap-3 justify-center">
                <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+di+kawasan+{{ urlencode($cluster->name) }}+butuh+bantuan+pelancaran+pipa"
                   class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors"
                   target="_blank" rel="noopener noreferrer"
                   id="cluster-bottom-wa-cta">
                    <span>Chat WhatsApp</span>
                </a>
                <a href="tel:{{ $clusterDisplayPhone }}"
                   class="inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors"
                   id="cluster-bottom-call-cta">
                    <span>{{ $clusterDisplayPhone }}</span>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
