@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$portfolioSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => url('/tentang-kami/portofolio-klien') . '#webpage',
    'url' => url('/tentang-kami/portofolio-klien'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'about' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'url' => url('/'),
    ],
];
$portfolioBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Klien & Portofolio B2B', 'item' => url('/tentang-kami/portofolio-klien')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($portfolioSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($portfolioBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<style>
@keyframes marqueeScroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
@keyframes marqueeScrollReverse {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0); }
}
.animate-marquee {
    display: flex;
    width: max-content;
    animation: marqueeScroll 35s linear infinite;
}
.animate-marquee-reverse {
    display: flex;
    width: max-content;
    animation: marqueeScrollReverse 40s linear infinite;
}
.marquee-container:hover .animate-marquee,
.marquee-container:hover .animate-marquee-reverse {
    animation-play-state: paused;
}
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

<div class="w-full overflow-x-hidden">
    {{-- 1. HERO HEADER --}}
    <section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
                <span class="text-[#94A3B8]">/</span>
                <a href="{{ route('tentang-kami') }}" class="hover:text-[#059669] transition-colors">Tentang Kami</a>
                <span class="text-[#94A3B8]">/</span>
                <span class="text-[#0F172A] font-semibold">Portofolio &amp; Klien B2B</span>
            </nav>

            <div class="max-w-4xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                    Mitra Resmi Korporasi &amp; Retail Nasional
                </p>
                <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                    Klien &amp; Portofolio Pengerjaan B2B Rootera Plumbing
                </h1>
                <p class="text-base sm:text-lg text-[#475569] leading-relaxed">
                    Dipercaya oleh restoran, pusat perbelanjaan, stasiun transportasi publik, dan fasilitas otomotif untuk perawatan saluran pipa mampet dan gutter secara terjadwal maupun darurat di bawah naungan <strong>PT Jawa Jaya Group</strong>.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl">
                    <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">{{ count($partnerPortfolio ?? []) }}+</div>
                    <div class="text-xs sm:text-sm text-[#0F172A] font-bold mt-1">Brand &amp; B2B Aktif</div>
                    <div class="text-xs text-[#475569] mt-0.5">F&amp;B, Ritel, BUMN &amp; Industri</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl">
                    <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#059669]">100%</div>
                    <div class="text-xs sm:text-sm text-[#0F172A] font-bold mt-1">Metode Non-Bongkar</div>
                    <div class="text-xs text-[#475569] mt-0.5">Aman Keramik &amp; Lantai</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl">
                    <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">30 Hari</div>
                    <div class="text-xs sm:text-sm text-[#0F172A] font-bold mt-1">Garansi Pelancaran</div>
                    <div class="text-xs text-[#475569] mt-0.5">Jaminan Bebas Mampet Ulang</div>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-4 rounded-xl">
                    <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">24/7</div>
                    <div class="text-xs sm:text-sm text-[#0F172A] font-bold mt-1">Shift Malam B2B</div>
                    <div class="text-xs text-[#475569] mt-0.5">Tanpa Ganggu Jam Buka</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. MAIN PORTFOLIO & FILTER --}}
    <section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Dokumentasi Pengerjaan Nyata</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    Studi Kasus &amp; Portofolio Proyek Klien
                </h2>
                <p class="text-sm text-[#475569] mt-1">Pilih kategori industri untuk melihat lokasi mitra komersial yang kami tangani.</p>
            </div>

            <div class="relative mb-8 max-w-full">
                <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto no-scrollbar scroll-smooth whitespace-nowrap py-1" id="mitra-filter-tabs">
                    <button data-filter="all"
                            class="filter-btn active shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#059669] text-white min-h-[44px]">
                        Semua Klien ({{ count($partnerPortfolio ?? []) }})
                    </button>
                    <button data-filter="restoran-fnb"
                            class="filter-btn shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] hover:bg-slate-100 border border-[#E2E8F0] min-h-[44px]">
                        Restoran &amp; F&amp;B
                    </button>
                    <button data-filter="mall-supermarket"
                            class="filter-btn shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] hover:bg-slate-100 border border-[#E2E8F0] min-h-[44px]">
                        Mall &amp; Supermarket
                    </button>
                    <button data-filter="transportasi-bumn"
                            class="filter-btn shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] hover:bg-slate-100 border border-[#E2E8F0] min-h-[44px]">
                        Transportasi &amp; BUMN
                    </button>
                    <button data-filter="otomotif-industri"
                            class="filter-btn shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] hover:bg-slate-100 border border-[#E2E8F0] min-h-[44px]">
                        Otomotif &amp; Industri
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="mitra-cards-grid">
                @foreach($partnerPortfolio as $item)
                <div class="mitra-card group bg-[#FFFFFF] rounded-xl overflow-hidden border border-[#E2E8F0] hover:border-[#059669] transition-colors flex flex-col justify-between"
                     data-category="{{ $item['category_slug'] }}">
                    <div>
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100 border-b border-[#E2E8F0]">
                            <img src="{{ $item['photo'] ?? asset('images/JnJ.webp') }}"
                                 alt="Dokumentasi Pengerjaan Pelancaran Pipa {{ $item['name'] }} - Rootera Plumbing"
                                 loading="lazy"
                                 decoding="async"
                                 width="600"
                                 height="450"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-3 right-3 bg-[#0F172A] text-white text-[11px] font-semibold px-2.5 py-1 rounded">
                                {{ $item['category_label'] }}
                            </span>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="flex items-center gap-4 mb-4 pb-4 border-b border-[#E2E8F0]">
                                <div class="w-20 h-12 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-1.5 flex items-center justify-center shrink-0">
                                    <img src="{{ $item['logo'] }}"
                                         alt="{{ $item['alt'] }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="max-h-full max-w-full object-contain">
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] truncate">
                                        {{ $item['name'] }}
                                    </h3>
                                    <div class="text-xs text-[#475569] truncate">{{ $item['property_type'] }}</div>
                                    <div class="text-xs text-[#059669] font-semibold truncate mt-0.5">{{ $item['service_type'] }}</div>
                                </div>
                            </div>

                            <p class="text-[#475569] text-xs sm:text-sm leading-relaxed line-clamp-3">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 pb-5 pt-1">
                        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi layanan B2B / kontrak perawatan pipa seperti ' . $item['name']) }}"
                           target="_blank"
                           rel="noopener"
                           class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-[#0F172A] hover:bg-[#059669] text-white font-semibold text-xs sm:text-sm rounded-lg transition-colors">
                            <span>Konsultasi Kontrak B2B</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. LOGO MARQUEE --}}
    <section class="py-12 sm:py-16 bg-[#FFFFFF] overflow-hidden border-b border-[#E2E8F0] marquee-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">Ekosistem Kemitraan</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A]">
                Dipercaya oleh Brand &amp; Pengelola Properti
            </h2>
            <p class="text-[#475569] text-xs sm:text-sm mt-2 max-w-xl mx-auto">
                Mitra penanganan drainase dan pipa mampet untuk restoran, ritel, fasilitas transportasi, hingga kawasan industri.
            </p>
        </div>

        <div class="flex overflow-hidden mb-4 py-1">
            <div class="animate-marquee gap-4 px-2">
                @foreach(array_merge($partnerPortfolio, $partnerPortfolio) as $m)
                <div class="shrink-0 w-44 sm:w-48 h-16 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3 flex items-center justify-center">
                    <img src="{{ $m['logo'] }}"
                         alt="{{ $m['alt'] }}"
                         loading="lazy"
                         decoding="async"
                         class="max-h-full max-w-full object-contain">
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex overflow-hidden py-1">
            <div class="animate-marquee-reverse gap-4 px-2">
                @foreach(array_merge(array_reverse($partnerPortfolio), array_reverse($partnerPortfolio)) as $m)
                <div class="shrink-0 w-44 sm:w-48 h-16 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-3 flex items-center justify-center">
                    <img src="{{ $m['logo'] }}"
                         alt="{{ $m['alt'] }}"
                         loading="lazy"
                         decoding="async"
                         class="max-h-full max-w-full object-contain">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. B2B CONTRACT BANNER --}}
    <section class="py-12 sm:py-16 bg-[#0F172A] text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-3">
                Pengadaan B2B &amp; SPK Resmi PT Jawa Jaya Group
            </p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white mb-3">
                Siap Menjadi Mitra Maintenance Pipa Properti Bisnis Anda
            </h2>
            <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-8 max-w-3xl mx-auto">
                Rootera Plumbing melayani penerbitan Surat Penawaran Harga (SPK), Faktur Pajak PPN 11% resmi, pengerjaan shift malam, dan kontrak perawatan berkala untuk jaringan cabang di Pulau Jawa, Lampung, dan Palembang.
            </p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 text-left">
                <div class="bg-slate-800/80 border border-slate-700 p-4 rounded-xl">
                    <div class="text-emerald-400 font-bold text-sm mb-1">SPK &amp; Contract</div>
                    <div class="text-slate-300 text-xs">Perjanjian Kerja Resmi B2B berkala</div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 p-4 rounded-xl">
                    <div class="text-emerald-400 font-bold text-sm mb-1">Faktur PPN 11%</div>
                    <div class="text-slate-300 text-xs">Kelengkapan perpajakan resmi perusahaan</div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 p-4 rounded-xl">
                    <div class="text-emerald-400 font-bold text-sm mb-1">Shift Malam</div>
                    <div class="text-slate-300 text-xs">Pengerjaan di luar jam operasional toko</div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 p-4 rounded-xl">
                    <div class="text-emerald-400 font-bold text-sm mb-1">24/7 Dispatch</div>
                    <div class="text-slate-300 text-xs">Respon cepat saat saluran darurat meluap</div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-3">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera B2B Care, saya berminat mengajukan penawaran kontrak maintenance berkala untuk perusahaan kami.') }}"
                   target="_blank" rel="noopener"
                   class="min-h-[44px] w-full sm:w-auto bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3.5 px-7 rounded-lg flex items-center justify-center transition-colors">
                    <span>Ajukan Kontrak B2B via WhatsApp</span>
                </a>
                <a href="{{ route('tentang-kami.profil') }}"
                   class="min-h-[44px] w-full sm:w-auto bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm py-3.5 px-7 rounded-lg border border-slate-700 transition-colors flex items-center justify-center">
                    <span>Pelajari Profil &amp; Legalitas</span>
                </a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('#mitra-filter-tabs .filter-btn');
    const cards = document.querySelectorAll('#mitra-cards-grid .mitra-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const filter = this.getAttribute('data-filter');

            tabs.forEach(t => {
                t.className = 'filter-btn shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#FFFFFF] text-[#0F172A] hover:bg-slate-100 border border-[#E2E8F0] min-h-[44px]';
            });
            this.className = 'filter-btn active shrink-0 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#059669] text-white min-h-[44px]';

            cards.forEach(card => {
                const category = card.getAttribute('data-category');
                card.style.display = (filter === 'all' || category === filter) ? 'flex' : 'none';
            });
        });
    });
});
</script>
@endsection
