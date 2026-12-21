@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$profilBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Profil Perusahaan', 'item' => url('/profil')],
    ],
];
$profilSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['AboutPage', 'WebPage'],
    '@id' => url('/profil') . '#webpage',
    'url' => url('/profil'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'about' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing',
        'parentOrganization' => [
            '@type' => 'Organization',
            'name' => 'PT Jawa Jaya Group',
        ],
        'telephone' => '+6281385404000',
        'email' => 'info@rooteraplumbing.id',
        'url' => url('/'),
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($profilBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($profilSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO & LEGALITAS --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">Profil Perusahaan</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                    PT Jawa Jaya Group (PT J&amp;J Group)
                </p>
                <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                    Profil Perusahaan Rootera Plumbing
                </h1>
                <p class="text-base sm:text-lg text-[#475569] leading-relaxed mb-6">
                    Divisi teknis spesialis pembersihan saluran pipa mampet dan gutter non-destruktif di bawah naungan resmi <strong>PT Jawa Jaya Group (PT J&amp;J Group)</strong>. Seluruh pengerjaan menggunakan mesin spiral elektrik RIDGID, hydro-jetting, dan inspeksi kamera CCTV tanpa membongkar keramik atau struktur bangunan.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing (PT Jawa Jaya Group), saya ingin meminta company profile atau penawaran kerja sama B2B.') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm rounded-lg transition-colors min-h-[44px]">
                        <span>Konsultasi B2B via WhatsApp</span>
                    </a>
                    <a href="{{ route('b2b.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#0F172A] font-semibold text-sm rounded-lg border border-[#E2E8F0] transition-colors min-h-[44px]">
                        <span>Layanan Kontrak Komersial</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#475569] mb-4">Identitas Entitas &amp; Legalitas</p>
                <dl class="space-y-3 text-sm">
                    <div class="pb-3 border-b border-[#E2E8F0]">
                        <dt class="text-xs text-[#475569]">Brand Operasional</dt>
                        <dd class="font-bold text-[#0F172A] mt-0.5">Rootera Plumbing</dd>
                    </div>
                    <div class="pb-3 border-b border-[#E2E8F0]">
                        <dt class="text-xs text-[#475569]">Perusahaan Induk</dt>
                        <dd class="font-bold text-[#0F172A] mt-0.5">PT Jawa Jaya Group (PT J&amp;J Group)</dd>
                    </div>
                    <div class="pb-3 border-b border-[#E2E8F0]">
                        <dt class="text-xs text-[#475569]">Kelengkapan Dokumen B2B</dt>
                        <dd class="font-semibold text-[#0F172A] mt-0.5">NIB, NPWP, SPPKP, Faktur Pajak PPN 11%, SPK Resmi</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#475569]">Batas Ruang Lingkup</dt>
                        <dd class="font-semibold text-[#0F172A] mt-0.5">Spesialis Pipa &amp; Gutter (Bukan Sedot WC)</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

{{-- 2. FAKTA CEPAT --}}
<section class="bg-[#F8FAFC] border-b border-[#E2E8F0] py-10 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">
                Fakta Cepat Operasional
            </h2>
            <p class="text-sm text-[#475569] mt-1">Ringkasan kapasitas dan struktur layanan teknis Rootera Plumbing di lapangan.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5">
                <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">{{ $cityCount ?? 0 }}+ Kota</div>
                <div class="text-xs sm:text-sm font-semibold text-[#0F172A] mt-1">{{ $districtCount ?? 0 }}+ Kecamatan Terpetakan</div>
                <p class="text-xs text-[#475569] mt-1">Basis layanan wilayah aktif yang terdata di sistem Rootera.</p>
            </div>
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5">
                <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">24 Jam</div>
                <div class="text-xs sm:text-sm font-semibold text-[#0F172A] mt-1">Operasional &amp; Shift Malam</div>
                <p class="text-xs text-[#475569] mt-1">Penanganan darurat hunian maupun maintenance luar jam tutup resto.</p>
            </div>
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5">
                <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#059669]">Tanpa Bongkar</div>
                <div class="text-xs sm:text-sm font-semibold text-[#0F172A] mt-1">Metode Mekanis Presisi</div>
                <p class="text-xs text-[#475569] mt-1">Spiral elektrik RIDGID dan hydro-jet aman untuk struktur pipa PVC.</p>
            </div>
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5">
                <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A]">30 Hari</div>
                <div class="text-xs sm:text-sm font-semibold text-[#0F172A] mt-1">Garansi Pelancaran Pipa</div>
                <p class="text-xs text-[#475569] mt-1">Berlaku untuk pekerjaan pelancaran saluran (non-diagnostik CCTV).</p>
            </div>
        </div>
    </div>
</section>

{{-- 3. LAYANAN INTI --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Kompetensi Teknis</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                    Layanan Inti Spesialis Saluran Pipa &amp; Gutter
                </h2>
                <p class="text-sm text-[#475569] mt-1.5 max-w-2xl">
                    Rootera Plumbing berfokus eksklusif pada pembersihan dan pelancaran saluran pembuangan air serta gutter komersial — <strong>bukan jasa sedot WC atau kuras septic tank</strong>.
                </p>
            </div>
            <a href="{{ route('layanan') }}" class="text-sm font-semibold text-[#059669] hover:text-[#047857] shrink-0">
                Lihat Detail Layanan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($serviceCategories as $cat)
                @php
                    $isCctvCat = \Illuminate\Support\Str::contains(strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? '')), ['cctv', 'kamera', 'inspeksi']);
                @endphp
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded bg-white border border-[#E2E8F0] text-[#475569]">
                                {{ $isCctvCat ? 'Diagnostik Visual' : 'Pelancaran Mekanis' }}
                            </span>
                        </div>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mb-2">
                            <a href="{{ route('layanan.show', $cat->slug) }}" class="hover:text-[#059669] transition-colors">
                                {{ $cat->name }}
                            </a>
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            {{ $cat->short_description ?? \Illuminate\Support\Str::limit(strip_tags($cat->description ?? ''), 130) }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2E8F0] flex items-center justify-between text-xs">
                        <span class="text-[#475569] font-medium">
                            {{ $isCctvCat ? 'Rekaman HD & Titik Lokasi' : 'Tuntas Tanpa Bongkar' }}
                        </span>
                        <a href="{{ route('layanan.show', $cat->slug) }}" class="font-semibold text-[#059669] hover:text-[#047857]">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. AREA LAYANAN --}}
<section class="bg-[#F8FAFC] border-b border-[#E2E8F0] py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Cakupan Operasional</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                Pembagian Area Siaga Harian &amp; Jaringan Proyek Regional
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6">
                <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#059669] bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded mb-3">
                    Tim Siaga Harian (Quick Response)
                </span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-2">
                    Cabang &amp; Hub Layanan Harian
                </h3>
                <p class="text-sm text-[#475569] leading-relaxed mb-4">
                    Pengerahan teknisi harian ke lokasi hunian, ruko, dan outlet F&amp;B dalam estimasi 30–60 menit pada zona cabang utama:
                </p>
                <ul class="space-y-2 text-sm text-[#0F172A]">
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-2 shrink-0"></span>
                        <span><strong>Jabodetabek</strong> — Jakarta (Timur/Selatan/Barat/Utara/Pusat), Bogor, Depok, Tangerang, Bekasi.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-2 shrink-0"></span>
                        <span><strong>Semarang – Demak</strong> — Area perkotaan Semarang, Ungaran, dan sekitarnya.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-2 shrink-0"></span>
                        <span><strong>Provinsi Lampung</strong> — Seluruh 15 kota dan kabupaten di Provinsi Lampung.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-2 shrink-0"></span>
                        <span><strong>Palembang Raya (Sumsel)</strong> — 18 kecamatan Kota Palembang, Banyuasin, dan Ogan Ilir (layanan mekanis pelancaran pipa).</span>
                    </li>
                </ul>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#0F172A] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-0.5 rounded mb-3">
                        Jaringan Operasional PT Jawa Jaya Group
                    </span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-2">
                        Seluruh Pulau Jawa (Terjadwal &amp; Proyek B2B)
                    </h3>
                    <p class="text-sm text-[#475569] leading-relaxed mb-4">
                        Melalui jaringan operasional induk perusahaan PT Jawa Jaya Group, kami menerima mobilisasi terjadwal untuk proyek komersial, gedung perkantoran, pabrik, serta kontrak pemeliharaan jaringan cabang F&amp;B di seluruh Pulau Jawa:
                    </p>
                    <ul class="space-y-2 text-sm text-[#0F172A] mb-5">
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0F172A] mt-2 shrink-0"></span>
                            <span><strong>Banten &amp; Jawa Barat</strong> — Serang, Cilegon, Bandung Raya, Karawang, Cikarang, Cirebon.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0F172A] mt-2 shrink-0"></span>
                            <span><strong>Jawa Tengah &amp; DI Yogyakarta</strong> — Solo Raya, Yogyakarta, Magelang, Purwokerto, Tegal.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0F172A] mt-2 shrink-0"></span>
                            <span><strong>Jawa Timur</strong> — Surabaya, Sidoarjo, Gresik, Malang, dan kawasan industri sekitarnya.</span>
                        </li>
                    </ul>
                </div>
                <div class="pt-4 border-t border-[#E2E8F0]">
                    <a href="{{ route('area-layanan') }}" class="text-sm font-semibold text-[#059669] hover:text-[#047857]">
                        Buka Direktori Wilayah Layanan &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. ALUR KERJA & STANDAR K3 --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Standar Operasional Prosedur</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mb-3">
                    Alur Kerja Non-Destruktif &amp; K3
                </h2>
                <p class="text-sm text-[#475569] leading-relaxed mb-5">
                    Teknisi bekerja dengan perlindungan area lantai, APD lengkap, dan kabel baja fleksibel — tanpa soda api ataupun bahan kimia korosif yang merusak sambungan lem PVC.
                </p>
                <a href="{{ route('tentang-kami.sop-sanitasi-k3') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#059669] hover:text-[#047857]">
                    <span>Baca Detail SOP Sanitasi &amp; K3</span> &rarr;
                </a>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5">
                    <span class="text-xs font-bold text-[#059669]">01 / DIAGNOSA &amp; PROTEKSI</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-1.5">Pemeriksaan Titik Sumbatan</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Identifikasi jalur pipa dan pemasangan alas kerja pelindung sebelum mesin masuk area dapur atau kamar mandi.
                    </p>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5">
                    <span class="text-xs font-bold text-[#059669]">02 / EKSEKUSI MEKANIS</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-1.5">Spiral RIDGID &amp; Hydro-Jet</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Penghancuran kerak lemak dan sumbatan padat mengikuti lekukan P-trap tanpa membongkar keramik lantai.
                    </p>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5">
                    <span class="text-xs font-bold text-[#059669]">03 / UJI ALIR DEBIT AIR</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-1.5">Verifikasi Kelancaran Penuh</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Pengujian pengaliran air volume tinggi di depan pelanggan sebelum proses serah terima selesai.
                    </p>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5">
                    <span class="text-xs font-bold text-[#059669]">04 / SANITASI &amp; DOKUMEN</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-1.5">Kebersihan &amp; Digital Invoice</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Area dibersihkan ulang, sisa kerak dikemas rapi, disertai penerbitan digital invoice berstempel resmi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. SEGMEN KLIEN & MITRA NYATA --}}
