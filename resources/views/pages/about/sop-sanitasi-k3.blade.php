@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$sopSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['Article', 'WebPage'],
    '@id' => url('/tentang-kami/sop-sanitasi-k3') . '#webpage',
    'url' => url('/tentang-kami/sop-sanitasi-k3'),
    'headline' => $seo['title'],
    'description' => $seo['description'],
    'author' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'url' => url('/'),
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
        ],
    ],
];

$sopBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'SOP & Protokol K3', 'item' => url('/tentang-kami/sop-sanitasi-k3')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($sopSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($sopBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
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
            <span class="text-[#0F172A] font-semibold">SOP Sanitasi &amp; K3</span>
        </nav>

        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Keselamatan Kerja &amp; Higiene Properti
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                SOP Sanitasi &amp; Protokol K3 Pengerjaan Pipa Tanpa Bongkar
            </h1>
            <p class="text-base sm:text-lg text-[#475569] leading-relaxed mb-8">
                Standar operasional prosedur Rootera Plumbing (PT Jawa Jaya Group) memastikan seluruh proses pelancaran saluran dilakukan higienis, aman bagi instalasi pipa PVC, tanpa soda api korosif, dan bebas merusak lantai properti.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="font-bold text-[#0F172A] text-sm">Zero Chemical Hazard</div>
                    <p class="text-xs text-[#475569] mt-1">Tanpa bahan kimia soda api atau asam keras yang merusak sambungan pipa.</p>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="font-bold text-[#0F172A] text-sm">Sanitized Gear &amp; APD</div>
                    <p class="text-xs text-[#475569] mt-1">Sterilisasi kabel spiral baja dan penggunaan APD standar lapangan.</p>
                </div>
                <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4">
                    <div class="font-bold text-[#0F172A] text-sm">Garansi Flow 30 Hari</div>
                    <p class="text-xs text-[#475569] mt-1">Uji alir debit air maksimal dengan proteksi tertulis pasca pelancaran.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. APD & TECHNICIAN SHOWCASE --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Standardisasi Proteksi Diri</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                Perlengkapan APD K3 Teknisi Lapangan Rootera
            </h2>
            <p class="text-sm text-[#475569] mt-2 leading-relaxed">
                Sebelum memulai pengerjaan di lokasi hunian, restoran, maupun gedung komersial, teknisi wajib menerapkan standar proteksi K3 lengkap.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                <div class="p-5 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base">Sarung Tangan Heavy-Duty Anti-Slip</h3>
                        <span class="text-[11px] font-semibold bg-[#F8FAFC] text-[#059669] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Proteksi Mekanis</span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Melindungi tangan teknisi dari gesekan kabel spiral baja RIDGID saat rotasi kecepatan tinggi serta mencegah kontak langsung dengan mikroba saluran.
                    </p>
                </div>

                <div class="p-5 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base">Sepatu Boot Safety &amp; Pelindung Alas Footwear</h3>
                        <span class="text-[11px] font-semibold bg-[#F8FAFC] text-[#0F172A] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Higiene Lantai</span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Memastikan teknisi tidak membawa debu atau kotoran luar ke dalam area lantai bersih hunian, dapur restoran, maupun fasilitas steril.
                    </p>
                </div>

                <div class="p-5 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base">Respirator Mask &amp; Safety Goggles</h3>
                        <span class="text-[11px] font-semibold bg-[#F8FAFC] text-[#0F172A] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Proteksi Pernapasan</span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Melindungi teknisi dari cipratan air limbah serta uap gas amonia yang terperangkap dalam saluran saat pengerjaan hydro-jetting.
                    </p>
                </div>

                <div class="p-5 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base">Seragam Kerja Resmi &amp; ID Card Terverifikasi</h3>
                        <span class="text-[11px] font-semibold bg-[#F8FAFC] text-[#059669] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Kredibilitas B2B</span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Setiap personel mengenakan seragam kerja berlogo Rootera Plumbing dan kartu identitas resmi untuk keamanan pelanggan hunian maupun gedung.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#FFFFFF]">
                    <img src="{{ asset('images/dokumentasi/teknisi-apd-lengkap-sink-pabrik-makanan.webp') }}"
                         alt="Protokol APD Teknisi Rootera Plumbing Bekerja di Lapangan"
                         width="600"
                         height="460"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-[380px] sm:h-[420px] object-cover">
                    <div class="p-4 border-t border-[#E2E8F0] flex items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-[#0F172A]">Protokol Lapangan K3 Aktif</div>
                            <div class="text-xs text-[#475569]">Pemeriksaan kesiapan alat dan APD berkala</div>
                        </div>
                        <span class="text-xs bg-[#059669] text-white px-3 py-1 rounded font-semibold shrink-0">Verified K3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. 3-STEP STERILIZATION TIMELINE --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Higiene &amp; Sterilitas Alat</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                Protokol Desinfeksi Mesin Ridgid &amp; Hydro-Jetting
            </h2>
            <p class="text-sm text-[#475569] mt-2 leading-relaxed">
                Kabel spiral baja, selang hydro-jetting, dan nozzle disterilkan sebelum dan sesudah masuk ke lokasi pelanggan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">TAHAP 01</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-1 mb-2">Pre-Wash &amp; High Pressure Clean</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Pembersihan sisa endapan lemak dan tanah pada kabel spiral baja Ridgid menggunakan semprotan jet air bertekanan pasca pengerjaan.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Workshop Clearance</div>
            </div>

            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">TAHAP 02</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-1 mb-2">Desinfeksi Cairan Antiseptik</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Pembilasan kabel spiral dengan cairan antiseptik ramah lingkungan untuk membasmi bakteri dan bau tidak sedap sebelum masuk area bersih.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Sterilisasi Kuman</div>
            </div>

            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#059669]">TAHAP 03</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-1 mb-2">Storage &amp; Sealed Box Container</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Penyimpanan mesin dan aksesori nozzle ke dalam wadah box tertutup agar tetap bersih hingga siap dipakai di lokasi berikutnya.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Ready for Site Dispatch</div>
            </div>
        </div>
    </div>
</section>

{{-- 4. TABEL KOMPARASI --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Standar Kerja Berbeda</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                Komparasi Standar K3 Rootera vs Jasa Konvensional
            </h2>
        </div>

        <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="bg-[#0F172A] text-white text-xs sm:text-sm">
                            <th class="py-4 px-5 font-bold w-1/3">Aspek Penanganan</th>
                            <th class="py-4 px-5 font-bold w-1/3 bg-[#059669] text-white">Rootera Plumbing (SOP K3)</th>
                            <th class="py-4 px-5 font-bold w-1/3 bg-slate-800 text-slate-300">Jasa Konvensional</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-xs sm:text-sm">
                        <tr>
                            <td class="py-4 px-5 font-bold text-[#0F172A]">
                                <div>Penggunaan Bahan Kimia</div>
                                <div class="text-xs text-[#475569] font-normal mt-0.5">Keamanan pipa PVC &amp; lingkungan</div>
                            </td>
                            <td class="py-4 px-5 bg-emerald-50/50 font-semibold text-[#0F172A] border-x border-[#E2E8F0]">
                                <strong>100% Bebas Chemical Korosif</strong> &mdash; Tanpa soda api atau asam pekat, memakai metode mekanis fleksibel.
                            </td>
                            <td class="py-4 px-5 text-[#475569]">
                                Sering memakai soda api pekat yang berisiko melunakkan pipa PVC dan melepas lem sambungan.
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-bold text-[#0F172A]">
                                <div>Proteksi Lantai &amp; Properti</div>
                                <div class="text-xs text-[#475569] font-normal mt-0.5">Mencegah goresan keramik/marmer</div>
                            </td>
                            <td class="py-4 px-5 bg-emerald-50/50 font-semibold text-[#0F172A] border-x border-[#E2E8F0]">
                                <strong>Proteksi Area Kerja</strong> &mdash; Memakai pelindung footwear, matras kerja, dan alas pelindung area basah.
                            </td>
                            <td class="py-4 px-5 text-[#475569]">
                                Umumnya tanpa alas pelindung sehingga berisiko mengotori atau menggores lantai.
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-bold text-[#0F172A]">
                                <div>Sterilisasi Mesin &amp; Alat</div>
                                <div class="text-xs text-[#475569] font-normal mt-0.5">Pembersihan kabel spiral &amp; nozzle</div>
                            </td>
                            <td class="py-4 px-5 bg-emerald-50/50 font-semibold text-[#0F172A] border-x border-[#E2E8F0]">
                                <strong>Desinfeksi 3-Step</strong> &mdash; Kabel spiral dan selang dicuci antiseptik setelah pengerjaan.
                            </td>
                            <td class="py-4 px-5 text-[#475569]">
                                Alat sering langsung dibawa antar lokasi tanpa pembersihan menyeluruh.
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-bold text-[#0F172A]">
                                <div>Manajemen Bau &amp; Residu</div>
                                <div class="text-xs text-[#475569] font-normal mt-0.5">Kebersihan pasca kerja</div>
                            </td>
                            <td class="py-4 px-5 bg-emerald-50/50 font-semibold text-[#0F172A] border-x border-[#E2E8F0]">
                                <strong>Mopping &amp; Sanitasi</strong> &mdash; Area dikeringkan, sisa kotoran dikemas kantong rapat anti-bocor.
                            </td>
                            <td class="py-4 px-5 text-[#475569]">
                                Residu lemak dan genangan sering tertinggal di sekitar lubang saluran.
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-bold text-[#0F172A]">
                                <div>Jaminan &amp; Legitimasi</div>
                                <div class="text-xs text-[#475569] font-normal mt-0.5">Garansi &amp; dokumen B2B</div>
                            </td>
                            <td class="py-4 px-5 bg-emerald-50/50 font-semibold text-[#0F172A] border-x border-[#E2E8F0]">
                                <strong>Garansi 30 Hari &amp; Faktur PPN</strong> &mdash; Digital invoice resmi dengan respon klaim &lt;24 jam.
                            </td>
                            <td class="py-4 px-5 text-[#475569]">
                                Umumnya tanpa jaminan tertulis resmi dan tanpa faktur perusahaan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- 5. PROTOKOL SEKTOR SPESIFIK --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Sektor Spesifik</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 tracking-tight">
                Protokol Sanitasi Berdasarkan Sektor Properti
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider bg-white text-[#0F172A] px-2.5 py-0.5 rounded border border-[#E2E8F0]">F&amp;B &amp; Restoran</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-3 mb-2">Dapur Resto &amp; Grease Trap</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Pembersihan grease trap tanpa kontaminasi area penyajian makanan dan tanpa aroma minyak menyengat. Didukung opsi pengerjaan shift malam.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Standar Food-Area Hygiene</div>
            </div>

            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider bg-white text-[#0F172A] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Hunian &amp; High-Rise</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-3 mb-2">Rumah &amp; Apartemen</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Pemakaian matras protective sheet di bawah wastafel dan lantai agar tidak menggores keramik atau marmer, menggunakan mesin spiral fleksibel.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Proteksi Permukaan Lantai</div>
            </div>

            <div class="bg-[#F8FAFC] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider bg-white text-[#0F172A] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Medis &amp; Industri</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-lg mt-3 mb-2">Fasilitas Kesehatan &amp; Pabrik</h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                        Penanganan drainase non-infeksius dan jalur limbah pabrik dengan SOP steril, respirator APD, serta kepatuhan aturan keselamatan kerja gedung.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#059669]">Kepatuhan Regulasi K3</div>
            </div>
        </div>
    </div>
</section>

{{-- 6. QUALITY CHECKLIST & CTA --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="bg-[#FFFFFF] rounded-xl p-6 sm:p-10 border border-[#E2E8F0]">
            <div class="mb-8 pb-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Quality Assurance Sheet</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                        5-Point Checklist Verifikasi Pasca Kerja
                    </h2>
                </div>
                <span class="text-xs font-semibold bg-[#F8FAFC] text-[#0F172A] px-3 py-1.5 rounded border border-[#E2E8F0] self-start sm:self-center">Inspection Standard Rootera</span>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">01. Tes Alir Debit Air Maksimal (Drain Flow Test)</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1 leading-relaxed">
                        Pengujian pembuangan air berulang dengan volume tinggi di hadapan pelanggan untuk memastikan aliran lancar tanpa genangan.
                    </p>
                </div>
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">02. Pembersihan &amp; Sanitasi Area Kerja</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1 leading-relaxed">
                        Teknisi membersihkan cipratan air di sekitar washbasin atau floor drain dan mengepel area kerja agar kembali bersih dan kering.
                    </p>
                </div>
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">03. Pembilasan Pipa &amp; Netralisir Bau</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1 leading-relaxed">
                        Pembilasan saluran dengan cairan karbol antiseptik di sekitar mulut pipa agar bau limbah tidak tertinggal.
                    </p>
                </div>
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">04. Pengemasan Residu Kantong Anti-Bocor</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1 leading-relaxed">
                        Sisa endapan kerak atau lemak yang terangkat dikemas rapat dalam wadah plastik anti-bocor.
                    </p>
                </div>
                <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">05. Serah Terima Digital Invoice &amp; Garansi 30 Hari</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1 leading-relaxed">
                        Penerbitan bukti faktur digital resmi yang terkirim ke WhatsApp pelanggan sebagai dasar garansi pelancaran 30 hari.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-[#0F172A] text-white rounded-xl p-8 sm:p-10 text-center">
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold mb-3">
                Percayakan Sanitasi Pipa pada Teknisi Berstandar K3
            </h2>
            <p class="text-slate-300 text-sm max-w-2xl mx-auto mb-6 leading-relaxed">
                Teknisi Rootera Plumbing (PT Jawa Jaya Group) siap bertugas dengan perlengkapan APD lengkap, alat tersanitasi, dan metode tanpa bongkar.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin order pelancaran pipa mampet berstandar K3 & higienis') }}"
                   target="_blank" rel="noopener"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-sm min-h-[44px]">
                    <span>Hubungi Customer Care (WA 24 Jam)</span>
                </a>
                <a href="{{ route('garansi') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-lg border border-slate-700 transition-colors text-sm min-h-[44px]">
                    <span>Pelajari Ketentuan Garansi</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
