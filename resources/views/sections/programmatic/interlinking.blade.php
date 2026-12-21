{{-- Smart Interlinking Hub (Service Matrix, District Mesh with ETA, & B2B Cross-Link) --}}
@include('components.smart-interlinking', [
    'category'        => $category,
    'city'            => $city,
    'district'        => $district,
    'siblingDistricts'=> $siblingDistricts ?? collect(),
    'allCategories'   => $allCategories ?? collect(),
    'locationShort'   => $locationShort
])

{{-- Clickable Local Tag Cloud --}}
@php
    $isSumselInterlink = is_object($city) && (
        in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'))
    );
    $localTags = [
        "Jasa Pipa Mampet {$locationShort}",
        "Tukang Saluran Mampet {$locationShort}",
        "Pelancar Wastafel Berlemak {$locationShort}",
        "Ahli Floor Drain Kamar Mandi {$locationShort}",
        "Kloset WC Meluap 24 Jam {$locationShort}",
        "Service Got & Talang Hujan {$locationShort}",
        "Emergency Plumber {$locationShort}",
        "Hydro Jetting Industri {$locationShort}",
        "Pelancaran Pipa Tersumbat Tanpa Bongkar {$locationShort}"
    ];
    if (!$isSumselInterlink) {
        $localTags[] = "Inspeksi Pipa Kamera CCTV {$locationShort}";
    }
@endphp
<div class="bg-white border-t border-slate-200 px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-7xl mx-auto">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Kata Kunci Pencarian Lokal di {{ $locationShort }}</p>
        <div class="flex flex-wrap gap-2">
            @foreach($localTags as $tag)
                <a href="{{ url('/solusi/' . \Illuminate\Support\Str::slug($tag) . ($city ? '/' . $city->slug : '')) }}"
                   class="inline-block bg-slate-50 border border-slate-200 hover:border-emerald-600 hover:text-emerald-700 text-slate-700 px-3 py-1 rounded-full text-xs font-semibold transition-colors">
                    #{{ $tag }}
                </a>
            @endforeach
        </div>
    </div>
</div>
