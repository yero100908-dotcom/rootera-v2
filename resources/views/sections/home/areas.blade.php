<section id="area-jangkauan" aria-labelledby="area-heading" class="bg-[#F8FAFC] text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @php
            $mediaService = app(\App\Services\MediaService::class);
            $javaSlugs = ['dki-jakarta', 'banten', 'jawa-barat', 'jawa-tengah', 'di-yogyakarta', 'jawa-timur'];
            $provincesList = isset($areaProvinces) ? $areaProvinces : collect();
            $javaProvincesCount = $provincesList->whereIn('slug', $javaSlugs)->count();
            $javaCitiesCount = $provincesList->whereIn('slug', $javaSlugs)->sum('cities_count');
            $lampungCitiesCount = (int) optional($provincesList->firstWhere('slug', 'lampung'))->cities_count;
            $sumselCitiesCount = (int) optional($provincesList->firstWhere('slug', 'sumatera-selatan'))->cities_count;
            $totalAllProvinces = $provincesList->count();
            $totalAllCities = $provincesList->sum('cities_count');

            $provinceMeta = [
                'dki-jakarta' => [
                    'badge' => 'Pulau Jawa · Pusat Operasional',
                    'corridor' => 'Jakarta Pusat, Selatan, Timur, Barat, Utara & Kep. Seribu',
                    'highlights' => ['Kantor Pusat Cijantung (Jaktim)', 'SCBD, Kemang, Kelapa Gading', 'Kepulauan Seribu terjadwal'],
                ],
                'banten' => [
                    'badge' => 'Pulau Jawa · Koridor Ujung Barat',
                    'corridor' => 'Tangerang Raya, Serang–Cilegon hingga Ujung Kulon',
                    'highlights' => ['BSD, Bintaro & Tangerang Kota', 'Industri Cilegon & Serang', 'Pandeglang hingga Sumur / Ujung Kulon'],
                ],
                'jawa-barat' => [
                    'badge' => 'Pulau Jawa · Cakupan Penuh',
                    'corridor' => 'Bekasi, Depok, Bogor, Bandung Raya hingga Pangandaran',
                    'highlights' => ['Cabang Kota Bandung', 'Bekasi, Depok, Bogor & Karawang', 'Cirebon, Garut & Tasikmalaya'],
                ],
                'jawa-tengah' => [
                    'badge' => 'Pulau Jawa · Cakupan Penuh',
                    'corridor' => 'Semarang–Demak, Solo Raya, Pantura hingga Cilacap',
                    'highlights' => ['Cabang Semarang & Tegal', 'Surakarta, Kudus & Magelang', 'Purwokerto, Kebumen & Cilacap'],
                ],
                'di-yogyakarta' => [
                    'badge' => 'Pulau Jawa · Cakupan Penuh',
                    'corridor' => 'Kota Yogyakarta, Sleman, Bantul, Kulon Progo & Gunungkidul',
                    'highlights' => ['Cabang Kota Yogyakarta', 'Kafe & Kos Sleman–Bantul', 'Koridor YIA & Karst Gunungkidul'],
                ],
                'jawa-timur' => [
                    'badge' => 'Pulau Jawa · Koridor Ujung Timur',
                    'corridor' => 'Surabaya, Malang Raya, Madura hingga Banyuwangi (Alas Purwo)',
                    'highlights' => ['Cabang Surabaya & Sidoarjo', 'Malang, Batu, Kediri & Jember', 'Banyuwangi hingga Tegaldlimo (Alas Purwo)'],
                ],
                'lampung' => [
                    'badge' => 'Sumatera · Cabang Aktif',
                    'corridor' => 'Bandar Lampung, Metro hingga Pesisir Barat',
                    'highlights' => ['2 Kota & 13 Kabupaten lengkap', 'Bandar Lampung & Metro', 'Lampung Selatan, Pringsewu, Lamteng'],
                ],
                'sumatera-selatan' => [
                    'badge' => 'Sumatera · Service Area Hub',
                    'corridor' => 'Kota Palembang (18 Kec.), Banyuasin & Ogan Ilir',
                    'highlights' => ['Palembang (18 Kecamatan)', 'Talang Kelapa & Banyuasin', 'Indralaya (Ogan Ilir)'],
                ],
            ];
        @endphp

        {{-- SECTION HEADER --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-white border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Jangkauan Wilayah Operasional Resmi
            </span>
            <h2 id="area-heading" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] leading-tight tracking-tight mb-3">
                {{ $totalAllProvinces }} Provinsi &amp; {{ $totalAllCities }} Kota/Kabupaten Aktif
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Cabang aktif dan teknisi standby 24 jam di bawah operasional <strong class="text-[#0F172A] font-semibold">PT Jawa Jaya Group</strong> mencakup <strong class="text-[#0F172A] font-semibold">seluruh Pulau Jawa ({{ $javaProvincesCount }} Provinsi, {{ $javaCitiesCount }} Kota/Kabupaten dari Ujung Kulon hingga Banyuwangi)</strong>, <strong class="text-[#0F172A] font-semibold">{{ $lampungCitiesCount }} wilayah Provinsi Lampung</strong>, dan <strong class="text-[#0F172A] font-semibold">Palembang Raya ({{ $sumselCitiesCount }} wilayah)</strong>.
            </p>
        </div>

        {{-- 8 PROVINCE HUB CARDS GRID --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($provincesList as $prov)
                @php
                    $meta = $provinceMeta[$prov->slug] ?? [
                        'badge' => 'Cabang Aktif 24 Jam',
                        'corridor' => $prov->cities_count . ' Kota & Kabupaten Aktif',
                        'highlights' => $prov->cities->take(3)->pluck('name')->all(),
                    ];
                    $provImg = $mediaService->getRegionalImage($prov->slug, $prov->slug, 1);
                @endphp
                <div class="bg-white border border-[#E2E8F0] hover:border-slate-300 rounded-xl overflow-hidden flex flex-col h-full transition-colors">
                    <div class="relative overflow-hidden h-36 bg-slate-100">
                        <img src="{{ $provImg }}"
                             alt="Jasa Saluran Pipa Mampet Provinsi {{ $prov->name }} — Rootera Plumbing"
                             width="600"
                             height="400"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             decoding="async">
                    </div>

                    <div class="p-4 sm:p-5 flex flex-col flex-grow">
                        <div class="mb-2.5">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[#059669] text-[10px] font-bold uppercase tracking-wide mb-1.5">
                                {{ $meta['badge'] }}
                            </span>
                            <h3 class="text-base font-extrabold text-[#0F172A] leading-snug flex items-center justify-between gap-2">
                                <span>{{ $prov->name }}</span>
                                <span class="text-xs font-bold text-[#0F172A] bg-[#F8FAFC] border border-[#E2E8F0] px-2 py-0.5 rounded shrink-0">
                                    {{ $prov->cities_count }} Wilayah
                                </span>
                            </h3>
                            <p class="text-[11px] font-medium text-[#475569] mt-1 leading-snug">
                                {{ $meta['corridor'] }}
                            </p>
                        </div>

                        <ul class="space-y-1 text-xs text-[#475569] mb-4 mt-1">
                            @foreach($meta['highlights'] as $chip)
                                <li class="flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-[#059669] shrink-0" aria-hidden="true"></span>
                                    <span class="truncate">{{ $chip }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto pt-3 border-t border-[#E2E8F0] flex items-center gap-2">
                            <a href="{{ route('area.region', $prov->slug) }}"
                               class="flex-1 bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] text-xs font-bold py-2 px-3 rounded-lg inline-flex items-center justify-center gap-1 transition-colors min-h-[38px]">
                                <span>Lihat {{ $prov->cities_count }} Kota/Kab</span>
                                <span>&rarr;</span>
                            </a>

                            <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh panggil teknisi untuk wilayah Provinsi ' . $prov->name) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold py-2 px-3 rounded-lg inline-flex items-center justify-center gap-1 transition-colors min-h-[38px]"
                               title="Panggil Teknisi WA {{ $prov->name }}">
                                <span>WA</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- DIRECTORY & B2B SUMMARY BAR --}}
        <div class="mt-8 bg-white border border-[#E2E8F0] rounded-xl p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-2xl">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-[#0F172A] text-white text-[10px] font-bold uppercase tracking-wider">
                        Direktori Terpadu PT Jawa Jaya Group
                    </span>
                    <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A]">
                        Cari Kecamatan atau Kota Spesifik di {{ $totalAllCities }} Wilayah Aktif
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Seluruh jaringan cabang lokal kami dari ujung barat Banten (Ujung Kulon), Jabodetabek, Jawa Barat, Jawa Tengah, D.I. Yogyakarta, ujung timur Jawa Timur (Alas Purwo, Banyuwangi), Lampung, hingga Palembang siap melayani hunian dan kontrak B2B.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('area-layanan') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#0F172A] hover:bg-slate-800 text-white font-bold text-xs sm:text-sm rounded-lg transition-colors">
                        <span>Lihat Semua {{ $totalAllCities }} Kota &amp; Kabupaten &rarr;</span>
                    </a>
                    <a href="{{ route('b2b.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] font-semibold text-xs sm:text-sm rounded-lg transition-colors">
                        <span>Layanan Proyek B2B</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>