<section class="bg-[#F8FAFC] border-b border-[#E2E8F0] py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Portofolio Segmen</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                    Segmen Properti &amp; Mitra Korporat
                </h2>
                <p class="text-sm text-[#475569] mt-1">
                    Menangani kebutuhan residensial hingga kontrak pemeliharaan komersial dan industri.
                </p>
            </div>
            <a href="{{ route('tentang-kami.portofolio-klien') }}" class="text-sm font-semibold text-[#059669] hover:text-[#047857] shrink-0">
                Lihat Studi Kasus Klien &rarr;
            </a>
        </div>

        @if(isset($sectors) && $sectors->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            @foreach($sectors->take(6) as $sector)
            <a href="{{ route('b2b.sector', $sector->slug) }}" class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] rounded-xl p-5 transition-colors block">
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mb-1.5">{{ $sector->sector_name ?? $sector->name }}</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed line-clamp-2">
                    {{ $sector->short_description ?? \Illuminate\Support\Str::limit(strip_tags($sector->solutions_offered ?? 'Maintenance saluran pipa mampet & gutter berkala.'), 110) }}
                </p>
            </a>
            @endforeach
        </div>
        @endif

        @if(isset($partners) && $partners->isNotEmpty())
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-6">
            <p class="text-xs font-bold uppercase tracking-wider text-[#475569] mb-4">Klien &amp; Mitra Terdaftar</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4 items-center">
                @foreach($partners as $partner)
                <div class="h-14 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg px-3 py-2 flex items-center justify-center">
                    <img src="{{ $partner->logo_url }}"
                         alt="{{ $partner->nama_mitra ?? 'Mitra Rootera Plumbing' }}"
                         loading="lazy"
                         decoding="async"
                         class="max-h-9 max-w-full object-contain">
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

