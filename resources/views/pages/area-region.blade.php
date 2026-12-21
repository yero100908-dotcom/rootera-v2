@extends('layouts.app')

@section('schema-markup')
<?php
$regionSchema = [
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
          "name" => "Jasa Saluran Mampet",
          "item" => route('area-layanan')
        ],
        [
          "@type" => "ListItem",
          "position" => 3,
          "name" => "Provinsi " . $province->name,
          "item" => route('area.region', $province->slug)
        ]
      ]
    ],
    [
      "@type" => "AdministrativeArea",
      "name" => "Provinsi " . $province->name,
      "description" => "Regional Hub resmi jangkauan layanan pelancaran pipa mampet, wastafel, & toilet di wilayah Provinsi " . $province->name . ".",
      "url" => route('area.region', $province->slug),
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
{!! json_encode($regionSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<section class="bg-white border-b border-slate-200 pt-24 pb-14 sm:pt-28 sm:pb-16 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">
        <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 text-slate-700 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>Regional Hub Resmi PT Jawa Jaya Group &mdash; {{ $province->name }}</span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
            {!! $heroHeadline ?? ("Jasa Pipa Mampet Provinsi " . $province->name . " &mdash; Rootera Plumbing") !!}
        </h1>

        <p class="text-base sm:text-lg text-slate-600 max-w-3xl mb-8 leading-relaxed">
            {!! $heroSubtitle ?? ("Daftar lengkap kota, kabupaten, dan kecamatan jangkauan pelancaran saluran pipa air mampet, wastafel, floor drain, dan kloset tanpa bongkar di wilayah <strong>" . $province->name . "</strong> (bukan sedot WC).") !!}
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya butuh panggil teknisi pipa mampet untuk wilayah ' . $province->name) }}" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                Panggil Teknisi Regional {{ $province->name }} (WA 24 Jam)
            </a>
            <a href="#city-grid"
               class="inline-flex items-center justify-center bg-slate-50 hover:bg-slate-100 border border-slate-300 text-slate-800 font-bold text-sm sm:text-base px-6 py-3.5 rounded-lg transition-colors">
                Lihat {{ $province->cities->count() }} Kota / Kabupaten &darr;
            </a>
        </div>
    </div>
</section>

<!-- Cities & Sub-Districts Mega Grid Section -->
<section id="city-grid" class="py-14 sm:py-20 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Cakupan Kota &amp; Kabupaten</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Pilih Kota / Kabupaten di {{ $province->name }}</h2>
            <p class="text-sm sm:text-base text-slate-600">Setiap wilayah kota dilayani armada teknisi terdekat di bawah operasional PT Jawa Jaya Group tanpa bongkar lantai:</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($province->cities as $city)
            <div class="bg-white rounded-xl border border-slate-200 hover:border-emerald-600 p-6 flex flex-col justify-between transition-colors">
                <div>
                    <div class="flex justify-between items-start gap-3 mb-3">
                        <div>
                            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">{{ $city->type }} {{ $city->name }}</span>
                            <h3 class="text-slate-900 text-xl font-extrabold mt-0.5 font-['Plus_Jakarta_Sans',sans-serif]">
                                <a href="{{ route('area.city', $city->slug) }}" class="hover:text-emerald-700 transition-colors">
                                    {{ $city->full_name }}
                                </a>
                            </h3>
                        </div>
                        <span class="shrink-0 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            {{ $city->estimated_arrival ?? '25-40 Menit' }}
                        </span>
                    </div>

                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Layanan panggil teknisi pipa tersumbat door-to-door &amp; komersial untuk <strong>{{ $city->districts->count() }} Kecamatan</strong> di {{ $city->name }}.
                    </p>

                    <details class="bg-slate-50 border border-slate-200 rounded-lg p-3.5 mb-5">
                        <summary class="text-xs sm:text-sm font-bold text-slate-900 cursor-pointer select-none">
                            Daftar {{ $city->districts->count() }} Kecamatan di {{ $city->name }} &darr;
                        </summary>

                        <div class="flex flex-wrap gap-1.5 mt-3">
                            @forelse($city->districts as $dist)
                                <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $dist->slug) }}"
                                   class="bg-white border border-slate-200 hover:border-emerald-600 hover:text-emerald-700 rounded-md px-2.5 py-1 text-slate-700 text-xs font-semibold transition-colors">
                                    {{ $dist->name }}
                                </a>
                            @empty
                                <span class="text-xs text-slate-500">Kecamatan Utama {{ $city->name }}</span>
                            @endforelse
                        </div>
                    </details>
                </div>

                <a href="{{ route('area.city', $city->slug) }}"
                   class="block text-center bg-slate-900 hover:bg-emerald-600 text-white font-bold text-sm py-3 px-4 rounded-lg transition-colors">
                    Area Layanan {{ $city->name }} &rarr;
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Main Service Categories Grid -->
@php
    $isSumselRegion = str_contains(strtolower((string) ($province->slug ?? '')), 'sumatera-selatan');
    $visibleCategories = isset($allCategories)
        ? $allCategories->when($isSumselRegion, function ($col) {
            return $col->reject(function ($cat) {
                $haystack = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
                return str_contains($haystack, 'cctv') || str_contains($haystack, 'kamera') || str_contains($haystack, 'inspeksi');
            });
        })->values()
        : collect();
