@extends('layouts.app')

@section('meta_title', $seo['title'])
@section('meta_description', $seo['description'])
@section('canonical', $seo['canonical'])
@section('og_image', $seo['og_image'])

@section('schema-markup')
@php
$equipmentSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => url('/tentang-kami/peralatan-teknologi') . '#webpage',
    'url' => url('/tentang-kami/peralatan-teknologi'),
    'name' => $seo['title'],
    'description' => $seo['description'],
    'mainEntity' => [
        '@type' => 'ItemList',
        'name' => 'Armada Teknologi Pelancaran Saluran Rootera Plumbing',
        'numberOfItems' => count($technologies ?? []),
        'itemListElement' => collect($technologies ?? [])->values()->map(function($t, $idx) {
            return [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $t->tool_name,
                'url' => route('technologies.show', $t->slug),
            ];
        })->all(),
    ],
];

$equipmentFaqs = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'Apakah kabel spiral mesin Ridgid merusak pipa PVC rumah?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Tidak. Kabel spiral baja fleksibel mesin Ridgid dirancang mengikuti lekukan P-trap atau L-elbow pipa tanpa mengikis dinding pipa PVC maupun merusak sambungan lem.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Berapa kekuatan semprotan mesin Hydro Jetting Rootera Plumbing?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Mesin Hydro Jetting kami memiliki tekanan air berdaya tinggi hingga 300 Bar (4.350 PSI) untuk menghancurkan gumpalan lemak mengeras dan kerak semen pada pipa komersial.',
            ],
        ],
    ],
];

$equipmentBreadcrumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tentang Kami', 'item' => url('/tentang-kami')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Peralatan & Teknologi', 'item' => url('/tentang-kami/peralatan-teknologi')],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($equipmentSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($equipmentFaqs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($equipmentBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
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
            <span class="text-[#0F172A] font-semibold">Peralatan &amp; Teknologi</span>
        </nav>

        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Armada Mesin Modern Standar Industri
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] tracking-tight leading-[1.15] mb-4">
                Teknologi &amp; Armada Pembersihan Saluran Tanpa Bongkar
            </h1>
            <p class="text-base sm:text-lg text-[#475569] leading-relaxed">
                Rootera Plumbing (PT Jawa Jaya Group) memadukan mesin spiral elektrik RIDGID, Hydro-Jetting 300 Bar, dan kamera inspeksi CCTV pipa untuk menangani sumbatan secara presisi tanpa membongkar lantai bangunan Anda.
            </p>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        {{-- 2. TABEL KOMPARASI --}}
        <div>
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Perbandingan Spesifikasi</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    Matriks Kapasitas Armada Mesin Rootera
                </h2>
                <p class="text-sm text-[#475569] mt-1">Panduan teknis pemilihan alat berdasarkan diameter pipa dan tingkat sumbatan.</p>
            </div>

            <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="bg-[#0F172A] text-white text-xs sm:text-sm">
                                <th class="p-4 font-bold">Nama Unit / Mesin</th>
                                <th class="p-4 font-bold">Tekanan / Kapasitas</th>
                                <th class="p-4 font-bold">Peruntukan Pipa</th>
                                <th class="p-4 font-bold">Fungsi Utama</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-xs sm:text-sm text-[#475569]">
                            @foreach($technologies as $tech)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="p-4 font-bold text-[#0F172A]">
                                    <a href="{{ route('technologies.show', $tech->slug) }}" class="hover:text-[#059669] transition-colors">
                                        {{ $tech->tool_name }}
                                    </a>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded bg-[#F8FAFC] text-[#059669] font-semibold text-xs border border-[#E2E8F0]">
                                        {{ $tech->power_rating ?? 'Standar Industri' }}
                                    </span>
                                </td>
                                <td class="p-4">{{ $tech->pipe_target ?? '-' }}</td>
                                <td class="p-4">{{ $tech->main_advantage ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 3. KATALOG PERALATAN --}}
        <div>
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Katalog Armada</p>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                    Daftar Mesin &amp; Alat Diagnostik Rootera
                </h2>
                <p class="text-sm text-[#475569] mt-1">Pilih unit untuk melihat rincian spesifikasi teknis dan peruntukan lokasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($technologies as $tech)
                <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] hover:border-[#059669] transition-colors flex flex-col justify-between overflow-hidden">
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                        <img src="{{ $tech->image_url }}"
                             alt="{{ $tech->tool_name }} - Rootera Plumbing"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             decoding="async"
                             width="400"
                             height="300">
                    </div>

                    <div class="p-6 flex flex-col flex-grow justify-between">
                        <div>
                            <div class="flex flex-wrap gap-2 mb-3">
                                @if($tech->power_rating)
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0]">
                                    {{ $tech->power_rating }}
                                </span>
                                @endif
                                @if($tech->pipe_target)
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-medium bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]">
                                    {{ $tech->pipe_target }}
                                </span>
                                @endif
                            </div>

                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-2">
                                <a href="{{ route('technologies.show', $tech->slug) }}" class="hover:text-[#059669] transition-colors">
                                    {{ $tech->tool_name }}
                                </a>
                            </h3>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4 line-clamp-3">
                                {{ $tech->description ?? ($tech->main_advantage ?? 'Peralatan modern pelancar saluran mampet presisi.') }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-[#E2E8F0] mt-auto">
                            <a href="{{ route('technologies.show', $tech->slug) }}" class="inline-flex items-center justify-between w-full text-xs sm:text-sm font-semibold text-[#059669] hover:text-[#047857]">
                                <span>Spesifikasi &amp; Cara Kerja</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 4. FAQ PERALATAN --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Informasi Teknis</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Keunggulan Metode Mekanis Modern
            </h2>
            <p class="text-sm text-[#475569] mt-1">Perbandingan keamanan peralatan mekanis terhadap bahan kimia korosif.</p>
        </div>
        <div class="space-y-4">
            <div class="bg-[#F8FAFC] p-6 rounded-xl border border-[#E2E8F0]">
                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Apakah Kabel Spiral Mesin Ridgid Berisiko Merusak Pipa PVC?</h3>
                <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">Tidak. Kabel spiral baja fleksibel kami dirancang mengikuti lekukan pipa tanpa merusak atau mengikis lapisan dinding pipa PVC rumah tangga maupun pipa industri.</p>
            </div>
            <div class="bg-[#F8FAFC] p-6 rounded-xl border border-[#E2E8F0]">
                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Kapan Hydro Jetting Diperlukan?</h3>
                <p class="text-[#475569] mt-2 text-xs sm:text-sm leading-relaxed">Hydro Jetting (tekanan air hingga 300 Bar) digunakan pada kasus lemak jenuh mengeras di restoran, sedimen pasir atau lumpur padat, serta pipa pembuangan diameter besar (4–12 inci).</p>
            </div>
        </div>
    </div>
</section>
@endsection
