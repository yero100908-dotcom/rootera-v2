@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$garansiSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => url('/garansi') . '#webpage',
    'url' => url('/garansi'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'mainEntity' => [
        '@type' => 'Service',
        'name' => 'Garansi Pelancaran Pipa Mampet 30 Hari',
        'provider' => [
            '@type' => 'Plumber',
            'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
            'url' => url('/'),
            'telephone' => '+6281385404000',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Jaminan Kepuasan Layanan Pelancaran Saluran',
            'itemListElement' => [
                [
                    '@type' => 'Offer',
                    'name' => 'Tuntas Baru Bayar (Tanpa Biaya Jika Gagal)',
                    'description' => 'Bebas biaya pengerjaan jika saluran air tidak lancar setelah ditangani.',
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Garansi Resmi 30 Hari Kalender',
                    'description' => 'Kunjungan pelancaran ulang gratis tanpa biaya transportasi jika titik saluran yang sama mampet ulang dalam masa garansi.',
                ],
            ],
        ],
    ],
];

$garansiFaqs = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'Berapa lama masa aktif garansi pengerjaan Rootera Plumbing?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Setiap pekerjaan pelancaran saluran air mampet Rootera Plumbing dilindungi garansi resmi tertulis hingga 30 hari kalender terhitung sejak tanggal pengerjaan selesai (tidak berlaku untuk layanan diagnostik inspeksi kamera CCTV).',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Apakah ada biaya tambahan atau biaya transportasi saat klaim garansi?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Tidak ada biaya tambahan sama sekali. Jika kendala mampet muncul kembali di titik saluran yang sama selama masa proteksi 30 hari, teknisi kami datang tanpa biaya kunjungan.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Apakah klaim garansi membutuhkan nota cetak fisik?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Tidak wajib. Sistem kami mencatat riwayat invoice digital berdasarkan nomor WhatsApp pelanggan. Cukup sebutkan nomor WhatsApp Anda saat menghubungi CS.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Apa saja hal yang dapat membatalkan klaim garansi?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Garansi tidak mencakup kerusakan fisik struktur pipa (pecah/ambles/bocor akibat usia bangunan), penyumbatan benda padat pasca pengerjaan (puing semen, kain, mainan), serta jalur saluran di luar rincian invoice awal.',
            ],
        ],
    ],
];

$garansiBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Garansi Layanan 30 Hari', 'item' => url('/garansi')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($garansiSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($garansiFaqs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($garansiBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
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
            <span class="text-[#0F172A] font-semibold">Garansi Layanan 30 Hari</span>
        </nav>

        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Sertifikat Proteksi &amp; Komitmen Mutu
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                Garansi Pelancaran Pipa 30 Hari: Tuntas Baru Bayar
            </h1>
            <p class="text-base sm:text-lg text-[#475569] leading-relaxed">
                Rootera Plumbing (PT Jawa Jaya Group) memastikan kepastian hasil melalui uji alir debit air langsung di lokasi pelanggan, digital invoice resmi, serta kunjungan ulang gratis jika kendala terulang pada titik pelancaran yang sama (tidak berlaku untuk jasa diagnostik kamera CCTV).
            </p>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        {{-- 2. 4 PILAR JAMINAN --}}
        <div>
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Komitmen Kepuasan Konsumen</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    4 Pilar Jaminan Layanan Pelancaran Rootera
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#059669]">01 / TUNTAS BARU BAYAR</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mt-2 mb-2">
                            Jaminan Tuntas Baru Bayar
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Jika saluran air tidak lancar sesuai uji alir debit air di hadapan Anda, Anda <strong>bebas biaya pengerjaan sama sekali</strong>.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#E2E8F0] mt-4">
                        <span class="text-xs font-semibold text-[#059669]">Tanpa Uang Muka (DP)</span>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#059669]">02 / PROTEKSI 30 HARI</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mt-2 mb-2">
                            Masa Proteksi 30 Hari
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Jaminan pelancaran ulang <strong>gratis tanpa biaya tambahan</strong> jika titik saluran yang sama kembali tersumbat dalam masa garansi 30 hari.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#E2E8F0] mt-4">
                        <span class="text-xs font-semibold text-[#059669]">Proteksi Tertulis Resmi</span>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#059669]">03 / INVOICE RESMI</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mt-2 mb-2">
                            Invoice &amp; Stempel Digital
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Setiap pengerjaan dilengkapi <strong>Digital Invoice resmi berstempel Rootera</strong> yang tersimpan aman di sistem kami.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#E2E8F0] mt-4">
                        <span class="text-xs font-semibold text-[#059669]">Bukti Legalitas Sah</span>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] p-6 rounded-xl border border-[#E2E8F0] flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#059669]">04 / RESPON CEPAT</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base mt-2 mb-2">
                            Respon Klaim &lt; 24 Jam
                        </h3>
                        <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">
                            Prosedur klaim tanpa birokrasi rumit. Tim dispatch menjadwalkan ulang teknisi dalam kurun waktu <strong>kurang dari 24 jam</strong>.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#E2E8F0] mt-4">
                        <span class="text-xs font-semibold text-[#059669]">Prioritas Fast Track</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. SYARAT & KETENTUAN --}}
        <div>
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Transparansi Kebijakan</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    Syarat &amp; Ketentuan Klaim Garansi
                </h2>
                <p class="text-sm text-[#475569] mt-1">Ketentuan tertulis yang terbuka untuk melindungi pelanggan dan menjaga akurasi teknis.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-[#FFFFFF] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] space-y-4">
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base pb-3 border-b border-[#E2E8F0]">
                        1. Cakupan Garansi
                    </h3>
                    <ul class="space-y-3 text-xs sm:text-sm text-[#475569]">
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#059669] font-bold shrink-0">+</span>
                            <span>Berlaku khusus untuk titik lokasi pipa dan jalur pembuangan yang telah dikerjakan teknisi (pelancaran saluran).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#059669] font-bold shrink-0">+</span>
                            <span>Mencakup sumbatan ulang akibat sisa gumpalan lemak atau sedimen di jalur yang sama dalam 30 hari.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#059669] font-bold shrink-0">+</span>
                            <span>Bebas biaya kunjungan ulang teknisi dan transportasi.</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-[#FFFFFF] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] space-y-4">
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base pb-3 border-b border-[#E2E8F0]">
                        2. Prosedur Klaim
                    </h3>
                    <ul class="space-y-3 text-xs sm:text-sm text-[#475569]">
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#0F172A] font-bold shrink-0">1.</span>
                            <span>Hubungi Customer Service WhatsApp resmi Rootera Plumbing.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#0F172A] font-bold shrink-0">2.</span>
                            <span>Sebutkan nomor WhatsApp yang terdaftar pada transaksi pemesanan awal.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#0F172A] font-bold shrink-0">3.</span>
                            <span>Admin memverifikasi digital invoice dan mengirim teknisi sesuai jadwal kesepakatan.</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-[#FFFFFF] p-6 sm:p-7 rounded-xl border border-[#E2E8F0] space-y-4">
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-base pb-3 border-b border-[#E2E8F0]">
                        3. Pengecualian &amp; Batasan
                    </h3>
                    <ul class="space-y-3 text-xs sm:text-sm text-[#475569]">
                        <li class="flex items-start gap-2.5">
                            <span class="text-slate-400 font-bold shrink-0">&ndash;</span>
                            <span>Layanan diagnostik (inspeksi kamera CCTV) bersifat pengecekan kondisi visual pipa sehingga tidak menggunakan skema garansi pelancaran.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-slate-400 font-bold shrink-0">&ndash;</span>
                            <span>Kerusakan fisik pipa tua pecah/ambles akibat pergeseran struktur tanah atau bangunan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="text-slate-400 font-bold shrink-0">&ndash;</span>
                            <span>Benda padat yang masuk pasca pengerjaan (puing semen, kain, mainan) atau jalur pipa baru di luar invoice awal.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- 4. TIMELINE KLAIM 3 LANGKAH --}}
        <div class="bg-[#0F172A] text-white rounded-xl p-8 sm:p-10">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-400">Prosedur Praktis</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-white mt-1">
                    Cara Klaim Garansi dalam 3 Langkah
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-800/80 p-6 rounded-xl border border-slate-700 space-y-2">
                    <span class="inline-flex w-8 h-8 rounded-lg bg-[#059669] text-white font-bold items-center justify-center text-sm mb-1">1</span>
                    <h3 class="font-bold text-base text-white">Kirim Foto / Invoice via WA</h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Hubungi Customer Care WhatsApp kami dan sebutkan nomor WA terdaftar saat pemesanan awal.
                    </p>
                </div>

                <div class="bg-slate-800/80 p-6 rounded-xl border border-slate-700 space-y-2">
                    <span class="inline-flex w-8 h-8 rounded-lg bg-[#059669] text-white font-bold items-center justify-center text-sm mb-1">2</span>
                    <h3 class="font-bold text-base text-white">Verifikasi Data Sistem</h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Tim dispatch Rootera memverifikasi tanggal pengerjaan dan histori digital invoice Anda.
                    </p>
                </div>

                <div class="bg-slate-800/80 p-6 rounded-xl border border-slate-700 space-y-2">
                    <span class="inline-flex w-8 h-8 rounded-lg bg-[#059669] text-white font-bold items-center justify-center text-sm mb-1">3</span>
                    <h3 class="font-bold text-base text-white">Teknisi Datang ke Lokasi</h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Teknisi dijadwalkan kembali ke alamat Anda untuk melakukan pelancaran ulang tanpa biaya jasa maupun transport.
                    </p>
                </div>
            </div>
        </div>

        {{-- 5. ACCORDION FAQ GARANSI --}}
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Pertanyaan Populer</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    FAQ Kebijakan Garansi &amp; Pengerjaan
                </h2>
            </div>

            <div class="space-y-3" x-data="{ activeFaq: null }">
                <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-5 text-left font-bold text-[#0F172A] text-sm sm:text-base flex justify-between items-center gap-4 hover:bg-[#F8FAFC] transition-colors focus:outline-none min-h-[48px]">
                        <span>Berapa lama masa aktif garansi pengerjaan Rootera?</span>
                        <span class="text-[#059669] font-extrabold text-lg shrink-0" x-text="activeFaq === 1 ? '−' : '+'">+</span>
                    </button>
                    <div x-show="activeFaq === 1" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-4">
                        Seluruh pengerjaan pelancaran pipa mampet Rootera dilindungi garansi tertulis resmi hingga 30 hari kalender sejak tanggal pengerjaan selesai dilakukan.
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-5 text-left font-bold text-[#0F172A] text-sm sm:text-base flex justify-between items-center gap-4 hover:bg-[#F8FAFC] transition-colors focus:outline-none min-h-[48px]">
                        <span>Apakah ada biaya transportasi saat mengajukan klaim garansi?</span>
                        <span class="text-[#059669] font-extrabold text-lg shrink-0" x-text="activeFaq === 2 ? '−' : '+'">+</span>
                    </button>
                    <div x-show="activeFaq === 2" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-4">
                        Tidak ada biaya tambahan sama sekali. Jika mampet terjadi di titik saluran yang sama selama masa garansi, teknisi kami datang dan mengerjakan ulang tanpa biaya transportasi maupun biaya jasa.
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-5 text-left font-bold text-[#0F172A] text-sm sm:text-base flex justify-between items-center gap-4 hover:bg-[#F8FAFC] transition-colors focus:outline-none min-h-[48px]">
                        <span>Apakah klaim garansi membutuhkan nota cetak fisik?</span>
                        <span class="text-[#059669] font-extrabold text-lg shrink-0" x-text="activeFaq === 3 ? '−' : '+'">+</span>
                    </button>
                    <div x-show="activeFaq === 3" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-4">
                        Tidak wajib. Sistem Rootera menggunakan Digital Invoice berbasis nomor WhatsApp terdaftar. Cukup sebutkan nomor WA Anda saat mengajukan klaim.
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full p-5 text-left font-bold text-[#0F172A] text-sm sm:text-base flex justify-between items-center gap-4 hover:bg-[#F8FAFC] transition-colors focus:outline-none min-h-[48px]">
                        <span>Bagaimana jika saluran mampet kembali di hari libur atau akhir pekan?</span>
                        <span class="text-[#059669] font-extrabold text-lg shrink-0" x-text="activeFaq === 4 ? '−' : '+'">+</span>
                    </button>
                    <div x-show="activeFaq === 4" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-4">
                        Tim customer care dan teknisi dispatch Rootera beroperasi 24 jam nonstop 7 hari seminggu, termasuk akhir pekan dan hari libur nasional.
                    </div>
                </div>
            </div>
        </div>

        {{-- 6. BANNER KLAIM GARANSI --}}
        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-8 sm:p-10 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">Layanan Dispatch Klaim 24 Jam</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mb-3">
                Ada Kendala Pasca Pengerjaan Saluran?
            </h2>
            <p class="text-[#475569] text-sm max-w-2xl mx-auto mb-6 leading-relaxed">
                Tim dispatch Rootera siap menjadwalkan teknisi garansi ke alamat Anda dalam waktu kurang dari 24 jam.
            </p>
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin mengklaim garansi pengerjaan pipa') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm rounded-lg transition-colors min-h-[44px]">
                <span>Ajukan Klaim Garansi via WhatsApp</span>
            </a>
        </div>
    </div>
</section>
@endsection
