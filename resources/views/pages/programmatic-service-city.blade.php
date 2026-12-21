@extends('layouts.app')

{{--
    programmatic-service-city.blade.php
    =====================================
    Canonical pSEO view for route: /layanan/{service_slug}/{city_slug}
    Three JSON-LD scripts are injected: LocalBusiness, Service, FAQPage.
--}}

@section('meta_title', $metaTitle)
@section('meta_description', $metaDescription)
@section('og_image', $ogImage ?? secure_url('images/og/rootera-default.jpg'))
@section('canonical', $canonicalUrl)

@push('preloads')
@if(!empty($ogImage))
    <link rel="preload" as="image" href="{{ $ogImage }}" fetchpriority="high">
@endif
@endpush

{{-- ══ Inject JSON-LD schemas (meta tags are rendered by layouts/app) ═══ --}}
@section('structured_data')
    @if(!empty($schemas))
        @foreach($schemas as $schemaJson)
            @if(!empty($schemaJson))
                <script type="application/ld+json">{!! $schemaJson !!}</script>
            @endif
        @endforeach
    @endif
@endsection

@section('content')
@php
    $rawCityWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $cityWaNumber = ($rawCityWa !== '' && $rawCityWa !== '6281300000000') ? $rawCityWa : '6281385404000';
    $cityDisplayPhone = '+' . $cityWaNumber;

    $catHaystack = strtolower(($category->slug ?? '') . ' ' . ($category->name ?? ''));
    $isCctv = str_contains($catHaystack, 'cctv') || str_contains($catHaystack, 'kamera') || str_contains($catHaystack, 'inspeksi');
    $isSumselArea = in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'));

    $visibleOtherCategories = ($allCategories ?? collect())->when($isSumselArea, function ($col) {
        return $col->reject(function ($cat) {
            $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
            return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
        });
    })->values();
@endphp

