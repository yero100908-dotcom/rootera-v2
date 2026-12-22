@props([
    'title' => 'Peralatan & Teknologi Modern',
    'subtitle' => 'Kombinasi unit mekanis dan kamera inspeksi berstandar industri untuk pengerjaan bersih tanpa membongkar bangunan.',
    'selectedTools' => null,
    'compact' => false
])

@php
    $dbTechnologies = \App\Models\Technology::where('is_active', true)->orderBy('order_priority')->orderBy('sort_order')->get();

    if ($dbTechnologies->isNotEmpty()) {
        $tools = $dbTechnologies->map(function($tech) {
            $cleanChip = function ($val) {
                if (!$val) return null;
                $stripped = trim(preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', '', (string) $val));
                return str_ireplace('100% Bebas Bahan Kimia', 'Bebas Bahan Kimia', $stripped);
            };
            return [
                'title' => $tech->tool_name,
                'desc'  => $tech->description ?? ($tech->main_advantage ?? 'Peralatan modern pelancar saluran mampet profesional.'),
                'url'   => $tech->image_url,
                'alt'   => $tech->tool_name . ' - Rootera Plumbing',
                'badge' => $tech->badge_text ?? 'ALAT RESMI',
                'chips' => array_filter([$cleanChip($tech->feature_1_value), $cleanChip($tech->feature_2_value), $cleanChip($tech->type_brand)]),
            ];
        });
    } else {
        $mediaService = app(\App\Services\MediaService::class);
        $allToolkit = $mediaService->getToolkitImages();

        $specChips = [
            'ridgid_k50'    => ['Tanpa Bongkar Keramik', 'Putaran High Torque'],
            'cctv_camera'   => ['Endoskopi Waterproof', 'Deteksi Visual HD'],
            'hydro_jetting' => ['Tekanan 250 Bar', 'Bebas Bahan Kimia'],
            'cutter_heads'  => ['Pemotong Kerak & Lemak', 'Spiral Baja Tahan Karat'],
            'rotary_cable'  => ['Tembus P-Trap/S-Trap', 'Jangkauan 30 Meter'],
            'heavy_duty'    => ['Skala Gedung & Pabrik', 'Pipa Diameter 4-12 Inci'],
        ];

        $tools = collect($allToolkit)->map(function($tool, $key) use ($specChips) {
            return [
                'title' => $tool['title'],
                'desc'  => $tool['desc'],
                'url'   => $tool['url'],
                'alt'   => $tool['alt'],
                'badge' => 'ALAT RESMI',
                'chips' => $specChips[$key] ?? [],
            ];
        });
    }
@endphp

<div {{ $attributes->merge(['class' => 'equipment-showcase-section bg-[#FFFFFF] p-4 sm:p-8 rounded-xl border border-[#E2E8F0]']) }}>
    @if($title || $subtitle)
    <div class="max-w-2xl mb-6 sm:mb-8">
        @if($title)
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1.5 tracking-tight">
            {{ $title }}
        </h2>
        @endif
        @if($subtitle)
        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
            {{ $subtitle }}
        </p>
        @endif
    </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @foreach($tools as $tool)
        <div class="bg-[#F8FAFC] rounded-xl border border-[#E2E8F0] hover:border-[#059669] transition-colors overflow-hidden flex flex-col h-full">
            <div class="relative aspect-video sm:aspect-[4/3] bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                <img src="{{ $tool['url'] }}"
                     alt="{{ $tool['alt'] }}"
                     width="800"
                     height="600"
                     class="w-full h-full object-cover"
                     loading="lazy"
                     decoding="async"
                     onerror="this.onerror=null;this.src='{{ asset('assets/TOOLKIT/mesin-rooter-ridgid-k50-spiral-baja.webp') }}';">
                <div class="absolute top-2.5 left-2.5 z-10">
                    <span class="bg-[#0F172A] text-white text-[10px] sm:text-xs font-semibold px-2.5 py-1 rounded uppercase tracking-wide">
                        {{ $tool['badge'] }}
                    </span>
                </div>
            </div>

            <div class="p-4 sm:p-5 flex flex-col flex-grow justify-between bg-[#FFFFFF]">
                <div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-sm sm:text-base font-bold text-[#0F172A] leading-snug mb-1.5 line-clamp-2">
                        {{ $tool['title'] }}
                    </h3>
                    <p class="text-xs text-[#475569] leading-relaxed mb-4 line-clamp-2 sm:line-clamp-3">
                        {{ $tool['desc'] }}
                    </p>
                </div>

                @if(!empty($tool['chips']))
                <div class="pt-3 border-t border-[#E2E8F0] flex flex-wrap gap-1.5 mt-auto">
                    @foreach($tool['chips'] as $chip)
                    <span class="bg-[#F8FAFC] text-[#0F172A] text-[10px] sm:text-xs font-medium px-2.5 py-1 rounded border border-[#E2E8F0]">
                        {{ $chip }}
                    </span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
