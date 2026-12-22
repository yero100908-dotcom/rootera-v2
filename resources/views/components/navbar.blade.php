<style>
    /* Dropdown Core & Alignment (Modern Utility Light Chrome) */
    .nav-item-dropdown { position: relative; }

    @media (min-width: 1280px) {
        .dropdown-menu-box {
            position: absolute;
            top: calc(100% + 8px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.18s ease;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.14), 0 4px 12px -2px rgba(15, 23, 42, 0.04);
            border-radius: 1rem;
            padding: 1.25rem;
            z-index: 100;
        }

        .dropdown-menu-box::before {
            content: '';
            position: absolute;
            top: -14px;
            left: 0;
            right: 0;
            height: 16px;
        }

        .dropdown-menu-layanan {
            left: 50%;
            transform: translateX(-50%) translateY(6px);
            width: 720px;
        }

        .dropdown-menu-tentang {
            left: 50%;
            transform: translateX(-50%) translateY(6px);
            width: 340px;
        }

        .dropdown-menu-area {
            right: -12px;
            left: auto;
            transform: translateY(6px);
            width: 820px;
        }

        .nav-item-dropdown:hover .dropdown-menu-box,
        .nav-item-dropdown:focus-within .dropdown-menu-box {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .nav-item-dropdown:hover .dropdown-menu-layanan,
        .nav-item-dropdown:focus-within .dropdown-menu-layanan,
        .nav-item-dropdown:hover .dropdown-menu-tentang,
        .nav-item-dropdown:focus-within .dropdown-menu-tentang {
            transform: translateX(-50%) translateY(0);
        }

        .nav-item-dropdown:hover .dropdown-menu-area,
        .nav-item-dropdown:focus-within .dropdown-menu-area {
            transform: translateY(0);
        }

        .nav-item-dropdown:hover .dropdown-chevron,
        .nav-item-dropdown:focus-within .dropdown-chevron {
            transform: rotate(180deg);
            color: #059669;
        }
    }

    .nav-hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .nav-hamburger.open span:nth-child(2) { opacity: 0; }
    .nav-hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* Mobile Accordion Styles */
    .mobile-accordion-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0, 1, 0, 1), opacity 0.2s ease-out;
    }
    .mobile-accordion-content.open {
        max-height: 1000px;
        opacity: 1;
        transition: max-height 0.3s ease-in-out, opacity 0.2s ease-in;
    }
</style>

