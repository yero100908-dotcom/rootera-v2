{{-- Standar Layanan Rootera --}}
@php
    $catH = strtolower((string) (($category->slug ?? '') . ' ' . ($category->name ?? '')));
    $isCctvVp = str_contains($catH, 'cctv') || str_contains($catH, 'kamera') || str_contains($catH, 'inspeksi');
@endphp

<section class="bg-slate-50 py-12 sm:py-16 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-2.5 border border-emerald-200">
                Standar Layanan Rootera
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Mengapa Pilihan Utama di {{ $locationShort }}?
            </h2>
            @if(isset($guaranteeCallout) && !$isCctvVp)
                <p class="text-xs sm:text-sm font-semibold text-slate-700 bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-lg mt-3 leading-relaxed max-w-2xl mx-auto text-center">{!! $guaranteeCallout !!}</p>
            @elseif(isset($areaTechnicalIntro))
                <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed max-w-3xl mx-auto text-center">{!! $areaTechnicalIntro !!}</p>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5">

            {{-- Card 1 --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-xs sm:text-base mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        100% Non-Bongkar Keramik
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Penanganan mekanis kabel spiral fleksibel menembus belokan pipa P-Trap tanpa membongkar lantai ubin atau merusak dinding.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-emerald-700 uppercase tracking-wider">Tanpa Merusak Ubin</span>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-900 border border-slate-200 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                    </div>
                    @if(!$isCctvVp)
                    <h3 class="font-extrabold text-slate-900 text-xs sm:text-base mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Garansi Tuntas 30 Hari
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Jaminan 30 hari kalender untuk pelancaran saluran. Jika mampet ulang pada titik sama, teknisi kerjakan ulang gratis.
                    </p>
                    @else
                    <h3 class="font-extrabold text-slate-900 text-xs sm:text-base mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Laporan Visual &amp; Video HD
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Hasil rekaman kamera pipeline 1080p dan pemetaan titik sumbatan/retak diserahkan transparan kepada pelanggan.
                    </p>
                    @endif
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-900 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-900 uppercase tracking-wider">
                        {{ $isCctvVp ? 'Diagnostik Presisi' : 'Garansi Resmi 30 Hari' }}
                    </span>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-xs sm:text-base mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        Respon Cepat 20&ndash;35 Menit
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Armada posko siaga terdekat di wilayah {{ $locationShort }} bergerak cepat untuk penanganan darurat 24 jam nonstop.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-amber-700 uppercase tracking-wider">Armada Siaga 24 Jam</span>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.4 19 2c1 2 2 4.1 2 7 0 4.4-3.6 8-8 8-1.2 0-2.3-.3-3.3-.9L11 20z"></path>
                            <path d="M12 10a6 6 0 0 0-4 5"></path>
                        </svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-xs sm:text-base mb-1.5 font-['Plus_Jakarta_Sans',sans-serif] leading-snug">
                        0% Kimia (Bebas Soda Api)
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Metode mekanis ramah lingkungan tanpa bahan kimia korosif yang merusak sambungan pipa PVC.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-emerald-700 uppercase tracking-wider">100% Aman Untuk Pipa</span>
                </div>
            </div>

        </div>

    </div>
</section>
