@extends('layouts.app')

@section('meta_title', 'Pusat Bantuan & FAQ Saluran Mampet Tanpa Bongkar | Rootera Plumbing')
@section('meta_description', 'Tanya jawab komprehensif seputar solusi pipa mampet, estimasi biaya, keamanan pipa PVC, metode spiral & hydro jetting, serta garansi 30 hari.')
@section('meta_keywords', 'faq pipa mampet, solusi saluran mampet, biaya pelancaran pipa, alat hydro jetting aman, pipa kitchen sink mampet')
@section('canonical', route('faq.index'))

@section('schema-markup')
<?php
$faqSchema = [
  "@context" => "https://schema.org",
  "@graph" => [
    [
      "@type" => "BreadcrumbList",
      "itemListElement" => [
        [
          "@type" => "ListItem",
          "position" => 1,
          "name" => "Beranda",
          "item" => url('/')
        ],
        [
          "@type" => "ListItem",
          "position" => 2,
          "name" => "Pusat Bantuan & FAQ",
          "item" => route('faq.index')
        ]
      ]
    ],
    [
      "@type" => "FAQPage",
      "mainEntity" => $allFaqs->map(function($item) {
          return [
            "@type" => "Question",
            "name" => strip_tags($item->question),
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => strip_tags($item->answer)
            ]
          ];
      })->toArray()
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<div x-data="{
    activeCategory: 'all',
    searchQuery: '{{ $searchQuery }}',
    openFaq: null,
    setSearch(keyword) {
        this.searchQuery = keyword;
    },
    resetFilters() {
        this.activeCategory = 'all';
        this.searchQuery = '';
    },
    faqMatches(question, answer, catSlug) {
        const q = this.searchQuery.toLowerCase().trim();
        const catMatch = (this.activeCategory === 'all' || this.activeCategory === catSlug);
        if (!catMatch) return false;
        if (!q) return true;
        return question.toLowerCase().includes(q) || answer.toLowerCase().includes(q);
    }
}">

    {{-- 1. HERO SECTION & LIVE SEARCH --}}
    <section class="bg-slate-50 text-slate-900 pt-12 pb-14 sm:pt-16 sm:pb-16 border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- Breadcrumbs --}}
            <nav class="flex justify-center items-center gap-2 text-xs sm:text-sm text-slate-500 mb-5 font-medium" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-700 font-semibold">Pusat Bantuan &amp; FAQ</span>
            </nav>

            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 mb-4">
                Knowledge Base &amp; Pusat Bantuan 24/7
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 mb-4 font-['Plus_Jakarta_Sans',sans-serif] leading-tight">
                Pusat Bantuan &amp; <span class="text-emerald-700">Tanya Jawab Saluran</span>
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mb-8">
                Temukan jawaban teknis seputar estimasi biaya, teknologi spiral RIDGID vs Hydro-Jetting, garansi pelancaran 30 hari, keamanan pipa PVC, dan layanan B2B PT Jawa Jaya Group (bukan sedot WC).
            </p>

            {{-- Search Card --}}
            <div class="max-w-2xl mx-auto relative mb-6">
                <div class="relative flex items-center bg-white p-1.5 rounded-xl border border-slate-300 focus-within:border-emerald-600">
                    <span class="pl-3.5 text-slate-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Cari pertanyaan... (contoh: biaya, garansi, pvc, soda api, faktur pajak)"
                           class="w-full px-3 py-2.5 text-slate-900 text-xs sm:text-sm font-medium bg-transparent border-none outline-none focus:ring-0 placeholder:text-slate-400">

                    <button type="button"
                            x-show="searchQuery.length > 0"
                            @click="searchQuery = ''"
                            class="p-2 text-slate-400 hover:text-slate-700 text-xs font-bold mr-1 shrink-0"
                            title="Hapus Pencarian">
                        &times;
                    </button>

                    <button type="button"
                            @click="$dispatch('focus-faq-list')"
                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-lg transition-colors shrink-0 flex items-center gap-1.5 min-h-[42px]">
                        <span>Cari</span>
                    </button>
                </div>
            </div>

            {{-- Quick Keyword Chips --}}
            <div class="flex flex-wrap items-center justify-center gap-2 text-xs">
                <span class="text-slate-500 font-semibold text-[11px] uppercase tracking-wider">Populer:</span>
                <button type="button" @click="setSearch('biaya')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Berapa Biaya?
                </button>
                <button type="button" @click="setSearch('garansi')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Garansi 30 Hari
                </button>
                <button type="button" @click="setSearch('pvc')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Aman untuk Pipa PVC?
                </button>
                <button type="button" @click="setSearch('hydro jetting')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Spiral vs Jetting
                </button>
                <button type="button" @click="setSearch('soda api')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Bahaya Soda Api
                </button>
                <button type="button" @click="setSearch('faktur pajak')" class="px-3 py-1.5 rounded-full bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-500 transition-colors font-medium">
                    Faktur Pajak B2B
                </button>
            </div>
        </div>
    </section>

    {{-- 2. TAXONOMY KATEGORI TOPIK --}}
    <section class="py-10 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-6">
                <span class="text-emerald-700 font-bold text-xs uppercase tracking-wider">Topik Informasi</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-['Plus_Jakarta_Sans',sans-serif] mt-1">Filter Kategori FAQ</h2>
            </div>

            <div class="flex xl:grid xl:grid-cols-5 gap-3 overflow-x-auto pb-3 xl:pb-0 scrollbar-none snap-x snap-mandatory">

                {{-- All Categories Tab --}}
                <button type="button"
                        @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-emerald-600 hover:bg-white'"
                        class="px-4 py-3 rounded-xl border transition-colors text-left flex items-center justify-between gap-3 shrink-0 snap-start min-w-[170px] xl:min-w-0 cursor-pointer">
                    <div>
                        <div class="font-bold text-xs sm:text-sm">Semua Topik</div>
                        <div class="text-[11px] opacity-80 font-medium">{{ $allFaqs->count() }} Pertanyaan</div>
                    </div>
                </button>

                @foreach($categories as $cat)
                    <button type="button"
                            @click="activeCategory = '{{ $cat->slug }}'"
                            :class="activeCategory === '{{ $cat->slug }}' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-emerald-600 hover:bg-white'"
                            class="px-4 py-3 rounded-xl border transition-colors text-left flex items-center justify-between gap-3 shrink-0 snap-start min-w-[190px] xl:min-w-0 cursor-pointer">
                        <div>
                            <div class="font-bold text-xs sm:text-sm line-clamp-1">{{ $cat->name }}</div>
                            <div class="text-[11px] opacity-80 font-medium">{{ $cat->faqs_count }} Pertanyaan</div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. SMART ACCORDION FAQ LIST --}}
    <section class="py-12 sm:py-16 bg-slate-50 min-h-[500px]" id="faq-list-section">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <h2 class="sr-only">Daftar Pertanyaan dan Jawaban</h2>

            {{-- Active Filter Bar Notification --}}
            <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200 text-xs sm:text-sm">
                <div class="text-slate-600 font-medium">
                    Menampilkan pertanyaan
                    <span x-show="activeCategory !== 'all'" class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                        Kategori: <span x-text="activeCategory"></span>
                    </span>
                    <span x-show="searchQuery.length > 0" class="font-bold text-slate-900 bg-slate-200 px-2 py-0.5 rounded ml-1">
                        Kata Kunci: "<span x-text="searchQuery"></span>"
                    </span>
                </div>

                <button type="button"
                        x-show="activeCategory !== 'all' || searchQuery.length > 0"
                        @click="resetFilters()"
                        class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                    Reset Filter
                </button>
            </div>

            {{-- Accordion Container --}}
            <div class="space-y-3.5">
                @foreach($allFaqs as $faq)
                    @php
                        $catSlug = $faq->category->slug ?? 'umum';
                        $catName = $faq->category->name ?? 'Umum';
                        $qEscaped = addslashes($faq->question);
                        $aEscaped = addslashes(strip_tags($faq->answer));
                    @endphp

                    <div x-show="faqMatches('{{ $qEscaped }}', '{{ $aEscaped }}', '{{ $catSlug }}')"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         :class="openFaq === {{ $faq->id }} ? 'border-l-4 border-l-emerald-600 border-emerald-200 bg-white' : 'bg-white border-slate-200 hover:border-slate-300'"
                         class="rounded-xl border transition-colors overflow-hidden">

                        {{-- Accordion Toggle Header --}}
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $faq->id }} ? null : {{ $faq->id }})"
                                class="w-full p-4 sm:p-5 text-left flex items-start justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base focus:outline-none min-h-[48px] cursor-pointer select-none">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-bold uppercase tracking-wider border border-slate-200">
                                        {{ $catName }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug font-['Plus_Jakarta_Sans',sans-serif]">
                                    {{ $faq->question }}
                                </h3>
                            </div>

                            <span :class="openFaq === {{ $faq->id }} ? 'rotate-180 text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-slate-500 bg-slate-100 border-slate-200'"
                                  class="w-8 h-8 rounded-lg border flex items-center justify-center shrink-0 transition-transform duration-200 font-bold text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </button>

                        {{-- Accordion Body --}}
                        <div x-show="openFaq === {{ $faq->id }}"
                             x-collapse
                             class="px-4 pb-4 sm:px-5 sm:pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                            <div class="prose prose-slate prose-sm max-w-none text-slate-700 leading-relaxed">
                                {!! $faq->answer !!}
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-xs">
                                <a href="{{ route('faq.show', $faq->slug) }}" class="text-emerald-700 font-bold hover:underline flex items-center gap-1">
                                    Halaman Detail FAQ -&gt;
                                </a>
                                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin menanyakan lebih lanjut mengenai: ' . $faq->question) }}" target="_blank" rel="noopener noreferrer" class="text-slate-700 hover:text-emerald-700 font-semibold">
                                    Tanya CS via WA
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty State --}}
            <div x-show="!$el.parentNode.querySelector('.rounded-xl:not([style*=\'display: none\'])')" class="text-center py-14 px-4 bg-white rounded-2xl border border-slate-200 mt-6">
                <div class="w-12 h-12 bg-slate-100 text-slate-700 rounded-xl flex items-center justify-center font-bold mx-auto mb-4 border border-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h3 class="font-extrabold text-slate-900 text-lg mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Pertanyaan Tidak Ditemukan</h3>
                <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto mb-6">
                    Maaf, tidak ada jawaban yang cocok dengan kata kunci atau kategori yang Anda pilih.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <button type="button" @click="resetFilters()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition-colors">
                        Reset Filter &amp; Tampilkan Semua
                    </button>
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya tidak menemukan jawaban di FAQ untuk kendala pipa saya.') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-colors no-underline">
                        Tanya Langsung ke Konsultan WA
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- 4. B2B & EMERGENCY CALL-OUT BANNER --}}
    <section class="py-12 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="sr-only">Layanan Darurat dan Korporat PT Jawa Jaya Group</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Emergency Card 24H --}}
                <div class="p-6 sm:p-8 bg-slate-900 text-white rounded-2xl border border-slate-800 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                            Emergency Unit 24 Jam
                        </span>
                        <h3 class="font-extrabold text-xl text-white mt-3 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                            Butuh Layanan Darurat 24 Jam Hunian?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6">
                            Saluran meluap di malam hari? Armada teknisi siaga cabang Jabodetabek, Semarang, Lampung, &amp; Palembang siap meluncur dengan peralatan non-destruktif (bukan sedot WC).
                        </p>
                    </div>
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya butuh penanganan darurat pipa mampet sekarang!') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 py-3.5 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-colors no-underline">
                        <span>WhatsApp Hotline CS 24 Jam</span>
                    </a>
                </div>

                {{-- B2B & Corporate Card --}}
                <div class="p-6 sm:p-8 bg-slate-50 text-slate-900 rounded-2xl border border-slate-200 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Sektor B2B &amp; Restoran
                        </span>
                        <h3 class="font-extrabold text-xl text-slate-900 mt-3 mb-2 font-['Plus_Jakarta_Sans',sans-serif]">
                            Kebutuhan Korporat &amp; Faktur Pajak?
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                            Pengajuan e-Faktur PPN 11%, kontrak preventive maintenance restoran/gedung seluruh Pulau Jawa, Lampung &amp; Palembang di bawah naungan resmi PT Jawa Jaya Group.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('b2b.faktur-pajak') }}" class="w-full sm:w-1/2 inline-flex items-center justify-center py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-colors text-center no-underline">
                            Faktur Pajak PPN
                        </a>
                        <a href="{{ route('b2b.licensing') }}" class="w-full sm:w-1/2 inline-flex items-center justify-center py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition-colors text-center no-underline">
                            Kontrak Licensing
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 5. BOTTOM DIRECT CONSULTATION CTA --}}
    <section class="bg-slate-900 text-white py-14 px-4 text-center border-t border-slate-800">
        <div class="max-w-3xl mx-auto space-y-4">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-['Plus_Jakarta_Sans',sans-serif]">
                Masih Memiliki Pertanyaan Seputar Pipa Mampet?
            </h2>
            <p class="text-slate-300 text-xs sm:text-base leading-relaxed max-w-xl mx-auto">
                Tim konsultan teknis Rootera Plumbing (PT Jawa Jaya Group) siap mendiagnosa keluhan dan memberikan estimasi biaya secara gratis via WhatsApp.
            </p>
            <div class="pt-2">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin konsultasi gratis seputar pipa mampet') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-7 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-colors min-h-[44px] no-underline">
                    <span>Konsultasi Gratis Sekarang (WA 24 Jam)</span>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