@endphp
@if($visibleCategories->isNotEmpty())
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8 sm:mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Spesialisasi Pengerjaan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-['Plus_Jakarta_Sans',sans-serif]">{{ $visibleCategories->count() }} Kategori Layanan Pipa di {{ $province->name }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($visibleCategories as $cat)
                <a href="{{ route('layanan.show', $cat->slug) }}"
                   class="bg-slate-50 border border-slate-200 hover:border-emerald-600 rounded-xl p-5 text-slate-900 flex items-center gap-3.5 transition-colors group">
                    <span class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 text-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div>
                        <div class="font-bold text-base text-slate-900 group-hover:text-emerald-700 transition-colors">{{ $cat->name }}</div>
                        <div class="text-xs text-slate-500">Pengerjaan Tanpa Bongkar</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Regional Property & Commercial Maintenance Segment -->
<section class="py-14 sm:py-16 px-4 sm:px-6 bg-slate-50 border-b border-slate-200">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Cakupan Sektor Properti</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-['Plus_Jakarta_Sans',sans-serif]">Solusi Sanitasi untuk Berbagai Bangunan di {{ $province->name }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 font-bold text-xs mb-4">01</div>
                <h3 class="text-slate-900 text-lg font-bold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Rumah Tinggal &amp; Cluster</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Pelancaran sink dapur, floor drain kamar mandi, kloset &amp; got rumah tangga tanpa bongkar ubin keramik.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 font-bold text-xs mb-4">02</div>
                <h3 class="text-slate-900 text-lg font-bold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Cafe, Resto &amp; Culinary</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Descaling kerak lemak membandel pada grease trap &amp; floor sink dapur restoran secara bersih &amp; cepat.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 font-bold text-xs mb-4">03</div>
                <h3 class="text-slate-900 text-lg font-bold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Hotel, Homestay &amp; Kos</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Pembersihan pipa riser stack bertingkat &amp; kamar mandi secara presisi tanpa mengganggu kenyamanan tamu.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 font-bold text-xs mb-4">04</div>
                <h3 class="text-slate-900 text-lg font-bold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Pabrik &amp; Kawasan Industri</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Pembersihan Hydro-Jetting tekanan tinggi (150&ndash;300 Bar) untuk jalur pipa pembuangan industri diameter besar.</p>
            </div>
        </div>
    </div>
</section>

<!-- Regional Emergency Banner -->
<section class="bg-slate-900 text-white py-14 sm:py-16 px-4 sm:px-6 text-center border-b border-slate-800">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">Butuh Teknisi Pipa Mampet di {{ $province->name }}?</h2>
        <p class="text-sm sm:text-base text-slate-300 mb-7 leading-relaxed">Tim teknisi berpengalaman Rootera Plumbing (PT Jawa Jaya Group) siap meluncur ke lokasi Anda 24 jam nonstop untuk pelancaran saluran &amp; drainase mampet (bukan sedot WC).</p>

        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin panggil teknisi pipa mampet untuk wilayah ' . $province->name) }}" target="_blank" rel="noopener"
           class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm sm:text-base font-bold px-8 py-3.5 rounded-lg transition-colors">
            Hubungi Customer Service WhatsApp (24 Jam)
        </a>
    </div>
</section>
@endsection
