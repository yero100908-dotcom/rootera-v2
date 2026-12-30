@extends('layouts.app')

{{--
    cluster-landing.blade.php
    ==========================
    Hyper-local pSEO landing page for residential clusters (Editorial & Architectural Utility).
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
    $clusterWaNumber = (string) config('rootera.whatsapp_number', '6281385404000');
    $clusterDisplayPhone = (string) config('rootera.telephone', '+' . $clusterWaNumber);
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
    $firstGallery = $cluster->projectGalleries->first();
    $clusterHeroImg = $firstGallery
        ? $firstGallery->after_image_url
        : asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp');
    $clusterHeroAlt = $firstGallery
        ? $firstGallery->image_alt
        : ('Penanganan saluran pipa mekanis di ' . $cluster->name);
@endphp

{{-- ══ 1. ASYMMETRIC ARCHITECTURAL HERO ══════════════════════════════════ --}}
<section class="bg-white text-slate-900 pt-24 pb-12 sm:pt-28 sm:pb-16 px-4 sm:px-6 border-b border-slate-200" itemscope itemtype="https://schema.org/Service">
    <div class="max-w-7xl mx-auto">

        {{-- Breadcrumb (High-contrast on white background) --}}
        <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm text-slate-600 mb-6">
            <a href="{{ route('home') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Beranda</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            @if(isset($cluster->city) && $cluster->city)
                <a href="{{ url('/jasa-saluran-mampet/' . $cluster->city->slug) }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">{{ $cluster->city->name }}</a>
            @else
                <a href="{{ url('/jasa-saluran-mampet') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Area Layanan</a>
            @endif
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-900 font-semibold" aria-current="page">{{ $cluster->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Left Column (7 cols): Editorial Display Typography & CTA --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span>Kawasan {{ ucfirst($cluster->tier ?? 'Residensial') }} &middot; {{ $cluster->city->name ?? 'Jaringan Layanan Rootera' }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-[-0.03em] leading-[1.12] mb-5 font-['Plus_Jakarta_Sans',sans-serif]" itemprop="name">
                    Jasa Pelancaran Saluran Pipa Mampet <span class="text-emerald-700">{{ $cluster->name }}</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed mb-7" itemprop="description">
                    @if($cluster->intro_override)
                        {{ Str::words($cluster->intro_override, 36, '...') }}
                    @else
                        Divisi plumbing resmi PT Jawa Jaya Group (J&amp;J Group) untuk penanganan pipa dapur, floor drain kamar mandi, kloset, dan drainase kawasan {{ $cluster->name }} secara mekanis tanpa membongkar keramik (bukan sedot WC).
                    @endif
                </p>

                <div class="flex flex-col sm:flex-row flex-wrap gap-3 items-stretch sm:items-center">
                    <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+butuh+jasa+pelancaran+pipa+mampet+di+{{ urlencode($cluster->name) }}"
                       class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
                       target="_blank" rel="noopener noreferrer"
                       id="cluster-hero-wa-cta">
                        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        <span>Jadwalkan Teknisi via WhatsApp</span>
                    </a>
                    <a href="tel:{{ $clusterDisplayPhone }}"
                       class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors"
                       id="cluster-hero-call-cta">
                        <svg class="w-4 h-4 fill-none stroke-current shrink-0" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>{{ $clusterDisplayPhone }}</span>
                    </a>
                </div>
            </div>

            {{-- Right Column (5 cols): Clean Framed Photo without Overlays --}}
            <div class="lg:col-span-5">
                <figure class="rounded-xl overflow-hidden border border-slate-200 bg-white m-0">
                    <img src="{{ $clusterHeroImg }}"
                         alt="{{ $clusterHeroAlt }}"
                         width="640"
                         height="480"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async"
                         class="w-full aspect-[4/3] object-cover bg-slate-100 block"
                         onerror="this.src='{{ asset('images/dokumentasi/teknisi-rootera-stasiun-kai-jateng.webp') }}'">
                    <figcaption class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 text-xs text-slate-600">
                        <span class="font-semibold text-slate-900 truncate">{{ $cluster->name }}</span>
                        <span class="font-mono text-[11px] text-emerald-700 font-bold shrink-0">PT Jawa Jaya Group</span>
                    </figcaption>
                </figure>
            </div>
        </div>

    </div>
</section>

{{-- ══ 2. ARCHITECTURAL HORIZONTAL FACT STRIP ════════════════════════════ --}}
<section class="bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
            <div class="py-5 pr-4 lg:pr-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">01 / KEDATANGAN</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">{{ $cluster->estimated_arrival ?? '30–45 Menit' }}</div>
                <div class="text-xs text-slate-600 mt-0.5">Armada posko terdekat</div>
            </div>
            <div class="py-5 pl-4 lg:px-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">02 / METODE</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">Tanpa Bongkar Keramik</div>
                <div class="text-xs text-slate-600 mt-0.5">Mekanis spiral &amp; hydro-jetting</div>
            </div>
            <div class="py-5 pr-4 lg:px-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">03 / JAMINAN</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">Garansi 30 Hari</div>
                <div class="text-xs text-slate-600 mt-0.5">Khusus layanan pelancaran</div>
            </div>
            <div class="py-5 pl-4 lg:pl-6">
                <div class="font-mono text-[11px] font-bold text-emerald-700 uppercase tracking-wider mb-1">04 / LEGALITAS</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">PT Jawa Jaya Group</div>
                <div class="text-xs text-slate-600 mt-0.5">Bukan layanan sedot WC</div>
            </div>
        </div>
    </div>
</section>

{{-- ══ 3. ENGINEERING PROFILE, SUB-CLUSTERS & LANDMARKS ═══════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- Left Column (7 cols): Full Intro & Sub-clusters --}}
            <div class="lg:col-span-7">
                <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Profil Kawasan &amp; Jangkauan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                    Penanganan Saluran di {{ $cluster->name }}
                </h2>
                <div class="text-slate-600 leading-relaxed text-sm sm:text-base space-y-3">
                    {!! nl2br(e($cluster->intro_override ?? "Rootera Plumbing (PT Jawa Jaya Group) melayani seluruh kawasan {$cluster->name} dengan penanganan pelancaran saluran pipa & drainase mampet tanpa membongkar keramik (bukan sedot WC). Teknisi terlatih menangani wastafel dapur, floor drain kamar mandi, kloset, hingga pipa saluran utama.")) !!}
                </div>

                @if(!empty($cluster->sub_clusters) && count($cluster->sub_clusters) > 0)
                <div class="mt-8 pt-6 border-t border-slate-200">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Sub-Cluster &amp; Blok Perumahan</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cluster->sub_clusters as $sub)
                        <span class="bg-slate-50 border border-slate-200 text-slate-800 px-3.5 py-1.5 rounded-lg text-xs font-semibold">{{ $sub }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Right Column (5 cols): Technical Metadata & Landmarks Dossier --}}
            <div class="lg:col-span-5 bg-slate-50 border border-slate-200 rounded-xl p-6 sm:p-7 space-y-6">
                @if($cluster->developer || $cluster->built_year)
                <div class="grid grid-cols-2 gap-4 pb-5 border-b border-slate-200">
                    @if($cluster->developer)
                    <div>
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider mb-1">Pengembang</div>
                        <div class="font-bold text-slate-900 text-sm">{{ $cluster->developer }}</div>
                    </div>
                    @endif
                    @if($cluster->built_year)
                    <div>
                        <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider mb-1">Tahun Kawasan</div>
                        <div class="font-bold text-slate-900 text-sm tabular-nums">{{ $cluster->built_year }}</div>
                    </div>
                    @endif
                </div>
                @endif

                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Titik Akses &amp; Landmark Terdekat</h3>
                    @if(!empty($cluster->landmarks) && count($cluster->landmarks) > 0)
                    <ul class="divide-y divide-slate-200 border-t border-slate-200">
                        @foreach($cluster->landmarks as $lm)
                        <li class="py-2.5 flex items-center justify-between text-xs sm:text-sm">
                            <span class="font-semibold text-slate-800">{{ $lm['name'] ?? $lm }}</span>
                            @if(!empty($lm['distance_km']))
                            <span class="font-mono text-xs text-slate-500 tabular-nums">{{ $lm['distance_km'] }} km</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-xs sm:text-sm text-slate-600">Seluruh gerbang dan sektor perumahan di kawasan {{ $cluster->name }}.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══ 4. TYPICAL PLUMBING ISSUES (ARCHITECTURAL TABLE/ROWS) ══════════════ --}}
