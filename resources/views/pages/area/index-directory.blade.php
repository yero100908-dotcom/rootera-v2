@extends('layouts.app')

@section('schema-markup')
<?php
$totalCitiesSchema = $provinces->sum(fn($p) => $p->cities->count());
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
      "name" => "Direktori Wilayah Operasional Jasa Saluran Pipa Mampet — Rootera Plumbing",
      "description" => "Direktori resmi {$provinces->count()} provinsi dan {$totalCitiesSchema} kota/kabupaten operasional Rootera Plumbing (PT Jawa Jaya Group) di seluruh Pulau Jawa (Ujung Kulon hingga Banyuwangi), Lampung, dan Palembang Raya.",
      "url" => route('area-layanan'),
      "provider" => [
        "@type" => "Plumber",
        "name" => "Rootera Plumbing (PT Jawa Jaya Group)",
        "telephone" => config('rootera.telephone', '+6281385404000'),
        "url" => url('/')
      ]
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($directorySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@section('content')
<?php
    $mediaService = app(\App\Services\MediaService::class);
    $waNumber = config('rootera.whatsapp_number', '6281385404000');
    $displayPhone = config('rootera.display_phone', '0813-8540-4000');
    $totalProvincesCount = $provinces->count();
    $totalCitiesCount = $provinces->sum(fn($p) => $p->cities->count());
    $totalDistrictsCount = $provinces->sum(fn($p) => $p->cities->sum(fn($c) => $c->districts->count()));
    $totalIndexableDistrictsCount = $provinces->sum(fn($p) => $p->cities->sum(fn($c) => $c->districts->where('is_indexable', true)->count()));

    $provinceIndexPayload = $provinces->map(function ($prov) {
        return [
            'slug' => $prov->slug,
            'name' => $prov->name,
            'cities' => $prov->cities->map(function ($c) use ($prov) {
                return [
                    'slug' => $c->slug,
                    'haystack' => strtolower(trim($c->name . ' ' . $c->full_name . ' ' . $prov->name . ' ' . $c->districts->pluck('name')->implode(' '))),
                ];
            })->values()->all(),
        ];
    })->values()->all();
?>

<div class="w-full overflow-x-hidden bg-[#F8FAFC] text-[#0F172A]"
     x-data='{
        search: "",
        activeTab: "all",
        provincesMeta: @json($provinceIndexPayload),
        norm(v) { return (v || "").toString().toLowerCase().trim(); },
        matchesCity(provSlug, haystack) {
            if (this.activeTab !== "all" && this.activeTab !== provSlug) return false;
            const q = this.norm(this.search);
            if (!q) return true;
            return haystack.includes(q);
        },
        haystackMatchesDistrict(haystack) {
            const q = this.norm(this.search);
            if (!q) return false;
            return haystack.includes(q);
        },
        matchesProvince(provSlug) {
            if (this.activeTab !== "all" && this.activeTab !== provSlug) return false;
            const q = this.norm(this.search);
            if (!q) return true;
            const prov = this.provincesMeta.find(p => p.slug === provSlug);
            if (!prov) return false;
            return prov.cities.some(c => c.haystack.includes(q));
        },
        visibleCitiesInProvince(provSlug) {
            if (this.activeTab !== "all" && this.activeTab !== provSlug) return 0;
            const q = this.norm(this.search);
            const prov = this.provincesMeta.find(p => p.slug === provSlug);
            if (!prov) return 0;
            if (!q) return prov.cities.length;
            return prov.cities.filter(c => c.haystack.includes(q)).length;
        },
        get visibleCityCount() {
            const q = this.norm(this.search);
            let total = 0;
            for (const p of this.provincesMeta) {
                if (this.activeTab !== "all" && this.activeTab !== p.slug) continue;
                if (!q) {
                    total += p.cities.length;
                } else {
                    total += p.cities.filter(c => c.haystack.includes(q)).length;
                }
            }
            return total;
        },
        resetFilters() {
            this.search = "";
            this.activeTab = "all";
        }
     }'>

    {{-- 1. HERO & INSTANT SEARCH SECTION --}}
    <section class="bg-white text-[#0F172A] pt-10 pb-10 sm:pt-14 sm:pb-12 border-b border-[#E2E8F0]" aria-labelledby="hero-title">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs mb-6">
                <a href="{{ url('/') }}" class="text-slate-600 hover:text-slate-900 font-medium transition-colors">Beranda</a>
                <span class="text-slate-400" aria-hidden="true">/</span>
                <span class="text-slate-900 font-semibold">Direktori Wilayah Layanan</span>
            </nav>

            <div class="max-w-4xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] text-xs font-bold uppercase tracking-wider mb-4">
                    <span class="w-2 h-2 rounded-full bg-[#059669]" aria-hidden="true"></span>
                    <span>Direktori Nasional PT Jawa Jaya Group · Pulau Jawa, Lampung &amp; Palembang</span>
                </span>

                <h1 id="hero-title" class="text-2xl sm:text-4xl font-extrabold text-[#0F172A] leading-tight tracking-tight mb-3">
                    Direktori Wilayah Jasa Saluran Pipa Mampet {{ $totalCitiesCount }} Kota &amp; Kabupaten
                </h1>

                <p class="text-sm sm:text-base text-[#475569] max-w-3xl leading-relaxed mb-6">
                    Jaringan teknisi standby 24 jam mencakup seluruh <strong class="text-[#0F172A]">Pulau Jawa</strong> (dari koridor Ujung Kulon, Banten hingga Alas Purwo, Banyuwangi), seluruh <strong class="text-[#0F172A]">Provinsi Lampung</strong>, dan <strong class="text-[#0F172A]">Palembang Raya</strong>. Pelancaran pipa mekanis tanpa bongkar lantai (bukan sedot WC).
                </p>
            </div>

            {{-- Coverage Metrics Strip --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-semibold text-[#475569]">Cakupan Provinsi</div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#0F172A] mt-0.5">{{ $totalProvincesCount }} Provinsi</div>
                    <div class="text-[11px] text-[#059669] font-semibold mt-0.5">6 Provinsi Jawa + 2 Sumatera</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-semibold text-[#475569]">Kota &amp; Kabupaten Aktif</div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#0F172A] mt-0.5">{{ $totalCitiesCount }} Wilayah</div>
                    <div class="text-[11px] text-[#475569] mt-0.5">Ujung Kulon hingga Banyuwangi</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-semibold text-[#475569]">Kecamatan Prioritas</div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#0F172A] mt-0.5">{{ $totalIndexableDistrictsCount }} Kec.</div>
                    <div class="text-[11px] text-[#475569] mt-0.5">Dari total {{ $totalDistrictsCount }} titik tercatat</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-semibold text-[#475569]">Armada &amp; Hotline Pusat</div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#059669] mt-0.5">Siaga 24 Jam</div>
                    <div class="text-[11px] text-[#475569] mt-0.5">WA Terpusat {{ $displayPhone }}</div>
                </div>
            </div>

            {{-- Search Box + Province Tabs --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 sm:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <label for="directorySearchInput" class="sr-only">Cari kota, kabupaten, kecamatan, atau provinsi</label>
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input type="text"
                               id="directorySearchInput"
                               x-model="search"
                               placeholder="Cari nama kota, kabupaten, kecamatan, atau provinsi (mis. Banyuwangi, Sumur, Bekasi, Bandung)..."
                               class="w-full pl-11 pr-10 py-3 bg-white border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-sm font-medium text-[#0F172A] placeholder:text-slate-400 outline-none transition-colors">
                        <button type="button"
                                x-show="search.length > 0"
                                x-cloak
                                @click="search = ''"
                                aria-label="Hapus pencarian"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="text-xs font-semibold text-[#475569] shrink-0 px-1">
                        Menampilkan <span class="text-[#0F172A] font-extrabold" x-text="visibleCityCount">{{ $totalCitiesCount }}</span> dari {{ $totalCitiesCount }} wilayah
                    </div>
                </div>

                {{-- Province Filter Tabs --}}
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter wilayah provinsi">
                    <button type="button"
                            @click="activeTab = 'all'"
                            :class="activeTab === 'all' ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-[#475569] border-[#E2E8F0] hover:border-slate-300 hover:text-[#0F172A]'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer">
                        Semua Wilayah ({{ $totalCitiesCount }})
                    </button>
                    @foreach($provinces as $provTab)
                        <button type="button"
                                @click="activeTab = '{{ $provTab->slug }}'"
                                :class="activeTab === '{{ $provTab->slug }}' ? 'bg-[#059669] text-white border-[#059669]' : 'bg-white text-[#475569] border-[#E2E8F0] hover:border-[#059669] hover:text-[#0F172A]'"
                                class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition-colors cursor-pointer">
                            {{ $provTab->name }} ({{ $provTab->cities->count() }})
                        </button>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    {{-- 1.5. PRIORITY HUB SECTION: DKI JAKARTA & JABODETABEK (LINK EQUITY FOCUS) --}}
    @php
        $priorityDkiSlugs = config('seo.dki_jakarta_slugs', []);
        $priorityBodeSlugs = config('seo.bodetabek_slugs', []);
        $allCitiesFlat = $provinces->flatMap(fn($p) => $p->cities);
        $priorityDkiCities = $allCitiesFlat->whereIn('slug', $priorityDkiSlugs)->values();
        $priorityBodeCities = $allCitiesFlat->whereIn('slug', $priorityBodeSlugs)->values();
        $priorityDkiDistricts = $priorityDkiCities->flatMap(function ($c) {
            return $c->districts->where('is_indexable', true)->map(fn($d) => [
                'city_slug' => $c->slug,
                'city_name' => $c->name,
                'slug'      => $d->slug,
                'name'      => $d->name,
            ]);
        })->take(24)->values();
    @endphp
    @if($priorityDkiCities->isNotEmpty() || $priorityBodeCities->isNotEmpty())
    <section class="py-10 bg-white border-b border-[#E2E8F0]" aria-labelledby="priority-jabodetabek-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[#059669] text-[10px] font-bold uppercase tracking-wider mb-1.5">
                        Area Prioritas Utama
                    </span>
                    <h2 id="priority-jabodetabek-heading" class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight">
                        DKI Jakarta &amp; Jabodetabek (Siaga Cepat 24 Jam)
                    </h2>
                </div>
                <p class="text-xs text-[#475569] max-w-md">
                    Akses langsung ke hub kota dan kecamatan prioritas di DKI Jakarta serta kota penyangga Jabodetabek.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
                @foreach($priorityDkiCities->concat($priorityBodeCities) as $pCity)
                    <a href="{{ route('area.city', $pCity->slug) }}"
                       class="bg-[#F8FAFC] hover:bg-emerald-50 border border-[#E2E8F0] hover:border-[#059669] rounded-lg px-3 py-2.5 text-xs font-bold text-[#0F172A] hover:text-[#059669] transition-colors flex items-center justify-between gap-1">
                        <span class="truncate">{{ $pCity->name }}</span>
                        <span class="text-[#059669] shrink-0">&rarr;</span>
                    </a>
                @endforeach
            </div>

            @if($priorityDkiDistricts->isNotEmpty())
            <div class="pt-4 border-t border-[#E2E8F0]">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2.5">
                    Kecamatan Prioritas DKI Jakarta ({{ $priorityDkiDistricts->count() }} Titik Utama)
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($priorityDkiDistricts as $pd)
                        <a href="{{ url('/jasa-saluran-mampet/' . $pd['city_slug'] . '/' . $pd['slug']) }}"
                           class="bg-white hover:bg-[#059669] text-[#0F172A] hover:text-white border border-[#E2E8F0] hover:border-[#059669] rounded-md px-2.5 py-1 text-xs font-semibold transition-colors">
                            {{ $pd['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- 2. ALL 8 PROVINCES SSR DIRECTORY GRID (HUB -> CITY ONLY, ANTI LINK BLOAT) --}}
    <section class="py-10 sm:py-14 bg-[#F8FAFC]" aria-labelledby="network-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Daftar Wilayah Terverifikasi</span>
                    <h2 id="network-heading" class="text-xl sm:text-2xl font-extrabold text-[#0F172A] tracking-tight mt-1">
                        Jaringan Cabang per Provinsi ({{ $totalProvincesCount }} Hub Regional)
                    </h2>
                </div>
                <p class="text-xs text-[#475569] max-w-md">
                    Klik nama provinsi untuk membuka hub regional, atau buka dropdown kecamatan di tiap kartu kota/kabupaten.
                </p>
            </div>

            {{-- Empty State --}}
            <div x-show="visibleCityCount === 0"
                 x-cloak
                 class="bg-white border border-[#E2E8F0] rounded-xl p-8 text-center max-w-2xl mx-auto mb-8">
                <h3 class="text-lg font-extrabold text-[#0F172A] mb-2">Wilayah Tidak Ditemukan dalam Pencarian</h3>
                <p class="text-sm text-[#475569] mb-5 leading-relaxed">
                    Tidak ada kota atau kecamatan yang cocok dengan kata kunci "<span class="font-bold text-[#0F172A]" x-text="search"></span>". Tim CS kami siap mengecek ketersediaan teknisi terdekat untuk lokasi Anda.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button type="button"
                            @click="resetFilters()"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] text-xs font-bold transition-colors cursor-pointer">
                        Tampilkan Semua {{ $totalCitiesCount }} Wilayah
                    </button>
                    <a :href="'https://wa.me/{{ $waNumber }}?text=' + encodeURIComponent('Halo Rootera Plumbing, saya ingin cek ketersediaan teknisi saluran mampet untuk lokasi: ' + (search || 'wilayah saya'))"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition-colors">
                        Konsultasi via WhatsApp ({{ $displayPhone }})
                    </a>
                </div>
            </div>

            {{-- All Province Blocks (SSR Rendered — Never Removed from DOM) --}}
            <div class="space-y-8">
                @foreach($provinces as $province)
                @php
                    $provTotalDistricts = $province->cities->sum(fn($c) => $c->districts->count());
                @endphp
                <div x-show="matchesProvince('{{ $province->slug }}')"
                     class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">

                    {{-- Province Header --}}
                    <div class="bg-[#0F172A] text-white p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
                                    Hub Provinsi
                                </span>
                                <span class="text-xs text-slate-300 font-medium">
                                    {{ $province->cities->count() }} Kota/Kabupaten &middot; {{ $provTotalDistricts }} Kecamatan Terpetakan
                                </span>
                            </div>
                            <h3 class="text-lg sm:text-2xl font-extrabold text-white tracking-tight">
                                <a href="{{ route('area.region', $province->slug) }}" class="hover:text-emerald-400 transition-colors">
                                    Provinsi {{ $province->name }}
                                </a>
                            </h3>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0">
                            <a href="{{ route('area.region', $province->slug) }}"
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition-colors">
                                <span>Buka Hub {{ $province->name }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    {{-- Cities Grid inside Province --}}
                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-[#F8FAFC]">
                        @foreach($province->cities as $city)
                        @php
                            $cityHaystack = strtolower(trim($city->name . ' ' . $city->full_name . ' ' . $province->name . ' ' . $city->districts->pluck('name')->implode(' ')));
                            $indexableCount = $city->districts->where('is_indexable', true)->count();
                            $displayDistricts = $city->districts;
                        @endphp
                        <div x-show="matchesCity('{{ $province->slug }}', @js($cityHaystack))"
                             class="bg-white rounded-xl border border-[#E2E8F0] hover:border-[#059669] p-4 flex flex-col justify-between transition-colors">
                            <div class="space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#059669]">{{ $city->type }}</span>
                                        <h4 class="text-sm sm:text-base font-extrabold text-[#0F172A] leading-snug truncate" title="{{ $city->full_name }}">
                                            <a href="{{ route('area.city', $city->slug) }}" class="hover:text-[#059669] transition-colors">
                                                {{ $city->full_name }}
                                            </a>
                                        </h4>
                                    </div>
                                    <span class="shrink-0 bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] text-[10px] font-bold px-2 py-0.5 rounded-md">
                                        {{ $city->estimated_arrival ?? '25-60 Mnt' }}
                                    </span>
                                </div>

                                <p class="text-xs text-[#475569] leading-relaxed">
                                    Melayani {{ $displayDistricts->count() }} kecamatan {{ $indexableCount > 0 ? "({$indexableCount} prioritas)" : '' }} tanpa bongkar lantai.
                                </p>

                                <p x-show="norm(search).length > 0 && haystackMatchesDistrict(@js($cityHaystack))"
                                   x-cloak
                                   class="text-[11px] font-semibold text-[#059669] bg-emerald-50 border border-emerald-200 rounded-md px-2.5 py-1">
                                    Mencakup kecamatan yang Anda cari &mdash; buka halaman {{ $city->name }} untuk melihat daftar kecamatan.
                                </p>
                            </div>

                            <a href="{{ route('area.city', $city->slug) }}"
                               class="mt-3 w-full bg-[#0F172A] hover:bg-[#059669] text-white font-bold text-xs py-2.5 px-3 rounded-lg text-center inline-flex items-center justify-center gap-1.5 transition-colors">
                                <span>{{ $city->name }} ({{ $displayDistricts->count() }} Kec.)</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                        @endforeach
                    </div>

                </div>
                @endforeach
            </div>

        </div>
    </section>

    {{-- 3. CATEGORIES & PROPERTY DIRECTORY HUB --}}
    <section class="py-12 sm:py-16 bg-white border-t border-[#E2E8F0]" aria-labelledby="categories-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <div>
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Kategori Pengerjaan</span>
                    <h2 id="categories-heading" class="text-xl sm:text-2xl font-extrabold text-[#0F172A] mt-1">
                        Layanan Spesialis Pipa &amp; Drainase
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($services as $srv)
                        <a href="{{ route('layanan.show', $srv->slug) }}"
                           class="bg-[#F8FAFC] hover:bg-emerald-50/40 border border-[#E2E8F0] hover:border-[#059669] rounded-xl p-4 transition-colors text-[#0F172A] flex items-center gap-3.5 group">
                            <span class="w-10 h-10 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center shrink-0 text-[#059669]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-[#0F172A] group-hover:text-[#059669] transition-colors">{{ $srv->name }}</h3>
                                <p class="text-xs text-[#475569] mt-0.5">Pengerjaan Mekanis Tanpa Bongkar</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            @if(isset($propertyTypes) && $propertyTypes->isNotEmpty())
            <div>
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Tipe Properti Usaha &amp; Hunian</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F172A] mt-1">
                        Solusi Pelancaran Pipa Berdasarkan Jenis Bangunan
                    </h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1">
                        Penanganan pipa tersumbat untuk hunian pribadi, tempat usaha kuliner, hingga fasilitas industri komersial.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($propertyTypes as $pIdx => $prop)
                    <?php
                        $propWebpImg = $mediaService->getPropertyImage($prop->slug, $pIdx);
                    ?>
                    <a href="{{ route('property.show', $prop->slug) }}"
                       class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden hover:border-[#059669] transition-colors flex flex-col justify-between group">
                        <div class="relative h-36 bg-slate-900 overflow-hidden">
                            <img src="{{ $propWebpImg }}" alt="Jasa Saluran Pipa Mampet {{ $prop->name }} - Rootera Plumbing" class="w-full h-full object-cover" width="400" height="240" loading="lazy" decoding="async">
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <h3 class="font-bold text-sm text-[#0F172A] group-hover:text-[#059669] transition-colors mb-1">
                                {{ $prop->name }}
                            </h3>
                            <p class="text-xs text-[#475569] leading-relaxed">
                                Penanganan pipa tersumbat non-destruktif tanpa bongkar keramik.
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
    <section class="bg-[#0F172A] text-white py-12 sm:py-16 text-center border-t border-slate-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <h2 class="text-xl sm:text-3xl font-extrabold text-white leading-snug">
                Butuh Konsultasi atau Panggilan Teknisi 24 Jam?
            </h2>
            <p class="text-xs sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur ke seluruh {{ $totalCitiesCount }} kota dan kabupaten di Pulau Jawa, Lampung, dan Palembang (khusus pelancaran saluran, bukan sedot WC).
            </p>

            <div class="pt-2">
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi jadwal teknisi saluran pipa mampet.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full sm:w-auto min-h-[48px] bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm sm:text-base py-3.5 px-8 rounded-lg inline-flex items-center justify-center gap-2.5 transition-colors">
                    <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                    <span>Konsultasi via WhatsApp ({{ $displayPhone }})</span>
                </a>
            </div>
        </div>
    </section>

</div>
@php unset($city, $district); @endphp
@endsection