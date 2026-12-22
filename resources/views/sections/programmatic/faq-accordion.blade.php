<!-- FAQ Accordion Section -->
@php
    $catH = strtolower((string) (($category->slug ?? '') . ' ' . ($category->name ?? '')));
    $isCctvSvc = str_contains($catH, 'cctv') || str_contains($catH, 'kamera') || str_contains($catH, 'inspeksi');
    $rawFaqWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $faqWa = ($rawFaqWa !== '' && $rawFaqWa !== '6281300000000') ? $rawFaqWa : '6281385404000';
@endphp
<section class="bg-white py-14 sm:py-16 px-4 sm:px-6 lg:px-8 border-b border-slate-200" id="faq-section" itemscope itemtype="https://schema.org/FAQPage">
    <div class="max-w-4xl mx-auto">

        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs uppercase tracking-wider border border-emerald-200 mb-3">
                Bantuan &amp; Jawaban Cepat
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                FAQ Jasa {{ $category->name }} di {{ $district->name ?? $locationShort }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                Pertanyaan yang paling sering diajukan pelanggan sebelum memesan teknisi di <strong>{{ $district->name ?? $locationShort }}</strong>.
            </p>
        </div>

        @php
            $firstLm = (!empty($nearbyLandmarks) && is_array($nearbyLandmarks)) ? $nearbyLandmarks[0] : ($district->name ?? $locationShort);

            $essentialFaqs = [
                [
                    'q' => "Berapa lama estimasi waktu kedatangan teknisi Rootera di " . ($district->name ?? $locationShort) . "?",
                    'a' => "Setelah jadwal dikonfirmasi via WhatsApp 24 Jam, teknisi terdekat dari <strong>" . ($dispatchHub ?? 'Pos Siaga') . "</strong> langsung meluncur ke lokasi Anda dengan estimasi <strong>15–30 Menit</strong> (melayani area " . ($district->name ?? $locationShort) . " hingga kawasan " . $firstLm . ")."
                ],
                [
                    'q' => "Apakah pengerjaan " . strtolower($category->name ?? 'pipa mampet') . " membutuhkan pembongkaran ubin?",
                    'a' => "<strong>Tanpa Bongkar Keramik</strong>. Kami menggunakan mesin standar industri yang aman bagi struktur keramik maupun dinding bangunan di " . ($district->name ?? $locationShort) . "."
                ],
                [
                    'q' => "Apakah armada Rootera menjangkau seluruh kelurahan di " . ($district->name ?? $locationShort) . "?",
                    'a' => "Ya, layanan kami mencakup seluruh area di kawasan <strong>" . ($district->name ?? $locationShort) . "</strong> (" . (!empty($nearbyLandmarks) ? implode(', ', array_slice($nearbyLandmarks, 0, 4)) : $locationShort) . ")."
                ],
                [
                    'q' => "Berapa estimasi biaya jasa " . strtolower($category->name ?? 'saluran mampet') . " di " . ($district->name ?? $locationShort) . "?",
                    'a' => "Tarif transparan <strong>mulai dari Rp 400.000-an</strong>. Biaya pasti diinfokan di awal sebelum pengerjaan dimulai."
                ],
                $isCctvSvc ? [
                    'q' => "Apa hasil laporan dari layanan " . strtolower($category->name ?? 'inspeksi pipa') . " ini?",
                    'a' => "Pelanggan menerima rekaman video HD hasil penelusuran lorong pipa beserta laporan audit titik sumbatan atau kerusakan secara akurat."
                ] : [
                    'q' => "Apakah pengerjaan jasa " . strtolower($category->name ?? 'pipa mampet') . " ini bergaransi resmi?",
                    'a' => "Ya, pekerjaan pelancaran saluran dilengkapi <strong>Garansi Resmi 30 Hari</strong>. Jika saluran kembali mampet dalam masa garansi, teknisi kami kerjakan ulang tanpa biaya tambahan."
                ]
            ];
        @endphp

        <div class="space-y-3">
            @foreach($essentialFaqs as $fIndex => $faqItem)
            <details class="group bg-white border border-slate-200 rounded-xl transition-colors overflow-hidden" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question" {{ $fIndex === 0 ? 'open' : '' }}>
                <summary class="flex items-center justify-between px-4 py-4 sm:px-6 sm:py-5 min-h-[52px] font-bold text-slate-900 text-sm sm:text-base cursor-pointer list-none select-none group-open:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-3 sm:gap-4 pr-2">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full shrink-0 flex items-center justify-center font-bold text-xs group-open:bg-emerald-600 group-open:text-white bg-emerald-50 text-emerald-700 border border-emerald-200">
                            0{{ $fIndex + 1 }}
                        </span>
                        <span itemprop="name" class="leading-snug font-['Plus_Jakarta_Sans',sans-serif]">{{ $faqItem['q'] }}</span>
                    </div>
                    <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 transition-transform duration-200 group-open:rotate-180 border border-slate-200 text-xs">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </span>
                </summary>
                <div class="px-4 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3.5 bg-white" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                    <p itemprop="text" class="m-0">
                        {!! $faqItem['a'] !!}
                    </p>
                </div>
            </details>
            @endforeach
        </div>

        <div class="mt-10 bg-slate-900 text-white rounded-xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 border border-slate-800">
            <div class="text-center md:text-left">
                <span class="inline-block text-xs font-bold text-emerald-400 uppercase tracking-wider bg-slate-800 px-3 py-1 rounded-full border border-slate-700 mb-2">Konsultasi Gratis 24 Jam</span>
                <h3 class="text-base sm:text-xl font-extrabold text-white font-['Plus_Jakarta_Sans',sans-serif]">
                    Masih punya pertanyaan lain seputar kondisi pipa Anda di {{ $district->name ?? $locationShort }}?
                </h3>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Tim teknisi &amp; CS kami siap memberikan analisis &amp; estimasi biaya gratis secara langsung via WhatsApp.
                </p>
            </div>
            <a href="https://wa.me/{{ $faqWa }}?text={{ urlencode('Halo Rootera, saya ada pertanyaan seputar kondisi pipa mampet di area ' . ($district->name ?? $locationShort)) }}"
               target="_blank" rel="noopener"
               class="shrink-0 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-lg transition-colors min-h-[44px]">
                <span>Tanya Teknisi Langsung via WhatsApp &rarr;</span>
            </a>
        </div>

    </div>
</section>
