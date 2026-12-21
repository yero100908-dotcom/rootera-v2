@extends('layouts.app')

@section('schema-markup')
<?php
$directorySchema = [
  "@context" => "https://schema.org",
  "@graph" => [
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
          "name" => "Jasa Saluran Mampet (Direktori Wilayah)",
          "item" => route('area-layanan')
        ]
      ]
    ],
    [
      "@type" => "CollectionPage",
      "name" => "Pusat Wilayah Operasional Jasa Saluran Pipa Mampet - Rootera Plumbing",
      "description" => "Direktori resmi wilayah operasional pelancaran pipa mampet di Jabodetabek, Semarang, seluruh Provinsi Lampung (15 Kota & Kabupaten), dan Palembang Raya (Sumatera Selatan).",
      "url" => route('area-layanan'),
      "provider" => [
        "@type" => "Plumber",
        "name" => "Rootera Plumbing (J&J Group)",
        "telephone" => "+6281385404000",
        "url" => url('/')
      ]
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($directorySchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<div class="w-full overflow-x-hidden bg-slate-50 font-['Plus_Jakarta_Sans',sans-serif]">

    {{-- 1. HERO SECTION --}}
    <section class="bg-white text-slate-900 pt-24 pb-12 sm:pt-28 sm:pb-16 border-b border-slate-200" aria-labelledby="hero-title">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Master Hub Direktori Wilayah &amp; Kecamatan Operasional</span>
            </span>

            <h1 id="hero-title" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-snug tracking-tight mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Pusat Wilayah Operasional Jasa Saluran Pipa Mampet &mdash; Rootera Plumbing
            </h1>

            <p class="text-xs sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed mb-6 sm:mb-8 font-normal">
                Temukan teknisi ahli pelancaran pipa mampet terdekat di kota dan kecamatan Anda di bawah operasional PT Jawa Jaya Group. Penanganan rotary spiral &amp; hydro-jetting tanpa bongkar (bukan sedot WC).
            </p>

            <div class="max-w-xl mx-auto relative px-1">
                <div class="flex items-center bg-white rounded-xl p-1.5 sm:p-2 border border-slate-300 focus-within:border-emerald-600 transition-colors">
                    <span class="pl-3 pr-2 text-slate-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text"
                           id="directorySearchInput"
                           onkeyup="filterDirectory()"
                           placeholder="Cari nama kota atau kecamatan Anda..."
                           class="w-full py-2.5 sm:py-3 pr-4 bg-white text-slate-900 placeholder:text-slate-500 text-xs sm:text-sm font-semibold outline-none rounded-xl">
                </div>
                <div id="searchCounter" class="mt-2 text-xs sm:text-sm text-emerald-700 font-semibold min-h-[20px]"></div>
            </div>

        </div>
    </section>

    {{-- 2. SILO DIRECTORY GRID SECTION --}}
    <?php
      $mediaService = app(\App\Services\MediaService::class);

      // Extract all active cities across active provinces
      $allCities = $provinces->flatMap(function($prov) {
          return $prov->cities;
      });

      $jabodetabekSlugs = [
          'jakarta-selatan', 'jakarta-timur', 'jakarta-barat', 'jakarta-pusat', 'jakarta-utara',
          'bogor', 'kabupaten-bogor', 'depok', 'tangerang', 'tangerang-selatan', 'kabupaten-tangerang',
          'bekasi', 'kabupaten-bekasi'
      ];

      $jabodetabekCities = $allCities->filter(fn($c) => in_array($c->slug, $jabodetabekSlugs))->values();
      $semarangCity = $allCities->firstWhere('slug', 'semarang');
      $lampungCities = $allCities->filter(fn($c) => $c->province && $c->province->slug === 'lampung')->values();
      $lampungSlugs = $lampungCities->pluck('slug')->all();
      $sumselCities = $allCities->filter(fn($c) => $c->province && $c->province->slug === 'sumatera-selatan')->values();
      $sumselSlugs = $sumselCities->pluck('slug')->all();
      $otherCities = $allCities->reject(fn($c) => in_array($c->slug, $jabodetabekSlugs) || $c->slug === 'semarang' || in_array($c->slug, $lampungSlugs) || in_array($c->slug, $sumselSlugs))->values();
    ?>
    <section class="py-10 sm:py-16 bg-slate-50 relative" aria-labelledby="network-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">4 Master Hub Siaga Harian &amp; Jaringan Pulau Jawa</span>
                <h2 id="network-heading" class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1 font-['Plus_Jakarta_Sans',sans-serif]">
                    Jaringan Cabang &amp; Teknisi Terdekat
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                    Pilih kota atau kecamatan Anda di 4 Master Hub Siaga Harian kami. Untuk proyek komersial &amp; panggilan terjadwal, PT Jawa Jaya Group juga melayani seluruh wilayah Pulau Jawa.
                </p>
            </div>

            <div class="space-y-8 sm:space-y-12">

                {{-- HUB 1: METROPOLITAN JABODETABEK --}}
                @if($jabodetabekCities->isNotEmpty())
                <?php
                    $jktHeroImg = asset('assets/wilayah/jakarta/jasa-saluran-pipa-mampet-jakarta-indonesia-city-jakarta-rootera-plumbing-6.webp');
                ?>
                <div class="province-card-block bg-white rounded-xl border border-slate-200 overflow-hidden">

                    <div class="relative min-h-[140px] sm:min-h-[160px] bg-slate-900 overflow-hidden p-4 sm:p-6 flex flex-col justify-center">
                        <img src="{{ $jktHeroImg }}" alt="Jasa Saluran Pipa Mampet Metropolitan Jabodetabek - Rootera Plumbing" class="absolute inset-0 w-full h-full object-cover opacity-25" width="1200" height="400" loading="lazy" decoding="async">
                        <div class="relative z-10 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
                            <div class="space-y-1 max-w-xl">
                                <span class="inline-flex items-center gap-1 bg-slate-800 border border-slate-700 text-emerald-400 text-[10px] sm:text-xs font-bold px-3 py-0.5 rounded-full uppercase">
                                    Master Hub 1: Metropolitan Jabodetabek
                                </span>
                                <h3 class="text-lg sm:text-2xl font-bold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                                    Jasa Saluran Pipa Mampet Jabodetabek
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 font-medium">
                                    {{ $jabodetabekCities->count() }} Kota &amp; Kabupaten Tercover SLA Respon Standby 24 Jam
                                </p>
                            </div>

                            <div class="mt-1 sm:mt-0 shrink-0">
                                <a href="{{ route('area.city', 'jakarta-selatan') }}" class="w-full sm:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-lg inline-flex items-center justify-center gap-1.5 transition-colors">
                                    <span>Pusat Jabodetabek</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 bg-slate-50/50">
                        @foreach($jabodetabekCities as $cIdx => $city)
                        <?php
                            $provSlug = $city->province ? $city->province->slug : 'jakarta';
                            $cityThumbImg = $mediaService->getRegionalImage($provSlug, $city->slug, $cIdx + 1);
                        ?>
                        <div class="city-search-item bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-emerald-600 transition-colors flex flex-col justify-between"
                             data-city-name="{{ strtolower($city->name . ' ' . $city->full_name) }}"
                             data-districts="{{ strtolower($city->districts->pluck('name')->implode(' ')) }}">

                            <div class="relative h-36 sm:h-40 bg-slate-900 overflow-hidden">
                                <img src="{{ $cityThumbImg }}" alt="Jasa Saluran Pipa Mampet {{ $city->full_name }} - Rootera Plumbing" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>

                                <span class="absolute top-2.5 right-2.5 bg-slate-900/90 text-emerald-400 border border-slate-700 text-[10px] sm:text-xs font-bold px-2.5 py-0.5 rounded-full">
                                    {{ $city->estimated_arrival ?? '25-40 Mnt' }}
                                </span>

                                <div class="absolute bottom-2.5 left-3 right-3 text-white text-sm sm:text-base font-bold truncate">
                                    {{ $city->full_name }}
                                </div>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Disiagakan di <strong class="text-slate-900">{{ $city->districts->count() }} Kecamatan</strong> untuk respon cepat tanpa bongkar pipa.
                                </p>

                                <details class="group border-t border-slate-100 pt-2.5">
                                    <summary class="text-xs font-bold text-emerald-700 hover:text-emerald-800 cursor-pointer flex items-center justify-between select-none py-1 min-h-[40px] break-words pr-1">
                                        <span class="pr-2">Lihat {{ $city->districts->count() }} Kecamatan di {{ $city->name }}</span>
                                        <span class="group-open:rotate-180 transition-transform text-emerald-700 font-bold text-sm shrink-0">&darr;</span>
                                    </summary>

                                    <div class="flex flex-wrap gap-1.5 mt-2 pt-2 border-t border-slate-100 max-h-44 overflow-y-auto pr-1">
                                        @forelse($city->districts as $dist)
                                            <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $dist->slug) }}"
                                               class="bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-400 rounded-md px-2.5 py-1 text-[11px] font-semibold transition-colors break-words max-w-full">
                                                {{ $dist->name }}
                                            </a>
                                        @empty
                                            <span class="text-[11px] text-slate-400 italic">Kecamatan Utama {{ $city->name }}</span>
                                        @endforelse
                                    </div>
                                </details>

                                <a href="{{ route('area.city', $city->slug) }}"
                                   class="w-full min-h-[44px] bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-1.5 transition-colors mt-2">
                                    <span>Landing Page {{ $city->name }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>

                        </div>
                        @endforeach
                    </div>

                </div>
                @endif

                {{-- HUB 2: KOTA SEMARANG & SEKITARNYA --}}
                @if($semarangCity)
                <?php
                    $smgHeroImg = asset('assets/wilayah/jawa-tengah/jasa-saluran-pipa-mampet-kota-lama-semarang-jawa-tengah-rootera-plumbing-16.webp');
                ?>
                <div class="province-card-block bg-white rounded-xl border border-slate-200 overflow-hidden">

                    <div class="relative min-h-[160px] sm:min-h-[180px] bg-slate-900 overflow-hidden p-5 sm:p-8 flex flex-col justify-center">
                        <img src="{{ $smgHeroImg }}" alt="Jasa Saluran Pipa Mampet Kota Semarang - Rootera Plumbing" class="absolute inset-0 w-full h-full object-cover opacity-25" width="1200" height="400" loading="lazy" decoding="async">

                        <div class="relative z-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
                            <div class="space-y-1.5 max-w-2xl">
                                <span class="inline-flex items-center gap-1 bg-slate-800 border border-slate-700 text-emerald-400 text-[10px] sm:text-xs font-bold px-3 py-0.5 rounded-full uppercase">
                                    Master Hub 2: Semarang &amp; Jawa Tengah
                                </span>
                                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                                    Jasa Saluran Pipa Mampet Kota Semarang
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                                    Cabang operasional utama Jawa Tengah. Disiagakan di <strong>{{ $semarangCity->districts->count() }} Kecamatan Utama</strong> (Simpang Lima, Tembalang, Banyumanik, Pedurungan, Gajahmungkur, Semarang Barat, &amp; sekitarnya) dengan armada pelancaran rotary spiral &amp; hydro-jetting.
                                </p>
                            </div>

                            <div class="mt-2 md:mt-0 shrink-0">
                                <a href="{{ route('area.city', $semarangCity->slug) }}" class="w-full md:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-lg inline-flex items-center justify-center gap-2 transition-colors">
                                    <span>Halaman Cabang Semarang</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="city-search-item p-5 sm:p-6 bg-slate-50/50"
                         data-city-name="{{ strtolower($semarangCity->name . ' ' . $semarangCity->full_name) }}"
                         data-districts="{{ strtolower($semarangCity->districts->pluck('name')->implode(' ')) }}">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 border-b border-slate-200 pb-3">
                            <div>
                                <h4 class="font-bold text-sm sm:text-base text-slate-900">
                                    Cakupan {{ $semarangCity->districts->count() }} Kecamatan Operasional di {{ $semarangCity->full_name }}
                                </h4>
                                <p class="text-xs text-slate-500">Pilih kecamatan untuk estimasi teknisi meluncur 30-90 menit:</p>
                            </div>
                            <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full self-start sm:self-auto">
                                SLA Respon: {{ $semarangCity->estimated_arrival ?? '30-45 Mnt' }}
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 max-h-60 overflow-y-auto pr-1">
                            @forelse($semarangCity->districts as $dist)
                                <a href="{{ url('/jasa-saluran-mampet/' . $semarangCity->slug . '/' . $dist->slug) }}"
                                   class="bg-white hover:bg-emerald-50 text-slate-800 hover:text-emerald-700 border border-slate-200 hover:border-emerald-400 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors flex items-center gap-1.5">
                                    <span>{{ $dist->name }}</span>
                                </a>
                            @empty
                                <span class="text-xs text-slate-400 italic">Seluruh Kecamatan di Kota Semarang</span>
                            @endforelse
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <span class="text-xs text-slate-600">
                                Membutuhkan penanganan instan di kawasan rumah, ruko, restoran, atau industri Semarang?
                            </span>
                            <a href="{{ route('area.city', $semarangCity->slug) }}" class="w-full sm:w-auto bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs py-2.5 px-5 rounded-lg text-center transition-colors">
                                Selengkapnya Cabang Semarang &rarr;
                            </a>
                        </div>
                    </div>

                </div>
                @endif


                {{-- HUB 3: SELURUH PROVINSI LAMPUNG (15 KOTA & KABUPATEN) --}}
                @if($lampungCities->isNotEmpty())
                <?php
                    $lampHeroImg = asset('assets/wilayah/lampung/jasa-saluran-pipa-mampet-menara-siger-lampung-selatan-lampung-rootera-plumbing-6.webp');
                    $totalLampungDistricts = $lampungCities->sum(fn($c) => $c->districts->count());
                ?>
                <div class="province-card-block bg-white rounded-xl border border-slate-200 overflow-hidden">

                    <div class="relative min-h-[160px] sm:min-h-[180px] bg-slate-900 overflow-hidden p-5 sm:p-8 flex flex-col justify-center">
                        <img src="{{ $lampHeroImg }}" alt="Jasa Saluran Pipa Mampet Provinsi Lampung - Rootera Plumbing" class="absolute inset-0 w-full h-full object-cover opacity-25" width="1200" height="400" loading="lazy" decoding="async">

                        <div class="relative z-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
                            <div class="space-y-1.5 max-w-2xl">
                                <span class="inline-flex items-center gap-1 bg-slate-800 border border-slate-700 text-emerald-400 text-[10px] sm:text-xs font-bold px-3 py-0.5 rounded-full uppercase">
                                    Master Hub 3: Provinsi Lampung ({{ $lampungCities->count() }} Kota/Kabupaten)
                                </span>
                                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                                    Jasa Saluran Pipa Mampet Seluruh Provinsi Lampung
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                                    Cabang lokal resmi di seluruh <strong>{{ $lampungCities->count() }} Kota &amp; Kabupaten Lampung</strong> mencakup <strong>{{ $totalLampungDistricts }} Kecamatan Operasional</strong> (Bandar Lampung, Metro, Lampung Selatan, Pesawaran, Pringsewu, Lampung Tengah, Lampung Timur, Tanggamus, Lampung Utara, hingga Pesisir Barat).
                                </p>
                            </div>

                            <div class="mt-2 md:mt-0 shrink-0">
                                <a href="{{ route('area.region', 'lampung') }}" class="w-full md:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-lg inline-flex items-center justify-center gap-2 transition-colors">
                                    <span>Hub Provinsi Lampung</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 bg-slate-50/50">
                        @foreach($lampungCities as $city)
                        <div class="city-search-item bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-emerald-600 transition-colors flex flex-col justify-between"
                             data-city-name="{{ strtolower($city->name . ' ' . $city->full_name) }}"
                             data-districts="{{ strtolower($city->districts->pluck('name')->implode(' ')) }}">

                            <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $city->type }}</span>
                                        <h4 class="font-bold text-sm sm:text-base text-slate-900 leading-snug">
                                            {{ $city->full_name }}
                                        </h4>
                                    </div>
                                    <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full shrink-0">
                                        {{ $city->estimated_arrival ?? '25-45 Mnt' }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500">
                                    Cabang aktif melayani pelancaran saluran &amp; drainase mampet di {{ $city->districts->count() }} kecamatan prioritas.
                                </p>

                                <details class="group border-t border-slate-100 pt-2.5">
                                    <summary class="text-xs font-bold text-emerald-700 hover:text-emerald-800 cursor-pointer flex items-center justify-between select-none py-1 min-h-[40px] break-words pr-1">
                                        <span class="pr-2">Lihat {{ $city->districts->count() }} Kecamatan di {{ $city->name }}</span>
                                        <span class="group-open:rotate-180 transition-transform text-emerald-700 font-bold text-sm shrink-0">&darr;</span>
                                    </summary>

                                    <div class="flex flex-wrap gap-1.5 mt-2 pt-2 border-t border-slate-100 max-h-44 overflow-y-auto pr-1">
                                        @forelse($city->districts as $dist)
                                            <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $dist->slug) }}"
                                               class="bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-400 rounded-md px-2.5 py-1 text-[11px] font-semibold transition-colors break-words max-w-full">
                                                {{ $dist->name }}
                                            </a>
                                        @empty
                                            <span class="text-[11px] text-slate-400 italic">Kecamatan Utama {{ $city->name }}</span>
                                        @endforelse
                                    </div>
                                </details>

                                <a href="{{ route('area.city', $city->slug) }}"
                                   class="w-full min-h-[44px] bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-1.5 transition-colors mt-2">
                                    <span>Landing Page {{ $city->name }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>

                        </div>
                        @endforeach
                    </div>

                </div>
                @endif

                {{-- HUB 4: PALEMBANG RAYA & PROVINSI SUMATERA SELATAN --}}
                @if($sumselCities->isNotEmpty())
                <?php
                    $sumselHeroImg = asset('assets/wilayah/sumatera-selatan/jasa-saluran-pipa-mampet-palembang-sumatera-selatan-rootera-plumbing.webp');
                    $totalSumselDistricts = $sumselCities->sum(fn($c) => $c->districts->count());
                ?>
                <div class="province-card-block bg-white rounded-xl border border-slate-200 overflow-hidden">

                    <div class="relative min-h-[160px] sm:min-h-[180px] bg-slate-900 overflow-hidden p-5 sm:p-8 flex flex-col justify-center">
                        <img src="{{ $sumselHeroImg }}" alt="Jasa Saluran Pipa Mampet Palembang & Sumatera Selatan - Rootera Plumbing" class="absolute inset-0 w-full h-full object-cover opacity-25" width="1200" height="400" loading="lazy" decoding="async">

                        <div class="relative z-10 text-white flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
                            <div class="space-y-1.5 max-w-2xl">
                                <span class="inline-flex items-center gap-1 bg-slate-800 border border-slate-700 text-emerald-400 text-[10px] sm:text-xs font-bold px-3 py-0.5 rounded-full uppercase">
                                    Master Hub 4: Palembang Raya &amp; Sumatera Selatan
                                </span>
                                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                                    Jasa Saluran Pipa Mampet Palembang &amp; Sumatera Selatan
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                                    Service Area Hub resmi melayani pelancaran saluran pipa &amp; drainase mampet tanpa bongkar di <strong>{{ $sumselCities->count() }} Wilayah ({{ $totalSumselDistricts }} Kecamatan)</strong>: Kota Palembang (18 Kecamatan), Kab. Banyuasin, &amp; Kab. Ogan Ilir.
                                </p>
                            </div>

                            <div class="mt-2 md:mt-0 shrink-0">
                                <a href="{{ route('area.region', 'sumatera-selatan') }}" class="w-full md:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-lg inline-flex items-center justify-center gap-2 transition-colors">
                                    <span>Hub Sumatera Selatan</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 bg-slate-50/50">
                        @foreach($sumselCities as $dirCity)
                        <div class="city-search-item bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-emerald-600 transition-colors flex flex-col justify-between"
                             data-city-name="{{ strtolower($dirCity->name . ' ' . $dirCity->full_name) }}"
                             data-districts="{{ strtolower($dirCity->districts->pluck('name')->implode(' ')) }}">

                            <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $dirCity->type }}</span>
                                        <h4 class="font-bold text-sm sm:text-base text-slate-900 leading-snug">
                                            {{ $dirCity->full_name }}
                                        </h4>
                                    </div>
                                    <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full shrink-0">
                                        {{ $dirCity->estimated_arrival ?? '45-60 Menit' }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500">
                                    Service Area Hub 24 jam melayani pelancaran saluran &amp; drainase mampet di {{ $dirCity->districts->count() }} kecamatan prioritas.
                                </p>

                                <details class="group border-t border-slate-100 pt-2.5">
                                    <summary class="text-xs font-bold text-emerald-700 hover:text-emerald-800 cursor-pointer flex items-center justify-between select-none py-1 min-h-[40px] break-words pr-1">
                                        <span class="pr-2">Lihat {{ $dirCity->districts->count() }} Kecamatan di {{ $dirCity->name }}</span>
                                        <span class="group-open:rotate-180 transition-transform text-emerald-700 font-bold text-sm shrink-0">&darr;</span>
                                    </summary>

                                    <div class="flex flex-wrap gap-1.5 mt-2 pt-2 border-t border-slate-100 max-h-44 overflow-y-auto pr-1">
                                        @forelse($dirCity->districts as $dist)
                                            <a href="{{ url('/jasa-saluran-mampet/' . $dirCity->slug . '/' . $dist->slug) }}"
                                               class="bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-400 rounded-md px-2.5 py-1 text-[11px] font-semibold transition-colors break-words max-w-full">
                                                {{ $dist->name }}
                                            </a>
                                        @empty
                                            <span class="text-[11px] text-slate-400 italic">Kecamatan Utama {{ $dirCity->name }}</span>
                                        @endforelse
                                    </div>
                                </details>

                                <a href="{{ route('area.city', $dirCity->slug) }}"
                                   class="w-full min-h-[44px] bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-lg text-center flex items-center justify-center gap-1.5 transition-colors mt-2">
                                    <span>Landing Page {{ $dirCity->name }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>

                        </div>
                        @endforeach
                    </div>

                </div>
                @endif

                {{-- OTHER ACTIVE CITIES (FALLBACK IF ANY) --}}
                @if($otherCities->isNotEmpty())
                <div class="province-card-block bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="p-4 sm:p-6 bg-slate-900 text-white font-bold text-lg">
                        Area Cabang Lainnya
                    </div>
                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 bg-slate-50/50">
                        @foreach($otherCities as $cIdx => $city)
                        <div class="city-search-item bg-white rounded-xl border border-slate-200 overflow-hidden p-4 flex flex-col justify-between"
                             data-city-name="{{ strtolower($city->name . ' ' . $city->full_name) }}"
                             data-districts="{{ strtolower($city->districts->pluck('name')->implode(' ')) }}">
                            <h4 class="font-bold text-sm text-slate-900 mb-2">{{ $city->full_name }}</h4>
                            <a href="{{ route('area.city', $city->slug) }}" class="bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold py-2 px-3 rounded-lg text-center transition-colors">
                                Landing Page {{ $city->name }} &rarr;
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

        </div>
    </section>

    {{-- 3. CATEGORIES DIRECTORY HUB --}}
    <section class="py-10 sm:py-16 bg-white border-t border-slate-200 overflow-hidden" aria-labelledby="categories-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-14">
            
            <div>
                <div class="mb-4 sm:mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">KATEGORI PENGERJAAN</span>
                    <h2 id="categories-heading" class="text-lg sm:text-2xl font-extrabold text-slate-900 mt-0.5 font-['Plus_Jakarta_Sans',sans-serif]">
                        Layanan Spesialis Pipa &amp; Drainase
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                    @foreach($services as $srv)
                        <a href="{{ route('layanan.show', $srv->slug) }}"
                           class="bg-slate-50 hover:bg-emerald-50/40 border border-slate-200 hover:border-emerald-600 rounded-xl p-4 transition-colors text-slate-900 flex items-center gap-3.5 group">
                            <span class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 text-emerald-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-slate-900 group-hover:text-emerald-700 transition-colors">{{ $srv->name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Pengerjaan Tanpa Bongkar</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 8 Property Types Visual Grid Showcase --}}
            @if(isset($propertyTypes) && $propertyTypes->isNotEmpty())
            <div>
                <div class="mb-4 sm:mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">TIPE PROPERTI USAHA &amp; HUNIAN</span>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 mt-0.5 font-['Plus_Jakarta_Sans',sans-serif]">
                        Solusi Pelancaran Pipa Berdasarkan Jenis Bangunan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">
                        Layanan penanganan pipa mampet terspesialisasi untuk hunian pribadi, tempat usaha, hingga fasilitas komersial.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($propertyTypes as $pIdx => $prop)
                    <?php
                        $propWebpImg = $mediaService->getPropertyImage($prop->slug, $pIdx);
                    ?>
                    <a href="{{ route('property.show', $prop->slug) }}"
                       class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden hover:border-emerald-600 transition-colors flex flex-col justify-between group">
                        <div class="relative h-36 bg-slate-900 overflow-hidden">
                            <img src="{{ $propWebpImg }}" alt="Jasa Saluran Pipa Mampet {{ $prop->name }} - Rootera Plumbing" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                            <span class="absolute top-2.5 right-2.5 bg-slate-900/85 text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                30-90 Mnt
                            </span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h3 class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition-colors mb-1">
                                {{ $prop->name }}
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Penanganan pipa tersumbat non-destruktif &amp; tuntas tanpa bongkar keramik.
                            </p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </section>

    {{-- 4. EMERGENCY BOTTOM CTA BANNER --}}
    <section class="bg-slate-900 text-white py-12 sm:py-16 pb-28 sm:pb-32 text-center border-b border-slate-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <h2 class="text-xl sm:text-3xl font-extrabold text-white leading-snug font-['Plus_Jakarta_Sans',sans-serif]">
                Kota Anda Belum Terdaftar atau Butuh Panggilan Darurat?
            </h2>
            <p class="text-xs sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur 24 jam nonstop ke seluruh Pulau Jawa serta cabang Lampung &amp; Palembang (khusus pipa mampet, bukan sedot WC).
            </p>

            <div class="pt-2">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin menanyakan jangkauan teknisi pipa mampet untuk lokasi saya.') }}"
                   target="_blank"
                   rel="noopener"
                   class="w-full sm:w-auto min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base py-3.5 px-8 rounded-lg inline-flex items-center justify-center gap-2.5 transition-colors">
                    <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span>Hubungi Customer Service WhatsApp (24 Jam)</span>
                </a>
            </div>
        </div>
    </section>

</div>

{{-- Real-Time Search Vanilla JS --}}
<script>
function filterDirectory() {
    const input = document.getElementById('directorySearchInput');
    const filter = input.value.toLowerCase().trim();
    const items = document.querySelectorAll('.city-search-item');
    const provinceBlocks = document.querySelectorAll('.province-card-block');
    let visibleCount = 0;

    items.forEach(item => {
        const cityName = item.getAttribute('data-city-name') || '';
        const districts = item.getAttribute('data-districts') || '';

        if (cityName.includes(filter) || districts.includes(filter)) {
            item.style.display = filter === '' ? '' : 'flex';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    provinceBlocks.forEach(block => {
        const visibleItems = block.querySelectorAll('.city-search-item:not([style*="display: none"])');
        if (visibleItems.length === 0 && filter !== '') {
            block.style.display = 'none';
        } else {
            block.style.display = 'block';
        }
    });

    const counter = document.getElementById('searchCounter');
    if (filter !== '') {
        counter.textContent = `Menampilkan ${visibleCount} hasil pencarian untuk "${filter}"`;
    } else {
        counter.textContent = '';
    }
}
</script>
@php unset($city, $district); @endphp
@endsection
