@extends('layouts.app')

@section('schema-markup')
<?php
$singleFaqSchema = [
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
        ],
        [
          "@type" => "ListItem",
          "position" => 3,
          "name" => $faq->category->name ?? 'FAQ',
          "item" => route('faq.category', $faq->category->slug ?? 'biaya-dan-estimasi-harga')
        ],
        [
          "@type" => "ListItem",
          "position" => 4,
          "name" => $faq->question,
          "item" => route('faq.show', $faq->slug)
        ]
      ]
    ],
    [
      "@type" => "FAQPage",
      "mainEntity" => [
        [
          "@type" => "Question",
          "name" => strip_tags($faq->question),
          "acceptedAnswer" => [
            "@type" => "Answer",
            "text" => strip_tags($faq->answer)
          ]
        ]
      ]
    ]
  ]
];
?>
<script type="application/ld+json">
{!! json_encode($singleFaqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
@php
    $faqIsCctv = str_contains(strtolower(($faq->question ?? '') . ' ' . strip_tags($faq->answer ?? '')), 'cctv')
        || str_contains(strtolower($faq->question ?? ''), 'kamera');
@endphp
<section class="py-12 sm:py-16 px-4 sm:px-6 bg-slate-50">
    <div class="max-w-4xl mx-auto">

        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap gap-2 text-slate-500 text-xs sm:text-sm mb-6 items-center font-medium" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-emerald-700 no-underline">Beranda</a>
            <span class="text-slate-400">/</span>
            <a href="{{ route('faq.index') }}" class="hover:text-emerald-700 no-underline">Pusat Bantuan FAQ</a>
            @if($faq->category)
                <span class="text-slate-400">/</span>
                <a href="{{ route('faq.category', $faq->category->slug) }}" class="text-emerald-700 font-bold no-underline">{{ $faq->category->name }}</a>
            @endif
        </nav>

        {{-- Main Question Card --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 mb-10">

            <div class="inline-flex items-center bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-3.5 py-1 rounded-full mb-4">
                {{ $faq->category->name ?? 'Informasi Layanan' }}
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug mb-6 font-['Plus_Jakarta_Sans',sans-serif]">
                {{ $faq->question }}
            </h1>

            <div class="text-slate-700 text-sm sm:text-base leading-relaxed border-t border-slate-100 pt-6 mb-8 prose prose-slate max-w-none">
                {!! $faq->answer !!}
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="font-bold text-slate-900 text-sm sm:text-base">Butuh Penanganan Teknisi Pipa Mampet?</div>
                    <div class="text-slate-600 text-xs sm:text-sm mt-0.5">
                        Teknisi Rootera Plumbing (PT Jawa Jaya Group) siap meluncur tanpa bongkar{{ $faqIsCctv ? '.' : ' (Garansi pelancaran 30 hari).' }}
                    </div>
                </div>
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin konsultasi/order teknisi untuk masalah: ' . $faq->question) }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl no-underline whitespace-nowrap transition-colors">
                    Hubungi CS via WhatsApp
                </a>
            </div>
        </div>

        {{-- Related FAQs --}}
        @if(isset($relatedFaqs) && $relatedFaqs->isNotEmpty())
        <div>
            <h2 class="text-slate-900 text-xl font-extrabold mb-4 font-['Plus_Jakarta_Sans',sans-serif]">Pertanyaan Terkait di Kategori Ini</h2>

            <div class="flex flex-col gap-3">
                @foreach($relatedFaqs as $rFaq)
                    <a href="{{ route('faq.show', $rFaq->slug) }}" class="bg-white border border-slate-200 hover:border-emerald-600 rounded-xl p-4 no-underline text-slate-900 flex justify-between items-center gap-4 transition-colors">
                        <span class="font-bold text-sm sm:text-base">{{ $rFaq->question }}</span>
                        <span class="text-emerald-700 font-bold text-xs sm:text-sm shrink-0">Lihat -&gt;</span>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
