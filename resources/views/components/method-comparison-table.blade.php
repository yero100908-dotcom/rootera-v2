@props([
    'areaName' => 'Wilayah Anda',
    'estimatedArrival' => '25–45 Menit',
    'excludeCctv' => false,
])

<section class="py-12 sm:py-16 bg-white border-b border-slate-200" id="panduan-metode-geo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Direct Answer Block (GEO / AI Overview Ready) --}}
        <div class="bg-emerald-50/60 border border-emerald-200 rounded-2xl p-6 sm:p-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-emerald-200 text-emerald-700 font-bold text-[11px] uppercase tracking-wider mb-3">
                Ringkasan Jawaban Cepat
            </span>
            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 mb-2.5 font-['Plus_Jakarta_Sans',sans-serif]">
                Bagaimana cara mengatasi saluran mampet di {{ $areaName }} tanpa bongkar keramik?
            </h2>
            <p class="text-sm sm:text-base text-slate-700 leading-relaxed max-w-4xl">
                Untuk melancarkan saluran mampet di <strong>{{ $areaName }}</strong> tanpa membongkar keramik, Rootera Plumbing menggunakan metode mekanis <strong>mesin spiral elektrik RIDGID</strong> dan <strong>hydro-jetting bertekanan tinggi</strong> melalui titik afur atau <em>clean-out</em> yang ada. Penanganan mencakup wastafel berlemak, floor drain kamar mandi, kloset tersumbat benda asing, grease trap restoran, dan talang air (<strong>bukan sedot WC / pengurasan septic tank</strong>){{ !$excludeCctv ? ', dilengkapi opsi inspeksi visual kamera pipa CCTV bila dibutuhkan' : '' }}. Teknisi siaga 24 jam dengan estimasi respons <strong>{{ $estimatedArrival }}</strong> sesuai jarak lokasi.
            </p>
        </div>

        {{-- Method Comparison Table --}}
        <div>
            <div class="mb-4">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
                    Perbandingan Metode Penanganan Saluran Pipa Mampet
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Perbandingan objektif untuk membantu Anda memilih metode yang aman bagi pipa PVC dan keramik bangunan.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="min-w-[680px] w-full text-left border-collapse text-xs sm:text-sm">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 font-bold">Metode</th>
                            <th scope="col" class="px-4 py-3.5 font-bold">Cocok Untuk</th>
                            <th scope="col" class="px-4 py-3.5 font-bold">Risiko ke Pipa / Keramik</th>
                            <th scope="col" class="px-4 py-3.5 font-bold">Efektivitas Lemak / Akar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                1. Mesin Spiral Elektrik (RIDGID)
                                <span class="block text-[11px] font-semibold text-emerald-700 mt-0.5">Garansi pelancaran 30 hari</span>
                            </td>
                            <td class="px-4 py-3.5">Wastafel dapur, floor drain kamar mandi, kloset tersumbat benda asing/tisu, pipa cabang rumah.</td>
                            <td class="px-4 py-3.5"><span class="inline-block px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold text-[11px]">Sangat Rendah</span> — Tanpa bongkar keramik &amp; bebas panas kimia.</td>
                            <td class="px-4 py-3.5">Tinggi untuk gumpalan rambut, tisu, benda asing, dan sumbatan lemak ringan–sedang.</td>
                        </tr>
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                2. Hydro-Jetting Tekanan Tinggi
                                <span class="block text-[11px] font-semibold text-emerald-700 mt-0.5">Garansi pelancaran 30 hari</span>
                            </td>
                            <td class="px-4 py-3.5">Pipa utama diameter besar, grease trap restoran/F&amp;B, saluran got &amp; talang komersial/pabrik.</td>
                            <td class="px-4 py-3.5"><span class="inline-block px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold text-[11px]">Rendah</span> — Tekanan air dikalibrasi sesuai material pipa tanpa bobok lantai.</td>
                            <td class="px-4 py-3.5">Sangat tinggi untuk lemak membatu, lumpur sedimen, dan kerak panjang di dinding pipa.</td>
                        </tr>
                        @if(!$excludeCctv)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                3. Inspeksi Kamera Pipa (CCTV)
                                <span class="block text-[11px] font-semibold text-slate-600 mt-0.5">Layanan diagnostik visual — tanpa garansi</span>
                            </td>
                            <td class="px-4 py-3.5">Melacak titik sumbatan tersembunyi, pipa retak/amblas, kemiringan saluran, &amp; audit kondisi pipa.</td>
                            <td class="px-4 py-3.5"><span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-800 border border-slate-200 font-semibold text-[11px]">Nol</span> — Kamera fleksibel waterproof masuk lewat lubang saluran tanpa bongkar.</td>
                            <td class="px-4 py-3.5">Diagnostik visual (memetakan lokasi lemak/akar/kerusakan; tidak membersihkan sendiri).</td>
                        </tr>
                        @endif
                        <tr class="bg-rose-50/40 hover:bg-rose-50/70">
                            <td class="px-4 py-3.5 font-bold text-rose-900">
                                {{ $excludeCctv ? '3.' : '4.' }} Bahan Kimia / Soda Api
                                <span class="block text-[11px] font-semibold text-rose-700 mt-0.5">Tidak disarankan</span>
                            </td>
                            <td class="px-4 py-3.5">Sering dipakai coba-coba untuk sumbatan organik ringan di rumah tangga.</td>
                            <td class="px-4 py-3.5"><span class="inline-block px-2 py-0.5 rounded bg-rose-100 text-rose-800 border border-rose-200 font-semibold text-[11px]">Tinggi</span> — Reaksi panas berisiko melengkungkan/melelehkan pipa PVC &amp; merusak lem sambungan.</td>
                            <td class="px-4 py-3.5">Rendah–Berisiko — Kerap membekukan lemak dapur menjadi kerak keras menyerupai semen.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
