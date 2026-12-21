@extends('layouts.app')

@section('meta_title', 'Kontrak Perawatan Saluran Pipa Restoran & Gedung | Rootera B2B')
@section('meta_description', 'Program preventive maintenance plumbing berkala PT Jawa Jaya Group untuk restoran, mall, hotel, dan kawasan industri di Pulau Jawa, Lampung, dan Palembang.')
@section('meta_keywords', 'kontrak perawatan plumbing, preventive maintenance grease trap, jasa saluran mampet restoran b2b, pembersihan pipa gedung bertingkat')
@section('canonical', url('/layanan-b2b/licensing'))

@section('schema-markup')
<?php
$schemaData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan B2B', 'item' => url('/layanan-b2b-komersial')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'B2B Licensing & Maintenance', 'item' => url('/layanan-b2b/licensing')],
            ],
        ],
        [
            '@type' => 'Service',
            '@id' => url('/layanan-b2b/licensing') . '#service',
            'name' => 'Kontrak Perawatan Saluran Pipa Restoran & Gedung',
            'serviceType' => 'B2B Preventive Plumbing Maintenance & Licensing',
            'description' => 'Program preventive maintenance plumbing berkala untuk restoran, mall, hotel, dan kawasan industri.',
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
                'url' => url('/'),
                'telephone' => '+6281385404000',
            ],
            'areaServed' => ['Pulau Jawa', 'Jabodetabek', 'Semarang', 'Provinsi Lampung', 'Palembang'],
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO HEADER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('b2b.index') }}" class="hover:text-[#059669] transition-colors">Layanan B2B</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">Licensing &amp; Kontrak Maintenance</span>
        </nav>

        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Corporate Licensing &amp; Contract Package &mdash; PT Jawa Jaya Group
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-[#0F172A] leading-[1.15] mb-4">
                Licensing &amp; Kontrak Preventive Maintenance B2B
            </h1>
            <p class="text-[#475569] text-sm sm:text-base leading-relaxed">
                Paket pemeliharaan berkala saluran pipa, grease trap, dan riser vertikal untuk mall, gedung kantor, hotel, restoran, serta kawasan industri di Pulau Jawa, Lampung, dan Palembang (bukan sedot WC).
            </p>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
        {{-- 2. PACKAGE TIERS --}}
        <div>
            <div class="max-w-2xl mb-10">
                <p class="text-[#059669] font-bold text-xs tracking-wider uppercase">Skema Perawatan Berkala</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                    Paket Kontrak Maintenance Komersial Rootera
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mt-1.5">Pilih skema berkala sesuai beban operasional properti usaha Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Plan 1 --}}
                <div class="bg-[#FFFFFF] rounded-xl p-6 sm:p-7 border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded">
                            Restoran &amp; Cafe
                        </span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-xl mt-4 mb-2">Bulanan (Monthly Care)</h3>
                        <p class="text-xs text-[#475569] mb-5">Untuk jaringan restoran, cloud kitchen, dan cafe F&amp;B dengan pembuangan lemak dapur intensif.</p>

                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569] mb-7">
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Pembersihan Grease Trap 1x / Bulan</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Flushing Kitchen Sink Rotary Spiral</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Priority Call Out Respon &lt; 2 Jam</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Penerbitan e-Faktur PPN 11%</span></li>
                        </ul>
                    </div>

                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya tertarik konsultasi Paket Maintenance Bulanan Restoran') }}"
                       target="_blank" rel="noopener"
                       class="w-full py-3 bg-[#0F172A] hover:bg-[#059669] text-white font-semibold rounded-lg text-center text-xs sm:text-sm transition-colors flex items-center justify-center min-h-[44px]">
                        Minta Penawaran Bulanan &rarr;
                    </a>
                </div>

                {{-- Plan 2 --}}
                <div class="bg-[#0F172A] text-white rounded-xl p-6 sm:p-7 border-2 border-[#059669] flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 bg-[#059669] text-white rounded">
                            Gedung &amp; Ruko (Populer)
                        </span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-white text-xl mt-4 mb-2">Triwulan (Quarterly Care)</h3>
                        <p class="text-xs text-slate-300 mb-5">Untuk kompleks ruko, perkantoran, hotel, dan apartemen bertingkat.</p>

                        <ul class="space-y-2.5 text-xs sm:text-sm text-slate-200 mb-7">
                            <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">+</span><span>Hydro-Jetting Air Tekanan Tinggi 300 Bar</span></li>
                            <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">+</span><span>Maintenance Vertical Riser Stack</span></li>
                            <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">+</span><span>Opsi Inspeksi Kamera Pipa (Area Jawa &amp; Lampung)</span></li>
                            <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">+</span><span>Dedicated Account Manager &amp; Shift Malam</span></li>
                        </ul>
                    </div>

                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya tertarik proposal Paket Triwulan Gedung/Ruko') }}"
                       target="_blank" rel="noopener"
                       class="w-full py-3 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg text-center text-xs sm:text-sm transition-colors flex items-center justify-center min-h-[44px]">
                        Minta Proposal Triwulan &rarr;
                    </a>
                </div>

                {{-- Plan 3 --}}
                <div class="bg-[#FFFFFF] rounded-xl p-6 sm:p-7 border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded">
                            Pabrik &amp; Mall
                        </span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-xl mt-4 mb-2">Semesteran (Bi-Annual)</h3>
                        <p class="text-xs text-[#475569] mb-5">Untuk kawasan industri manufaktur, pusat perbelanjaan, dan fasilitas kesehatan.</p>

                        <ul class="space-y-2.5 text-xs sm:text-sm text-[#475569] mb-7">
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Pembersihan Gutter &amp; Bak Kontrol Utama</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Pengerjaan Mekanis Tanpa Kimia Korosif</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Berita Acara &amp; Laporan Audit Pengerjaan</span></li>
                            <li class="flex items-start gap-2"><span class="text-[#059669] font-bold">+</span><span>Termin Pembayaran SPK Korporasi</span></li>
                        </ul>
                    </div>

                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin konsultasi Paket Industri/Mall Semesteran') }}"
                       target="_blank" rel="noopener"
                       class="w-full py-3 bg-[#0F172A] hover:bg-[#059669] text-white font-semibold rounded-lg text-center text-xs sm:text-sm transition-colors flex items-center justify-center min-h-[44px]">
                        Minta Penawaran Industri &rarr;
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. PROPOSAL BOX --}}
        <div class="bg-[#FFFFFF] rounded-xl p-6 sm:p-10 border border-[#E2E8F0] flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Proposal Kerjasama B2B</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#0F172A]">
                    Butuh Proposal Resmi &amp; Company Profile?
                </h2>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Dapatkan proposal penawaran kerja sama lengkap beserta salinan NIB, NPWP, dan legalitas PT Jawa Jaya Group (J&amp;J Group) untuk tim manajemen atau procurement Anda.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0 w-full lg:w-auto">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, tolong kirimkan PDF Proposal B2B & Company Profile PT Jawa Jaya Group') }}"
                   target="_blank" rel="noopener"
                   class="px-6 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-center text-sm min-h-[44px] flex items-center justify-center">
                    Minta Proposal via WhatsApp
                </a>
                <a href="{{ route('tentang-kami.profil') }}"
                   class="px-6 py-3.5 bg-[#F8FAFC] hover:bg-slate-100 text-[#0F172A] border border-[#E2E8F0] font-semibold rounded-lg transition-colors text-center text-sm min-h-[44px] flex items-center justify-center">
                    Lihat /profil Perusahaan
                </a>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-12 bg-[#0F172A] text-white text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold mb-3">
            Jadwalkan Survey Lokasi oleh Engineer Rootera
        </h2>
        <p class="text-slate-300 mb-6 text-sm sm:text-base">
            Tim teknis kami siap meninjau jalur pipa gedung Anda dan menyusun proposal kontrak B2B.
        </p>
        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin request Survey Lokasi untuk kontrak B2B gedung kami') }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center justify-center px-7 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-sm min-h-[44px]">
            <span>Booking Survey Lokasi (WA 24 Jam)</span>
        </a>
    </div>
</section>
@endsection
