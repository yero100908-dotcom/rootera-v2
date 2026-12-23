@extends('layouts.app')

@section('schema-markup')
<?php
$waNumber = config('rootera.whatsapp_number', '6281385404000');
$displayPhone = config('rootera.display_phone', '0813-8540-4000');
$telephone = config('rootera.telephone', '+6281385404000');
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
      "@type" => "CollectionPage",
      "name" => "Jasa Saluran Pipa Mampet Provinsi " . $province->name . " — Rootera Plumbing",
      "description" => "Regional Hub resmi cakupan {$province->cities->count()} kota & kabupaten layanan pelancaran saluran pipa mampet tanpa bongkar di Provinsi {$province->name} (bukan sedot WC).",
      "url" => route('area.region', $province->slug),
      "about" => [
        "@type" => "AdministrativeArea",
        "name" => "Provinsi " . $province->name
      ]
    ],
    [
      "@type" => "Plumber",
      "name" => "Rootera Plumbing (PT Jawa Jaya Group) — Provinsi " . $province->name,
      "telephone" => $telephone,
      "url" => route('area.region', $province->slug),
      "areaServed" => [
        "@type" => "AdministrativeArea",
        "name" => "Provinsi " . $province->name
      ]
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($regionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@section('content')
<?php
    $waNumber = config('rootera.whatsapp_number', '6281385404000');
    $displayPhone = config('rootera.display_phone', '0813-8540-4000');
    $profile = $regionProfile ?? [
        'badge' => 'Regional Hub Resmi PT Jawa Jaya Group',
        'corridor' => $province->cities->count() . ' Kota & Kabupaten Aktif',
        'eta' => '25–60 Menit',
        'summary' => "Armada teknisi siap melayani seluruh {$province->cities->count()} kota dan kabupaten aktif di Provinsi {$province->name} tanpa membongkar lantai.",
    ];
    $totalDistrictsInProvince = $province->cities->sum(fn($c) => $c->districts->count());
    $useLocalSearch = $province->cities->count() > 15;
?>

<section class="bg-white border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-14 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Breadcrumb (High-Contrast WCAG AA) --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs mb-6">
            <a href="{{ url('/') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Beranda</a>
            <span class="text-slate-400" aria-hidden="true">/</span>
            <a href="{{ route('area-layanan') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Direktori Wilayah</a>
            <span class="text-slate-400" aria-hidden="true">/</span>
            <span class="text-slate-900 font-semibold">Provinsi {{ $province->name }}</span>
        </nav>

        <div class="inline-flex items-center gap-2 bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider mb-4">
            <span class="w-2 h-2 rounded-full bg-[#059669]" aria-hidden="true"></span>
            <span>{{ $profile['badge'] }}</span>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-[#0F172A] tracking-tight leading-tight mb-4">
            {!! $heroHeadline ?? ("Jasa Saluran Pipa Mampet Provinsi " . e($province->name) . " — Rootera Plumbing") !!}
        </h1>

        <p class="text-sm sm:text-base text-[#475569] max-w-3xl mb-6 leading-relaxed">
            {{ $profile['summary'] }} Penanganan menggunakan mesin mekanis RIDGID spiral &amp; hydro-jetting tanpa membongkar keramik (khusus saluran &amp; drainase mampet, bukan sedot WC).
        </p>

        {{-- Regional Fact Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-7 max-w-3xl">
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3.5">
                <div class="text-[11px] font-semibold text-[#475569]">Cakupan Daerah</div>
                <div class="text-sm font-extrabold text-[#0F172A] mt-0.5">{{ $province->cities->count() }} Kota / Kabupaten ({{ $totalDistrictsInProvince }} Kec.)</div>
            </div>
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3.5">
                <div class="text-[11px] font-semibold text-[#475569]">Koridor Operasional</div>
                <div class="text-xs font-bold text-[#0F172A] mt-0.5 line-clamp-2">{{ $profile['corridor'] }}</div>
            </div>
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3.5">
                <div class="text-[11px] font-semibold text-[#475569]">Estimasi Kedatangan &amp; Jam Kerja</div>
                <div class="text-sm font-extrabold text-[#059669] mt-0.5">{{ $profile['eta'] }} · Siaga 24 Jam</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh panggil teknisi pipa mampet untuk wilayah Provinsi ' . $province->name) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-6 py-3 rounded-lg transition-colors">
                <span>Konsultasi via WhatsApp ({{ $displayPhone }})</span>
            </a>
            <a href="#city-grid"
               class="inline-flex items-center justify-center bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] font-bold text-sm px-5 py-3 rounded-lg transition-colors">
                <span>Lihat {{ $province->cities->count() }} Kota / Kabupaten &darr;</span>
            </a>
            <a href="{{ route('area-layanan') }}"
               class="inline-flex items-center justify-center bg-white hover:bg-[#F8FAFC] border border-[#E2E8F0] text-[#475569] hover:text-[#0F172A] font-semibold text-sm px-5 py-3 rounded-lg transition-colors">
                <span>Semua Provinsi Indonesia &rarr;</span>
            </a>
        </div>
    </div>
</section>

<!-- Cities & Sub-Districts Mega Grid Section -->
<section id="city-grid"
         class="py-12 sm:py-16 px-4 sm:px-6 bg-[#F8FAFC] border-b border-[#E2E8F0]"
         x-data='{
            q: "",
            matches(haystack) {
                const s = (this.q || "").toLowerCase().trim();
                if (!s) return true;
                return haystack.includes(s);
            }
         }'>
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 sm:mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Cakupan Kota &amp; Kabupaten</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1">Pilih Kota / Kabupaten di {{ $province->name }}</h2>
                <p class="text-sm text-[#475569] mt-1">Seluruh {{ $province->cities->count() }} wilayah dilayani teknisi terdekat tanpa bongkar lantai:</p>
            </div>

            @if($useLocalSearch)
            <div class="w-full md:w-80 shrink-0">
                <label for="regionCitySearch" class="sr-only">Cari kota atau kecamatan di {{ $province->name }}</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input id="regionCitySearch"
                           type="text"
                           x-model="q"
                           placeholder="Filter kota/kecamatan di {{ $province->name }}..."
                           class="w-full pl-9 pr-8 py-2.5 bg-white border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] placeholder:text-slate-400 outline-none">
                    <button type="button"
                            x-show="q.length > 0"
                            x-cloak
                            @click="q = ''"
                            aria-label="Reset filter"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($province->cities as $city)
            <?php
                $cityFilterText = strtolower(trim($city->name . ' ' . $city->full_name . ' ' . $city->districts->pluck('name')->implode(' ')));
            ?>
            <div x-show="matches(@js($cityFilterText))"
                 class="bg-white rounded-xl border border-[#E2E8F0] hover:border-[#059669] p-5 flex flex-col justify-between transition-colors">
                <div>
                    <div class="flex justify-between items-start gap-3 mb-3">
                        <div>
                            <span class="text-[11px] font-bold text-[#059669] uppercase tracking-wider">{{ $city->type }}</span>
                            <h3 class="text-[#0F172A] text-lg font-extrabold mt-0.5 leading-snug">
                                <a href="{{ route('area.city', $city->slug) }}" class="hover:text-[#059669] transition-colors">
                                    {{ $city->full_name }}
                                </a>
                            </h3>
                        </div>
                        <span class="shrink-0 bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] text-xs font-bold px-2.5 py-1 rounded-md">
                            {{ $city->estimated_arrival ?? $profile['eta'] }}
                        </span>
                    </div>

                    <p class="text-[#475569] text-xs sm:text-sm leading-relaxed mb-4">
                        Layanan teknisi pipa tersumbat residensial &amp; komersial untuk <strong class="text-[#0F172A]">{{ $city->districts->count() }} Kecamatan</strong> di {{ $city->name }}.
                    </p>

                    <details class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3 mb-4">
                        <summary class="text-xs font-bold text-[#0F172A] cursor-pointer select-none flex items-center justify-between">
                            <span>Daftar {{ $city->districts->count() }} Kecamatan Prioritas</span>
                            <span class="text-[#059669]">&darr;</span>
                        </summary>

                        <div class="flex flex-wrap gap-1.5 mt-2.5 pt-2.5 border-t border-[#E2E8F0] max-h-44 overflow-y-auto pr-1">
                            @forelse($city->districts as $dist)
                                <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $dist->slug) }}"
                                   class="bg-white border border-[#E2E8F0] hover:border-[#059669] hover:text-[#059669] rounded-md px-2.5 py-1 text-[#475569] text-xs font-medium transition-colors">
                                    {{ $dist->name }}
                                </a>
                            @empty
                                <span class="text-xs text-[#475569]">Kecamatan Utama {{ $city->name }}</span>
                            @endforelse
                        </div>
                    </details>
                </div>

                <a href="{{ route('area.city', $city->slug) }}"
                   class="block text-center bg-[#0F172A] hover:bg-[#059669] text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-lg transition-colors">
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
<section class="py-12 sm:py-16 px-4 sm:px-6 bg-white border-b border-[#E2E8F0]">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8 sm:mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Spesialisasi Pengerjaan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1.5">{{ $visibleCategories->count() }} Kategori Layanan Pipa di {{ $province->name }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($visibleCategories as $cat)
                <a href="{{ route('layanan.show', $cat->slug) }}"
                   class="bg-[#F8FAFC] border border-[#E2E8F0] hover:border-[#059669] rounded-xl p-5 text-[#0F172A] flex items-center gap-3.5 transition-colors group">
                    <span class="w-10 h-10 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center shrink-0 text-[#059669]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div>
                        <div class="font-bold text-base text-[#0F172A] group-hover:text-[#059669] transition-colors">{{ $cat->name }}</div>
                        <div class="text-xs text-[#475569]">Pengerjaan Mekanis Tanpa Bongkar</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Regional Property & Commercial Maintenance Segment -->
<section class="py-12 sm:py-16 px-4 sm:px-6 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Cakupan Sektor Properti</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mt-1.5">Solusi Sanitasi untuk Berbagai Bangunan di {{ $province->name }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-xl p-6 border border-[#E2E8F0]">
                <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] font-bold text-xs mb-4">01</div>
                <h3 class="text-[#0F172A] text-base font-bold mb-2">Rumah Tinggal &amp; Cluster</h3>
                <p class="text-[#475569] text-sm leading-relaxed">Pelancaran sink dapur, floor drain kamar mandi, kloset, &amp; got rumah tangga tanpa bongkar ubin keramik.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-[#E2E8F0]">
                <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] font-bold text-xs mb-4">02</div>
                <h3 class="text-[#0F172A] text-base font-bold mb-2">Cafe, Resto &amp; Culinary</h3>
                <p class="text-[#475569] text-sm leading-relaxed">Descaling kerak lemak membandel pada grease trap &amp; floor sink dapur restoran secara bersih &amp; cepat.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-[#E2E8F0]">
                <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] font-bold text-xs mb-4">03</div>
                <h3 class="text-[#0F172A] text-base font-bold mb-2">Hotel, Homestay &amp; Kos</h3>
                <p class="text-[#475569] text-sm leading-relaxed">Pembersihan pipa riser stack bertingkat &amp; kamar mandi secara presisi tanpa mengganggu kenyamanan tamu.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-[#E2E8F0]">
                <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] font-bold text-xs mb-4">04</div>
                <h3 class="text-[#0F172A] text-base font-bold mb-2">Pabrik &amp; Kawasan Industri</h3>
                <p class="text-[#475569] text-sm leading-relaxed">Pembersihan Hydro-Jetting tekanan tinggi (150&ndash;300 Bar) untuk jalur pipa pembuangan industri diameter besar.</p>
            </div>
        </div>
    </div>
</section>

<!-- Regional Emergency Banner -->
<section class="bg-[#0F172A] text-white py-14 sm:py-16 px-4 sm:px-6 text-center border-b border-slate-800">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-3">Butuh Teknisi Pipa Mampet di {{ $province->name }}?</h2>
        <p class="text-sm sm:text-base text-slate-300 mb-7 leading-relaxed">Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur ke lokasi Anda 24 jam nonstop di seluruh {{ $province->cities->count() }} kota &amp; kabupaten Provinsi {{ $province->name }} (bukan sedot WC).</p>

        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin panggil teknisi pipa mampet untuk wilayah Provinsi ' . $province->name) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center justify-center bg-[#059669] hover:bg-[#047857] text-white text-sm sm:text-base font-bold px-8 py-3.5 rounded-lg transition-colors">
            Konsultasi via WhatsApp ({{ $displayPhone }})
        </a>
    </div>
</section>
@endsection