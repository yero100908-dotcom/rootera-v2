@extends('layouts.app')

@section('meta_title', $title ?? ($seo['title'] ?? ''))
@section('meta_description', $description ?? ($seo['description'] ?? ''))
@section('og_image', !empty($ogImage) ? (str_starts_with($ogImage, 'http') ? $ogImage : secure_url(ltrim($ogImage, '/'))) : secure_url('images/og/rootera-default.jpg'))
@section('canonical', $canonical ?? ($seo['canonical'] ?? ''))

@section('schema-markup')
<?php
$isCctv = str_contains(strtolower($category->slug ?? ''), 'cctv')
       || str_contains(strtolower($category->slug ?? ''), 'inspeksi')
       || str_contains(strtolower($category->slug ?? ''), 'deteksi')
       || str_contains(strtolower($category->slug ?? ''), 'kamera')
       || (isset($alias) && $alias && (str_contains(strtolower($alias->slug ?? ''), 'cctv') || str_contains(strtolower($alias->slug ?? ''), 'kamera') || str_contains(strtolower($alias->slug ?? ''), 'deteksi')));

$formattedPriceHome = is_numeric($category->price_home)
    ? 'Rp ' . number_format((float) $category->price_home, 0, ',', '.')
    : ($category->price_home ?: 'Hubungi CS');

$formattedPriceCorporate = is_numeric($category->price_corporate)
    ? 'Rp ' . number_format((float) $category->price_corporate, 0, ',', '.')
    : ($category->price_corporate ?: 'Hubungi CS');

$numericLowPrice = (int) preg_replace('/[^0-9]/', '', (string) ($category->price_home ?? '400000'));
if ($numericLowPrice <= 0) {
    $numericLowPrice = 400000;
}

$serviceName = isset($alias) && $alias ? 'Jasa ' . ucwords($alias->keyword) : ($isCctv ? 'Jasa Inspeksi Kamera Pipa CCTV & Pemetaan Saluran' : $category->name);
$serviceDesc = (isset($alias) && $alias && $alias->intro_override) ? $alias->intro_override : $category->description;

$schemaAreaServed = $isCctv
    ? ['Pulau Jawa', 'Jabodetabek', 'Semarang', 'Lampung']
    : ['Pulau Jawa', 'Jabodetabek', 'Semarang', 'Lampung', 'Palembang'];

$serviceSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $serviceName,
    'serviceType' => $isCctv ? ['CCTV Pipe Inspection', 'Underground Pipe Locating', 'Septic Tank Detector', 'Non-Destructive Plumbing Diagnostic'] : ['Drain Cleaning', 'Plumbing Service'],
    'description' => $serviceDesc,
    'provider' => [
        '@type' => 'Plumber',
        '@id' => url('/') . '#organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'telephone' => '+6281385404000',
    ],
    'areaServed' => $schemaAreaServed,
    'offers' => [
        '@type' => 'AggregateOffer',
        'priceCurrency' => 'IDR',
        'lowPrice' => $numericLowPrice,
        'description' => $category->price_description,
    ],
];

