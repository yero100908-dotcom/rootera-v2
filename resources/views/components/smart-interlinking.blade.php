{{--
  Komponen Smart Interlinking Hub (Smart Service Matrix Switcher, Neighborhood District Mesh with ETA, & B2B Cross-Link)
  Design: Modern Utility & Industrial Precision
--}}
@props([
    'category' => null,
    'city' => null,
    'district' => null,
    'siblingDistricts' => null,
    'allCategories' => null,
    'locationShort' => 'Wilayah Terkait'
])

@php
    $currentCatSlug = is_object($category) && isset($category->slug) ? $category->slug : 'pipa-mampet';
    $citySlug = is_object($city) && isset($city->slug) ? $city->slug : 'jakarta-selatan';
    $districtSlug = is_object($district) && isset($district->slug) ? $district->slug : null;
    $locShort = $locationShort ?? (is_object($district) ? $district->name : (is_object($city) ? $city->name : 'Wilayah Terkait'));

    $isSumselCity = is_object($city) && (
        in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true) ||
        str_contains(strtolower((string) ($city->province->slug ?? '')), 'sumatera-selatan')
    );

    $coreServices = [
        ['code' => '01', 'name' => 'Jasa Pipa Mampet', 'slug' => 'pipa-mampet', 'desc' => 'Pelancaran pipa utama mampet'],
        ['code' => '02', 'name' => 'Wastafel Mampet', 'slug' => 'wastafel-mampet', 'desc' => 'Bak cuci piring berlemak'],
        ['code' => '03', 'name' => 'Kamar Mandi Mampet', 'slug' => 'kamar-mandi-mampet', 'desc' => 'Floor drain & sumbatan rambut'],
        ['code' => '04', 'name' => 'WC / Kloset Mampet', 'slug' => 'wc-toilet-mampet', 'desc' => 'Kloset duduk/jongkok meluap'],
        ['code' => '05', 'name' => 'Got & Pembuangan', 'slug' => 'got-saluran-pembuangan', 'desc' => 'Got rumah & talang hujan'],
    ];

    if (!$isSumselCity) {
        $coreServices[] = ['code' => '06', 'name' => 'Inspeksi Kamera CCTV', 'slug' => 'inspeksi-pipa-kamera', 'desc' => 'Deteksi visual titik sumbatan & jalur pipa'];
    }

    $etaOptions = ['15-25 Menit', '20-30 Menit', '25-35 Menit', '30-40 Menit'];
@endphp

