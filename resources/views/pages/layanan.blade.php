@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Katalog Layanan Pelancaran Pipa & Saluran Mampet | Rootera Plumbing')
@section('meta_description', $seo['description'] ?? 'Layanan spesialis pembersihan saluran pipa mampet & gutter tanpa bongkar di bawah PT Jawa Jaya Group. Siap panggil 24 jam.')

@section('content')
{{-- 1. HERO HEADER SECTION --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16" aria-labelledby="page-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                    PT Jawa Jaya Group &mdash; Spesialis Saluran Pipa &amp; Gutter
                </p>
                <h1 id="page-title" class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                    Katalog Layanan Pelancaran Pipa &amp; Saluran Mampet Tanpa Bongkar
                </h1>
                <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-6">
                    Penanganan 24 jam untuk wastafel dapur, kamar mandi, kloset, bak kontrol, dan saluran air limbah gedung menggunakan mesin spiral elektrik RIDGID dan hydro-jetting tanpa membongkar keramik (bukan layanan sedot WC).
                </p>

                <div class="flex flex-wrap items-center gap-3 mb-8">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi layanan saluran mampet.') }}"
                       target="_blank" rel="noopener"
                       class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3 px-6 rounded-lg inline-flex items-center gap-2 transition-colors min-h-[44px]">
                        <span>Konsultasi WA 24 Jam</span>
                    </a>
                    <a href="#service-cats-heading"
                       class="bg-[#F8FAFC] hover:bg-slate-100 text-[#0F172A] border border-[#E2E8F0] font-semibold text-sm py-3 px-6 rounded-lg inline-flex items-center gap-2 transition-colors min-h-[44px]">
                        <span>Pilih Kategori Layanan</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-[#E2E8F0]">
                    <div>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-lg font-extrabold text-[#0F172A]">100%</span>
                        <span class="text-xs text-[#475569]">Tanpa Bongkar</span>
                    </div>
                    <div>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-lg font-extrabold text-[#059669]">30 Hari</span>
                        <span class="text-xs text-[#475569]">Garansi Pelancaran</span>
                    </div>
                    <div>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-lg font-extrabold text-[#0F172A]">30-60 Mnt</span>
                        <span class="text-xs text-[#475569]">Respon Cabang</span>
                    </div>
                    <div>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-lg font-extrabold text-[#0F172A]">24 Jam</span>
                        <span class="text-xs text-[#475569]">Shift Malam B2B</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC]">
                    <img src="{{ asset('assets/banners/rootera-plumbing-jasa-saluran-mampet-profesional-desktop.webp') }}"
                         alt="Rootera Plumbing Jasa Saluran Mampet Profesional"
                         width="640"
                         height="420"
                         loading="eager"
                         fetchpriority="high"
                         class="w-full h-auto aspect-[3/2] object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. KATALOG UTAMA --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC]" aria-labelledby="service-cats-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Katalog Utama</p>
                <h2 id="service-cats-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    Pilihan Layanan Spesialis Plumbing
                </h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-1">
                    Pilih kategori layanan untuk hunian rumah, dapur bisnis kuliner, hingga jaringan pipa gedung bertingkat.
                </p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="service-filter-tabs">
                <button type="button" data-filter="all" class="js-filter-btn active whitespace-nowrap shrink-0 bg-[#0F172A] text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors min-h-[40px]">
                    Semua Layanan
                </button>
                <button type="button" data-filter="residensial" class="js-filter-btn whitespace-nowrap shrink-0 bg-[#FFFFFF] hover:bg-slate-100 text-[#475569] border border-[#E2E8F0] text-xs font-semibold px-4 py-2 rounded-lg transition-colors min-h-[40px]">
                    Rumah &amp; Residensial
                </button>
                <button type="button" data-filter="komersial" class="js-filter-btn whitespace-nowrap shrink-0 bg-[#FFFFFF] hover:bg-slate-100 text-[#475569] border border-[#E2E8F0] text-xs font-semibold px-4 py-2 rounded-lg transition-colors min-h-[40px]">
                    Resto &amp; Komersial
                </button>
                <button type="button" data-filter="gedung" class="js-filter-btn whitespace-nowrap shrink-0 bg-[#FFFFFF] hover:bg-slate-100 text-[#475569] border border-[#E2E8F0] text-xs font-semibold px-4 py-2 rounded-lg transition-colors min-h-[40px]">
                    Gedung &amp; Industri
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $badges = ['Residensial & Hunian', 'Komersial & Bisnis', 'Inspeksi & Heavy Duty'];
            $categoriesTagMap = ['residensial', 'komersial', 'gedung'];
            @endphp

            @foreach($serviceCategories as $i => $category)
            @php
                $catTag = $categoriesTagMap[$i % 3];
                $isCctvCard = \Illuminate\Support\Str::contains(strtolower(($category->slug ?? '') . ' ' . ($category->name ?? '')), ['cctv', 'kamera', 'inspeksi', 'deteksi']);
                $waNum = config('rootera.whatsapp_number', '6281385404000');
                $displayEstimateHome = 'Konsultasi & Estimasi via WhatsApp';
                $displayEstimateCorp = 'Survei & Estimasi B2B via WhatsApp';
            @endphp
            <article class="js-service-card-item group bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] hover:border-[#059669] transition-colors flex flex-col justify-between overflow-hidden cursor-pointer"
                     data-category-type="{{ $catTag }}"
                     data-name="{{ $category->name }}"
                     data-home="{{ $displayEstimateHome }}"
                     data-corporate="{{ $displayEstimateCorp }}"
                     data-desc="{{ $category->price_description }}">

                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="bg-[#F8FAFC] text-[#475569] font-semibold text-[11px] uppercase tracking-wider px-2.5 py-0.5 rounded border border-[#E2E8F0]">
                            {{ $badges[$i % 3] }}
                        </span>
                        <span class="text-xs font-semibold text-[#059669]">
                            {{ $isCctvCard ? 'Diagnostik Visual' : 'Garansi 30 Hari' }}
                        </span>
                    </div>

                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] group-hover:text-[#059669] transition-colors mb-2">
                        <a href="{{ route('layanan.show', $category->slug) }}" onclick="event.stopPropagation();" class="hover:underline">
                            {{ $category->name }}
                        </a>
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                        {{ $category->description }}
                    </p>

                    <div class="mb-4 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-[#059669] text-xs font-bold w-fit">
                        <span>Cek Biaya via WhatsApp</span>
                        <span class="text-[11px] text-[#475569] font-medium">({{ $category->slug === 'pipa-industri-pabrik' ? 'Komersial' : 'Hunian & Usaha' }})</span>
                    </div>

                    <div class="mt-auto space-y-1.5 pt-4 border-t border-[#E2E8F0]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Poin Penanganan:</span>
                        @foreach($category->services->take(4) as $service)
                        <div class="flex items-center gap-2 text-xs font-medium text-[#0F172A]">
                            <span class="text-[#059669] font-bold shrink-0">+</span>
                            <span class="line-clamp-1">{{ $service->name }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-[#E2E8F0] flex items-center justify-between text-xs font-semibold text-[#059669] min-h-[44px]">
                    <span>Estimasi Tarif &amp; Rincian</span>
                    <a href="{{ route('layanan.show', $category->slug) }}" onclick="event.stopPropagation();" class="hover:underline">
                        Buka Halaman Layanan &rarr;
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. ARMADA PERALATAN --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-y border-[#E2E8F0]" aria-labelledby="tools-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Teknologi Kerja</p>
            <h2 id="tools-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Armada Peralatan Modern Rootera
            </h2>
            <p class="text-xs sm:text-sm text-[#475569] mt-2 leading-relaxed">
                Kombinasi unit pembersih mekanis fleksibel dan kamera endoskopi digital untuk pengerjaan cepat tanpa membongkar struktur bangunan.
            </p>
        </div>

        <x-equipment-showcase title="" subtitle="" />
    </div>
</section>

{{-- 4. 4 PILAR KEUNGGULAN --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Komitmen Kualitas</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                Standar Layanan Rootera Plumbing
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">01 / NON-BONGKAR</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-[#0F172A] mt-2 mb-2">Tanpa Bongkar Keramik</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Pengerjaan mekanis fleksibel mengikuti alur PVC tanpa merusak lantai, keramik, atau dinding bangunan.
                </p>
            </div>

            <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">02 / GARANSI PELANCARAN</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-[#0F172A] mt-2 mb-2">Garansi Tuntas 30 Hari</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Berlaku untuk layanan pelancaran saluran air mampet. Kunjungan ulang tanpa biaya jika kendala sama terulang (non-diagnostik CCTV).
                </p>
            </div>

            <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">03 / JANGKAUAN LUAS</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-[#0F172A] mt-2 mb-2">Cabang Siaga &amp; Pulau Jawa</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Tim siaga harian di Jabodetabek, Semarang–Demak, Lampung, dan Palembang Raya, plus jaringan PT Jawa Jaya Group di seluruh Pulau Jawa.
                </p>
            </div>

            <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">04 / TRANSPARANSI</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-base text-[#0F172A] mt-2 mb-2">Harga Transparan di Muka</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Estimasi biaya diinformasikan sejak awal konsultasi tanpa biaya tambahan tersembunyi di lokasi.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 5. BOTTOM CTA --}}
<section class="py-12 sm:py-16 bg-[#0F172A] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
        <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Penanganan Darurat 24 Jam</p>
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white tracking-tight">
            Saluran Pipa Mampet Meluap Hari Ini?
        </h2>
        <p class="mt-3 text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Konsultasikan kendala saluran wastafel, floor drain, kloset, atau grease trap Anda bersama tim teknisi Rootera Plumbing.
        </p>

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya butuh penanganan pipa mampet darurat. Bisa minta info estimasi biaya dan kedatangan teknisi?') }}"
               target="_blank" rel="noopener"
               class="w-full sm:w-auto min-h-[44px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3 px-6 rounded-lg inline-flex items-center justify-center transition-colors">
                <span>Hubungi Teknisi via WhatsApp 24 Jam</span>
            </a>
            <a href="tel:+6281385404000"
               class="w-full sm:w-auto min-h-[44px] bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm py-3 px-6 rounded-lg border border-slate-700 transition-colors inline-flex items-center justify-center">
                <span>Telepon +62 813-8540-4000</span>
            </a>
        </div>
    </div>
</section>

{{-- MODAL PRICE DETAILS --}}
<div id="price-modal" class="fixed inset-0 z-[1100] hidden flex items-center justify-center p-4 sm:p-6 transition-all duration-300 opacity-0" style="background:rgba(15,23,42,0.65);">
    <div class="bg-[#FFFFFF] rounded-2xl border border-[#E2E8F0] w-full max-w-3xl transform scale-95 transition-all duration-300 relative overflow-hidden flex flex-col max-h-[90vh] overflow-y-auto" id="price-modal-content">
        <button type="button" onclick="closePriceModal()" class="absolute top-4 right-4 z-30 text-[#475569] hover:text-[#0F172A] bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-2 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>

        <div class="bg-[#F8FAFC] border-b border-[#E2E8F0] py-8 px-6 sm:px-8 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Informasi Layanan</p>
            <div id="pm-title" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A] tracking-tight mb-2">Detail Penanganan</div>
            <p class="text-[#475569] text-xs sm:text-sm max-w-lg mx-auto">Estimasi biaya disesuaikan kondisi saluran di lokasi dan disepakati terbuka di awal sebelum pengerjaan dimulai.</p>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-[#F8FAFC] rounded-xl p-5 border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A] text-sm mb-1">Rumah Hunian</div>
                    <p class="text-xs text-[#475569] mb-2">Skala residensial &amp; rumah tinggal</p>
                    <p id="pm-home" class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-extrabold text-[#059669]">Konsultasi &amp; Estimasi via WhatsApp</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-5 border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A] text-sm mb-1">Komersial / Gedung</div>
                    <p class="text-xs text-[#475569] mb-2">Resto, ruko, kantor &amp; pabrik</p>
                    <p id="pm-corporate" class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-extrabold text-[#0F172A]">Survei &amp; Estimasi B2B via WhatsApp</p>
                </div>
            </div>

            <div class="bg-[#F8FAFC] rounded-xl p-5 border border-[#E2E8F0] space-y-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2.5">Cakupan Penanganan:</p>
                    <div id="pm-services" class="flex flex-wrap gap-2"></div>
                </div>
                <p id="pm-desc" class="text-xs text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                    Untuk hunian, resto, ruko, kantor, maupun gedung komersial, estimasi biaya disesuaikan kondisi titik sumbatan dan disepakati bersama sebelum pengerjaan.
                </p>
            </div>

            <div class="flex justify-center">
                <a id="pm-wa-link" href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi & estimasi layanan saluran mampet.') }}"
                   target="_blank" rel="noopener"
                   class="w-full sm:w-auto min-h-[44px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3 px-8 rounded-lg inline-flex items-center justify-center transition-colors">
                    <span>Konsultasi &amp; Estimasi via WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.js-service-card-item');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-name');
            const home = this.getAttribute('data-home');
            const corporate = this.getAttribute('data-corporate');
            const desc = this.getAttribute('data-desc');
            const serviceItems = this.querySelectorAll('.line-clamp-1');
            const services = Array.from(serviceItems).map(item => item.textContent);
            openPriceModal(title, home, corporate, desc, services);
        });
    });

    const filterBtns = document.querySelectorAll('.js-filter-btn');
    const serviceCards = document.querySelectorAll('.js-service-card-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-[#0F172A]', 'text-white');
                b.classList.add('bg-[#FFFFFF]', 'text-[#475569]', 'border', 'border-[#E2E8F0]');
            });
            this.classList.add('active', 'bg-[#0F172A]', 'text-white');
            this.classList.remove('bg-[#FFFFFF]', 'text-[#475569]', 'border', 'border-[#E2E8F0]');

            const filter = this.getAttribute('data-filter');
            serviceCards.forEach(card => {
                const cardType = card.getAttribute('data-category-type');
                card.style.display = (filter === 'all' || cardType === filter) ? 'flex' : 'none';
            });
        });
    });
});

