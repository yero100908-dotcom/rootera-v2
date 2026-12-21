<section id="faq-section" class="bg-white text-[#0F172A] py-12 sm:py-16 lg:py-20 scroll-mt-24" aria-labelledby="faq-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center mb-8 sm:mb-12 max-w-3xl mx-auto">
            <span class="inline-block px-3 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Pertanyaan Umum
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight leading-tight" id="faq-heading">
                FAQ Layanan Pelancaran Saluran Pipa Mampet
            </h2>
            <p class="text-sm sm:text-base text-[#475569] mt-2.5 leading-relaxed">
                Informasi teknis seputar metode pengerjaan non-destruktif tanpa bongkar, garansi pelancaran 30 hari, cakupan wilayah PT Jawa Jaya Group, dan sistem biaya.
            </p>
        </div>

        {{-- Alpine-Controlled Accordion List (Single Source of Truth, Zero Conflict) --}}
        <div class="max-w-3xl mx-auto flex flex-col gap-3" id="home-faq-container" x-data="{ activeFaq: null }">
            @forelse($faqs ?? [] as $index => $faq)
            <div class="bg-white border rounded-xl transition-colors overflow-hidden"
                 :class="activeFaq === {{ $index }} ? 'border-[#059669]' : 'border-[#E2E8F0] hover:border-slate-300'">
                <button type="button"
                        class="w-full text-left px-5 py-4 min-h-[52px] flex items-center justify-between gap-4 focus:outline-none cursor-pointer select-none"
                        @click="activeFaq = (activeFaq === {{ $index }} ? null : {{ $index }})"
                        :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                        aria-controls="faq-answer-{{ $index }}">

                    <div class="flex items-start sm:items-center gap-3.5 pr-2">
                        <span class="w-7 h-7 rounded-md shrink-0 flex items-center justify-center font-mono font-bold text-xs border transition-colors"
                              :class="activeFaq === {{ $index }} ? 'bg-[#059669] text-white border-[#059669]' : 'bg-[#F8FAFC] text-[#0F172A] border-[#E2E8F0]'">
                            {{ sprintf('%02d', $index + 1) }}
                        </span>

                        <div>
                            @if(isset($faq->category))
                            <div class="mb-0.5">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#059669]">
                                    {{ $faq->category->name }}
                                </span>
                            </div>
                            @endif
                            <h3 class="text-sm sm:text-base font-bold text-[#0F172A] leading-snug">
                                {{ $faq->question }}
                            </h3>
                        </div>
                    </div>

                    <span class="w-7 h-7 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#475569] flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === {{ $index }} ? 'rotate-180 text-[#059669] border-emerald-200 bg-emerald-50' : ''">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                </button>

                <div id="faq-answer-{{ $index }}" x-show="activeFaq === {{ $index }}" x-collapse x-cloak>
                    <div class="px-5 pb-5 pt-3.5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] bg-[#F8FAFC]">
                        <div class="prose prose-slate prose-sm max-w-none text-[#475569] leading-relaxed">
                            {!! $faq->answer !!}
                        </div>

                        <div class="mt-4 pt-3 border-t border-[#E2E8F0] flex items-center justify-between text-xs flex-wrap gap-2">
                            <a href="{{ isset($faq->slug) ? route('faq.show', $faq->slug) : route('faq.index') }}" class="text-[#0F172A] font-bold hover:text-[#059669] transition-colors">
                                Lihat Detail FAQ &rarr;
                            </a>
                            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin menanyakan lebih lanjut mengenai: ' . $faq->question) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-[#059669] hover:text-[#047857] font-semibold transition-colors inline-flex items-center gap-1.5">
                                <span>Tanya Teknisi via WA &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center text-[#475569] py-10 text-xs sm:text-sm bg-[#F8FAFC] rounded-xl border border-dashed border-[#E2E8F0]">
                Belum ada daftar FAQ yang ditampilkan saat ini.
            </div>
            @endforelse
        </div>

        {{-- Bottom Clarification & Consultation Card --}}
        <div class="mt-10 sm:mt-12 max-w-3xl mx-auto">
            <div class="rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">
                        Konsultasi Teknis 24 Jam · PT Jawa Jaya Group
                    </span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#0F172A]">
                        Butuh Konsultasi Masalah Saluran Spesifik?
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] max-w-md leading-relaxed">
                        Kami melayani pelancaran saluran &amp; gutter tersumbat tanpa bongkar keramik (bukan sedot WC). Hubungi tim dispatch kami untuk estimasi penanganan.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto shrink-0">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ada pertanyaan mengenai masalah pipa mampet di lokasi saya.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#059669] hover:bg-[#047857] text-white font-bold rounded-lg text-xs sm:text-sm transition-colors">
                        <span>Konsultasi WhatsApp</span>
                    </a>
                    <a href="{{ route('faq.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white hover:bg-slate-100 text-[#0F172A] font-bold rounded-lg border border-[#E2E8F0] text-xs sm:text-sm transition-colors whitespace-nowrap">
                        <span>Semua FAQ &rarr;</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
