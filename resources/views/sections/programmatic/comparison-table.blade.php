{{-- Comparison Section: Rootera vs Metode Konvensional --}}
@php
    $catH = strtolower((string) (($category->slug ?? '') . ' ' . ($category->name ?? '')));
    $isCctvCmp = str_contains($catH, 'cctv') || str_contains($catH, 'kamera') || str_contains($catH, 'inspeksi');
    $rawCmpWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $cmpWa = ($rawCmpWa !== '' && $rawCmpWa !== '6281300000000') ? $rawCmpWa : '6281385404000';
@endphp
<section class="bg-white py-14 md:py-16 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
    <div class="max-w-5xl mx-auto">

        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-slate-900 text-emerald-400 font-bold text-xs uppercase tracking-wider mb-3">
                Komparasi Solusi
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Mengapa Memilih Rootera Dibanding Metode Tradisional?
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Bandingkan perbedaan pengerjaan modern tanpa bongkar kami dengan metode konvensional atau penggunaan bahan kimia berisiko.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">

            {{-- CARD LEFT: Rootera --}}
            <div class="flex flex-col rounded-xl border border-emerald-600 bg-white overflow-hidden">

                <div class="bg-emerald-600 px-6 py-5">
                    <span class="inline-block bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full mb-2">
                        Standar Modern PT Jawa Jaya Group
                    </span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                        Rootera Plumbing
                    </h3>
                    <p class="text-emerald-100 text-xs font-medium mt-0.5">Divisi Plumbing PT Jawa Jaya Group</p>
                </div>

                <div class="flex-1 px-6 py-5 space-y-4">
                    @php
                        $rootera = [
                            ['label' => 'Metode Pengerjaan',     'value' => 'Mesin Rooter Spiral Flexible (Tanpa Bongkar Lantai)'],
                            ['label' => 'Keamanan Pipa',         'value' => '0% Risiko Kerusakan (Pipa PVC & sambungan lem aman terjaga)'],
                            ['label' => 'Efektivitas Kerak Lemak','value' => 'Hancur bersih 100% hingga dinding pipa, bukan sekadar dilubangi'],
                            ['label' => 'Waktu Penanganan',      'value' => '30 hingga 60 Menit tuntas, aktivitas tidak terganggu'],
                            ['label' => $isCctvCmp ? 'Keluaran Diagnostik' : 'Garansi Pekerjaan', 'value' => $isCctvCmp ? 'Rekaman video HD & laporan audit lokasi sumbatan presisi' : 'Garansi Pelancaran 30 Hari. Pengerjaan ulang gratis jika mampet lagi'],
                            ['label' => 'Legalitas & Faktur',    'value' => 'Resmi PT Jawa Jaya Group + Invoice & Faktur Pajak tersedia'],
                        ];
                    @endphp

                    @foreach($rootera as $row)
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 w-5 h-5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 mb-0.5">{{ $row['label'] }}</div>
                            <div class="text-sm font-semibold text-slate-800 leading-snug">{{ $row['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="px-6 pb-6">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-3 flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-800">Layanan Terverifikasi</span>
                        <span class="text-xs text-emerald-700 font-semibold">Buka 24 Jam</span>
                    </div>
                </div>
            </div>

            {{-- CARD RIGHT: Konvensional --}}
            <div class="flex flex-col rounded-xl border border-slate-200 bg-slate-50 overflow-hidden">

                <div class="bg-slate-800 px-6 py-5">
                    <span class="inline-block bg-slate-700 text-slate-200 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full mb-2">
                        Berisiko &amp; Tidak Terjamin
                    </span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                        Tukang Konvensional
                    </h3>
                    <p class="text-slate-400 text-xs font-medium mt-0.5">Soda Api / Bongkar Keramik</p>
                </div>

                <div class="flex-1 px-6 py-5 space-y-4">
                    @php
                        $konvensional = [
                            ['label' => 'Metode Pengerjaan',     'value' => 'Bongkar ubin/keramik lantai atau tuang soda api panas beracun'],
                            ['label' => 'Keamanan Pipa',         'value' => 'Risiko tinggi. Pipa PVC melengkung & sambungan lem meleleh'],
                            ['label' => 'Efektivitas Kerak Lemak','value' => 'Hanya melubangi sumbatan sesaat. Cepat mampet kembali'],
                            ['label' => 'Waktu Penanganan',      'value' => '1 hingga 3 hari pengerjaan yang merepotkan & mengotori rumah'],
                            ['label' => 'Jaminan Pekerjaan',     'value' => 'Tanpa standar garansi tertulis. Risiko ditanggung pemilik rumah'],
                            ['label' => 'Legalitas & Faktur',    'value' => 'Perorangan / tanpa legalitas formal, tidak ada invoice resmi'],
                        ];
                    @endphp

                    @foreach($konvensional as $row)
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 w-5 h-5 rounded-full bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-0.5">{{ $row['label'] }}</div>
                            <div class="text-sm font-semibold text-slate-600 leading-snug">{{ $row['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="px-6 pb-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                        <span class="text-xs font-semibold text-red-700">Potensi biaya renovasi keramik Rp 500rb hingga Rp 3jt+</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-8 bg-slate-900 rounded-xl px-6 sm:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-5 text-center sm:text-left border border-slate-800">
            <div>
                <p class="text-white font-bold text-base sm:text-lg leading-snug">
                    Hindari biaya renovasi keramik ratusan ribu rupiah.
                </p>
                <p class="text-slate-300 text-sm mt-1">
                    {{ $isCctvCmp ? 'Pilih pemeriksaan visual kamera pipa presisi tanpa membongkar bangunan.' : 'Pilih penanganan modern tanpa bongkar hari ini, bergaransi resmi 30 hari.' }}
                </p>
            </div>
            <a href="https://wa.me/{{ $cmpWa }}?text={{ urlencode('Halo Rootera, saya ingin jasa ' . $category->name . ' tanpa bongkar di ' . $locationName . '. Berapa estimasi biayanya?') }}"
               target="_blank" rel="noopener"
               class="shrink-0 inline-flex items-center gap-2 px-6 py-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition-colors whitespace-nowrap">
                <span>Pilih Metode Modern &rarr;</span>
            </a>
        </div>

    </div>
</section>