function openPriceModal(title, home, corporate, desc, services) {
    document.getElementById('pm-title').textContent = title;
    document.getElementById('pm-home').textContent = home ? home : 'Konsultasi & Estimasi via WhatsApp';
    document.getElementById('pm-corporate').textContent = corporate ? corporate : 'Survei & Estimasi B2B via WhatsApp';

    const waBtn = document.getElementById('pm-wa-link');
    if (waBtn && title) {
        waBtn.href = 'https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text=' + encodeURIComponent('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk layanan ' + title + '.');
    }

    const descEl = document.getElementById('pm-desc');
    descEl.textContent = desc ? desc : 'Estimasi biaya disesuaikan kondisi saluran di lapangan dan disepakati terbuka sebelum pengerjaan dimulai.';

    const servicesContainer = document.getElementById('pm-services');
    servicesContainer.innerHTML = '';
    if (services && services.length > 0) {
        services.forEach(srv => {
            const pill = document.createElement('div');
            pill.className = 'bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg px-3 py-1.5 text-xs font-medium text-[#0F172A]';
            pill.textContent = srv;
            servicesContainer.appendChild(pill);
        });
    }

    const modal = document.getElementById('price-modal');
    const content = document.getElementById('price-modal-content');
    modal.classList.remove('hidden');
    void modal.offsetWidth;
    modal.classList.remove('opacity-0');
    content.classList.remove('scale-95');
    content.classList.add('scale-100');
}

function closePriceModal() {
    const modal = document.getElementById('price-modal');
    const content = document.getElementById('price-modal-content');
    modal.classList.add('opacity-0');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    setTimeout(() => { modal.classList.add('hidden'); }, 250);
}
</script>
@endsection
