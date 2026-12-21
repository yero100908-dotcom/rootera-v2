@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@php
$isCctvTech = \Illuminate\Support\Str::contains(strtolower(($technology->slug ?? '') . ' ' . ($technology->tool_name ?? '')), ['cctv', 'kamera', 'seesnake', 'inspeksi']);
@endphp

@section('schema-markup')
@php
$techBreadcrumb = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Peralatan & Teknologi', 'item' => route('tentang-kami.peralatan-teknologi')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $technology->tool_name, 'item' => url()->current()],
    ],
];

$techProduct = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $technology->tool_name . ' - Rootera Plumbing',
    'image' => [$technology->image_url],
    'description' => $seo['description'],
    'brand' => [
        '@type' => 'Brand',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
    ],
    'offers' => [
        '@type' => 'AggregateOffer',
        'priceCurrency' => 'IDR',
        'lowPrice' => '300000',
        'highPrice' => '2500000',
        'availability' => 'https://schema.org/InStock',
    ],
];

$techFaqs = [];
if (!empty($technology->faqs) && is_array($technology->faqs)) {
    foreach ($technology->faqs as $f) {
        if (!empty($f['question']) && !empty($f['answer'])) {
            $techFaqs[] = [
                '@type' => 'Question',
                'name' => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
            ];
        }
    }
}
if (empty($techFaqs)) {
    $techFaqs = [
        [
            '@type' => 'Question',
            'name' => 'Apakah ' . $technology->tool_name . ' aman untuk pipa PVC rumah atau bangunan?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Ya. ' . $technology->tool_name . ' dioperasikan dengan kontrol teknis tanpa merusak struktur pipa PVC maupun sambungan lantai.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Berapa lama waktu pengerjaan menggunakan ' . $technology->tool_name . '?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Rata-rata pengerjaan selesai dalam 30 hingga 60 menit tergantung tingkat keparahan sumbatan atau panjang jalur pipa.',
            ],
        ],
    ];
}
$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $techFaqs,
];
@endphp
<script type="application/ld+json">{!! json_encode($techBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($techProduct, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO SPLIT VIEW --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-6 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('tentang-kami.peralatan-teknologi') }}" class="hover:text-[#059669] transition-colors">Peralatan &amp; Teknologi</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">{{ $technology->tool_name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-block px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0]">
                    Spesifikasi Armada Rootera
                </span>

                <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15]">
                    {{ $technology->tool_name }}
                </h1>

                <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                    {{ $technology->description ?? $technology->main_advantage }}
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-1">
                    @if($technology->power_rating)
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-3.5 rounded-xl">
                        <div class="text-[11px] text-[#475569] uppercase font-bold tracking-wider">Daya / Tekanan</div>
                        <div class="font-bold text-[#0F172A] text-sm mt-0.5">{{ $technology->power_rating }}</div>
                    </div>
                    @endif
                    @if($technology->pipe_target)
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-3.5 rounded-xl">
                        <div class="text-[11px] text-[#475569] uppercase font-bold tracking-wider">Target Pipa</div>
                        <div class="font-bold text-[#0F172A] text-sm mt-0.5">{{ $technology->pipe_target }}</div>
                    </div>
                    @endif
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] p-3.5 rounded-xl col-span-2 sm:col-span-1">
                        <div class="text-[11px] text-[#475569] uppercase font-bold tracking-wider">{{ $isCctvTech ? 'Output' : 'Keamanan' }}</div>
                        <div class="font-bold text-[#059669] text-sm mt-0.5">{{ $isCctvTech ? 'Rekaman HD' : 'Non-Bongkar' }}</div>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin memesan layanan menggunakan alat ' . $technology->tool_name) }}"
                       target="_blank" rel="noopener"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-sm min-h-[44px]">
                        <span>Pesan Layanan Unit {{ $technology->tool_name }} via WA</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC]">
                    <img src="{{ $technology->image_url }}"
                         alt="{{ $technology->tool_name }} - Rootera Plumbing"
                         class="w-full h-auto aspect-[4/3] object-cover"
                         loading="eager"
                         width="600"
                         height="450">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. TABEL SPESIFIKASI TEKNIS --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Data Teknis Lengkap</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Spesifikasi &amp; Parameter Kerja
            </h2>
        </div>

        <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <tbody class="divide-y divide-[#E2E8F0] text-[#475569]">
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] w-1/3 bg-[#F8FAFC]">Nama Unit Peralatan</td>
                        <td class="p-4 sm:p-5 font-semibold text-[#0F172A]">{{ $technology->tool_name }}</td>
                    </tr>
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Kekuatan / Kapasitas</td>
                        <td class="p-4 sm:p-5">{{ $technology->power_rating ?? 'Standar Komersial & Hunian' }}</td>
                    </tr>
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Peruntukan Target Pipa</td>
                        <td class="p-4 sm:p-5">{{ $technology->pipe_target ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Keunggulan Utama</td>
                        <td class="p-4 sm:p-5 font-semibold text-[#059669]">{{ $technology->main_advantage ?? '-' }}</td>
                    </tr>
                    @if($technology->feature_1_value)
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Fitur Unggulan 1</td>
                        <td class="p-4 sm:p-5 text-[#0F172A]">{{ $technology->feature_1_value }}</td>
                    </tr>
                    @endif
                    @if($technology->feature_2_value)
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Fitur Unggulan 2</td>
                        <td class="p-4 sm:p-5 text-[#0F172A]">{{ $technology->feature_2_value }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="p-4 sm:p-5 font-bold text-[#0F172A] bg-[#F8FAFC]">Keamanan Struktur Pipa</td>
                        <td class="p-4 sm:p-5 font-bold text-[#059669]">Aman tanpa bongkar lantai dan bebas zat korosif</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- 3. CARA KERJA & PENGGUNAAN --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Metode Mekanis Presisi</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1 mb-4">
                    Mengapa {{ $technology->tool_name }} Aman Bagi Pipa Properti Anda
                </h2>
                <div class="space-y-4 text-xs sm:text-sm text-[#475569] leading-relaxed">
                    @if(!empty($technology->safety_guarantee_text))
                        {!! nl2br(e($technology->safety_guarantee_text)) !!}
                    @else
                        <p>
                            Penggunaan cairan asam atau soda api sering memperparah kerusakan karena memanaskan pipa PVC hingga melengkung dan merusak sambungan lem.
                        </p>
                        <p>
                            Dengan unit <strong>{{ $technology->tool_name }}</strong>, teknisi Rootera menerapkan metode mekanis non-destruktif yang menjangkau lekukan pipa (P-trap / S-trap) tanpa merusak struktur internal pipa.
                        </p>
                    @endif
                </div>

                <ul class="mt-6 space-y-2.5 text-xs sm:text-sm font-semibold text-[#0F172A]">
                    <li class="flex items-center gap-2"><span class="text-[#059669]">+</span> Bebas asam korosif dan soda api</li>
                    <li class="flex items-center gap-2"><span class="text-[#059669]">+</span> Mengikuti lekukan dan percabangan PVC</li>
                    <li class="flex items-center gap-2"><span class="text-[#059669]">+</span> {{ $isCctvTech ? 'Hasil inspeksi terekam HD untuk diagnosa tepat' : 'Pembersihan tuntas dan rapi tanpa bongkar lantai' }}</li>
                </ul>
            </div>

            <div class="bg-[#F8FAFC] p-6 sm:p-8 rounded-xl border border-[#E2E8F0]">
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-lg text-[#0F172A] mb-4">Kasus Penggunaan Ideal</h3>
                <div class="space-y-3">
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <div class="font-bold text-xs sm:text-sm text-[#0F172A]">Rumah &amp; Cluster Perumahan</div>
                        <p class="text-xs text-[#475569] mt-1">Wastafel dapur mampet lemak serta floor drain kamar mandi tersumbat rambut.</p>
                    </div>
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <div class="font-bold text-xs sm:text-sm text-[#0F172A]">Restoran &amp; Cloud Kitchen</div>
                        <p class="text-xs text-[#475569] mt-1">Penanganan gumpalan lemak minyak jenuh pada grease trap dan gutter dapur komersial.</p>
                    </div>
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <div class="font-bold text-xs sm:text-sm text-[#0F172A]">Gedung, Mall &amp; Industri</div>
                        <p class="text-xs text-[#475569] mt-1">Pembersihan atau inspeksi jaringan pipa pembuangan utama diameter 4–12 inci.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. FAQ KHUSUS ALAT --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">FAQ Peralatan</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Pertanyaan Umum Mengenai {{ $technology->tool_name }}
            </h2>
        </div>

        <div class="space-y-4">
            @if(!empty($technology->faqs) && is_array($technology->faqs))
                @foreach($technology->faqs as $faqItem)
                <div class="bg-[#FFFFFF] p-5 sm:p-6 rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">{{ $faqItem['question'] ?? '' }}</h3>
                    <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">{{ $faqItem['answer'] ?? '' }}</p>
                </div>
                @endforeach
            @else
                <div class="bg-[#FFFFFF] p-5 sm:p-6 rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Apakah {{ $technology->tool_name }} berisiko merusak pipa PVC?</h3>
                    <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">Tidak. {{ $technology->tool_name }} bekerja secara presisi mengikuti alur pipa tanpa merusak sambungan PVC atau struktur lantai.</p>
                </div>
                <div class="bg-[#FFFFFF] p-5 sm:p-6 rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Berapa lama estimasi pengerjaan dengan {{ $technology->tool_name }}?</h3>
                    <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">Rata-rata pengerjaan membutuhkan waktu 30 hingga 60 menit tergantung pada panjang jalur dan keparahan endapan di dalam pipa.</p>
                </div>
                @if(!$isCctvTech)
                <div class="bg-[#FFFFFF] p-5 sm:p-6 rounded-xl border border-[#E2E8F0]">
                    <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Apakah pengerjaan pelancaran menggunakan {{ $technology->tool_name }} disertai garansi?</h3>
                    <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">Ya, pekerjaan pelancaran saluran Rootera dilindungi Garansi Tuntas 30 Hari tertulis resmi.</p>
                </div>
                @endif
            @endif
        </div>
    </div>
</section>

{{-- 5. RELATED EQUIPMENT --}}
@if(isset($relatedTechnologies) && $relatedTechnologies->isNotEmpty())
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-t border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Armada Lainnya</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Teknologi Pelancar &amp; Diagnostik Lainnya
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($relatedTechnologies as $relTech)
            <div class="bg-[#F8FAFC] rounded-xl border border-[#E2E8F0] overflow-hidden flex flex-col justify-between">
                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                    <img src="{{ $relTech->image_url }}" alt="{{ $relTech->tool_name }}" class="w-full h-full object-cover" loading="lazy" width="300" height="225">
                </div>
                <div class="p-4 flex flex-col flex-grow justify-between">
                    <div>
                        <h3 class="font-bold text-[#0F172A] text-sm mb-1 line-clamp-1">{{ $relTech->tool_name }}</h3>
                        <p class="text-xs text-[#475569] line-clamp-2 mb-3">{{ $relTech->main_advantage ?? $relTech->description }}</p>
                    </div>
                    <a href="{{ route('technologies.show', $relTech->slug) }}" class="text-xs font-semibold text-[#059669] hover:text-[#047857]">Lihat Detail &rarr;</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BOTTOM CTA BAR --}}
<div class="bg-[#0F172A] border-t border-slate-800 py-6 px-4">
    <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-center sm:text-left">
            <span class="text-xs font-bold text-emerald-400 block">Butuh Penanganan Pipa Mampet?</span>
            <span class="text-sm text-slate-300">Teknisi siap datang membawa unit {{ $technology->tool_name }}</span>
        </div>
        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin panggil teknisi membawa ' . $technology->tool_name) }}"
           target="_blank" rel="noopener"
           class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm py-3 px-6 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
            <span>Panggil Teknisi via WhatsApp 24 Jam</span>
        </a>
    </div>
</div>
@endsection
