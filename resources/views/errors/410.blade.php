@extends('layouts.app')

@section('meta_title', $title ?? 'Halaman Tidak Tersedia (410 Gone) | Rootera Plumbing')
@section('meta_description', 'Halaman atau layanan ini telah dinonaktifkan secara permanen. Silakan kunjungi layanan utama pelancaran pipa mampet Rootera Plumbing (PT Jawa Jaya Group).')

@section('content')
<meta name="robots" content="noindex, nofollow">

<section class="min-h-[70vh] flex items-center justify-center bg-[#F8FAFC] text-[#0F172A] py-16 px-4 sm:px-6 lg:px-8 border-b border-[#E2E8F0]">
    <div class="max-w-2xl mx-auto text-center bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-8 sm:p-12">
        <p class="text-xs font-bold uppercase tracking-widest text-[#059669] mb-4">
            HTTP STATUS 410 &mdash; PERMANENTLY REMOVED
        </p>

        <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#0F172A] leading-tight mb-4 tracking-tight">
            {{ $title ?? 'Halaman atau Layanan Ini Telah Dinonaktifkan' }}
        </h1>

        <p class="text-[#475569] text-sm sm:text-base leading-relaxed mb-8 max-w-xl mx-auto">
            {{ $message ?? 'Halaman wilayah atau jenis layanan ini telah dihentikan secara permanen dari operasional Rootera Plumbing (PT Jawa Jaya Group). Layanan aktif kami berfokus penuh pada pelancaran pipa, saluran mampet, dan pembersihan gutter tanpa bongkar (bukan sedot WC) di seluruh Pulau Jawa, Provinsi Lampung, dan Palembang Raya.' }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm rounded-lg transition-colors min-h-[44px]">
                <span>Kembali ke Beranda</span>
            </a>
            <a href="{{ route('area-layanan') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-[#F8FAFC] hover:bg-slate-100 text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs sm:text-sm rounded-lg transition-colors min-h-[44px]">
                <span>Lihat Area Layanan Aktif</span>
            </a>
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin bertanya mengenai layanan saluran pipa mampet aktif.') }}" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm rounded-lg transition-colors min-h-[44px]">
                <span>Konsultasi WA 24 Jam</span>
            </a>
        </div>
    </div>
</section>
@endsection
