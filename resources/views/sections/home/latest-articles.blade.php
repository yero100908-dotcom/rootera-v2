@if($latestArticles->isNotEmpty())
<section id="edukasi-tips-section" class="bg-white text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0] scroll-mt-24" aria-labelledby="articles-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Artikel &amp; Edukasi Teknis
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight" id="articles-heading">
                Panduan Perawatan Pipa &amp; Pencegahan Saluran Mampet
            </h2>
            <p class="text-sm sm:text-base text-[#475569] mt-2.5 leading-relaxed">
                Catatan teknis dan panduan pencegahan kerak lemak, endapan floor drain, serta pemeliharaan jaringan pipa hunian dan dapur komersial.
            </p>
        </div>

        {{-- Mobile Horizontal Scroll / Desktop Grid --}}
        <div id="articles-slider-container"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-3 no-scrollbar touch-pan-x touch-pan-y md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-5 md:pb-0"
             style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch;">
            @foreach($latestArticles as $article)
            @php
                $readingTime = $article->reading_time ?? 1;
                $authorName = $article->author ?: 'Tim Teknis Rootera';
                $formattedViews = ($article->views >= 1000) ? round($article->views / 1000, 1) . 'k' : ($article->views ?? 0);
                $publishDate = $article->published_at?->translatedFormat('d M Y') ?? $article->created_at->translatedFormat('d M Y');
            @endphp
            <article class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center flex flex-col justify-between bg-white rounded-xl border border-[#E2E8F0] hover:border-slate-300 transition-colors overflow-hidden h-full">

                <div class="aspect-[16/9] w-full overflow-hidden bg-slate-900 relative">
                    <img src="{{ $article->thumbnail_url }}"
                         alt="{{ $article->title }}"
                         loading="lazy"
                         decoding="async"
                         width="400"
                         height="225"
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">
                    <span class="absolute top-2.5 left-2.5 bg-[#0F172A]/90 text-white font-bold text-[10px] uppercase tracking-wider px-2 py-0.5 rounded">
                        Panduan Pipa
                    </span>
                </div>

                <div class="flex flex-col flex-grow p-4 sm:p-5 justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] text-[#475569] mb-2 font-medium">
                            <span>{{ $publishDate }}</span>
                            <span>{{ $formattedViews }} views · {{ $readingTime }} mnt</span>
                        </div>

                        <h3 class="text-sm sm:text-base font-bold text-[#0F172A] mb-2 line-clamp-2 leading-snug">
                            <a href="{{ route('blog.show', $article->slug) }}" class="hover:text-[#059669] transition-colors">
                                {{ $article->title }}
                            </a>
                        </h3>

                        <p class="text-xs text-[#475569] line-clamp-2 mb-3 leading-relaxed">
                            {{ Str::limit($article->excerpt, 85) }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-[#E2E8F0] mt-auto flex items-center justify-between text-xs w-full">
                        <span class="text-[#475569] font-medium truncate max-w-[115px]" title="{{ $authorName }}">
                            {{ $authorName }}
                        </span>
                        <a href="{{ route('blog.show', $article->slug) }}" class="text-xs font-bold text-[#059669] hover:text-[#047857] shrink-0 inline-flex items-center gap-1 transition-colors">
                            <span>Baca &rarr;</span>
                        </a>
                    </div>
                </div>

            </article>
            @endforeach
        </div>

        {{-- Mobile Carousel Dots --}}
        <div id="articles-dots-container" class="md:hidden flex items-center justify-center gap-1.5 mt-3 mb-4">
            @foreach($latestArticles as $index => $article)
                <button type="button"
                        onclick="scrollToSliderItem('articles-slider-container', {{ $index }})"
                        aria-label="Geser ke artikel {{ $index + 1 }}"
                        class="transition-all duration-300 rounded-full h-1.5 {{ $index === 0 ? 'w-6 bg-[#059669]' : 'w-1.5 bg-slate-300' }}">
                </button>
            @endforeach
        </div>

        <div class="text-center mt-8 sm:mt-10">
            <a href="{{ route('blog') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#F8FAFC] hover:bg-slate-100 text-[#0F172A] font-bold text-xs sm:text-sm transition-colors border border-[#E2E8F0]">
                <span>Lihat Semua Artikel &amp; Panduan Saluran &rarr;</span>
            </a>
        </div>
    </div>
</section>
@endif
