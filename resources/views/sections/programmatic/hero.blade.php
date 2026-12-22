<!-- Hero Section -->
@php
    $catH = strtolower((string) (($category->slug ?? '') . ' ' . ($category->name ?? '')));
    $isCctvHero = str_contains($catH, 'cctv') || str_contains($catH, 'kamera') || str_contains($catH, 'inspeksi');
    $rawHeroWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $heroWa = ($rawHeroWa !== '' && $rawHeroWa !== '6281300000000') ? $rawHeroWa : '6281385404000';
@endphp
<section class="bg-white text-slate-900 pt-24 pb-14 lg:pt-28 lg:pb-16 border-b border-slate-200">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumbs -->
        <nav class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-slate-500 mb-6 font-medium" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
            <span class="text-slate-400">&rsaquo;</span>
            <a href="{{ url('/jasa-saluran-mampet/' . $city->slug) }}" class="hover:text-emerald-700 transition-colors">Jasa Saluran Mampet {{ $city->name }}</a>
            @if($district)
                <span class="text-slate-400">&rsaquo;</span>
                <span class="text-slate-900 font-bold">{{ $district->name }}</span>
            @endif
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Content Area -->
            <div class="lg:col-span-7 space-y-5 text-left">

                <div class="inline-flex flex-wrap items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs text-slate-800 font-bold max-w-full">
                    <span class="inline-block rounded-full h-2 w-2 bg-emerald-600 shrink-0"></span>
                    <span>Armada Siaga di <strong>{{ $district->name ?? $locationShort }}</strong> &middot; <strong class="text-emerald-700">Respon Cepat Langsung Meluncur</strong></span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                    {!! $heroHeadline ?? "Jasa {$category->name} di {$locationName}" !!}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    @if(!$isCctvHero)
                        {!! $heroSubtitle ?? "Solusi profesional PT Jawa Jaya Group untuk masalah pipa mampet, wastafel tersumbat, floor drain, dan saluran got di area <strong class=\"text-slate-900\">{$locationName}</strong>. Dikerjakan tanpa bongkar pipa paksa (bukan sedot WC)." !!}
                    @else
                        Layanan <strong class="text-slate-900">{{ $category->name }}</strong> di <strong class="text-slate-900">{{ $locationName }}</strong> dengan kamera endoskopi HD tanpa bongkar lantai untuk deteksi visual titik sumbatan atau kerusakan pipa.
                    @endif
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs sm:text-sm font-semibold text-slate-800 max-w-2xl">
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>Tanpa Bongkar Keramik</span>
                    </div>
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $isCctvHero ? 'Laporan Visual & Video HD' : 'Garansi Pelancaran 30 Hari' }}</span>
                    </div>
                    <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                        <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>Mesin Cable Rigid USA</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <a href="https://wa.me/{{ $heroWa }}?text={{ rawurlencode('Halo Rootera, saya butuh jasa ' . $category->name . ' di area ' . $locationName . '. Bisa bantu?') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base transition-colors">
                        <svg class="w-5 h-5 fill-current text-white shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                        <span>Panggil Teknisi (24 Jam)</span>
                    </a>

                    <a href="{{ route('diagnostic.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm sm:text-base transition-colors">
                        <span>Cek Kondisi Pipa</span>
                    </a>
                </div>
            </div>

            <!-- Right Image Showcase -->
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-900">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-mobile.webp') }}">
                        <img src="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}"
                             alt="Rootera Plumbing Jasa Saluran Pipa Mampet {{ $locationName }}"
                             class="w-full h-[300px] sm:h-[360px] object-cover object-center"
                             fetchpriority="high"
                             loading="eager"
                             decoding="async"
                             width="600"
                             height="400">
                    </picture>
                </div>
            </div>
        </div>

        <!-- Bottom Hero: Dynamic Local Context Dispatch Box -->
        @if(isset($physicalHub))
        <div class="mt-8 w-full rounded-xl bg-slate-900 text-white border border-slate-800 p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 max-w-full overflow-hidden">
                <div class="w-10 h-10 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 text-xs font-bold shrink-0">
                    HUB
                </div>
                <div class="overflow-hidden">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Hub Penanggung Jawab Armada</div>
                    <div class="text-sm sm:text-base font-extrabold text-white truncate">{{ $physicalHub['name'] }} ({{ $physicalHub['locality'] }})</div>
                    <div class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                        <strong>Area Pool:</strong> {{ $physicalHub['full_address'] }} &mdash; <strong>Estimasi Tiba:</strong> <span class="text-emerald-400 font-bold">{{ $physicalHub['estimated_arrival'] }}</span> ke {{ $locationShort }}
                    </div>
                </div>
            </div>
            @if($district)
            <a href="{{ url('/jasa-saluran-mampet/' . $city->slug) }}" class="shrink-0 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-400 hover:text-emerald-300 bg-slate-800 px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                <span>Lihat posko se-{{ $city->name }} &rarr;</span>
            </a>
            @elseif(!empty($nearbyLandmarks))
            <div class="text-xs sm:text-sm text-slate-300 flex flex-wrap items-center gap-1.5">
                <span class="font-bold text-emerald-400 shrink-0">Cakupan Sekitar:</span>
                @foreach($nearbyLandmarks as $lm)
                    <span class="bg-slate-800 border border-slate-700 px-2.5 py-0.5 rounded text-slate-200 text-xs font-medium">{{ $lm }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @elseif(isset($dispatchHub))
        <div class="mt-8 w-full rounded-xl bg-slate-900 text-white border border-slate-800 p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 max-w-full overflow-hidden">
                <div class="w-10 h-10 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 text-xs font-bold shrink-0">
                    POS
                </div>
                <div class="overflow-hidden">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Pos Hub Siaga Terdekat</div>
                    <div class="text-sm sm:text-base font-extrabold text-white truncate">{{ $dispatchHub }}</div>
                    @if($district)
                    <div class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                        Posko teknisi {{ $district->name }} merupakan bagian resmi dari armada Rootera Plumbing Regional {{ $city->name }}.
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

    </div>
</section>
