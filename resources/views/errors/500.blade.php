@extends('layouts.app')

@section('meta_title', '500 Terjadi Kesalahan Server | Rootera Plumbing')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-slate-50 px-4 sm:px-6 py-16 text-center">
    <div class="max-w-xl mx-auto">
        <div class="inline-block px-4 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-full font-bold text-xs uppercase tracking-wider mb-5">
            Error 500
        </div>
        <h1 class="text-6xl sm:text-8xl font-black text-slate-900 leading-none tracking-tight font-['Plus_Jakarta_Sans',sans-serif] mb-3">
            500
        </h1>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
            Terjadi Kesalahan Server
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
            Maaf, terjadi gangguan sementara pada server kami. Silakan muat ulang beberapa saat lagi atau hubungi tim CS 24 jam kami langsung via WhatsApp.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors no-underline">
                Kembali ke Beranda
            </a>
            <a href="https://wa.me/6281385404000?text=Halo%20Rootera%2C%20saya%20mengalami%20kendala%20saat%20mengakses%20website." class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors no-underline" target="_blank" rel="noopener noreferrer">
                Hubungi Tim Rootera
            </a>
        </div>
    </div>
</div>
@endsection