@php
    $navLampungCities = \Illuminate\Support\Facades\Cache::remember('navbar_lampung_cities_v2', 3600, function () {
        return \App\Models\City::where('is_active', true)
            ->whereHas('province', fn($q) => $q->where('slug', 'lampung'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['name', 'type', 'slug'])
            ->map(fn($c) => ['name' => $c->name, 'type' => $c->type, 'slug' => $c->slug])
            ->all();
    });
    $navSumselCities = \Illuminate\Support\Facades\Cache::remember('navbar_sumsel_cities_v1', 3600, function () {
        return \App\Models\City::where('is_active', true)
            ->whereHas('province', fn($q) => $q->where('slug', 'sumatera-selatan'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['name', 'type', 'slug'])
            ->map(fn($c) => ['name' => $c->name, 'type' => $c->type, 'slug' => $c->slug])
            ->all();
    });
@endphp

<header id="navbar" class="sticky top-0 z-[999] bg-white/95 backdrop-blur-sm border-b border-[#E2E8F0] transition-shadow duration-200">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4" role="navigation" aria-label="Navigasi utama">
        {{-- Logo (Trimmed 480x101 WebP — proportional aspect ratio) --}}
        <a href="{{ route('home') }}" class="inline-flex items-center shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#059669] rounded-md" aria-label="Rootera Plumbing — Beranda">
            <img src="{{ asset('images/brand/logo-navbar-rooteraplumbing.webp') }}"
                 alt="Logo Rootera Plumbing"
                 class="h-8 sm:h-9 w-auto object-contain"
                 width="480"
                 height="101"
                 decoding="async"
                 loading="eager">
        </a>

        {{-- Desktop Menu --}}
        <ul class="hidden xl:flex items-center gap-1 ml-auto" role="list">
            <li>
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('home') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}">
                    Beranda
                </a>
            </li>

            {{-- Dropdown: Layanan --}}
            <li class="nav-item-dropdown group">
                <a href="{{ route('layanan') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('layanan*') || request()->routeIs('b2b*') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}" aria-expanded="false">
                    <span>Layanan</span>
                    <svg class="dropdown-chevron w-4 h-4 text-[#475569] transition-transform duration-200 ease-out group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>

                {{-- Mega Menu Dropdown Layanan --}}
                <div class="dropdown-menu-box dropdown-menu-layanan text-[#0F172A]">
                    <div class="grid grid-cols-12 gap-5">
                        {{-- Col 1: Kategori Utama --}}
                        <div class="col-span-7">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2.5 px-2">Layanan Spesialis Saluran &amp; Gutter</div>
                            <div class="grid grid-cols-1 gap-1">
                                <a href="{{ url('/layanan/wastafel-mampet') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-200/70 text-[#059669] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors flex items-center gap-2">
                                            <span>Wastafel &amp; Kitchen Sink</span>
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 bg-emerald-50 text-[#059669] border border-emerald-200 rounded">Prioritas</span>
                                        </div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Pembersihan lemak padat &amp; saringan leher angsa dapur</div>
                                    </div>
                                </a>

                                <a href="{{ url('/layanan/kamar-mandi-mampet') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 border border-[#E2E8F0] text-[#0F172A] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M8 18h8"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors">Kamar Mandi &amp; Floor Drain</div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Penanganan genangan, endapan rambut, dan kerak sabun</div>
                                    </div>
                                </a>

                                <a href="{{ url('/layanan/wc-toilet-mampet') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 border border-[#E2E8F0] text-[#0F172A] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors">WC &amp; Kloset Toilet</div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Evakuasi sumbatan tanpa bongkar porselen (bukan sedot WC)</div>
                                    </div>
                                </a>

                                <a href="{{ url('/layanan/got-saluran-pembuangan') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 border border-[#E2E8F0] text-[#0F172A] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors">Got, Gutter &amp; Bak Kontrol</div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Pelancaran talang hujan, selokan tertutup &amp; bak kontrol</div>
                                    </div>
                                </a>

                                <a href="{{ url('/layanan/inspeksi-pipa-kamera') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-slate-100 border border-[#E2E8F0] text-[#0F172A] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors">Inspeksi Kamera CCTV Pipa</div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Diagnostik titik sumbatan &amp; retakan pipa di balik dinding</div>
                                    </div>
                                </a>

                                <a href="{{ route('diagnostic.index') }}" class="group/item flex items-start gap-3 p-2.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-200/70 text-[#059669] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A] group-hover/item:text-[#059669] transition-colors flex items-center gap-2">
                                            <span>Cek Pipa Mandiri</span>
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 bg-slate-100 text-[#0F172A] border border-[#E2E8F0] rounded">Alat Gratis</span>
                                        </div>
                                        <div class="text-xs text-[#475569] line-clamp-1">Diagnosa tingkat keparahan sumbatan dalam 30 detik</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Col 2: Komersial & B2B Box (Crisp Deep Slate, Zero Glow) --}}
                        <div class="col-span-5 bg-[#0F172A] p-4 rounded-xl text-white flex flex-col justify-between border border-slate-800">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Sektor B2B Komersial</span>
                                    <span class="text-[10px] bg-slate-800 text-slate-200 px-2 py-0.5 rounded font-semibold border border-slate-700">Kontrak SLA</span>
                                </div>
                                <p class="text-xs text-slate-300 mb-3 leading-relaxed">Maintenance saluran restoran, hotel, pabrik &amp; gedung di seluruh Pulau Jawa, Lampung &amp; Palembang dengan e-Faktur PPN.</p>

                                <div class="space-y-1 text-xs">
                                    <a href="{{ url('/sektor-plumbing/restoran-cafe') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-800 text-slate-200 hover:text-white transition-colors">
                                        <span>Restoran, Cafe &amp; Food Court</span>
                                        <span class="text-slate-500">&rarr;</span>
                                    </a>
                                    <a href="{{ url('/sektor-plumbing/hotel-apartemen') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-800 text-slate-200 hover:text-white transition-colors">
                                        <span>Hotel, Apartemen &amp; Kos</span>
                                        <span class="text-slate-500">&rarr;</span>
                                    </a>
                                    <a href="{{ url('/sektor-plumbing/pabrik-industri') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-800 text-slate-200 hover:text-white transition-colors">
                                        <span>Pabrik &amp; Kawasan Industri</span>
                                        <span class="text-slate-500">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                            <a href="{{ route('b2b.index') }}" class="mt-4 inline-flex items-center justify-center gap-1.5 w-full py-2.5 bg-[#059669] hover:bg-[#047857] text-white font-bold text-xs rounded-lg transition-colors text-center">
                                Layanan B2B &amp; Komersial &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            {{-- Dropdown: Tentang Kami --}}
            <li class="nav-item-dropdown group">
                <a href="{{ route('tentang-kami') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('tentang-kami*') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}" aria-expanded="false">
                    <span>Tentang Kami</span>
                    <svg class="dropdown-chevron w-4 h-4 text-[#475569] transition-transform duration-200 ease-out group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>

                {{-- Dropdown Menu Tentang Kami --}}
                <div class="dropdown-menu-box dropdown-menu-tentang text-[#0F172A]">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2 px-2">Korporat &amp; Kredibilitas</div>
                    <div class="space-y-0.5">
                        <a href="{{ route('tentang-kami.holding-jj-group') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">Profil PT Jawa Jaya Group (J&amp;J)</div>
                            <div class="text-xs text-[#475569]">Struktur holding, legalitas &amp; jaringan Pulau Jawa</div>
                        </a>
                        <a href="{{ route('tentang-kami.sop-sanitasi-k3') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">SOP &amp; Protokol Sanitasi K3</div>
                            <div class="text-xs text-[#475569]">Standar APD &amp; sterilisasi pengerjaan</div>
                        </a>
                        <a href="{{ route('tentang-kami.profil') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">Profil Perusahaan &amp; K3</div>
                            <div class="text-xs text-[#475569]">Legalitas &amp; komitmen keselamatan kerja</div>
                        </a>
                        <a href="{{ route('tentang-kami.peralatan-teknologi') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">Peralatan &amp; Teknologi</div>
                            <div class="text-xs text-[#475569]">Mesin RIDGID Spiral &amp; Hydro-Jetting</div>
                        </a>
                        <a href="{{ route('tentang-kami.portofolio-klien') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">Klien &amp; Portofolio B2B</div>
                            <div class="text-xs text-[#475569]">Proyek gedung, resto &amp; industri</div>
                        </a>
                        <a href="{{ route('garansi') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">Ketentuan Garansi 30 Hari</div>
                            <div class="text-xs text-[#475569]">Jaminan tuntas layanan pelancaran</div>
                        </a>
                        <a href="{{ route('faq.index') }}" class="block p-2.5 rounded-xl hover:bg-[#F8FAFC] transition-colors">
                            <div class="text-sm font-semibold text-[#0F172A] hover:text-[#059669]">FAQ / Pusat Bantuan</div>
                            <div class="text-xs text-[#475569]">Pertanyaan umum &amp; estimasi biaya</div>
                        </a>
                    </div>
                </div>
            </li>

            <li>
                <a href="{{ route('galeri') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('galeri*') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}">
                    Galeri &amp; Dokumentasi
                </a>
            </li>

            <li>
                <a href="{{ route('blog') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('blog*') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}">
                    Pengetahuan
                </a>
            </li>

            {{-- Dropdown: Area Layanan --}}
            <li class="nav-item-dropdown group">
                <a href="{{ route('area-layanan') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('area*') || request()->is('jasa-saluran-mampet*') ? 'text-[#059669] bg-emerald-50/70' : 'text-[#0F172A] hover:text-[#059669] hover:bg-[#F8FAFC]' }}" aria-expanded="false">
                    <span>Area Layanan</span>
                    <svg class="dropdown-chevron w-4 h-4 text-[#475569] transition-transform duration-200 ease-out group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>

                {{-- Mega Menu Dropdown Area Layanan --}}
                <div class="dropdown-menu-box dropdown-menu-area text-[#0F172A]">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#E2E8F0]">
                        <div>
                            <div class="text-sm font-bold text-[#0F172A]">Jangkauan Operasional PT Jawa Jaya Group</div>
                            <div class="text-xs text-[#475569]">Tim siaga harian di Jabodetabek, Semarang, Lampung &amp; Palembang + jaringan proyek se-Pulau Jawa</div>
                        </div>
                        <a href="{{ route('area-layanan') }}" class="text-xs font-bold text-[#059669] hover:text-[#047857] hover:underline shrink-0">Direktori Wilayah &rarr;</a>
                    </div>

                    <div class="grid grid-cols-12 gap-5">
                        {{-- DKI Jakarta --}}
                        <div class="col-span-3">
                            <div class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wider mb-2 pb-1 border-b border-[#E2E8F0]">
                                DKI Jakarta (Siaga Harian)
                            </div>
                            <ul class="space-y-1 text-xs">
                                <li><a href="{{ url('/jasa-saluran-mampet/jakarta-selatan') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Jakarta Selatan</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/jakarta-timur') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Jakarta Timur</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/jakarta-barat') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Jakarta Barat</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/jakarta-pusat') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Jakarta Pusat</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/jakarta-utara') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Jakarta Utara</a></li>
                            </ul>
                        </div>

                        {{-- Bodetabek, Pulau Jawa & Sumatera Selatan --}}
                        <div class="col-span-4">
                            <div class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wider mb-2 pb-1 border-b border-[#E2E8F0]">
                                Bodetabek &amp; Pulau Jawa
                            </div>
                            <ul class="space-y-1 text-xs">
                                <li><a href="{{ url('/jasa-saluran-mampet/bogor') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Bogor (Kota &amp; Kab)</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/depok') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Depok &amp; Cinere</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/tangerang') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Tangerang &amp; Tangsel (BSD)</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/bekasi') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Bekasi &amp; Cikarang</a></li>
                                <li><a href="{{ url('/jasa-saluran-mampet/semarang') }}" class="hover:text-[#059669] text-[#0F172A] block py-0.5 font-semibold">Kota Semarang (Cabang Jateng)</a></li>
                            </ul>

                            <div class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wider mt-3 mb-1.5 pb-1 border-b border-[#E2E8F0]">
                                Sumatera Selatan
                            </div>
                            <ul class="space-y-1 text-xs">
                                @forelse($navSumselCities as $sCity)
                                    <li>
                                        <a href="{{ url('/jasa-saluran-mampet/' . $sCity['slug']) }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">
                                            {{ $sCity['type'] === 'Kabupaten' ? 'Kab. ' . $sCity['name'] : 'Kota ' . $sCity['name'] }}
                                        </a>
                                    </li>
                                @empty
                                    <li><a href="{{ url('/jasa-saluran-mampet/palembang') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Kota Palembang</a></li>
                                @endforelse
                                <li>
                                    <a href="{{ route('area.region', 'sumatera-selatan') }}" class="text-[11px] font-bold text-[#059669] hover:text-[#047857] inline-flex items-center gap-1 pt-0.5">
                                        <span>Hub Sumatera Selatan &rarr;</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {{-- Provinsi Lampung (15 Kota & Kabupaten) --}}
                        <div class="col-span-5">
                            <div class="flex items-center justify-between mb-2 pb-1 border-b border-[#E2E8F0]">
                                <a href="{{ route('area.region', 'lampung') }}" class="text-[11px] font-bold text-[#0F172A] hover:text-[#059669] uppercase tracking-wider">
                                    Provinsi Lampung ({{ count($navLampungCities) }} Wilayah)
                                </a>
                            </div>
                            <ul class="grid grid-cols-2 gap-x-3 gap-y-0.5 text-[11px] max-h-52 overflow-y-auto pr-1">
                                @forelse($navLampungCities as $lCity)
                                    <li>
                                        <a href="{{ url('/jasa-saluran-mampet/' . $lCity['slug']) }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium truncate" title="{{ $lCity['type'] }} {{ $lCity['name'] }}">
                                            {{ $lCity['type'] === 'Kabupaten' ? 'Kab. ' . $lCity['name'] : 'Kota ' . $lCity['name'] }}
                                        </a>
                                    </li>
                                @empty
                                    <li><a href="{{ url('/jasa-saluran-mampet/bandar-lampung') }}" class="hover:text-[#059669] text-[#475569] block py-0.5 font-medium">Kota Bandar Lampung</a></li>
                                @endforelse
                            </ul>
                            <a href="{{ route('area.region', 'lampung') }}" class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-bold text-[#059669] hover:text-[#047857]">
                                <span>Semua Cabang Provinsi Lampung &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </li>
        </ul>

        {{-- Desktop CTA Button --}}
        <a href="{{ route('kontak') }}" class="hidden xl:inline-flex items-center gap-2 px-4 py-2.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm rounded-lg transition-colors shrink-0 ml-2" id="nav-cta-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.65 3.42 2 2 0 0 1 3.62 1.24h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.82a16 16 0 0 0 6.29 6.29l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7a2 2 0 0 1 1.72 2.01z"/></svg>
            <span>Hubungi Kami</span>
        </a>

        {{-- Mobile Hamburger Button --}}
        <button type="button" class="nav-hamburger flex xl:hidden flex-col gap-[5px] p-2 rounded-lg hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors" id="hamburger-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-drawer">
            <span class="block w-6 h-0.5 bg-[#0F172A] rounded transition-transform duration-200"></span>
            <span class="block w-6 h-0.5 bg-[#0F172A] rounded transition-opacity duration-200"></span>
            <span class="block w-6 h-0.5 bg-[#0F172A] rounded transition-transform duration-200"></span>
        </button>
    </nav>
</header>

{{-- Mobile Drawer Backdrop Overlay --}}
<div id="mobile-backdrop" class="fixed inset-0 bg-[#0F172A]/60 z-[9998] transition-opacity duration-200 opacity-0 pointer-events-none xl:hidden" aria-hidden="true"></div>

{{-- Mobile Off-Canvas Drawer Component --}}
<div id="mobile-drawer" class="fixed top-0 right-0 bottom-0 w-[88%] max-w-[380px] bg-white border-l border-[#E2E8F0] z-[9999] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col overflow-hidden xl:hidden" role="dialog" aria-modal="true" aria-label="Menu mobile">
    {{-- Header Drawer --}}
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-[#E2E8F0] bg-white">
        <a href="{{ route('home') }}" class="inline-flex items-center shrink-0" aria-label="Logo Rootera">
            <img src="{{ asset('images/brand/logo-navbar-rooteraplumbing.webp') }}" alt="Logo Rootera Plumbing" class="h-8 w-auto object-contain" width="480" height="101">
        </a>
        <button type="button" id="drawer-close-btn" class="p-2 rounded-lg text-[#475569] hover:text-[#0F172A] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition-colors" aria-label="Tutup menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Body Drawer: Nav Links with Accordions --}}
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
        <a href="{{ route('home') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-colors {{ request()->routeIs('home') ? 'bg-emerald-50 text-[#059669]' : 'text-[#0F172A] hover:bg-[#F8FAFC]' }}">
            <span>Beranda</span>
        </a>

        {{-- Accordion 1: Layanan --}}
        <div class="rounded-lg overflow-hidden">
            <button type="button" class="mobile-accordion-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg font-semibold text-sm text-[#0F172A] hover:bg-[#F8FAFC] transition-colors text-left" data-target="mobile-accordion-layanan">
                <span>Layanan</span>
                <svg class="mobile-chevron w-4 h-4 text-[#475569] transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobile-accordion-layanan" class="mobile-accordion-content pl-3 pr-2 space-y-1 bg-[#F8FAFC] rounded-lg my-1 border border-[#E2E8F0]/70">
                <div class="py-2 space-y-0.5">
                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 py-1">Layanan Utama</div>
                    <a href="{{ url('/layanan/wastafel-mampet') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Wastafel &amp; Sink Mampet</a>
                    <a href="{{ url('/layanan/kamar-mandi-mampet') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Kamar Mandi &amp; Floor Drain</a>
                    <a href="{{ url('/layanan/wc-toilet-mampet') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">WC &amp; Kloset Toilet</a>
                    <a href="{{ url('/layanan/got-saluran-pembuangan') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Got, Gutter &amp; Bak Kontrol</a>
                    <a href="{{ url('/layanan/inspeksi-pipa-kamera') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Inspeksi Kamera CCTV Pipa</a>
                    <a href="{{ route('diagnostic.index') }}" class="block py-2 px-3 rounded-md text-sm text-[#059669] hover:bg-white font-semibold">Cek Pipa Mandiri (Gratis)</a>

                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 pt-2.5 pb-1">Komersial &amp; B2B</div>
                    <a href="{{ url('/sektor-plumbing/restoran-cafe') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Restoran &amp; Cafe</a>
                    <a href="{{ url('/sektor-plumbing/hotel-apartemen') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Hotel &amp; Apartemen</a>
                    <a href="{{ url('/sektor-plumbing/pabrik-industri') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Pabrik &amp; Industri</a>
                    <a href="{{ route('b2b.faktur-pajak') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Permintaan Faktur Pajak</a>
                    <a href="{{ route('b2b.licensing') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Licensing &amp; Maintenance</a>
                    <a href="{{ route('b2b.index') }}" class="flex items-center justify-between py-2.5 px-3 rounded-md text-xs font-bold text-[#059669] bg-emerald-50 border border-emerald-200 mt-1.5">
                        <span>Lihat Layanan B2B &amp; Komersial</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Accordion 2: Tentang Kami --}}
        <div class="rounded-lg overflow-hidden">
            <button type="button" class="mobile-accordion-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg font-semibold text-sm text-[#0F172A] hover:bg-[#F8FAFC] transition-colors text-left" data-target="mobile-accordion-tentang">
                <span>Tentang Kami</span>
                <svg class="mobile-chevron w-4 h-4 text-[#475569] transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobile-accordion-tentang" class="mobile-accordion-content pl-3 pr-2 space-y-1 bg-[#F8FAFC] rounded-lg my-1 border border-[#E2E8F0]/70">
                <div class="py-2 space-y-0.5">
                    <a href="{{ route('tentang-kami.holding-jj-group') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Profil PT Jawa Jaya Group (J&amp;J)</a>
                    <a href="{{ route('tentang-kami.sop-sanitasi-k3') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">SOP &amp; Protokol Sanitasi K3</a>
                    <a href="{{ route('tentang-kami.profil') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Profil Perusahaan &amp; K3</a>
                    <a href="{{ route('tentang-kami.peralatan-teknologi') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Peralatan &amp; Teknologi</a>
                    <a href="{{ route('tentang-kami.portofolio-klien') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Klien &amp; Portofolio B2B</a>
                    <a href="{{ route('garansi') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">Ketentuan Garansi 30 Hari</a>
                    <a href="{{ route('faq.index') }}" class="block py-2 px-3 rounded-md text-sm text-[#0F172A] hover:text-[#059669] hover:bg-white font-medium">FAQ / Pusat Bantuan</a>
                </div>
            </div>
        </div>

        <a href="{{ route('galeri') }}" class="block px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-colors {{ request()->routeIs('galeri*') ? 'bg-emerald-50 text-[#059669]' : 'text-[#0F172A] hover:bg-[#F8FAFC]' }}">
            Galeri &amp; Dokumentasi
        </a>

        <a href="{{ route('blog') }}" class="block px-3.5 py-2.5 rounded-lg font-semibold text-sm transition-colors {{ request()->routeIs('blog*') ? 'bg-emerald-50 text-[#059669]' : 'text-[#0F172A] hover:bg-[#F8FAFC]' }}">
            Pengetahuan
        </a>

        {{-- Accordion 3: Area Layanan --}}
        <div class="rounded-lg overflow-hidden">
            <button type="button" class="mobile-accordion-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg font-semibold text-sm text-[#0F172A] hover:bg-[#F8FAFC] transition-colors text-left" data-target="mobile-accordion-area">
                <span>Area Layanan</span>
                <svg class="mobile-chevron w-4 h-4 text-[#475569] transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobile-accordion-area" class="mobile-accordion-content pl-3 pr-2 space-y-1 bg-[#F8FAFC] rounded-lg my-1 border border-[#E2E8F0]/70">
                <div class="py-2 space-y-1 text-sm">
                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 mb-1">DKI Jakarta</div>
                    <a href="{{ url('/jasa-saluran-mampet/jakarta-selatan') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Jakarta Selatan</a>
                    <a href="{{ url('/jasa-saluran-mampet/jakarta-timur') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Jakarta Timur</a>
                    <a href="{{ url('/jasa-saluran-mampet/jakarta-barat') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Jakarta Barat</a>
                    <a href="{{ url('/jasa-saluran-mampet/jakarta-pusat') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Jakarta Pusat</a>
                    <a href="{{ url('/jasa-saluran-mampet/jakarta-utara') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Jakarta Utara</a>

                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 mt-3 mb-1">Bodetabek &amp; Jateng</div>
                    <a href="{{ url('/jasa-saluran-mampet/bogor') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Bogor (Kota &amp; Kab)</a>
                    <a href="{{ url('/jasa-saluran-mampet/depok') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Depok &amp; Cinere</a>
                    <a href="{{ url('/jasa-saluran-mampet/tangerang') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Tangerang Kota</a>
                    <a href="{{ url('/jasa-saluran-mampet/tangerang-selatan') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Tangerang Selatan / BSD</a>
                    <a href="{{ url('/jasa-saluran-mampet/bekasi') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Bekasi &amp; Cikarang</a>
                    <a href="{{ url('/jasa-saluran-mampet/semarang') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Kota Semarang</a>

                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 mt-3 mb-1 flex items-center justify-between">
                        <span>Sumatera Selatan</span>
                        <a href="{{ route('area.region', 'sumatera-selatan') }}" class="text-[#059669] font-bold">Semua &rarr;</a>
                    </div>
                    @forelse($navSumselCities as $sCity)
                        <a href="{{ url('/jasa-saluran-mampet/' . $sCity['slug']) }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">
                            {{ $sCity['type'] === 'Kabupaten' ? 'Kab. ' . $sCity['name'] : 'Kota ' . $sCity['name'] }}
                        </a>
                    @empty
                        <a href="{{ url('/jasa-saluran-mampet/palembang') }}" class="block py-1.5 px-3 text-[#0F172A] hover:text-[#059669] font-medium">Kota Palembang</a>
                    @endforelse

                    <div class="text-[11px] font-bold text-[#475569] uppercase tracking-wider px-3 mt-3 mb-1 flex items-center justify-between">
                        <span>Provinsi Lampung ({{ count($navLampungCities) }} Wilayah)</span>
                        <a href="{{ route('area.region', 'lampung') }}" class="text-[#059669] font-bold">Semua &rarr;</a>
                    </div>
                    <div class="grid grid-cols-2 gap-1 px-1 max-h-56 overflow-y-auto">
                        @forelse($navLampungCities as $lCity)
                            <a href="{{ url('/jasa-saluran-mampet/' . $lCity['slug']) }}" class="block py-1.5 px-2 text-xs text-[#0F172A] hover:text-[#059669] font-medium truncate">
                                {{ $lCity['type'] === 'Kabupaten' ? 'Kab. ' . $lCity['name'] : 'Kota ' . $lCity['name'] }}
                            </a>
                        @empty
                            <a href="{{ url('/jasa-saluran-mampet/bandar-lampung') }}" class="block py-1.5 px-2 text-xs text-[#0F172A] hover:text-[#059669] font-medium">Kota Bandar Lampung</a>
                        @endforelse
                    </div>

                    <a href="{{ route('area-layanan') }}" class="flex items-center justify-between py-2.5 px-3 rounded-md text-xs font-bold text-[#059669] bg-emerald-50 border border-emerald-200 mt-2">
                        <span>Lihat Semua Wilayah Layanan</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Drawer: Quick CTA --}}
    <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC] flex flex-col gap-2.5">
        <div class="flex items-center justify-between px-1 text-[11px] text-[#475569] font-semibold">
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                Teknisi Siaga 24 Jam
            </span>
            <span class="text-[#059669] font-bold">Respon Cepat</span>
        </div>
        <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text=Halo%20Rootera,%20saya%20butuh%20bantuan%20saluran%20pipa%20mampet" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm rounded-lg transition-colors text-center">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span>Hubungi Kami (WhatsApp)</span>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const drawerCloseBtn = document.getElementById('drawer-close-btn');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileBackdrop = document.getElementById('mobile-backdrop');
    const accordionToggles = document.querySelectorAll('.mobile-accordion-toggle');

    function openMobileMenu() {
        if (!mobileDrawer || !mobileBackdrop || !hamburgerBtn) return;
        mobileDrawer.classList.remove('translate-x-full');
        mobileDrawer.classList.add('translate-x-0');
        mobileBackdrop.classList.remove('opacity-0', 'pointer-events-none');
        mobileBackdrop.classList.add('opacity-100', 'pointer-events-auto');
        hamburgerBtn.classList.add('open');
        hamburgerBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileMenu() {
        if (!mobileDrawer || !mobileBackdrop || !hamburgerBtn) return;
        mobileDrawer.classList.remove('translate-x-0');
        mobileDrawer.classList.add('translate-x-full');
        mobileBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
        mobileBackdrop.classList.add('opacity-0', 'pointer-events-none');
        hamburgerBtn.classList.remove('open');
        hamburgerBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
    }

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', function () {
            const isOpen = mobileDrawer.classList.contains('translate-x-0');
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
    }

    if (drawerCloseBtn) {
        drawerCloseBtn.addEventListener('click', closeMobileMenu);
    }

    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', closeMobileMenu);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('translate-x-0')) {
            closeMobileMenu();
        }
    });

    accordionToggles.forEach(toggle => {
        toggle.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const targetContent = document.getElementById(targetId);
            const chevron = this.querySelector('.mobile-chevron');

            if (targetContent) {
                const isOpen = targetContent.classList.contains('open');

                document.querySelectorAll('.mobile-accordion-content').forEach(el => {
                    if (el.id !== targetId) {
                        el.classList.remove('open');
                    }
                });
                document.querySelectorAll('.mobile-chevron').forEach(el => {
                    if (el !== chevron) {
                        el.classList.remove('rotate-180');
                    }
                });

                if (isOpen) {
                    targetContent.classList.remove('open');
                    if (chevron) chevron.classList.remove('rotate-180');
                } else {
                    targetContent.classList.add('open');
                    if (chevron) chevron.classList.add('rotate-180');
                }
            }
        });
    });
});
</script>
