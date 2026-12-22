<section id="area-jangkauan" aria-labelledby="area-heading" class="bg-[#F8FAFC] text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- SECTION HEADER --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-white border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Jangkauan Wilayah Operasional
            </span>
            <h2 id="area-heading" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] leading-tight tracking-tight mb-3">
                Cabang Siaga Harian &amp; Jaringan PT Jawa Jaya Group
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Armada teknisi kami siap merespon cepat di 4 pusat cabang siaga harian, serta didukung jaringan operasional <strong class="text-[#0F172A] font-semibold">PT Jawa Jaya Group</strong> untuk layanan terjadwal &amp; kontrak B2B di seluruh <strong class="text-[#0F172A] font-semibold">Pulau Jawa</strong>.
            </p>
        </div>

        @php
            $coverageHubs = [
                [
                    'province'    => 'Jabodetabek',
                    'cities'      => 'Jakarta, Bogor, Depok, Tangerang, BSD & Bekasi',
                    'status'      => 'Siaga Harian 24 Jam',
                    'image'       => asset('assets/wilayah/jakarta/jasa-saluran-pipa-mampet-jakarta-indonesia-city-jakarta-rootera-plumbing-6.webp'),
                    'highlights'  => ['Jakarta Selatan & Timur', 'Jakarta Barat, Pusat & Utara', 'Bogor & Depok', 'Tangerang & Bekasi'],
                    'service'     => 'Unit teknisi standby 24 jam untuk hunian perumahan, restoran, perkantoran, apartemen, dan kawasan industri.',
                    'slug'        => 'jakarta-selatan',
                    'cta'         => 'Area Jabodetabek'
                ],
                [
                    'province'    => 'Semarang – Demak (Jateng)',
                    'cities'      => 'Kota Semarang, Demak & Sekitarnya',
                    'status'      => 'Cabang Jawa Tengah',
                    'image'       => asset('assets/wilayah/jawa-tengah/jasa-saluran-pipa-mampet-kota-lama-semarang-jawa-tengah-rootera-plumbing-16.webp'),
                    'highlights'  => ['Semarang Tengah & Selatan', 'Tembalang & Banyumanik', 'Semarang Barat & Pedurungan', 'Demak'],
                    'service'     => 'Pelancaran pipa mampet, grease trap restoran, hotel, dan saluran drainase pabrik di wilayah Semarang–Demak.',
                    'slug'        => 'semarang',
                    'cta'         => 'Area Semarang'
                ],
                [
                    'province'    => 'Provinsi Lampung (15 Wilayah)',
                    'cities'      => 'Bandar Lampung, Metro, Lamsel, Pringsewu & 11 Kab.',
                    'status'      => 'Cabang Aktif Lampung',
                    'image'       => asset('assets/wilayah/lampung/jasa-saluran-pipa-mampet-menara-siger-lampung-selatan-lampung-rootera-plumbing-6.webp'),
                    'highlights'  => ['Bandar Lampung', 'Kota Metro', 'Lampung Selatan & Pesawaran', 'Pringsewu & Lamteng'],
                    'service'     => 'Layanan resmi di 2 kota dan 13 kabupaten se-Provinsi Lampung khusus perbaikan & pelancaran pipa mampet tanpa bongkar.',
                    'slug'        => 'lampung',
                    'url'         => route('area.region', 'lampung'),
                    'cta'         => 'Area Lampung'
                ],
                [
                    'province'    => 'Palembang Raya (Sumsel)',
                    'cities'      => 'Kota Palembang (18 Kec.), Banyuasin & Ogan Ilir',
                    'status'      => 'Service Hub 24 Jam',
                    'image'       => asset('assets/wilayah/sumatera-selatan/jasa-saluran-pipa-mampet-palembang-sumatera-selatan-rootera-plumbing.webp'),
                    'highlights'  => ['Palembang (18 Kecamatan)', 'Talang Kelapa & Banyuasin', 'Jakabaring & Sukarami', 'Indralaya (Ogan Ilir)'],
                    'service'     => 'Layanan panggilan darurat pelancaran saluran & drainase pipa mampet tanpa bongkar untuk Palembang, Banyuasin, dan Ogan Ilir.',
                    'slug'        => 'palembang',
                    'url'         => route('area.region', 'sumatera-selatan'),
                    'cta'         => 'Area Palembang'
                ],
            ];
        @endphp

        {{-- TIER 1 SUBHEADING --}}
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A]">1. Cabang &amp; Tim Siaga Harian (Quick Response)</h3>
                <p class="text-xs text-[#475569]">Teknisi siaga langsung di wilayah cabang operasional aktif:</p>
            </div>
        </div>

        {{-- TIER 1 CARDS: GRID ON DESKTOP/TABLET, HORIZONTAL SNAP ON MOBILE --}}
        <div id="areas-slider-container"
             class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 overflow-x-auto sm:overflow-visible snap-x snap-mandatory no-scrollbar touch-pan-x touch-pan-y pb-3 sm:pb-0 -mx-4 px-4 sm:mx-0 sm:px-0"
             style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch;">

            @foreach($coverageHubs as $hub)
            <div class="w-[82vw] min-w-[82vw] sm:min-w-0 max-w-[330px] sm:max-w-none sm:w-auto shrink-0 snap-center sm:snap-align-none flex flex-col">
                <div class="bg-white border border-[#E2E8F0] hover:border-slate-300 rounded-xl overflow-hidden flex flex-col h-full transition-colors">

                    <div class="relative overflow-hidden h-40 sm:h-44 bg-slate-100">
                        <img src="{{ $hub['image'] }}"
                             alt="Jasa Saluran Pipa Mampet {{ $hub['province'] }} Rootera Plumbing"
                             width="600"
                             height="400"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             decoding="async">
                    </div>

                    <div class="p-4 sm:p-5 flex flex-col flex-grow">
                        <div class="mb-2">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[#059669] text-[10px] font-bold uppercase tracking-wide mb-1.5">
                                {{ $hub['status'] }}
                            </span>
                            <h4 class="text-base font-extrabold text-[#0F172A] leading-snug">
                                {{ $hub['province'] }}
                            </h4>
                            <p class="text-[11px] font-medium text-[#475569] mt-0.5">
                                {{ $hub['cities'] }}
                            </p>
                        </div>

                        <ul class="space-y-1 text-xs text-[#475569] mb-4 mt-2">
                            @foreach($hub['highlights'] as $chip)
                                <li class="flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-[#059669] shrink-0" aria-hidden="true"></span>
                                    <span class="truncate">{{ $chip }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <p class="text-xs text-[#475569] leading-relaxed mb-4">
                            {{ $hub['service'] }}
                        </p>

                        <div class="mt-auto pt-3 border-t border-[#E2E8F0] flex items-center gap-2">
                            <a href="{{ $hub['url'] ?? url('/jasa-saluran-mampet/' . $hub['slug']) }}"
                               class="flex-1 bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] text-xs font-bold py-2 px-3 rounded-lg inline-flex items-center justify-center gap-1 transition-colors min-h-[38px]">
                                <span>{{ $hub['cta'] }}</span>
                                <span>&rarr;</span>
                            </a>

                            <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh panggil teknisi untuk wilayah ' . $hub['province']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold py-2 px-3 rounded-lg inline-flex items-center justify-center gap-1 transition-colors min-h-[38px]"
                               title="Panggil Teknisi WA {{ $hub['province'] }}">
                                <span>WA</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach

        </div>

        {{-- Mobile Carousel Dots --}}
        <div id="areas-dots-container" class="flex justify-center items-center gap-1.5 sm:hidden mt-3 mb-2">
            @foreach($coverageHubs as $idx => $h)
                <button type="button"
                        onclick="scrollToSliderItem('areas-slider-container', {{ $idx }})"
                        aria-label="Geser ke wilayah {{ $idx + 1 }}"
                        class="transition-all duration-300 rounded-full h-1.5 {{ $idx === 0 ? 'w-5 bg-[#059669]' : 'w-1.5 bg-slate-300' }}">
                </button>
            @endforeach
        </div>

        {{-- TIER 2: JARINGAN OPERASIONAL PT JAWA JAYA GROUP (SELURUH PULAU JAWA) --}}
        <div class="mt-8 bg-white border border-[#E2E8F0] rounded-xl p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-[#0F172A] text-white text-[10px] font-bold uppercase tracking-wider">
                        Operasional PT Jawa Jaya Group
                    </span>
                    <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A]">
                        2. Jaringan Proyek &amp; Layanan Regional Seluruh Pulau Jawa
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Selain cabang siaga harian, <strong class="text-[#0F172A]">PT Jawa Jaya Group</strong> melayani pengerjaan terjadwal, proyek komersial, restoran jaringan, pabrik, dan kontrak maintenance B2B di seluruh koridor Pulau Jawa.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1 text-xs">
                        <a href="{{ url('/jasa-saluran-mampet/bandung') }}" class="px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] hover:border-[#059669] hover:text-[#059669] font-medium transition-colors">Jawa Barat (Bandung, Cirebon, Karawang)</a>
                        <a href="{{ url('/jasa-saluran-mampet/semarang') }}" class="px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] hover:border-[#059669] hover:text-[#059669] font-medium transition-colors">Jawa Tengah (Semarang, Solo)</a>
                        <a href="{{ url('/jasa-saluran-mampet/yogyakarta') }}" class="px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] hover:border-[#059669] hover:text-[#059669] font-medium transition-colors">D.I. Yogyakarta &amp; Sleman</a>
                        <a href="{{ url('/jasa-saluran-mampet/surabaya') }}" class="px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] hover:border-[#059669] hover:text-[#059669] font-medium transition-colors">Jawa Timur (Surabaya, Sidoarjo, Malang)</a>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('area-layanan') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#0F172A] hover:bg-slate-800 text-white font-bold text-xs sm:text-sm rounded-lg transition-colors">
                        <span>Direktori Seluruh Wilayah &rarr;</span>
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
