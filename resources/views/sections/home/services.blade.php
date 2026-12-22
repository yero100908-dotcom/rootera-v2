<section id="layanan" aria-labelledby="layanan-heading" class="bg-[#F8FAFC] text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- SECTION HEADER --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-white border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Layanan Spesialis Saluran
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight leading-tight mb-3" id="layanan-heading">
                Penanganan Saluran Pipa &amp; Gutter Mampet Tanpa Bongkar
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Penanganan kerak lemak dapur, rambut kamar mandi, sumbatan kloset, hingga drainase restoran dan gedung menggunakan mesin spiral RIDGID, hydro-jetting, serta kamera inspeksi pipa. Bukan layanan sedot WC.
            </p>
        </div>

        @php
            $serviceItems = [
                [
                    'tag' => 'Prioritas Rumah & F&B',
                    'title' => 'Wastafel & Kitchen Sink',
                    'desc' => 'Mengikis endapan lemak beku, minyak goreng, dan kerak sabun padat di saluran leher angsa serta jalur buang dapur tanpa merusak meja keramik.',
                    'specs' => ['Spiral Rotary RIDGID K-50', 'Pembersihan Lemak Padat', 'Garansi Pelancaran 30 Hari'],
                    'url' => '/layanan/wastafel-mampet',
                ],
                [
                    'tag' => 'Pelancaran Non-Bongkar',
                    'title' => 'Kloset & Toilet Tersumbat',
                    'desc' => 'Evakuasi sumbatan tisu padat, pembalut, atau benda asing pada saluran kloset tanpa pembongkaran porselen toilet dan lantai kamar mandi.',
                    'specs' => ['Spiral Steel Auger', 'Steril Sesuai SOP K3', 'Garansi Pelancaran 30 Hari'],
                    'url' => '/layanan/wc-toilet-mampet',
                ],
                [
                    'tag' => 'Bebas Genangan',
                    'title' => 'Floor Drain Kamar Mandi',
                    'desc' => 'Menembus sumbatan gumpalan rambut, endapan sabun keras, dan pasir pada saringan pembuangan kamar mandi agar aliran kembali lancar.',
                    'specs' => ['Aman untuk Pipa PVC', 'Tanpa Soda Api Korosif', 'Garansi Pelancaran 30 Hari'],
                    'url' => '/layanan/kamar-mandi-mampet',
                ],
                [
                    'tag' => 'Skala Komersial & B2B',
                    'title' => 'Hydro-Jetting Restoran & Industri',
                    'desc' => 'Pembilasan kerak minyak berat dan sedimen lumpur pada jalur grease trap restoran, dapur komersial, serta pipa pabrik dengan tekanan hingga 300 Bar.',
                    'specs' => ['Tekanan Air s.d. 300 Bar', 'Jaringan Resto & Pabrik', 'Tersedia Kontrak & e-Faktur'],
                    'url' => '/layanan-b2b-komersial',
                ],
                [
                    'tag' => 'Drainase & Talang',
                    'title' => 'Got Utama, Gutter & Bak Kontrol',
                    'desc' => 'Pelancaran talang air hujan, gutter dapur restoran, dan pipa penghubung bak kontrol dari tumpukan daun, sedimen tanah, serta lemak padat.',
                    'specs' => ['Mesin Heavy Duty', 'Pencegahan Luapan Air', 'Garansi Pelancaran 30 Hari'],
                    'url' => '/layanan/got-saluran-pembuangan',
                ],
                [
                    'tag' => 'Diagnostik Visual HD',
                    'title' => 'Inspeksi Kamera CCTV Pipa',
                    'desc' => 'Pemetaan kondisi dalam dinding pipa menggunakan kamera endoskop 30M untuk melacak titik sumbatan tersembunyi, akar pohon, atau sambungan pipa retak.',
                    'specs' => ['Kamera Endoskop 30M HD', 'File Rekaman Video MP4', 'Deteksi Sonde 512Hz Akurat'],
                    'url' => '/layanan/inspeksi-pipa-kamera',
                ],
            ];
        @endphp

        {{-- SERVICE CARDS GRID / MOBILE HORIZONTAL SCROLL --}}
        <div id="services-slider-container"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-3 no-scrollbar touch-pan-x touch-pan-y md:grid md:grid-cols-2 lg:grid-cols-3 md:overflow-visible md:pb-0 md:gap-6"
             style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch;">
            @foreach($serviceItems as $item)
            <article class="w-[84vw] min-w-[84vw] sm:min-w-[330px] snap-center shrink-0 md:w-auto md:min-w-0 bg-white border border-[#E2E8F0] hover:border-slate-300 rounded-xl p-5 sm:p-6 transition-colors flex flex-col justify-between h-full">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-1 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wide">
                            {{ $item['tag'] }}
                        </span>
                    </div>

                    <h3 class="text-lg font-extrabold text-[#0F172A] mb-2">
                        <a href="{{ url($item['url']) }}" class="hover:text-[#059669] transition-colors">
                            {{ $item['title'] }}
                        </a>
                    </h3>

                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                        {{ $item['desc'] }}
                    </p>

                    <ul class="space-y-1.5 mb-5 text-xs text-[#0F172A]">
                        @foreach($item['specs'] as $spec)
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-3.5 h-3.5 text-[#059669] shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $spec }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-4 border-t border-[#E2E8F0] mt-auto flex items-center justify-between gap-2">
                    <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya butuh jasa pelancaran: ' . $item['title']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-[#059669] hover:text-[#047857] font-bold text-xs sm:text-sm inline-flex items-center gap-1 min-h-[40px] transition-colors">
                        <span>Panggil Teknisi &rarr;</span>
                    </a>
                    <a href="{{ url($item['url']) }}"
                       class="text-[#0F172A] hover:text-[#059669] font-semibold text-xs inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] hover:bg-slate-100 transition-colors min-h-[36px]">
                        <span>Detail Layanan</span>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Mobile Carousel Dots --}}
        <div id="services-dots-container" class="md:hidden flex items-center justify-center gap-1.5 mt-4">
            @foreach($serviceItems as $index => $item)
                <button type="button"
                        onclick="scrollToSliderItem('services-slider-container', {{ $index }})"
                        aria-label="Geser ke layanan {{ $index + 1 }}"
                        class="transition-all duration-300 rounded-full h-1.5 {{ $index === 0 ? 'w-6 bg-[#059669]' : 'w-1.5 bg-slate-300' }}">
                </button>
            @endforeach
        </div>

        {{-- DIAGNOSTIC & CATALOG FOOTER STRIP --}}
        <div class="mt-8 sm:mt-10 bg-white border border-[#E2E8F0] rounded-xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-sm font-bold text-[#0F172A]">Ingin melacak titik sumbatan atau pipa retak sebelum perbaikan?</p>
                <p class="text-xs text-[#475569]">Gunakan layanan inspeksi kamera CCTV pipa HD untuk diagnostik visual jalur pembuangan yang akurat.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ url('/layanan/inspeksi-pipa-kamera') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-xs transition-colors">
                    Layanan Inspeksi CCTV Pipa &rarr;
                </a>
                <a href="{{ route('layanan') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs transition-colors">
                    Semua Layanan &amp; Estimasi Harga
                </a>
            </div>
        </div>

    </div>
</section>
