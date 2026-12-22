@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$holdingSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['AboutPage', 'WebPage'],
    '@id' => url('/tentang-kami/holding-jj-group') . '#webpage',
    'url' => url('/tentang-kami/holding-jj-group'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'mainEntity' => [
        '@type' => 'Organization',
        'name' => 'PT Jawa Jaya Group (J&J Group)',
        'url' => url('/tentang-kami/holding-jj-group'),
        'logo' => asset('images/JnJ.webp'),
        'telephone' => config('rootera.telephone', '+6281385404000'),
        'subOrganization' => [
            '@type' => 'Plumber',
            'name' => 'Rootera Plumbing',
            'url' => url('/'),
            'telephone' => config('rootera.telephone', '+6281385404000'),
        ],
    ],
];
$holdingBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'PT Jawa Jaya Group', 'item' => url('/tentang-kami/holding-jj-group')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($holdingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($holdingBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO HEADER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('tentang-kami') }}" class="hover:text-[#059669] transition-colors">Tentang Kami</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">PT Jawa Jaya Group</span>
        </nav>

        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Induk Perusahaan &amp; Holding Legalitas Resmi
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                PT Jawa Jaya Group (J&amp;J Group) &amp; Entitas Rootera Plumbing
            </h1>
            <p class="text-base sm:text-lg text-[#475569] leading-relaxed">
                Lebih dari 10 tahun pengalaman manajemen rantai pasok dan operasional layanan teknis. Rootera Plumbing merupakan divisi spesialis pembersihan saluran pipa mampet dan gutter non-destruktif di bawah naungan resmi PT Jawa Jaya Group.
            </p>
        </div>
    </div>
</section>

{{-- 2. CORPORATE OVERVIEW --}}
<section class="bg-[#F8FAFC] border-b border-[#E2E8F0] py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-14">
            <div class="lg:col-span-5">
                <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-8 flex flex-col items-center justify-center text-center">
                    <img src="{{ asset('images/JnJ.webp') }}"
                         alt="Logo Holding PT Jawa Jaya Group (J&J Group) Indonesia"
                         width="320"
                         height="180"
                         loading="lazy"
                         decoding="async"
                         class="w-44 h-auto object-contain mb-4">
                    <p class="font-['Plus_Jakarta_Sans',sans-serif] text-sm font-bold text-[#0F172A]">PT Jawa Jaya Group</p>
                    <p class="text-xs text-[#475569] mt-1">Holding Operasional &amp; Dukungan Logistik B2B</p>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Latar Belakang &amp; Kekuatan Ekosistem</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                    Landasan Kuat Untuk Layanan Pembersihan Saluran Tanpa Bongkar
                </h2>
                <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                    <strong>PT Jawa Jaya Group (J&amp;J Group)</strong> menyediakan armada kendaraan operasional, perangkat keras mesin berat Amerika (RIDGID &amp; SeeSnake CCTV), serta sistem standar kerja K3 bagi teknisi lapangan Rootera Plumbing — bukan jasa sedot WC konvensional.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-3">
                    <div class="bg-[#FFFFFF] p-4 rounded-xl border border-[#E2E8F0]">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-extrabold text-[#0F172A]">10+ Tahun</div>
                        <div class="text-xs text-[#475569] mt-0.5">Rekam Jejak Korporasi</div>
                    </div>
                    <div class="bg-[#FFFFFF] p-4 rounded-xl border border-[#E2E8F0]">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-extrabold text-[#059669]">Pulau Jawa</div>
                        <div class="text-xs text-[#475569] mt-0.5">Plus Lampung &amp; Palembang</div>
                    </div>
                    <div class="bg-[#FFFFFF] p-4 rounded-xl border border-[#E2E8F0] col-span-2 sm:col-span-1">
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-extrabold text-[#0F172A]">24 Jam</div>
                        <div class="text-xs text-[#475569] mt-0.5">Siaga Respon &amp; Shift Malam</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4 PILAR TATA KELOLA --}}
        <div class="mb-14">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Standar Tata Kelola</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    4 Nilai Utama Operasional PT Jawa Jaya Group
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                    <div class="text-xs font-bold text-[#059669] mb-2">01 / PRESISI TEKNIS</div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-2">Kualitas Alat Standar Industri</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Peralatan menggunakan standar mesin elektrik RIDGID dan unit hydro-jetting bertekanan terkalibrasi tanpa merusak pipa.
                    </p>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                    <div class="text-xs font-bold text-[#059669] mb-2">02 / TRANSPARANSI</div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-2">Transparansi Harga B2B</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Tidak ada biaya tersembunyi di lapangan. Seluruh pengerjaan dilengkapi bukti digital invoice dan estimasi jelas di muka.
                    </p>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                    <div class="text-xs font-bold text-[#059669] mb-2">03 / KESELAMATAN K3</div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-2">Standardisasi K3 &amp; Higienis</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Teknisi dilengkapi APD keselamatan kerja standar K3 serta bebas bahan kimia korosif yang merusak pipa PVC.
                    </p>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0]">
                    <div class="text-xs font-bold text-[#059669] mb-2">04 / CAKUPAN LUAS</div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mb-2">Jangkauan Luas &amp; Terstruktur</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Cabang siaga harian di Jabodetabek, Semarang–Demak, Lampung (15 kota/kab), dan Palembang Raya, ditambah operasional PT Jawa Jaya Group di seluruh Pulau Jawa.
                    </p>
                </div>
            </div>
        </div>

        {{-- LEGALITAS RESMI PERUSAHAAN --}}
        <div class="bg-[#FFFFFF] rounded-xl p-6 sm:p-8 border border-[#E2E8F0]">
            <div class="max-w-3xl mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Legalitas Resmi Perusahaan</p>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1 mb-2">
                    Kelengkapan Administrasi &amp; Dokumen Pendukung B2B
                </h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                    Untuk memenuhi persyaratan pengadaan barang dan jasa di sektor B2B, perkantoran, restoran, mall, dan kawasan industri, Rootera Plumbing didukung kelengkapan dokumen resmi PT Jawa Jaya Group:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs sm:text-sm">
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A]">NIB (Nomor Induk Berusaha)</div>
                    <div class="text-[#475569] mt-0.5">Izin Operasional Resmi</div>
                </div>

                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A]">NPWP &amp; SPPKP Perusahaan</div>
                    <div class="text-[#475569] mt-0.5">Pajak Resmi Terdaftar</div>
                </div>

                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A]">Faktur Pajak PPN 11%</div>
                    <div class="text-[#475569] mt-0.5">Penerbitan e-Faktur B2B</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. CTA SECTION --}}
<section class="py-12 bg-[#0F172A] text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold mb-3">
            Konsultasi &amp; Kerjasama B2B dengan PT Jawa Jaya Group
        </h2>
        <p class="text-slate-300 mb-6 text-sm sm:text-base">
            Tim corporate relation kami siap mendiskusikan proposal maintenance berkala dan kelengkapan legalitas pengerjaan gedung Anda.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera (PT Jawa Jaya Group), saya ingin konsultasi penawaran kerja sama B2B') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-sm min-h-[44px]">
                <span>Hubungi Customer Care B2B (WA 24 Jam)</span>
            </a>
            <a href="{{ route('tentang-kami.profil') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-lg border border-slate-700 transition-colors text-sm min-h-[44px]">
                <span>Lihat Profil Perusahaan</span>
            </a>
        </div>
    </div>
</section>
@endsection
