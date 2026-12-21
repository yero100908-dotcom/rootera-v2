@extends('layouts.app')

@section('meta_title', '404 Halaman Tidak Ditemukan | Rootera Plumbing')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-slate-50 px-4 sm:px-6 py-16 text-center">
    <div class="max-w-xl mx-auto">
        <div class="inline-block px-4 py-1.5 bg-slate-200/70 text-slate-800 border border-slate-300 rounded-full font-bold text-xs uppercase tracking-wider mb-5">
            Error 404
        </div>
        <h1 class="text-6xl sm:text-8xl font-black text-slate-900 leading-none tracking-tight font-['Plus_Jakarta_Sans',sans-serif] mb-3">
            404
        </h1>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
            Halaman Tidak Ditemukan
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
            Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan. Anda dapat kembali ke beranda atau menelusuri layanan pelancaran saluran pipa kami.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors no-underline">
                Kembali ke Beranda
            </a>
            <a href="{{ route('layanan') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors no-underline">
                Lihat Layanan Kami
            </a>
        </div>
    </div>
</div>
@endsection