if (isset($aliasFaqs) && !empty($aliasFaqs)) {
    $mainFaqEntities = [];
    foreach ($aliasFaqs as $af) {
        if (!empty($af['question']) && !empty($af['answer'])) {
            $mainFaqEntities[] = [
                '@type' => 'Question',
                'name' => $af['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags($af['answer']),
                ],
            ];
        }
    }
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $mainFaqEntities,
    ];
} else {
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $isCctv ? [
            [
                '@type' => 'Question',
                'name' => 'Bagaimana cara kerja pelacakan septic tank dan bak kontrol tersembunyi dengan Sonde 512Hz?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Kepala kamera CCTV memancarkan frekuensi sinyal 512Hz dari dalam pipa di bawah tanah. Teknisi menggunakan receiver pemindai permukaan untuk melacak sinyal tepat di atas ubin/lantai tanpa membongkar keramik acak.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah pelanggan mendapatkan file rekaman video CCTV hasil inspeksi?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ya. Setiap pelanggan menerima file rekaman video HD format MP4 melalui Flashdisk, Cloud Link, atau WhatsApp beserta catatan posisi temuan di lapangan.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Berapa biaya jasa inspeksi pipa kamera CCTV di Rootera?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Biaya jasa inspeksi kamera CCTV dimulai dari ' . $formattedPriceHome . ' untuk kategori hunian rumah tangga dan ' . $formattedPriceCorporate . ' untuk kategori gedung komersial atau industri.',
                ],
            ],
        ] : [
            [
                '@type' => 'Question',
                'name' => 'Berapa lama proses pengerjaan pelancar pipa mampet Rootera?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Estimasi pengerjaan berkisar 1 hingga 2 jam tergantung tingkat kepadatan sumbatan dan panjang saluran, dilakukan tanpa membongkar keramik.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Apakah metode pembersihan Rootera aman untuk pipa paralon PVC?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Aman. Kami menggunakan kabel spiral mekanis dan hydro-jetting tanpa cairan soda api atau asam korosif sehingga sambungan dan dinding pipa PVC tetap terjaga.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Berapa biaya jasa pelancar pipa mampet tanpa bongkar di Rootera?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Tarif layanan dimulai dari ' . $formattedPriceHome . ' untuk rumah hunian dan ' . $formattedPriceCorporate . ' untuk properti komersial atau industri dengan estimasi terbuka sebelum pengerjaan.',
                ],
            ],
        ],
    ];
}

