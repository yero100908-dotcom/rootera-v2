<section id="keunggulan" aria-labelledby="why-heading" class="bg-white text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- SECTION HEADER --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Standar Kerja Lapangan
            </span>
            <h2 id="why-heading" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] leading-tight tracking-tight mb-3">
                Protokol Mekanis &amp; Keselamatan Kerja Rootera Plumbing
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Seluruh teknisi PT Jawa Jaya Group bekerja dengan metode mekanis non-destruktif agar struktur keramik, beton, dan instalasi pipa properti Anda tetap utuh.
            </p>
        </div>

        @php
            $reasons = [
                [
                    'number' => '01',
                    'title'  => 'Tanpa Bongkar Keramik',
                    'desc'   => 'Mesin Spiral Rotary Cable RIDGID menjangkau belokan pipa dan mengikis lemak beku dari dalam saluran tanpa membobok ubin kamar mandi atau dapur.',
                ],
                [
                    'number' => '02',
                    'title'  => 'Diagnostik Kamera CCTV 30M',
                    'desc'   => 'Untuk jalur pipa kompleks, kamera endoskop waterproof menampilkan kondisi dinding dalam pipa dan posisi sumbatan secara langsung di monitor.',
                ],
                [
                    'number' => '03',
                    'title'  => 'Garansi Pelancaran 30 Hari',
                    'desc'   => 'Setiap pengerjaan pelancaran saluran mampet dilengkapi garansi tertulis 30 hari. Jika titik saluran yang sama mampet kembali, kami tangani ulang tanpa biaya jasa.',
                ],
                [
                    'number' => '04',
                    'title'  => 'Bebas Kimia Korosif & SOP K3',
                    'desc'   => 'Kami tidak menggunakan soda api atau asam keras yang dapat melunakkan pipa PVC. Teknisi wajib mengenakan APD K3 lengkap serta membersihkan area pascakerja.',
                ],
            ];
        @endphp

        {{-- 4 PILLARS GRID / MOBILE HORIZONTAL SCROLL --}}
        <div id="whyus-slider-container"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-3 no-scrollbar touch-pan-x touch-pan-y sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:overflow-visible sm:pb-0 sm:gap-5"
             style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch;">
            @foreach($reasons as $r)
            <div class="w-[82vw] min-w-[82vw] sm:min-w-0 snap-center shrink-0 sm:w-auto bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 sm:p-6 flex flex-col justify-between h-full">
                <div>
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#E2E8F0]">
                        <span class="font-mono text-sm font-bold text-[#059669]">{{ $r['number'] }}</span>
                        <span class="text-[11px] font-semibold text-[#475569]">SOP Rootera</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-[#0F172A] mb-2">
                        {{ $r['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        {{ $r['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Mobile Carousel Dots --}}
        <div id="whyus-dots-container" class="sm:hidden flex items-center justify-center gap-1.5 mt-4">
            @foreach($reasons as $index => $r)
                <button type="button"
                        onclick="scrollToSliderItem('whyus-slider-container', {{ $index }})"
                        aria-label="Geser ke standar kerja {{ $index + 1 }}"
                        class="transition-all duration-300 rounded-full h-1.5 {{ $index === 0 ? 'w-6 bg-[#059669]' : 'w-1.5 bg-slate-300' }}">
                </button>
            @endforeach
        </div>

    </div>
</section>
