{{-- Technical Context & Category Specific Solution Section --}}
@php
    $rawTechWa = preg_replace('/[^0-9]/', '', (string) ($city->whatsapp_number ?? ''));
    $techWa = ($rawTechWa !== '' && $rawTechWa !== '6281300000000') ? $rawTechWa : '6281385404000';
@endphp
<section class="py-12 sm:py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-2.5">
                Analisis Teknis &amp; Solusi Spesifik {{ $locationShort }}
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
                Penyebab &amp; Metodologi Penanganan {{ $category->name }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Pahami faktor utama penyebab penyumbatan dan bagaimana teknisi Rootera melancarkan saluran di <strong class="text-slate-900">{{ $locationName }}</strong> tanpa merusak lantai.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

            <!-- Left Card: Akar Penyebab Mampet -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center font-bold text-xs shrink-0">
                            01
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">3 Akar Utama Penyumbatan</h3>
                            <p class="text-xs text-slate-600 font-medium">Berdasarkan temuan data lapangan teknisi di area {{ $locationShort }}</p>
                        </div>
                    </div>

                    <ul class="space-y-3.5">
                        @if(isset($technicalContext['problem_causes']) && is_array($technicalContext['problem_causes']))
                            @foreach($technicalContext['problem_causes'] as $cause)
                            <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                                <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-900 font-bold flex items-center justify-center text-[11px] shrink-0 mt-0.5">&bull;</span>
                                <span class="leading-relaxed">{!! $cause !!}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                @if(isset($technicalContext['risk_warning']))
                <div class="mt-6 pt-4 border-t border-slate-200 bg-white p-4 rounded-lg border border-slate-200">
                    <p class="text-xs text-slate-700 leading-relaxed">
                        <strong class="text-amber-800">Peringatan Risiko:</strong> {{ $technicalContext['risk_warning'] }}
                    </p>
                </div>
                @endif
            </div>

            <!-- Right Card: Metodologi & Alat -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">
                            02
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Metodologi &amp; Alat Pelancar</h3>
                            <p class="text-xs text-slate-600 font-medium">Standard Operating Procedure (SOP) Sanitasi Rootera</p>
                        </div>
                    </div>

                    <ul class="space-y-3.5">
                        @if(isset($technicalContext['methodology']) && is_array($technicalContext['methodology']))
                            @foreach($technicalContext['methodology'] as $method)
                            <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="leading-relaxed">{!! $method !!}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                @if(isset($technicalContext['preventative_tip']))
                <div class="mt-6 pt-4 border-t border-slate-200 bg-white p-4 rounded-lg border border-slate-200">
                    <p class="text-xs text-slate-700 leading-relaxed">
                        <strong class="text-emerald-700">Tips Perawatan:</strong> {{ $technicalContext['preventative_tip'] }}
                    </p>
                </div>
                @endif
            </div>

        </div>

        <div class="mt-8 bg-slate-900 text-white rounded-xl p-5 sm:p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border border-slate-800">
            <div class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-4xl">
                {!! $areaTechnicalIntro ?? "Layanan pelancaran pipa mampet profesional untuk kawasan <strong>{$locationName}</strong> di bawah PT Jawa Jaya Group tanpa bongkar keramik." !!}
            </div>
            <a href="https://wa.me/{{ $techWa }}?text={{ urlencode('Halo Rootera, saya butuh konsultasi teknis ' . $category->name . ' di area ' . $locationName) }}"
               target="_blank" rel="noopener"
               class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition-colors">
                <span>Konsultasi Teknis Gratis &rarr;</span>
            </a>
        </div>

    </div>
</section>
