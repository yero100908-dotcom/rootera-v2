@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Solusi Saluran Pipa Mampet Berdasarkan Tipe Properti | Rootera Plumbing')
@section('meta_description', $seo['description'] ?? 'Penanganan saluran pipa mampet tanpa bongkar keramik untuk rumah tinggal, restoran, apartemen, perkantoran, dan kawasan industri oleh PT Jawa Jaya Group.')

@section('content')
{{-- 1. HERO HEADER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Panggilan Teknisi Pipa &amp; Gutter Tanpa Bongkar &mdash; PT Jawa Jaya Group
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold leading-[1.15] tracking-tight text-[#0F172A] mb-4">
                Jasa Pelancaran Saluran Mampet Berdasarkan Tipe Properti
            </h1>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed mb-7">
                Pilih kategori bangunan atau tempat usaha Anda untuk penanganan saluran pipa mampet dan pembersihan gutter dalam 1–2 jam tanpa membongkar keramik maupun dinding (bukan sedot WC), didukung garansi pelancaran 30 hari.
            </p>

            <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi saluran mampet untuk lokasi saya sekarang.') }}"
               target="_blank" rel="noopener"
               class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-6 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                Panggil Teknisi Sekarang (WA 24 Jam)
            </a>
        </div>
    </div>
</section>

{{-- 2. KATEGORI PROPERTI GRID --}}
<?php
  $mediaService = app(\App\Services\MediaService::class);
?>
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Kategori Bangunan</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                Solusi Pipa Tersumbat Spesifik Properti Anda
            </h2>
            <p class="text-[#475569] text-sm mt-1.5">Setiap jenis bangunan ditangani dengan mesin spiral RIDGID dan hydro-jetting yang sesuai.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $pIdx => $prop)
            <?php
                $propWebpImg = $mediaService->getPropertyImage($prop->slug, $pIdx);
            ?>
            <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] hover:border-[#059669] overflow-hidden flex flex-col justify-between transition-colors">
                <div>
                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                        <img src="{{ $propWebpImg }}"
                             alt="Jasa Saluran Pipa Mampet {{ $prop->name }} - Rootera Plumbing"
                             class="w-full h-full object-cover"
                             loading="lazy"
                             decoding="async"
                             width="600"
                             height="375">
                        <span class="absolute top-3 right-3 bg-[#0F172A] text-white text-[11px] font-semibold px-2.5 py-1 rounded">
                            Respon Siaga Cabang
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="bg-[#F8FAFC] text-[#059669] border border-[#E2E8F0] text-xs font-bold px-2.5 py-0.5 rounded">
                                {{ $prop->estimated_time ?? '1-2 Jam Selesai' }}
                            </span>
                            <div class="text-[#059669] font-semibold text-xs">
                                Cek Biaya via WhatsApp
                            </div>
                        </div>

                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-2 leading-snug">
                            <a href="{{ route('property.show', $prop->slug) }}" class="hover:text-[#059669] transition-colors">
                                {{ $prop->name }}
                            </a>
                        </h3>
                        <p class="text-[#475569] text-xs sm:text-sm leading-relaxed mb-4">
                            {{ $prop->hero_headline }}
                        </p>

                        @if(!empty($prop->common_issues))
                        <div class="bg-[#F8FAFC] rounded-lg p-3.5 border border-[#E2E8F0]">
                            <div class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wider mb-1">Paling Sering Terjadi:</div>
                            <ul class="space-y-1 text-xs text-[#475569] list-disc pl-4">
                                @foreach(array_slice($prop->common_issues, 0, 2) as $issue)
                                    <li>{{ $issue }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="px-6 pb-6">
                    <a href="{{ route('property.show', $prop->slug) }}" class="text-center bg-[#0F172A] hover:bg-[#059669] text-white font-semibold text-xs sm:text-sm py-3 px-4 rounded-lg transition-colors flex items-center justify-center min-h-[44px]">
                        Lihat Solusi {{ $prop->name }} &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. 3 LANGKAH PRAKTIS --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Prosedur Cepat</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                3 Langkah Praktis Panggil Teknisi Rootera
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#F8FAFC] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="inline-flex w-8 h-8 bg-[#0F172A] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">1</span>
                <h3 class="font-bold text-[#0F172A] text-base mb-2">Hubungi CS WhatsApp</h3>
                <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">Informasikan lokasi dan kendala pipa mampet Anda. Tim kami aktif 24 jam nonstop untuk konsultasi awal.</p>
            </div>
            <div class="bg-[#F8FAFC] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">2</span>
                <h3 class="font-bold text-[#0F172A] text-base mb-2">Teknisi Datang ke Lokasi</h3>
                <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">Tim siaga cabang terdekat berangkat membawa unit mesin spiral rotary modern tanpa merusak ubin maupun dinding.</p>
            </div>
            <div class="bg-[#F8FAFC] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="inline-flex w-8 h-8 bg-[#059669] text-white font-bold text-sm rounded-lg items-center justify-center mb-4">3</span>
                <h3 class="font-bold text-[#0F172A] text-base mb-2">Uji Alir &amp; Garansi 30 Hari</h3>
                <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">Aliran air diuji langsung hingga lancar, area dibersihkan kembali, dan Anda menerima digital invoice ber-garansi 30 hari.</p>
            </div>
        </div>
    </div>
</section>
@endsection
