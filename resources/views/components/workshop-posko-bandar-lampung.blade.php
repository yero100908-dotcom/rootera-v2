@props([
    'city' => null,
    'district' => null
])

<?php
$cityName = (isset($city) && is_object($city)) ? ($city->name ?? 'Bandar Lampung') : 'Bandar Lampung';
$districtName = (isset($district) && is_object($district)) ? $district->name : null;
$lat = -5.388639;
$lng = 105.265417;
$mapsNavUrl = "https://www.google.com/maps?q={$lat},{$lng}";
$rawWa = (isset($city) && is_object($city) && !empty($city->whatsapp_number)) ? preg_replace('/\D+/', '', (string) $city->whatsapp_number) : '6281385404000';
$waPhone = ($rawWa === '' || $rawWa === '6281300000000') ? '6281385404000' : $rawWa;
?>

<section class="py-12 sm:py-16 bg-slate-900 text-white border-t-4 border-emerald-600 my-8 rounded-2xl mx-4 sm:mx-6 lg:mx-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            {{-- Left Column: NAP Details --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-emerald-600/20 border border-emerald-500/40 text-emerald-300 px-3.5 py-1 rounded-full text-xs font-bold mb-4">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>WORKSHOP &amp; POSKO OPERASIONAL RESMI BANDAR LAMPUNG</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                    Rootera Plumbing Bandar Lampung (PT Jawa Jaya Group)
                </h2>

                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed mb-6">
                    Pusat komando teknisi armada siaga 24 jam untuk melayani pelancaran saluran pipa &amp; drainase mampet tanpa bongkar (bukan sedot WC) di seluruh wilayah {{ $districtName ? "Kecamatan {$districtName}, " : "" }}Kota Bandar Lampung &amp; Provinsi Lampung.
                </p>

                {{-- NAP Info Cards --}}
                <div class="space-y-3.5 mb-8">
                    {{-- Alamat Fisik --}}
                    <div class="flex items-start gap-3 bg-slate-800 border border-slate-700 p-3.5 rounded-xl">
                        <div class="w-9 h-9 rounded-lg bg-emerald-600/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Alamat Fisik Resmi / Workshop</div>
                            <div class="text-xs sm:text-sm font-semibold text-white mt-0.5">
                                Jl. Danau Towuti, Surabaya, Kec. Kedaton No 9, Kota Bandar Lampung, Lampung 35148
                            </div>
                        </div>
                    </div>

                    {{-- Koordinat GPS & Jam Operasional --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex items-start gap-3 bg-slate-800 border border-slate-700 p-3.5 rounded-xl">
                            <div class="w-9 h-9 rounded-lg bg-slate-700 text-slate-200 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Koordinat GPS Presisi</div>
                                <div class="text-xs font-mono font-semibold text-emerald-300 mt-0.5">
                                    -5.388639, 105.265417
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 bg-slate-800 border border-slate-700 p-3.5 rounded-xl">
                            <div class="w-9 h-9 rounded-lg bg-slate-700 text-amber-300 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jam Operasional &amp; SLA</div>
                                <div class="text-xs font-semibold text-amber-300 mt-0.5">
                                    Buka 24 Jam • Respon 20-35 Mnt
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ $mapsNavUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl transition-colors no-underline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        <span>Petunjuk Arah Google Maps</span>
                    </a>

                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Halo Rootera Plumbing Bandar Lampung, saya mau panggil teknisi ke lokasi saya.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 font-bold text-xs sm:text-sm px-5 py-3 rounded-xl transition-colors no-underline">
                        <span>Panggil CS Bandar Lampung (24 Jam)</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: Interactive Embedded Google Maps --}}
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-slate-700 h-[320px] sm:h-[360px] relative">
                    <iframe
                        src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=16&output=embed"
                        class="w-full h-full border-0"
                        loading="lazy"
                        allowfullscreen=""
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Google Maps Lokasi Workshop Rootera Plumbing Bandar Lampung">
                    </iframe>
                    <div class="absolute bottom-3 left-3 bg-slate-900 border border-slate-700 px-3 py-1.5 rounded-lg text-[11px] font-semibold text-emerald-300">
                        Pin Point: Jl. Danau Towuti No. 9, Kedaton
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