<div id="smart-interlinking-hub">

    <!-- 1. Smart Service Matrix Switcher -->
    <section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-t border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pilihan Layanan Terkait</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Solusi Plumbing Lainnya di Area {{ $locShort }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2">
                    Pilih kategori layanan khusus lainnya yang Anda butuhkan di lokasi <strong>{{ $locShort }}</strong> (bukan sedot WC):
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($coreServices as $srv)
                    @php
                        $isActive = ($srv['slug'] === $currentCatSlug);
                        $targetUrl = url('/jasa-saluran-mampet/' . $citySlug . ($districtSlug ? '/' . $districtSlug : ''));
                    @endphp
                    <a href="{{ $targetUrl }}"
                       class="{{ $isActive ? 'bg-slate-900 text-white border-emerald-600' : 'bg-slate-50 text-slate-900 border-slate-200 hover:border-emerald-600' }} border rounded-xl p-5 block transition-colors">
                        <div class="flex justify-between items-start mb-3">
                            <span class="text-xs font-bold px-2.5 py-1 rounded {{ $isActive ? 'bg-slate-800 text-emerald-400' : 'bg-white border border-slate-200 text-slate-700' }}">
                                {{ $srv['code'] }}
                            </span>
                            @if($isActive)
                                <span class="bg-emerald-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">Aktif Dibuka</span>
                            @else
                                <span class="text-emerald-700 text-xs font-bold">Lihat Layanan &rarr;</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold {{ $isActive ? 'text-white' : 'text-slate-900' }} mb-1 font-['Plus_Jakarta_Sans',sans-serif]">
                            {{ $srv['name'] }} {{ $locShort }}
                        </h3>
                        <p class="text-xs sm:text-sm {{ $isActive ? 'text-slate-300' : 'text-slate-600' }} leading-relaxed">
                            {{ $srv['desc'] }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 2. Nearby Neighborhood District Mesh -->
    @if(isset($siblingDistricts) && is_iterable($siblingDistricts) && count($siblingDistricts) > 0)
    <section class="bg-slate-50 py-14 sm:py-16 px-4 sm:px-6 border-t border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="mb-8">
                <div class="inline-flex items-center gap-2 text-emerald-700 font-bold text-xs uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span>Jangkauan Presisi Sekitar</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-['Plus_Jakarta_Sans',sans-serif]">
                    Teknisi Kami Juga Menjangkau Area Sekitar {{ $locShort }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-1.5">
                    Unit teknisi terdekat siap meluncur ke lokasi Anda dengan estimasi waktu tempuh (ETA) efisien:
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($siblingDistricts->take(6) as $idx => $sib)
                    @php
                        $sibName = is_object($sib) ? $sib->name : $sib['name'];
                        $sibSlug = is_object($sib) ? $sib->slug : $sib['slug'];
                        $eta = is_object($sib) && !empty($sib->estimated_arrival) ? $sib->estimated_arrival : $etaOptions[$idx % count($etaOptions)];
                        $targetUrl = url('/jasa-saluran-mampet/' . $citySlug . '/' . $sibSlug);
                    @endphp
                    <a href="{{ $targetUrl }}"
                       class="bg-white border border-slate-200 hover:border-emerald-600 rounded-xl p-4 text-slate-900 flex justify-between items-center transition-colors group">
                        <div class="flex flex-col">
                            <span class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition-colors">{{ $sibName }}</span>
                            <span class="text-xs text-emerald-700 font-semibold mt-0.5">Estimasi Tiba ~ {{ $eta }}</span>
                        </div>
                        <span class="text-emerald-700 font-bold text-sm">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 3. B2B Commercial Cross-Link Banner -->
    <section class="py-12 sm:py-16 px-4 sm:px-6 bg-white border-t border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="bg-slate-900 text-white border border-slate-800 rounded-xl p-7 sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-8">
                    <div class="max-w-2xl">
                        <span class="inline-block bg-slate-800 text-emerald-400 border border-slate-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                            Divisi Korporat &amp; Komersial
                        </span>
                        <h2 class="text-xl sm:text-3xl font-extrabold text-white mt-3 mb-2 leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                            Membutuhkan Penanganan Skala Gedung, Restoran, atau Pabrik di {{ $locShort }}?
                        </h2>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Rootera Plumbing di bawah PT Jawa Jaya Group menyediakan kontrak perawatan pipa berkala, pembersihan grease trap, dan dokumentasi berita acara resmi lengkap dengan opsi e-Faktur Pajak PPN.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 w-full sm:w-auto sm:min-w-[260px]">
                        <a href="{{ url('/sektor-plumbing/restoran-cafe/' . $citySlug) }}"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-5 rounded-lg text-center text-sm transition-colors">
                            Sektor Restoran &amp; F&amp;B
                        </a>
                        <a href="{{ url('/sektor-plumbing/hotel-apartemen/' . $citySlug) }}"
                           class="bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 font-bold py-3 px-5 rounded-lg text-center text-sm transition-colors">
                            Sektor Hotel &amp; Apartemen
                        </a>
                        <a href="{{ url('/layanan-b2b-komersial') }}"
                           class="text-emerald-400 hover:text-emerald-300 text-xs font-bold text-center underline">
                            Lihat Semua Sektor B2B Komersial &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Reverse Silo Hub Navigation -->
    <section class="bg-slate-50 py-8 px-4 sm:px-6 border-t border-slate-200">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white border border-slate-200 rounded-xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Pusat Layanan Wilayah</span>
                        <h3 class="text-lg font-extrabold text-slate-900 mt-0.5 font-['Plus_Jakarta_Sans',sans-serif]">
                            Spesialis Saluran Air Mampet di {{ $locShort }}
                        </h3>
                    </div>

                    <div class="flex flex-wrap gap-2.5 items-center">
                        @if(isset($city) && is_object($city))
                        <a href="{{ url('/jasa-saluran-mampet/' . $city->slug) }}"
                           class="bg-slate-900 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-lg font-bold text-xs sm:text-sm inline-flex items-center gap-1.5 transition-colors">
                            <span>Hub Utama: Jasa Saluran Mampet {{ $city->name }}</span>
                            <span>&rarr;</span>
                        </a>

                        @if(isset($city->province) && is_object($city->province))
                        <a href="{{ route('area.region', $city->province->slug) }}"
                           class="bg-white hover:bg-slate-100 border border-slate-300 text-slate-800 px-4 py-2.5 rounded-lg font-bold text-xs sm:text-sm inline-flex items-center gap-1.5 transition-colors">
                            <span>Provinsi {{ $city->province->name }}</span>
                            <span>&rarr;</span>
                        </a>
                        @endif
                        @endif

                        <a href="{{ url('/') }}"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg font-bold text-xs sm:text-sm inline-flex items-center gap-1.5 transition-colors">
                            <span>Beranda Rootera Plumbing</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