$videoSchema = $isCctv ? [
    '@context' => 'https://schema.org',
    '@type' => 'VideoObject',
    'name' => 'Video Inspeksi Kamera CCTV Pipa Saluran Air Rootera',
    'description' => 'Rekaman visual HD kamera endoscope saluran pipa yang tersumbat lemak dan retakan pipa di bawah lantai.',
    'thumbnailUrl' => [asset('images/dokumentasi/inspeksi-cctv-floor-drain-pertamina-sunter.webp')],
    'uploadDate' => '2026-01-15T08:00:00+07:00',
    'contentUrl' => asset('storage/videos/video-inspeksi-cctv-wastafel.mp4'),
] : null;
?>
<script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@if($videoSchema)
<script type="application/ld+json">{!! json_encode($videoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endsection

@section('content')
@php
$isCctv = str_contains(strtolower($category->slug ?? ''), 'cctv')
       || str_contains(strtolower($category->slug ?? ''), 'inspeksi')
       || str_contains(strtolower($category->slug ?? ''), 'deteksi')
       || str_contains(strtolower($category->slug ?? ''), 'kamera')
       || (isset($alias) && $alias && (str_contains(strtolower($alias->slug ?? ''), 'cctv') || str_contains(strtolower($alias->slug ?? ''), 'kamera') || str_contains(strtolower($alias->slug ?? ''), 'deteksi')));
@endphp

{{-- 1. HERO HEADER SECTION --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16" aria-labelledby="page-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-1.5 sm:gap-2 text-xs text-[#475569] mb-5 font-medium overflow-x-auto whitespace-nowrap" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('layanan') }}" class="hover:text-[#059669] transition-colors">Layanan</a>
            <span class="text-[#94A3B8]">/</span>
            @if(isset($alias) && $alias)
            <a href="{{ route('layanan.show', $category->slug) }}" class="hover:text-[#059669] transition-colors">{{ $category->name }}</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">{{ ucwords($alias->keyword) }}</span>
            @else
            <span class="text-[#0F172A] font-semibold">{{ $category->name }}</span>
            @endif
        </nav>

        @if($isCctv)
        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Diagnostik Kamera Endoscope &amp; Sonde 512Hz &mdash; PT Jawa Jaya Group
            </p>
            <h1 id="page-title" class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                Jasa {{ isset($alias) && $alias ? ucwords($alias->keyword) : 'Inspeksi Kamera Pipa CCTV' }} &amp; Pemetaan Jalur Tanpa Bongkar
            </h1>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-8">
                @if(isset($alias) && $alias && $alias->intro_override)
                    {{ $alias->intro_override }}
                @else
                    Layanan diagnostik visual resolusi tinggi untuk mendeteksi titik retak, pipa amblas, pelacakan septic tank tertimbun, serta pemetaan alur pipa sebelum renovasi bangunan tanpa membongkar keramik.
                @endif
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-4xl">
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#059669] font-extrabold text-lg sm:text-xl">98% Presisi</span>
                <span class="text-xs text-[#475569] font-medium">Akurasi Titik Lokasi</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">IP68 HD</span>
                <span class="text-xs text-[#475569] font-medium">Kamera Endoscope</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">Digital LCD</span>
                <span class="text-xs text-[#475569] font-medium">Meter Counter Distance</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">512Hz Sonde</span>
                <span class="text-xs text-[#475569] font-medium">Transmitter Locator</span>
            </div>
        </div>
        @else
        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Pelancaran Pipa Tanpa Bongkar &amp; Garansi 30 Hari &mdash; PT Jawa Jaya Group
            </p>
            <h1 id="page-title" class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                Jasa {{ isset($alias) && $alias ? ucwords($alias->keyword) : $category->name }} Profesional &amp; Bergaransi
            </h1>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-8">
                @if(isset($alias) && $alias && $alias->intro_override)
                    {{ $alias->intro_override }}
                @else
                    Penanganan saluran mampet menggunakan mesin spiral elektrik RIDGID dan hydro-jetting tanpa membongkar keramik atau merusak instalasi pipa bangunan Anda.
                @endif
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-4xl">
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#059669] font-extrabold text-lg sm:text-xl">100%</span>
                <span class="text-xs text-[#475569] font-medium">Tanpa Bongkar Keramik</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">30 Hari</span>
                <span class="text-xs text-[#475569] font-medium">Garansi Resmi</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">1 – 2 Jam</span>
                <span class="text-xs text-[#475569] font-medium">Proses Kerja Tuntas</span>
            </div>
            <div class="p-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[#0F172A] font-extrabold text-lg sm:text-xl">24 Jam</span>
                <span class="text-xs text-[#475569] font-medium">Panggilan Darurat</span>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- 2. MAIN DETAIL CONTENT --}}
<section class="py-10 sm:py-14 bg-[#FFFFFF]" aria-labelledby="detail-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-12">

            {{-- Direct Answer --}}
            <div class="bg-[#F8FAFC] border-l-4 border-[#059669] border-y border-r border-[#E2E8F0] p-5 sm:p-6 rounded-r-xl">
                <p class="text-xs sm:text-base text-[#0F172A] leading-relaxed">
                    @if($isCctv)
                    <strong class="text-[#059669]">Direct Answer:</strong> Jasa Inspeksi Pipa Kamera CCTV Rootera (PT Jawa Jaya Group) menyediakan diagnostik visual non-destruktif untuk melacak titik retak, pipa amblas, pemetaan alur pipa, serta lokasi septic tank tersembunyi menggunakan kamera waterproof IP68, meter counter digital, dan transmitter Sonde 512Hz di Pulau Jawa dan Provinsi Lampung.
                    @else
                    <strong class="text-[#059669]">Direct Answer:</strong> Jasa {{ isset($alias) && $alias ? ucwords($alias->keyword) : $category->name }} Rootera (PT Jawa Jaya Group) membersihkan saluran mampet tanpa bongkar menggunakan mesin spiral mekanis dan hydro-jetting bebas asam kimia korosif, bergaransi 30 hari di cabang Jabodetabek, Semarang–Demak, Lampung, Palembang Raya, serta operasional Pulau Jawa (bukan layanan sedot WC).
                    @endif
                </p>
            </div>

            @if($isCctv)
            @include('sections.cctv.use-cases')
            @include('sections.cctv.tech-specs-deliverables')
            @include('sections.cctv.comparison-table')
            @endif

            {{-- 3. MENGAPA MEMILIH ROOTERA --}}
            <div>
                <h2 id="detail-heading" class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mb-3">
                    {{ $isCctv ? 'Keunggulan Diagnostik Visual Kamera CCTV Rootera' : 'Solusi Pembersihan Saluran Air & Pipa Mampet yang Efektif' }}
                </h2>
                <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-8">
                    @if($isCctv)
                    Membongkar lantai tanpa mengetahui titik masalah pipa berisiko merusak struktur bangunan dan menambah biaya sipil. Dengan kamera endoscope CCTV Rootera, Anda dapat melihat kondisi fisik dalam paralon secara <strong>Real-Time HD</strong> sebelum tindakan perbaikan diambil.
                    @else
                    Saluran pembuangan yang tersumbat lemak makanan, rambut, atau kerak sabun memerlukan penanganan higienis tanpa bahan kimia keras. Rootera menerapkan metode mekanis fleksibel untuk menjaga sambungan dan dinding pipa PVC tetap utuh dan tidak keropos.
                    @endif
                </p>

                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-xl font-bold text-[#0F172A] mb-4">
                    Mengapa Memilih Layanan {{ $category->name }} di Rootera?
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-[#F8FAFC] p-5 rounded-xl border border-[#E2E8F0]">
                        <span class="text-xs font-bold text-[#059669]">01 / AMAN</span>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] mt-1 mb-1">Metode Tanpa Bongkar</h4>
                        <p class="text-xs text-[#475569] leading-relaxed">Aman untuk keramik, marmer, semen, dan dinding bangunan tanpa pekerjaan sipil.</p>
                    </div>

                    <div class="bg-[#F8FAFC] p-5 rounded-xl border border-[#E2E8F0]">
                        <span class="text-xs font-bold text-[#059669]">02 / PRESISI</span>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] mt-1 mb-1">Peralatan Standar Industri</h4>
                        <p class="text-xs text-[#475569] leading-relaxed">{{ $isCctv ? 'Menggunakan kamera inspeksi IP68 dan pemindai sinyal Sonde 512Hz.' : 'Menggunakan mesin spiral elektrik RIDGID dan unit hydro-jetting terkalibrasi.' }}</p>
                    </div>

                    <div class="bg-[#F8FAFC] p-5 rounded-xl border border-[#E2E8F0]">
                        @if($isCctv)
                        <span class="text-xs font-bold text-[#059669]">03 / BUKTI HD</span>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] mt-1 mb-1">Akurasi Diagnostik &amp; Video HD</h4>
                        <p class="text-xs text-[#475569] leading-relaxed">Hasil rekaman video Full HD dan catatan audit kondisi pipa diserahkan secara transparan.</p>
                        @else
                        <span class="text-xs font-bold text-[#059669]">03 / PROTEKSI</span>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] mt-1 mb-1">Garansi Layanan Nyata</h4>
                        <p class="text-xs text-[#475569] leading-relaxed">Jaminan garansi tertulis 30 hari dan prinsip Tuntas Baru Bayar setelah uji alir air.</p>
                        @endif
                    </div>

                    <div class="bg-[#F8FAFC] p-5 rounded-xl border border-[#E2E8F0]">
                        <span class="text-xs font-bold text-[#059669]">04 / CEPAT</span>
                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] mt-1 mb-1">Estimasi Cepat +/- 1 Jam</h4>
                        <p class="text-xs text-[#475569] leading-relaxed">{{ $isCctv ? 'Proses pemindaian visual pipa dan marking selesai cepat di lokasi.' : 'Penanganan mekanis tuntas rata-rata dalam 1–2 jam di lokasi pelanggan.' }}</p>
                    </div>
                </div>
            </div>

            {{-- 4. SUB-LAYANAN CARDS --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Daftar Sub-Layanan</p>
                        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                            Sub-Layanan {{ $category->name }}
                        </h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($category->services as $service)
                    <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-semibold bg-[#F8FAFC] text-[#475569] px-2.5 py-0.5 rounded border border-[#E2E8F0]">Non-Bongkar</span>
                            </div>
                            <h3 class="text-sm sm:text-base font-bold text-[#0F172A] mb-1.5 line-clamp-1">{{ $service->name }}</h3>
                            <p class="text-xs text-[#475569] leading-relaxed line-clamp-3">{{ $service->short_description }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-[#E2E8F0] text-xs text-[#059669] font-semibold">
                            @if($isCctv)
                                Rekaman HD &amp; Laporan Diagnostik
                            @else
                                Garansi Tuntas 30 Hari
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 text-center text-xs sm:text-sm text-[#475569] col-span-full">
                        Seluruh penanganan {{ $category->name }} dikerjakan langsung oleh teknisi bersertifikat Rootera Plumbing (PT Jawa Jaya Group).
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- 5. TABEL TARIF --}}
            <div>
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Skema Transparan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                        Daftar Tarif &amp; Perbandingan Layanan {{ $category->name }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1">Skema tarif transparan untuk hunian residensial dan properti komersial:</p>
                </div>

                <div class="hidden sm:block overflow-hidden border border-[#E2E8F0] rounded-xl">
                    <table class="w-full text-left text-xs sm:text-sm border-collapse">
                        <thead>
                            <tr class="bg-[#0F172A] text-white">
                                <th class="py-3.5 px-5 font-bold">Fitur &amp; Spesifikasi</th>
                                <th class="py-3.5 px-5 font-bold">Kategori Hunian Rumah</th>
                                <th class="py-3.5 px-5 font-bold">Kategori Industri / Corporate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] bg-[#FFFFFF]">
                            <tr>
                                <td class="py-3.5 px-5 font-bold text-[#0F172A]">Tarif Mulai Dari</td>
                                <td class="py-3.5 px-5 font-extrabold text-[#059669]">{{ $formattedPriceHome }}</td>
                                <td class="py-3.5 px-5 font-extrabold text-[#0F172A]">{{ $formattedPriceCorporate }}</td>
                            </tr>
                            <tr class="bg-[#F8FAFC]">
                                <td class="py-3.5 px-5 font-bold text-[#0F172A]">Metode Kerja</td>
                                <td class="py-3.5 px-5 text-[#475569]">{{ $isCctv ? 'Endoscope Camera HD & Meter Counter' : 'Rotary Cable / Spiral Cleaner' }}</td>
                                <td class="py-3.5 px-5 text-[#475569]">{{ $isCctv ? 'Endoscope Camera + 512Hz Sonde Locator' : 'Rotary Cable & High-Pressure Hydro-Jetting' }}</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-5 font-bold text-[#0F172A]">Deliverables / Jaminan</td>
                                <td class="py-3.5 px-5 text-[#475569]">{{ $isCctv ? 'Live Monitor & Video MP4 Record' : 'Garansi Pelancaran 30 Hari' }}</td>
                                <td class="py-3.5 px-5 text-[#475569]">{{ $isCctv ? 'Video MP4 HD + Laporan Audit + Marking' : 'Garansi & Opsi Kontrak Maintenance' }}</td>
                            </tr>
                            <tr class="bg-[#F8FAFC]">
                                <td class="py-3.5 px-5 font-bold text-[#0F172A]">Akurasi &amp; Keamanan</td>
                                <td class="py-3.5 px-5 font-semibold text-[#059669]">Presisi Non-Bongkar</td>
                                <td class="py-3.5 px-5 font-semibold text-[#059669]">Presisi Non-Bongkar</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="sm:hidden space-y-3">
                    <div class="bg-[#FFFFFF] border border-[#059669] rounded-xl p-4 space-y-2">
                        <div class="flex items-center justify-between pb-2 border-b border-[#E2E8F0]">
                            <span class="text-xs font-bold text-[#0F172A]">Kategori Hunian Rumah</span>
                            <span class="text-xs font-extrabold text-[#059669]">{{ $formattedPriceHome }}</span>
                        </div>
                        <div class="text-xs text-[#475569] space-y-1">
                            <div class="flex justify-between"><span>Metode:</span> <strong class="text-[#0F172A]">{{ $isCctv ? 'Kamera Endoscope IP68' : 'Rotary Cable Spiral' }}</strong></div>
                            <div class="flex justify-between"><span>Output:</span> <strong class="text-[#0F172A]">{{ $isCctv ? 'Rekaman MP4 Video' : 'Garansi 30 Hari' }}</strong></div>
                        </div>
                    </div>

                    <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 space-y-2">
                        <div class="flex items-center justify-between pb-2 border-b border-[#E2E8F0]">
                            <span class="text-xs font-bold text-[#0F172A]">Kategori Industri / Corporate</span>
                            <span class="text-xs font-extrabold text-[#0F172A]">{{ $formattedPriceCorporate }}</span>
                        </div>
                        <div class="text-xs text-[#475569] space-y-1">
                            <div class="flex justify-between"><span>Metode:</span> <strong class="text-[#0F172A]">{{ $isCctv ? 'Kamera HD + 512Hz Sonde' : 'Rotary + Hydro Jetting' }}</strong></div>
                            <div class="flex justify-between"><span>Output:</span> <strong class="text-[#0F172A]">{{ $isCctv ? 'Laporan Audit + Video' : 'SLA & Kontrak B2B' }}</strong></div>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-[#475569] italic mt-2.5">*{{ $category->price_description }}</p>
            </div>

            {{-- 6. REAL DOKUMENTASI PEKERJAAN --}}
            @php
                $docItems = [
                    ['title' => 'Inspeksi CCTV Floor Drain Pertamina Sunter', 'img' => 'inspeksi-cctv-floor-drain-pertamina-sunter.webp', 'desc' => 'Pemeriksaan titik bocor dan sumbatan pipa saluran kantor Pertamina Sunter.'],
                    ['title' => 'Inspeksi CCTV Saluran Kloset Mampet', 'img' => 'inspeksi-cctv-saluran-kloset-mampet.webp', 'desc' => 'Deteksi benda asing atau gumpalan keras di dalam pipa kloset dengan kamera CCTV.'],
                    ['title' => 'Kondisi Pipa Resto Mall Tersumbat Lemak', 'img' => 'kondisi-pipa-lemak-resto-mall-tersumbat.webp', 'desc' => 'Visual internal pipa resto mall yang penuh dengan endapan lemak pekat membatu.'],
                ];
            @endphp

            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 sm:p-8">
                <div class="mb-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Dokumentasi Lapangan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                        Dokumentasi Pekerjaan Real Layanan {{ $category->name }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($docItems as $doc)
                    <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                        <div class="relative aspect-[3/2] bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                            <img src="{{ asset('images/dokumentasi/' . $doc['img']) }}"
                                 alt="{{ $doc['title'] }}"
                                 width="600"
                                 height="400"
                                 class="w-full h-full object-cover"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">
                        </div>
                        <div class="p-4 flex-1">
                            <h3 class="text-sm font-bold text-[#0F172A] mb-1 leading-snug">{{ $doc['title'] }}</h3>
                            <p class="text-xs text-[#475569] leading-relaxed">{{ $doc['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- 7. SMART INTERLINKING: LOCAL AREA HUB --}}
            @if(isset($cities) && $cities->isNotEmpty())
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 sm:p-8">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Cakupan Layanan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                        Layanan {{ $category->name }} di Kota Operasional
                    </h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1">
                        Pilih kota terdekat untuk informasi cakupan kecamatan dan kontak cabang Rootera Plumbing:
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach($cities as $c)
                        @if(!($isCctv && (optional($c->province)->slug === 'sumatera-selatan' || in_array($c->slug, ['palembang', 'banyuasin', 'ogan-ilir']))))
                        <a href="{{ url('/jasa-saluran-mampet/' . $c->slug) }}"
                           class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] hover:text-[#059669] text-[#0F172A] px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                            {{ $category->name }} {{ $c->name }}
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- 8. CROSS-SERVICE LINKS --}}
            @if(isset($allCategories) && $allCategories->isNotEmpty())
            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 sm:p-8">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Layanan Terkait</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                        Layanan Pipa &amp; Sanitasi Lainnya
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($allCategories as $otherCat)
                        <a href="{{ route('layanan.show', $otherCat->slug) }}"
                           class="bg-[#F8FAFC] hover:border-[#059669] border border-[#E2E8F0] rounded-lg p-3.5 transition-colors text-xs sm:text-sm font-semibold text-[#0F172A] hover:text-[#059669] flex items-center justify-between gap-2">
                            <span class="truncate">{{ $otherCat->name }}</span>
                            <span class="shrink-0">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- 9. TECHNICAL ARTICLES --}}
            @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 sm:p-8">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-1">Panduan &amp; Edukasi</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">
                        Artikel Edukasi &amp; Perawatan Pipa
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($relatedArticles as $art)
                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] mb-1.5 line-clamp-2 hover:text-[#059669] transition-colors">
                                    <a href="{{ route('blog.show', $art->slug) }}">{{ $art->title }}</a>
                                </h3>
                                <p class="text-xs text-[#475569] line-clamp-3 leading-relaxed mb-3">{{ Str::limit($art->excerpt, 90) }}</p>
                            </div>
                            <a href="{{ route('blog.show', $art->slug) }}" class="text-xs font-semibold text-[#059669] hover:text-[#047857]">
                                Baca Artikel &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- 10. FAQ ACCORDION --}}
            <div class="pt-4 border-t border-[#E2E8F0]">
                <div class="mb-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Jawaban Pertanyaan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1">
                        Pertanyaan Umum (FAQ) {{ isset($alias) && $alias ? ucwords($alias->keyword) : $category->name }}
                    </h2>
                </div>

                <div class="space-y-3" x-data="{ activeFaq: 1 }">
                    @if(isset($aliasFaqs) && !empty($aliasFaqs))
                        @foreach($aliasFaqs as $aIdx => $aFaq)
                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === {{ $aIdx + 1 }} ? null : {{ $aIdx + 1 }})" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>{{ $aFaq['question'] ?? '' }}</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === {{ $aIdx + 1 }} ? '−' : '+'">+</span>
                            </button>
                            <div x-show="activeFaq === {{ $aIdx + 1 }}" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                {{ $aFaq['answer'] ?? '' }}
                            </div>
                        </div>
                        @endforeach
                    @elseif($isCctv)
                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Bagaimana cara kerja pelacakan septic tank &amp; bak kontrol tersembunyi dengan Sonde 512Hz?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 1 ? '−' : '+'">−</span>
                            </button>
                            <div x-show="activeFaq === 1" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Kepala kamera CCTV memancarkan frekuensi sinyal 512Hz dari dalam pipa di bawah tanah. Teknisi menggunakan alat receiver pemindai permukaan untuk melacak sinyal persis di atas ubin sehingga titik lokasi dan kedalaman ditemukan tanpa membongkar keramik acak.
                            </div>
                        </div>

                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Apakah pelanggan mendapatkan bukti file rekaman video CCTV hasil inspeksi?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 2 ? '−' : '+'">+</span>
                            </button>
                            <div x-show="activeFaq === 2" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Ya. Setiap pelanggan menerima file rekaman video HD format MP4 via Flashdisk, Cloud Link, atau WhatsApp lengkap dengan rekomendasi teknis perbaikan.
                            </div>
                        </div>

                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Berapa biaya jasa inspeksi pipa kamera CCTV di Rootera?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 3 ? '−' : '+'">+</span>
                            </button>
                            <div x-show="activeFaq === 3" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Biaya jasa inspeksi kamera CCTV mulai dari {{ $formattedPriceHome }} untuk kategori hunian rumah tangga dan {{ $formattedPriceCorporate }} untuk kategori gedung komersial atau industri.
                            </div>
                        </div>
                    @else
                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Berapa lama proses pengerjaan pelancar pipa mampet Rootera?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 1 ? '−' : '+'">−</span>
                            </button>
                            <div x-show="activeFaq === 1" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Estimasi waktu pengerjaan pelancar pipa mampet berkisar 1 hingga 2 jam tergantung tingkat kepadatan sumbatan dan panjang saluran, dilakukan tanpa membongkar keramik.
                            </div>
                        </div>

                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Apakah metode pembersihan Rootera aman untuk pipa paralon PVC?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 2 ? '−' : '+'">+</span>
                            </button>
                            <div x-show="activeFaq === 2" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Aman. Kami menggunakan spiral mekanis dan hydro-jetting 100% bebas bahan kimia asam korosif sehingga menjaga sambungan dan dinding pipa PVC Anda tetap kuat.
                            </div>
                        </div>

                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-xs sm:text-sm flex justify-between items-center gap-3 hover:bg-slate-100 transition-colors min-h-[48px]">
                                <span>Berapa biaya jasa pelancar pipa mampet tanpa bongkar di Rootera?</span>
                                <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === 3 ? '−' : '+'">+</span>
                            </button>
                            <div x-show="activeFaq === 3" x-collapse class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-3">
                                Tarif mulai dari {{ $formattedPriceHome }} untuk hunian rumah tangga dan {{ $formattedPriceCorporate }} untuk properti komersial atau industri secara transparan di awal.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 11. BOTTOM CTA --}}
            <?php
                $ctaIsCctv = $isCctv;
                $ctaServiceTitle = (isset($alias) && $alias)
                    ? ucwords($alias->keyword)
                    : $category->name;
                $ctaHeadingTitle = str_starts_with(strtolower($ctaServiceTitle), 'jasa ')
                    ? $ctaServiceTitle
                    : 'Jasa ' . $ctaServiceTitle;
            ?>
            <div class="bg-[#0F172A] rounded-xl p-6 sm:p-10 text-center text-white">
                <div class="max-w-2xl mx-auto">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">
                        @if($ctaIsCctv)
                            Inspeksi Kamera &amp; Pemetaan Lokasi Presisi
                        @else
                            Teknisi Siaga 24 Jam &amp; Garansi Pelancaran 30 Hari
                        @endif
                    </p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white mb-3 leading-tight">
                        @if($ctaIsCctv)
                            Pesan Layanan Inspeksi Kamera CCTV Pipa Sekarang
                        @else
                            Pesan Layanan {{ $ctaHeadingTitle }} Sekarang
                        @endif
                    </h2>
                    <p class="text-xs sm:text-base text-slate-300 max-w-xl mx-auto mb-6 leading-relaxed">
                        @if($ctaIsCctv)
                            Konsultasikan kebutuhan inspeksi saluran pipa Anda untuk mendapatkan rekaman video HD dan penandaan posisi akurat dari teknisi kami.
                        @else
                            Konsultasikan kendala {{ strtolower($ctaServiceTitle) }} Anda bersama tim teknisi bersertifikat kami &mdash; pengerjaan rapi tanpa bongkar lantai dan bergaransi 30 hari.
                        @endif
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="https://wa.me/6281385404000?text=Halo%20Rootera%2C%20saya%20butuh%20layanan%20jasa%20{{ urlencode($ctaServiceTitle) }}."
                           target="_blank" rel="noopener"
                           class="w-full sm:w-auto min-h-[44px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3 px-6 rounded-lg inline-flex items-center justify-center transition-colors">
                            <span>Hubungi via WhatsApp (+62 813-8540-4000)</span>
                        </a>
                        <a href="{{ route('kontak') }}"
                           class="w-full sm:w-auto min-h-[44px] bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm py-3 px-6 rounded-lg border border-slate-700 inline-flex items-center justify-center transition-colors">
                            <span>Halaman Kontak Resmi</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