@if(!empty($cluster->typical_issues) && count($cluster->typical_issues) > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">

        <div class="max-w-2xl mb-10">
            <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Diagnosa Lapangan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                Kendala Pipa Umum di {{ $cluster->short_name ?? $cluster->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                Pola penyumbatan saluran air yang paling sering ditemui tim kami di kawasan ini:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($cluster->typical_issues as $issue)
            @php
                $severity = $issue['severity'] ?? 'high';
                $severityLabel = match($severity) { 'high' => 'Risiko Tinggi', 'medium' => 'Risiko Sedang', default => 'Risiko Rendah' };
                $tagStyle = match($severity) { 'medium' => 'bg-amber-50 text-amber-800 border-amber-200', 'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200', default => 'bg-rose-50 text-rose-700 border-rose-200' };
            @endphp
            <div class="bg-white rounded-xl p-6 border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="font-mono text-xs font-bold text-slate-400 tabular-nums">0{{ $loop->iteration }}</span>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded border {{ $tagStyle }}">
                            {{ $severityLabel }}
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">{{ $issue['issue'] ?? '' }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $issue['detail'] ?? $issue['solution'] ?? '' }}</p>
                </div>
                @if(!empty($issue['frequency']))
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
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

{{-- ══ 5. FILTERED SERVICES INDEX GRID ════════════════════════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="max-w-2xl">
                <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Katalog Layanan Kawasan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                    Layanan Plumbing di {{ $cluster->name }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Pilih jenis saluran yang bermasalah untuk detail penanganan spesifik di kawasan {{ $cluster->name }}:
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($visibleClusterCategories as $cat)
            <a href="{{ url("/area-perumahan/{$cluster->slug}/{$cat->slug}") }}"
               class="bg-slate-50 border border-slate-200 hover:border-emerald-600 hover:bg-white rounded-xl p-5 transition-colors flex flex-col justify-between group"
               id="cluster-service-{{ $cat->slug }}">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold text-emerald-700 tabular-nums">0{{ $loop->iteration }}</span>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-700 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-900 group-hover:text-emerald-700 transition-colors mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">{{ $cat->name }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ Str::limit($cat->description, 75) }}</p>
                </div>
            </a>
            @endforeach
        </div>

    </div>
</section>

{{-- ══ 6. HIGH-CONTRAST DEEP SLATE SOP & COVERAGE STANDARD ════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5">
                <p class="font-mono text-xs font-bold text-emerald-400 uppercase tracking-wider mb-2">Standar Kerja &amp; Peralatan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
                    Penanganan Mekanis Non-Destruktif di {{ $cluster->name }}
                </h2>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Operasional PT Jawa Jaya Group (PT J&amp;J Group) menggabungkan cabang siaga harian (Jabodetabek, Semarang–Demak, Lampung 15 kota/kab, Palembang Raya) dengan jaringan proyek regional di seluruh Pulau Jawa.
                </p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-slate-800/70 border border-slate-700 rounded-xl p-5">
                    <div class="font-mono text-xs font-bold text-emerald-400 mb-2">01 / RIDGID SPIRAL</div>
                    <h3 class="text-sm sm:text-base font-bold text-white mb-1.5">Mesin Kabel Spiral Fleksibel</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">Membersihkan lemak dapur dan gumpalan rambut di belokan pipa P-Trap tanpa membobol keramik lantai.</p>
                </div>
                <div class="bg-slate-800/70 border border-slate-700 rounded-xl p-5">
                    <div class="font-mono text-xs font-bold text-emerald-400 mb-2">02 / HYDRO-JETTING</div>
                    <h3 class="text-sm sm:text-base font-bold text-white mb-1.5">Bilas Tekanan Tinggi</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">Mengikis kerak membatu hingga diameter pipa utama atau saluran talang kembali bersih optimal.</p>
                </div>
                <div class="bg-slate-800/70 border border-slate-700 rounded-xl p-5">
                    <div class="font-mono text-xs font-bold text-emerald-400 mb-2">03 / TANPA SODA API</div>
                    <h3 class="text-sm sm:text-base font-bold text-white mb-1.5">Aman untuk Instalasi PVC</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">Tanpa bahan kimia korosif yang dapat melunakkan sambungan lem atau merusak jalur pipa tanam.</p>
                </div>
                <div class="bg-slate-800/70 border border-slate-700 rounded-xl p-5">
                    <div class="font-mono text-xs font-bold text-emerald-400 mb-2">04 / BUKAN SEDOT WC</div>
                    <h3 class="text-sm sm:text-base font-bold text-white mb-1.5">Fokus Saluran &amp; Drainase</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">Khusus perbaikan dan pelancaran pipa mampet, sink, kamar mandi, WC tersumbat, serta gutter rumah maupun komersial.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ 7. PROJECT GALLERY (CLEAN 16:10 / 4:3 CARDS WITHOUT TEXT OVERLAY) ══ --}}
@if($cluster->projectGalleries->count() > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1.5">Dokumentasi Riil</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                Portofolio Pengerjaan di {{ $cluster->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">Dokumentasi lapangan Rootera Plumbing di kawasan ini:</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cluster->projectGalleries->take(6) as $gallery)
            <article class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 flex flex-col justify-between">
                <div>
                    <img src="{{ $gallery->after_image_url }}"
                         alt="{{ $gallery->image_alt }}"
                         class="w-full aspect-[16/10] object-cover bg-slate-200 border-b border-slate-200 block"
                         width="480"
                         height="300"
                         loading="lazy"
                         decoding="async"
                         onerror="this.src='{{ asset('images/ridgid.webp') }}'">
                    <div class="p-5">
                        <h3 class="font-bold text-sm sm:text-base text-slate-900 mb-1.5 font-['Plus_Jakarta_Sans',sans-serif]">{{ $gallery->title }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $gallery->description }}</p>
                    </div>
                </div>
                @if($gallery->tool_used)
                <div class="px-5 py-3 border-t border-slate-200 text-xs font-semibold text-emerald-700 bg-white">
                    Perangkat: {{ $gallery->tool_used }}
                </div>
                @endif
            </article>
            @endforeach
        </div>

    </div>
</section>
@endif

{{-- ══ 8. EDITORIAL INTERLINKING DIRECTORY ════════════════════════════════ --}}
<section class="py-12 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-200">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                Direktori Jaringan &amp; Wilayah Terkait
            </h2>
            <a href="{{ route('area-layanan') }}" class="text-xs font-bold text-emerald-700 hover:underline">Lihat Seluruh Area Layanan &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-xs sm:text-sm">
            @if(isset($cluster->city) && $cluster->city && isset($cluster->district) && $cluster->district)
            <a href="{{ url('/jasa-saluran-mampet/' . $cluster->city->slug . '/' . $cluster->district->slug) }}" class="bg-white border border-emerald-200 hover:border-emerald-600 rounded-lg p-4 flex items-center justify-between transition-colors">
                <span class="font-semibold text-emerald-800">Kecamatan {{ $cluster->district->name }}</span>
                <span class="font-mono text-emerald-700 font-bold">&rarr;</span>
            </a>
            @endif
            @if(isset($cluster->city) && $cluster->city)
            <a href="{{ url('/jasa-saluran-mampet/' . $cluster->city->slug) }}" class="bg-white border border-slate-200 hover:border-emerald-600 rounded-lg p-4 flex items-center justify-between transition-colors">
                <span class="font-semibold text-slate-900">Cabang {{ $cluster->city->name }}</span>
                <span class="font-mono text-emerald-700 font-bold">&rarr;</span>
            </a>
            @endif
            <a href="{{ route('layanan') }}" class="bg-white border border-slate-200 hover:border-emerald-600 rounded-lg p-4 flex items-center justify-between transition-colors">
                <span class="font-semibold text-slate-900">Katalog Layanan Plumbing</span>
                <span class="font-mono text-emerald-700 font-bold">&rarr;</span>
            </a>
            <a href="{{ route('b2b.index') }}" class="bg-white border border-slate-200 hover:border-emerald-600 rounded-lg p-4 flex items-center justify-between transition-colors">
                <span class="font-semibold text-slate-900">Layanan Komersial &amp; B2B</span>
                <span class="font-mono text-emerald-700 font-bold">&rarr;</span>
            </a>
        </div>
    </div>
</section>

{{-- ══ 9. FAQ ACCORDION ══════════════════════════════════════════════════ --}}
@if($faqs->count() > 0)
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-3xl mx-auto">

        <div class="text-center mb-10">
            <p class="font-mono text-xs font-bold text-emerald-700 uppercase tracking-wider mb-2">Informasi Teknis</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Pertanyaan Umum Seputar Plumbing di {{ $cluster->name }}
            </h2>
        </div>

        <div id="cl-faq-list" class="space-y-3" x-data="{ openFaq: 0 }">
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
</section>
@endif

{{-- ══ 10. CTA BAND (MERGES INTO #0F172A FOOTER) ═════════════════════════ --}}
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-4xl mx-auto text-center">
        <p class="font-mono text-xs font-bold text-emerald-400 uppercase tracking-wider mb-3">Siaga 24 Jam &middot; PT Jawa Jaya Group</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
            Butuh Teknisi Pipa di {{ $cluster->name }}?
        </h2>
        <p class="text-slate-300 text-sm sm:text-base mb-8 max-w-xl mx-auto leading-relaxed">
            Jadwalkan kunjungan teknisi dengan estimasi tiba {{ $cluster->estimated_arrival ?? '30–45 menit' }}. Penanganan bersih tanpa membongkar keramik.
        </p>
        <div class="flex flex-col sm:flex-row flex-wrap gap-3 justify-center">
            <a href="https://wa.me/{{ $clusterWaNumber }}?text=Halo+Rootera%2C+saya+di+kawasan+{{ urlencode($cluster->name) }}+butuh+bantuan+pelancaran+pipa"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors"
               target="_blank" rel="noopener noreferrer"
               id="cluster-bottom-wa-cta">
                <span>Chat WhatsApp Sekarang</span>
            </a>
            <a href="tel:{{ $clusterDisplayPhone }}"
               class="inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors"
               id="cluster-bottom-call-cta">
                <span>{{ $clusterDisplayPhone }}</span>
            </a>
        </div>
    </div>
</section>

@endsection
