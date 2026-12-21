<!-- B2B & Commercial Services Compact Strip Banner -->
@php
    $rawB2bWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $b2bWa = ($rawB2bWa !== '' && $rawB2bWa !== '6281300000000') ? $rawB2bWa : '6281385404000';
@endphp
<section class="py-10 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200">
    <div class="bg-slate-900 text-white rounded-xl mx-auto max-w-7xl p-6 sm:p-8 border border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">

        <div class="flex items-center gap-4 text-white">
            <div class="w-11 h-11 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 font-bold text-xs shrink-0">
                B2B
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-1">Layanan Komersial &amp; Industri</div>
                <p class="text-sm text-slate-200 font-medium leading-snug">
                    Melayani <strong class="text-white">Residensial &amp; Fasilitas Bisnis</strong> (Restoran, Ruko, Kantor, Hotel, dan Pabrik).
                    <span class="text-slate-400 block sm:inline mt-0.5 sm:mt-0">Tersedia SPK resmi &amp; Faktur Pajak perusahaan (PT Jawa Jaya Group).</span>
                </p>
            </div>
        </div>

        <a href="https://wa.me/{{ $b2bWa }}?text={{ urlencode('Halo Rootera B2B, saya ingin konsultasi layanan plumbing komersial di ' . $locationName) }}"
           target="_blank" rel="noopener"
           class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition-colors whitespace-nowrap">
            Konsultasi B2B
        </a>

    </div>
</section>
