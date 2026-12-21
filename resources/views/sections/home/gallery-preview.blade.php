<section id="galeri-kerja-nyata" aria-labelledby="gallery-heading" class="bg-[#F8FAFC] text-[#0F172A] py-12 sm:py-16 lg:py-20 border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="max-w-3xl mx-auto text-center mb-8 sm:mb-12">
            <span class="inline-block px-3 py-1 rounded-md bg-white border border-[#E2E8F0] text-[#059669] text-[11px] font-bold uppercase tracking-wider mb-3">
                Dokumentasi Lapangan
            </span>
            <h2 id="gallery-heading" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight leading-tight mb-3">
                Galeri Hasil Pengerjaan &amp; Bukti Sebelum–Sesudah
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Rekaman foto dan video pengerjaan nyata tim teknisi Rootera Plumbing menangani lemak restoran, bak kontrol, talang gutter, dan pipa drainase tanpa membongkar lantai.
            </p>
        </div>

        {{-- BEFORE & AFTER COMPARISON PANEL --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 sm:p-7 mb-8 sm:mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-6 border-b border-[#E2E8F0]">
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#0F172A]">
                        Komparasi Sebelum &amp; Sesudah Penanganan
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                        Contoh kondisi saluran tersumbat total sebelum dibersihkan vs kondisi bersih lancar pascapengerjaan.
                    </p>
                </div>
                <span class="inline-block self-start sm:self-center px-2.5 py-1 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[11px] font-bold text-[#0F172A]">
                    Foto Lapangan Asli
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- ITEM 1: TALANG GUTTER --}}
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h4 class="font-bold text-sm text-[#0F172A] line-clamp-1">
                                1. Talang Gutter Restoran Seporsi Mie Kari
                            </h4>
                            <span class="text-[11px] bg-white border border-[#E2E8F0] px-2 py-0.5 rounded text-[#475569] font-semibold shrink-0">
                                Jakarta
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="relative rounded-lg overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-slate-900">
                                <img src="{{ asset('images/dokumentasi/before-pembersihan-talang-gutter.webp') }}"
                                     alt="Kondisi sebelum pembersihan talang gutter mampet"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async"
                                     width="400"
                                     height="300">
                                <span class="absolute top-2 left-2 bg-rose-700 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                    Sebelum
                                </span>
                            </div>
                            <div class="relative rounded-lg overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-slate-900">
                                <img src="{{ asset('images/dokumentasi/after-pembersihan-talang-gutter-rootera.webp') }}"
                                     alt="Kondisi sesudah pembersihan talang gutter oleh Rootera"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async"
                                     width="400"
                                     height="300">
                                <span class="absolute top-2 left-2 bg-[#059669] text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                    Sesudah
                                </span>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-[#475569] mt-3 leading-relaxed">
                        Saluran gutter dibersihkan menyeluruh dari daun dan sisa lemak padat sehingga aliran pembuangan kembali lancar.
                    </p>
                </div>

                {{-- ITEM 2: BAK KONTROL RESTO --}}
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h4 class="font-bold text-sm text-[#0F172A] line-clamp-1">
                                2. Saluran Bak Kontrol &amp; Grease Trap Restoran
                            </h4>
                            <span class="text-[11px] bg-white border border-[#E2E8F0] px-2 py-0.5 rounded text-[#475569] font-semibold shrink-0">
                                Jakarta
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="relative rounded-lg overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-slate-900">
                                <img src="{{ asset('images/dokumentasi/penanganan-bak-kontrol-lemak-sampah-resto.webp') }}"
                                     alt="Kondisi bak kontrol restoran tersumbat lemak"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async"
                                     width="400"
                                     height="300">
                                <span class="absolute top-2 left-2 bg-rose-700 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                    Sebelum
                                </span>
                            </div>
                            <div class="relative rounded-lg overflow-hidden border border-[#E2E8F0] aspect-[4/3] bg-slate-900">
                                <img src="{{ asset('images/dokumentasi/pembersihan-lemak-bak-kontrol-resto.webp') }}"
                                     alt="Hasil pembersihan lemak bak kontrol restoran"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     decoding="async"
                                     width="400"
                                     height="300">
                                <span class="absolute top-2 left-2 bg-[#059669] text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                    Sesudah
                                </span>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-[#475569] mt-3 leading-relaxed">
                        Pengangkatan gumpalan lemak membatu pada bak kontrol restoran menggunakan mesin rotary tanpa merusak pipa.
                    </p>
                </div>
            </div>
        </div>

        {{-- HYBRID CARDS GRID FROM DATABASE --}}
        @if(isset($hybridGalleries) && $hybridGalleries->isNotEmpty())
        <div id="gallery-slider-container"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 sm:gap-5 pb-4 no-scrollbar touch-pan-x touch-pan-y sm:grid sm:grid-cols-2 lg:grid-cols-3 mb-6 sm:mb-10 sm:pb-0"
             style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch;">
            @foreach($hybridGalleries->take(3) as $item)
            <article class="w-[84vw] max-w-[320px] sm:max-w-none sm:w-auto shrink-0 snap-center bg-white rounded-xl overflow-hidden border border-[#E2E8F0] hover:border-slate-300 transition-colors flex flex-col justify-between h-full">
                {{-- MEDIA THUMBNAIL --}}
                <div class="relative w-full aspect-video bg-slate-900 overflow-hidden cursor-pointer"
                     onclick="openHomeMediaModal('{{ $item->media_type }}', '{{ $item->display_media }}', '{{ addslashes($item->title) }}', '{{ $item->display_before_image }}')">
                    <img src="{{ $item->display_thumbnail }}"
                         alt="Dokumentasi Pengerjaan Pipa {{ $item->title }} - Rootera Plumbing"
                         class="w-full h-full object-cover"
                         loading="lazy"
                         decoding="async"
                         width="600"
                         height="338">

                    <div class="absolute top-2.5 left-2.5 flex gap-1.5 z-10">
                        <span class="bg-[#0F172A]/90 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            {{ $item->category_label }}
                        </span>
                        @if($item->media_type === 'video')
                        <span class="bg-[#059669] text-white text-[10px] font-bold px-2 py-0.5 rounded">
                            Video Lapangan
                        </span>
                        @endif
                    </div>

                    @if($item->location_tag)
                    <div class="absolute bottom-2.5 left-2.5 bg-[#0F172A]/85 text-white text-[11px] font-medium px-2 py-0.5 rounded z-10">
                        {{ $item->location_tag }}
                    </div>
                    @endif

                    @if($item->media_type === 'video')
                    <div class="absolute inset-0 bg-black/25 flex items-center justify-center z-10">
                        <div class="w-11 h-11 rounded-full bg-[#0F172A]/90 border border-white/30 text-white flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-0.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- CONTENT --}}
                <div class="p-4 sm:p-5 flex flex-col flex-1 justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] leading-snug mb-2 line-clamp-2">
                            <a href="{{ route('galeri.show', $item->slug) }}" class="hover:text-[#059669] transition-colors">
                                {{ $item->title }}
                            </a>
                        </h3>

                        @if($item->description)
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed mb-4 line-clamp-2">
                            {{ Str::limit($item->description, 100) }}
                        </p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between text-xs font-bold">
                        <a href="{{ route('galeri.show', $item->slug) }}" class="text-[#0F172A] hover:text-[#059669] transition-colors">
                            Detail Proyek &rarr;
                        </a>
                        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya tertarik dengan pengerjaan proyek: ' . $item->title) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-[#059669] hover:text-[#047857] transition-colors">
                            Konsultasi WA
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Mobile Carousel Dots --}}
        <div id="gallery-dots-container" class="sm:hidden flex items-center justify-center gap-1.5 mt-3 mb-2">
            @foreach($hybridGalleries->take(3) as $index => $item)
                <button type="button"
                        onclick="scrollToSliderItem('gallery-slider-container', {{ $index }})"
                        aria-label="Geser ke galeri {{ $index + 1 }}"
                        class="transition-all duration-300 rounded-full h-1.5 {{ $index === 0 ? 'w-6 bg-[#059669]' : 'w-1.5 bg-slate-300' }}">
                </button>
            @endforeach
        </div>
        @endif

        <div class="text-center mt-8 sm:mt-10">
            <a href="{{ route('galeri') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#0F172A] hover:bg-slate-800 text-white font-bold text-xs sm:text-sm rounded-lg transition-colors">
                <span>Lihat Seluruh Galeri &amp; Dokumentasi Proyek &rarr;</span>
            </a>
        </div>

    </div>
</section>

{{-- MODAL MEDIA PLAYER --}}
<div id="homeMediaModal" class="hidden fixed inset-0 bg-[#0F172A]/85 z-[99999] items-center justify-center p-4" onclick="closeHomeMediaModal(event)">
    <div class="relative w-full max-w-4xl bg-slate-900 rounded-xl overflow-hidden border border-slate-700 shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-800 border-b border-slate-700">
            <p id="homeModalTitle" class="text-white font-bold text-sm sm:text-base truncate max-w-[85%]"></p>
            <button type="button" onclick="forceCloseHomeMediaModal()" class="text-slate-300 hover:text-white text-2xl font-bold leading-none cursor-pointer" aria-label="Tutup modal">&times;</button>
        </div>
        <div id="homeModalContainer" class="w-full min-h-[300px] sm:min-h-[380px] bg-black flex items-center justify-center"></div>
    </div>
</div>

<script>
function openHomeMediaModal(type, url, title, beforeUrl) {
    const modal = document.getElementById('homeMediaModal');
    const container = document.getElementById('homeModalContainer');
    const titleEl = document.getElementById('homeModalTitle');
    titleEl.textContent = title;
    container.innerHTML = '';

    if (type === 'video') {
        container.innerHTML = `
            <video id="homeVideoPlayer" controls playsinline preload="metadata" autoplay class="w-full max-h-[70vh] object-contain">
                <source src="${url}" type="video/mp4">
                Browser Anda tidak mendukung pemutaran video.
            </video>
        `;
        const player = document.getElementById('homeVideoPlayer');
        if (player) {
            player.load();
            player.play().catch(err => console.log('Autoplay handled by browser:', err));
        }
    } else if (beforeUrl && beforeUrl !== 'null' && beforeUrl !== '') {
        container.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 sm:p-4 w-full">
                <div class="text-center">
                    <span class="bg-rose-700 text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase mb-2 inline-block">Sebelum</span>
                    <img src="${beforeUrl}" alt="Dokumentasi Kondisi Sebelum Pengerjaan Saluran Mampet Rootera" class="w-full h-48 sm:h-72 object-cover rounded-lg border border-rose-500/40" onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">
                </div>
                <div class="text-center">
                    <span class="bg-[#059669] text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase mb-2 inline-block">Sesudah</span>
                    <img src="${url}" alt="Dokumentasi Hasil Pembersihan Saluran Lancar Rootera" class="w-full h-48 sm:h-72 object-cover rounded-lg border border-emerald-500/40" onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">
                </div>
            </div>
        `;
    } else {
        container.innerHTML = `<img src="${url}" alt="Dokumentasi Foto Pengerjaan Rootera Plumbing" class="w-full max-h-[70vh] object-contain" onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">`;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeHomeMediaModal(e) {
    if (e.target.id === 'homeMediaModal') forceCloseHomeMediaModal();
}
function forceCloseHomeMediaModal() {
    const modal = document.getElementById('homeMediaModal');
    const container = document.getElementById('homeModalContainer');
    const player = document.getElementById('homeVideoPlayer');
    if (player) {
        player.pause();
        player.currentTime = 0;
    }
    container.innerHTML = '';
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}
</script>