{{-- 7. KANAL KONTAK RESMI --}}
<section class="bg-[#FFFFFF] py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#0F172A] text-white rounded-xl p-6 sm:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Kanal Komunikasi Resmi</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white tracking-tight mb-3">
                        Hubungi Tim Operasional &amp; B2B Rootera Plumbing
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed mb-5">
                        Untuk pengajuan vendor B2B, permintaan faktur pajak, kontrak maintenance berkala, atau panggilan darurat 24 jam, hubungi jalur resmi kami di bawah ini.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-4">
                            <div class="text-xs text-slate-400">Telepon &amp; WhatsApp Resmi 24 Jam</div>
                            <a href="tel:+6281385404000" class="font-bold text-white hover:text-emerald-400 mt-0.5 inline-block">+62 813-8540-4000</a>
                        </div>
                        <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-4">
                            <div class="text-xs text-slate-400">Email Resmi Korporat</div>
                            <a href="mailto:info@rooteraplumbing.id" class="font-bold text-white hover:text-emerald-400 mt-0.5 inline-block">info@rooteraplumbing.id</a>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 mt-4">
                        Kantor Pusat &amp; Workshop Utama: Gg. Mawar No.6B.1, Cijantung, Kec. Ps. Rebo, Kota Jakarta Timur 13770.
                    </p>
                </div>

                <div class="lg:col-span-5 flex flex-col gap-3">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin menghubungi tim operasional / B2B.') }}"
                       target="_blank" rel="noopener"
                       class="w-full py-3.5 px-5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm rounded-lg text-center transition-colors min-h-[44px] flex items-center justify-center">
                        <span>WhatsApp Tim Resmi Sekarang</span>
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="w-full py-3.5 px-5 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm rounded-lg border border-slate-700 text-center transition-colors min-h-[44px] flex items-center justify-center">
                        <span>Formulir Kontak &amp; Lokasi Workshop</span>
                    </a>
                    <div class="flex flex-wrap gap-x-4 gap-y-2 pt-2 text-xs text-slate-300">
                        <a href="{{ route('tentang-kami') }}" class="hover:text-emerald-400">Tentang Kami</a>
                        <a href="{{ route('tentang-kami.holding-jj-group') }}" class="hover:text-emerald-400">PT Jawa Jaya Group</a>
                        <a href="{{ route('tentang-kami.peralatan-teknologi') }}" class="hover:text-emerald-400">Armada &amp; Mesin</a>
                        <a href="{{ route('garansi') }}" class="hover:text-emerald-400">Kebijakan Garansi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
