@props([
    'locationName' => 'Wilayah Terkait',
    'whatsappNumber' => '6281385404000'
])

@php
    $cleanWa = preg_replace('/\D+/', '', (string) $whatsappNumber);
    if ($cleanWa === '' || $cleanWa === '6281300000000') {
        $cleanWa = '6281385404000';
    }
@endphp

<section class="py-14 sm:py-20 bg-white border-b border-slate-200" id="sektor-properti">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-14">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-3">
                Spesialisasi Lintas Sektor
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Solusi Saluran Pipa Tersumbat untuk Berbagai Properti di {{ $locationName }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Penanganan mekanis non-destruktif tanpa bongkar untuk hunian residensial, area kuliner, hingga fasilitas komersial skala besar (khusus pelancaran saluran &amp; drainase, bukan sedot WC).
            </p>
        </div>

        {{-- Grid 6 Sektor Bangunan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Sektor 1: Hunian Rumah Tinggal --}}
            <div class="bg-slate-50 rounded-2xl p-6 border-2 border-emerald-600 relative flex flex-col justify-between">
                <div class="absolute -top-3 left-6 bg-emerald-600 text-white text-[10px] font-bold px-3 py-0.5 rounded-full uppercase tracking-wider">
                    Paling Banyak Ditangani
                </div>
                <div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Hunian Rumah Tinggal</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Penanganan wastafel cuci piring, kloset toilet, talang/gutter, dan floor drain kamar mandi tanpa bongkar keramik hunian pribadi Anda.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Wastafel dapur, WC &amp; floor drain</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Bebas kimia korosif soda api</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Garansi pelancaran tuntas 30 hari</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa mampet untuk Rumah Tinggal di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            {{-- Sektor 2: Restoran, Cafe & F&B --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Restoran, Cafe &amp; F&amp;B</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Penanganan lemak beku grease trap dan pembuangan cuci alat dapur agar operasional dapur tetap berjalan tanpa meluap saat jam sibuk.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Hydro-Jetting pengikis lemak pipa</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Jadwal pengerjaan shift malam</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa mampet untuk Restoran/F&B di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            {{-- Sektor 3: Apartemen & Kondominium --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Apartemen &amp; Kondominium</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pembersihan pipa shaft vertikal dan drainase unit hunian bertingkat tanpa risiko kebocoran ke unit di bawahnya.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Kabel spiral fleksibel RIDGID USA</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Metode minim bising &amp; tanpa getar</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa mampet untuk Unit Apartemen di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            {{-- Sektor 4: Ruko Bisnis & Rukan --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Ruko Bisnis &amp; Rukan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Penanganan pipa talang hujan, jalur got tertutup, dan instalasi drainase area tempat usaha serta kantor ruko.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Pelancaran bak kontrol &amp; talang</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Penugasan teknisi cepat area lokal</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa mampet Ruko/Rukan di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            {{-- Sektor 5: Gedung Perkantoran --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Gedung Perkantoran</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Layanan terjadwal untuk jaringan pipa gedung bertingkat dengan kelengkapan SOP K3 resmi &amp; standar keselamatan kerja PT Jawa Jaya Group.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Kepatuhan K3 &amp; APD lengkap</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Kontrak maintenance berkala</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa mampet Gedung Perkantoran di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>

            {{-- Sektor 6: Area Pabrik & Industri --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Area Pabrik &amp; Industri</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pembersihan pipa drainase berdiameter besar menggunakan Hydro-Jetting bertekanan tinggi dengan fasilitas Faktur Pajak PPN 11%.
                    </p>
                    <ul class="mt-4 space-y-1.5 text-xs text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Hydro-Jetting skala industri</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-700 font-bold">+</span> Faktur Pajak PPN 11% e-Faktur</li>
                    </ul>
                </div>
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Halo Rootera, saya butuh penanganan pipa limbah Pabrik/Industri di ' . $locationName) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-6 w-full py-3 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 no-underline">
                    <span>Konsultasi Sektor Ini</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>
        </div>
    </div>
</section>