{{-- ═══════════════════════════════════════════════════════════════════════
     HERO SECTION
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="bg-white text-slate-900 pt-24 pb-14 sm:pt-28 sm:pb-16 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 mb-5 flex-wrap">
            <a href="{{ url('/') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ url('/layanan') }}" class="hover:text-emerald-700 transition-colors">Layanan</a>
            <span>/</span>
            <a href="{{ url('/jasa-saluran-mampet/' . $city->slug) }}" class="hover:text-emerald-700 transition-colors">
                {{ $city->name }}
            </a>
            <span>/</span>
            <span class="text-slate-900 font-semibold">{{ $category->name }}</span>
        </nav>

        <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5 text-slate-800">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>Layanan Tersertifikasi &mdash; {{ $locationName }}</span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
            Jasa {{ $category->name }}<br>
            <span class="text-emerald-700">{{ $city->name }}</span> Profesional
        </h1>

        <p class="text-base sm:text-lg text-slate-600 max-w-3xl leading-relaxed mb-8">{{ $metaDescription }}</p>

        <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/{{ $cityWaNumber }}?text=Halo+Rootera,+saya+butuh+jasa+{{ urlencode($category->name) }}+di+{{ urlencode($city->name) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-7 py-3.5 rounded-lg transition-colors"
               rel="noopener noreferrer"
               target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="shrink-0">
                    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                </svg>
                <span>WhatsApp Sekarang</span>
            </a>
            <a href="tel:{{ $cityDisplayPhone }}"
               class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="shrink-0">
                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328z"/>
                </svg>
                <span>{{ $cityDisplayPhone }}</span>
            </a>
        </div>

        <div class="flex flex-wrap gap-x-6 gap-y-2 mt-8 pt-6 border-t border-slate-200 text-xs sm:text-sm text-slate-600 font-semibold">
            <span>Tanpa Bongkar Lantai</span>
            <span>Respons {{ $city->estimated_arrival ?? '30–60 Menit' }}</span>
            @if(!$isCctv)
                <span>Garansi Pelancaran 30 Hari</span>
            @else
                <span>Laporan Visual &amp; Rekaman HD</span>
            @endif
            <span>Teknisi di {{ $locationShort }}</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════
     BENEFITS
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="bg-slate-50 py-14 sm:py-16 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-3">Kenapa Rootera?</span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Standar Pelayanan Profesional di {{ $locationShort }}
            </h2>
        </div>

        @php
        $benefits = [
            ['code' => '01', 'title' => 'Mesin Spiral Ridgid Pro', 'desc' => 'Teknologi rotary cable terbukti melancarkan pipa tanpa bongkar lantai atau tembok (bukan sedot WC).'],
            ['code' => '02', 'title' => 'Hydro Jetting 300 Bar', 'desc' => 'Pembersihan tekanan air tinggi untuk pipa dengan kerak lemak keras dan sedimen tebal.'],
        ];
        if (!$isSumselArea) {
            $benefits[] = ['code' => '03', 'title' => 'Inspeksi Kamera 1080p', 'desc' => 'Endoskopi kamera waterproof untuk pemeriksaan visual titik sumbatan atau retak secara presisi.'];
        }
        if (!$isCctv) {
            $benefits[] = ['code' => '04', 'title' => 'Garansi Pelancaran 30 Hari', 'desc' => 'Tuntas Baru Bayar — jika saluran kembali mampet dalam 30 hari, kami kerjakan ulang tanpa biaya.'];
        } else {
            $benefits[] = ['code' => '04', 'title' => 'Rekaman Video & Audit Pipa', 'desc' => 'Dokumentasi visual kondisi internal pipa beserta rekomendasi perbaikan jalur secara transparan.'];
        }
        $benefits[] = ['code' => '05', 'title' => 'Respons 24 Jam / 7 Hari', 'desc' => 'Teknisi stand-by melayani panggilan darurat di ' . $locationShort . ' di bawah PT Jawa Jaya Group.'];
        $benefits[] = ['code' => '06', 'title' => 'Laporan Teknis Tertulis', 'desc' => 'Setiap pengerjaan disertai nota resmi dan rekomendasi perawatan lanjutan.'];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($benefits as $benefit)
            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-slate-900 text-emerald-400 font-bold text-xs flex items-center justify-center mb-4">
                    {{ $benefit['code'] }}
                </div>
                <h3 class="font-bold text-slate-900 mb-2 text-base font-['Plus_Jakarta_Sans',sans-serif]">{{ $benefit['title'] }}</h3>
                <p class="text-slate-600 text-sm leading-relaxed">{{ $benefit['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════
     PROJECT GALLERY / PROOF OF WORK
     ═══════════════════════════════════════════════════════════════════════ --}}
@if($projectShowcases && $projectShowcases->count() > 0)
<section class="py-14 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="inline-block px-3.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-800 font-bold text-xs uppercase tracking-wider mb-3">Bukti Pengerjaan Nyata</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                Portofolio {{ $category->name }} di {{ $locationShort }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projectShowcases->take(3) as $project)
            <article class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200">
                <img
                    src="{{ $project->display_thumbnail ?? $project->after_image_url ?? asset('images/JnJ.webp') }}"
                    alt="{{ $project->image_alt ?? 'Pengerjaan ' . $category->name . ' di ' . $locationShort }}"
                    class="w-full aspect-[4/3] object-cover bg-slate-200"
                    loading="lazy"
                    decoding="async"
                    width="560"
                    height="420"
                >
                <div class="p-5">
                    <div class="flex items-center flex-wrap gap-2 mb-2">
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700">
                            {{ $project->category_label ?? $category->name }}
                        </span>
                        @if(!$isCctv && $project->warranty_days)
                        <span class="text-xs font-medium text-slate-500">Garansi {{ $project->warranty_days }} hari</span>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">{{ $project->title }}</h3>
                    <p class="text-slate-500 text-xs">{{ $project->related_area_name ?? $locationShort }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════════
     FAQ SECTION
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-16 bg-slate-50 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-3">FAQ</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                Pertanyaan Umum &mdash; {{ $category->name }} {{ $locationShort }}
            </h2>
        </div>

        <div id="faq-container" class="space-y-3" x-data="{ openFaq: 0 }">
            @foreach($localFaqs as $index => $faq)
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <button type="button"
                        class="w-full text-left flex justify-between items-center px-5 py-4 cursor-pointer font-bold text-sm sm:text-base text-slate-900 gap-4"
                        @click="openFaq = openFaq === {{ $index }} ? -1 : {{ $index }}"
                        :aria-expanded="openFaq === {{ $index }} ? 'true' : 'false'"
                        id="faq-q-{{ $index }}">
                    <span>{{ $faq['question'] }}</span>
                    <svg class="w-4 h-4 shrink-0 text-slate-600 transition-transform duration-200"
                         :class="openFaq === {{ $index }} ? 'rotate-45 text-emerald-700' : ''"
                         xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                </button>
                <div class="px-5 pb-4 text-slate-600 text-sm leading-relaxed border-t border-slate-100 pt-3"
                     x-show="openFaq === {{ $index }}"
                     x-collapse>
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════
     OTHER SERVICES INTERLINKING
     ═══════════════════════════════════════════════════════════════════════ --}}
@if($visibleOtherCategories->count() > 0)
<section class="py-14 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-slate-900 mb-6 font-['Plus_Jakarta_Sans',sans-serif]">
            Layanan Lain Rootera di {{ $locationShort }}
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
            @foreach($visibleOtherCategories->take(12) as $cat)
            <a href="{{ url('/layanan/' . $cat->slug . '/' . $city->slug) }}"
               class="flex items-center gap-3 bg-slate-50 border border-slate-200 hover:border-emerald-600 rounded-xl px-4 py-3.5 font-semibold text-sm text-slate-800 hover:text-emerald-700 transition-colors"
               title="Jasa {{ $cat->name }} {{ $locationShort }}">
                <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                <span>{{ $cat->name }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════════
     EMERGENCY CTA BANNER
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-14 sm:py-16 bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-4xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
            Pipa Mampet Darurat di {{ $locationShort }}?
        </h2>
        <p class="text-slate-300 text-base sm:text-lg mb-7 max-w-2xl mx-auto">
            @if(!$isCctv)
                Hubungi teknisi Rootera (PT Jawa Jaya Group) sekarang. Respons cepat {{ $city->estimated_arrival ?? '30–60 menit' }}, tanpa bongkar, garansi pelancaran 30 hari.
            @else
                Hubungi teknisi Rootera (PT Jawa Jaya Group) sekarang. Pemeriksaan visual lorong pipa kamera HD tanpa bongkar keramik.
            @endif
        </p>
        <a href="https://wa.me/{{ $cityWaNumber }}?text=Halo+Rootera,+saya+butuh+jasa+{{ urlencode($category->name) }}+di+{{ urlencode($city->name) }}+segera!"
           class="inline-flex items-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-4 rounded-lg text-base transition-colors"
           rel="noopener noreferrer"
           target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" class="shrink-0">
                <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326z"/>
            </svg>
            <span>Chat WhatsApp Sekarang</span>
        </a>
        <p class="text-slate-400 text-sm mt-4">Telepon darurat: {{ $cityDisplayPhone }} (24 Jam)</p>
    </div>
</section>

@endsection
