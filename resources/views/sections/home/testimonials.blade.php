<style>
    /* Rapikan Header & Watermark Widget Elfsight Google Reviews */
    .elfsight-app-d736a051-79f5-4dc0-847d-0633b20dc8f5 [class*="Header__Title"],
    .elfsight-app-d736a051-79f5-4dc0-847d-0633b20dc8f5 [class*="WidgetTitle__WidgetTitleComponent"],
    .elfsight-app-d736a051-79f5-4dc0-847d-0633b20dc8f5 [class*="HeaderContainer"] {
        display: none !important;
    }
    a[href*="elfsight.com/google-reviews-widget"],
    a[href*="elfsight.com"] {
        display: none !important;
        opacity: 0 !important;
        pointer-events: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
    }
</style>

<section id="ulasan-pelanggan" aria-labelledby="reviews-heading" class="w-full bg-[#F8FAFC] text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0] scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10">
            <span class="inline-block px-3 py-1 rounded-md bg-white border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Ulasan Terverifikasi Google Maps
            </span>

            <h2 id="reviews-heading" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight leading-tight mb-3">
                Ulasan Pelanggan Asli Rootera Plumbing
            </h2>

            <p class="text-sm sm:text-base text-[#475569] leading-relaxed max-w-2xl mx-auto mb-5">
                Rekam jejak penilaian pelanggan residensial dan komersial secara langsung dari profil Google Maps resmi Rootera Plumbing.
            </p>

            {{-- Clean Flat Trust Indicators --}}
            <div class="flex flex-wrap items-center justify-center gap-2.5 text-xs font-semibold text-[#0F172A]">
                <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0]">
                    Rating 5.0 / 5.0
                </span>
                <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0]">
                    Terverifikasi Google Maps
                </span>
                <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0]">
                    120+ Ulasan Publik
                </span>
            </div>
        </div>

        {{-- Elfsight Live Widget Component (Lazy-loaded near viewport) --}}
        <div class="w-full bg-white border border-[#E2E8F0] rounded-xl p-3 sm:p-5">
            <div class="elfsight-app-d736a051-79f5-4dc0-847d-0633b20dc8f5"></div>
        </div>

    </div>
</section>

@push('scripts')
<script>
(function() {
    const section = document.getElementById('ulasan-pelanggan');
    if (!section) return;

    let loaded = false;
    function loadElfsight() {
        if (loaded || document.getElementById('elfsight-platform-js')) return;
        loaded = true;
        const script = document.createElement('script');
        script.id = 'elfsight-platform-js';
        script.src = 'https://elfsightcdn.com/platform.js';
        script.async = true;
        document.body.appendChild(script);
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            if (entries.some(entry => entry.isIntersecting)) {
                loadElfsight();
                obs.disconnect();
            }
        }, { rootMargin: '250px 0px' });
        observer.observe(section);
    } else {
        loadElfsight();
    }
})();
</script>
@endpush
