{{-- Transparansi Tarif & Estimasi Biaya Darurat Section --}}
@php
    $catH = strtolower((string) (($category->slug ?? '') . ' ' . ($category->name ?? '')));
    $isCctvPrice = str_contains($catH, 'cctv') || str_contains($catH, 'kamera') || str_contains($catH, 'inspeksi');
    $rawPriceWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $priceWa = ($rawPriceWa !== '' && $rawPriceWa !== '6281300000000') ? $rawPriceWa : '6281385404000';
@endphp

<section class="bg-white border-b border-slate-200 py-14 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-3">
                Transparansi Biaya Rootera
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Estimasi Biaya Jasa Saluran Pipa Mampet di {{ $district->name ?? $locationShort }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Biaya transparan di awal tanpa biaya tersembunyi (<strong class="text-slate-900">No Fix, No Fee</strong> untuk pelancaran saluran).
            </p>
        </div>

        <div class="flex lg:grid lg:grid-cols-4 overflow-x-auto lg:overflow-visible snap-x snap-mandatory gap-4 pb-4 lg:pb-0 -mx-4 px-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:px-0">

            @php
                $pricingCards = [
                    [
                        'code' => '01',
                        'badge' => 'Paling Populer',
                        'title' => 'Wastafel & Cuci Piring',
                        'sub' => 'Pelancaran bak cuci berlemak beku',
                        'bullets' => ['Mesin Rotary Spiral Flexible', 'Pengikisan Lemak & Sisa Sabun', $isCctvPrice ? 'Inspeksi Jalur Pipa Dapur' : 'Garansi Pengerjaan 30 Hari'],
                        'waText' => 'Wastafel / Bak Cuci Piring',
                    ],
                    [
                        'code' => '02',
                        'badge' => 'Rekomendasi',
                        'title' => 'Floor Drain Kamar Mandi',
                        'sub' => 'Pembersihan rontokan rambut & sabun',
                        'bullets' => ['Mesin Rotary Spiral Flexible', 'Pembersihan Rambut & Kerak Sabun', $isCctvPrice ? 'Pengecekan Afur Kamar Mandi' : 'Garansi Pengerjaan 30 Hari'],
                        'waText' => 'Floor Drain Kamar Mandi',
                    ],
                    [
                        'code' => '03',
                        'badge' => null,
                        'title' => 'Kloset Duduk / Jongkok',
                        'sub' => 'Pelancaran WC meluap (bukan sedot WC)',
                        'bullets' => ['Penanganan WC Meluap 24 Jam', 'Tanpa Pembongkaran Kloset', $isCctvPrice ? 'Cek Leher Angsa Kloset' : 'Garansi Pengerjaan 30 Hari'],
                        'waText' => 'Kloset / WC Tersumbat',
                    ],
                    [
                        'code' => '04',
                        'badge' => null,
                        'title' => 'Pipa Utama / Got / Talang',
                        'sub' => 'Pelancaran pipa pembuangan utama',
                        'bullets' => ['Mesin Rigid Spiral Jangkauan Panjang', 'Pembersihan Endapan Pasir & Lumpur', $isCctvPrice ? 'Cek Jalur Pipa Induk' : 'Garansi Pengerjaan 30 Hari'],
                        'waText' => 'Pipa Utama / Got / Talang',
                    ],
                ];
            @endphp

            @foreach($pricingCards as $card)
            <div class="w-[82vw] sm:w-[55vw] lg:w-auto shrink-0 lg:shrink snap-center bg-white rounded-xl border border-slate-200 p-5 hover:border-emerald-600 transition-colors flex flex-col justify-between relative">
                @if($card['badge'])
                <span class="absolute top-3 right-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                    {{ $card['badge'] }}
                </span>
                @endif
                <div>
                    <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-slate-900 font-bold text-xs flex items-center justify-center mb-4">
                        {{ $card['code'] }}
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">{{ $card['title'] }}</h3>
                    <p class="text-xs text-slate-500 mb-3">{{ $card['sub'] }}</p>
                    <div class="mb-4 pb-4 border-b border-slate-100">
                        <span class="text-xs text-slate-500 font-medium block">Estimasi Tarif:</span>
                        <span class="text-xl font-extrabold text-emerald-700">Mulai Rp 400rb</span>
                    </div>
                    <ul class="space-y-2 text-xs text-slate-600 mb-5">
                        @foreach($card['bullets'] as $b)
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>{{ $b }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <a href="https://wa.me/{{ $priceWa }}?text={{ urlencode('Halo Rootera, saya ingin pesan penanganan ' . $card['waText'] . ' di area ' . ($district->name ?? $locationShort) . '. Berapa estimasi totalnya?') }}"
                   target="_blank" rel="noopener"
                   class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs py-3 px-4 rounded-lg text-center transition-colors flex items-center justify-center gap-2">
                    <span>Pesan Jasa Ini</span><span>&rarr;</span>
                </a>
            </div>
            @endforeach

        </div>

        <div class="lg:hidden flex items-center justify-center gap-1.5 text-slate-500 text-xs mt-3 select-none">
            <span>&larr;</span><span>Geser untuk melihat semua paket harga</span><span>&rarr;</span>
        </div>

        <div class="mt-8 text-center text-xs sm:text-sm text-slate-700 font-medium bg-slate-50 p-4 rounded-xl border border-slate-200 max-w-2xl mx-auto flex items-center justify-center gap-2 flex-wrap">
            <span>Biaya transparan di awal</span>
            <span>&bull;</span>
            <span>Tuntas Baru Bayar</span>
            @if(!$isCctvPrice)
            <span>&bull;</span>
            <span>Garansi resmi 30 hari</span>
            @endif
        </div>

        <div class="mt-7 bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1.5 text-xs md:text-sm text-slate-700">
                <div class="font-medium">
                    Biaya akhir disesuaikan tingkat kesulitan sumbatan di lapangan setelah cek awal teknisi.
                </div>
                @if(!$isCctvPrice)
                <div class="font-medium text-emerald-800">
                    Garansi pengerjaan ulang gratis jika saluran kembali mampet dalam masa garansi 30 hari.
                </div>
                @endif
            </div>
            <a href="{{ route('diagnostic.index') }}"
               class="inline-flex items-center gap-1.5 text-xs md:text-sm font-bold text-emerald-700 hover:text-emerald-800 hover:underline shrink-0">
                <span>Simulasi Diagnostik Interaktif &rarr;</span>
            </a>
        </div>

    </div>
</section>
