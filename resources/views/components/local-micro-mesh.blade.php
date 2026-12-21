{{-- Dynamic Local Micro-Coverage & Kelurahan Mesh Component --}}
@props([
    'locationShort'   => 'Wilayah',
    'locationName'    => 'Wilayah Terkait',
    'estimatedArrival'=> 'Teknisi Siaga Hari Ini',
    'dispatchHub'     => 'Pos Hub Armada Utama',
    'landmarks'       => [],
    'districtName'    => '',
    'whatsappNumber'  => '6281385404000',
])

@if(!empty($landmarks) && is_array($landmarks))
@php
    $displayDistrict = $districtName ?: $locationShort;
    $cleanWa         = preg_replace('/\D+/', '', (string) $whatsappNumber);
    if ($cleanWa === '' || $cleanWa === '6281300000000') {
        $cleanWa = '6281385404000';
    }
    $waBase = 'https://wa.me/' . $cleanWa;
@endphp

<section class="bg-slate-50 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">

        {{-- Section Header --}}
        <div class="text-center max-w-2xl mx-auto mb-9 md:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-widest mb-3">
                Jangkauan Mikro Kelurahan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Cakupan Kelurahan &amp; Titik Layanan di {{ $displayDistrict }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed max-w-xl mx-auto">
                Armada teknisi Rootera disiagakan di pos terdekat (<strong class="text-slate-900">{{ $dispatchHub }}</strong>), siap meluncur menangani saluran pipa &amp; drainase mampet tanpa bongkar ke seluruh area berikut:
            </p>
        </div>

        {{-- Kelurahan Card Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($landmarks as $lm)
            @php
                $waText = urlencode('Halo Rootera, saya butuh teknisi saluran pipa mampet di Kelurahan ' . $lm . ', ' . $displayDistrict . '. Apakah teknisi bisa meluncur hari ini?');
            @endphp
            <a href="{{ $waBase }}?text={{ $waText }}"
               target="_blank"
               rel="noopener noreferrer"
               class="group flex flex-col bg-white border border-slate-200 hover:border-emerald-600 rounded-xl p-3.5 sm:p-4 transition-colors text-left no-underline">

                {{-- Static active indicator --}}
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">Siaga Aktif</span>
                </div>

                {{-- Village Name --}}
                <div class="font-bold text-slate-900 group-hover:text-emerald-700 text-sm sm:text-base leading-snug transition-colors line-clamp-2">
                    {{ $lm }}
                </div>

                {{-- Micro CTA --}}
                <div class="mt-2.5 text-[11px] font-bold text-slate-500 group-hover:text-emerald-700 transition-colors flex items-center gap-1">
                    <span>Siaga Meluncur</span>
                    <span aria-hidden="true">-&gt;</span>
                </div>

            </a>
            @endforeach
        </div>

        {{-- Callout Jaminan Cakupan Penuh --}}
        <div class="mt-7 md:mt-9 bg-white border border-slate-200 rounded-xl px-5 sm:px-6 py-4 flex items-start sm:items-center gap-3">
            <svg class="w-5 h-5 text-emerald-700 shrink-0 mt-0.5 sm:mt-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                <strong class="text-slate-900">Rumah atau ruko Anda berada di luar titik kelurahan di atas?</strong>
                Seluruh area <strong class="text-slate-900">{{ $displayDistrict }}</strong> dan sekitarnya tetap kami jangkau tanpa biaya survei tambahan.
            </p>
        </div>

    </div>
</section>
@endif
