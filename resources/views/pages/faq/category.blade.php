@extends('layouts.app')

@section('schema-markup')
<?php
$catFaqSchema = [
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
          "name" => $category->name,
          "item" => route('faq.category', $category->slug)
        ]
      ]
    ],
    [
      "@type" => "FAQPage",
      "mainEntity" => $category->faqs->map(function($item) {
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
{!! json_encode($catFaqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<!-- Hero Category Section -->
<section class="bg-slate-50 text-slate-900 py-12 sm:py-16 px-4 sm:px-6 border-b border-slate-200">
    <div class="max-w-4xl mx-auto">

        <nav class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 mb-5" aria-label="Breadcrumb">
            <a href="{{ route('faq.index') }}" class="text-emerald-700 hover:underline no-underline">Pusat Bantuan FAQ</a>
            <span class="text-slate-400">/</span>
            <span class="text-slate-900">Kategori {{ $category->name }}</span>
        </nav>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight mb-4 font-['Plus_Jakarta_Sans',sans-serif]">
            FAQ {{ $category->name }}
        </h1>

        <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed mb-6">
            {{ $category->description }}
        </p>

        <span class="inline-flex items-center bg-white border border-slate-200 text-slate-700 px-3.5 py-1.5 rounded-full text-xs font-bold">
            Daftar {{ $category->faqs->count() }} Pertanyaan &amp; Jawaban Teknis
        </span>
    </div>
</section>

<!-- FAQs List Section -->
<section class="py-12 sm:py-16 px-4 sm:px-6 bg-white">
    <div class="max-w-4xl mx-auto space-y-5">
        @forelse($category->faqs as $faq)
            <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6">
                <h2 class="text-slate-900 text-lg sm:text-xl font-extrabold mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                    <a href="{{ route('faq.show', $faq->slug) }}" class="text-inherit hover:text-emerald-700 no-underline transition-colors">
                        {{ $faq->question }}
                    </a>
                </h2>

                <div class="text-slate-600 text-sm sm:text-base leading-relaxed border-t border-slate-100 pt-4 mb-4 prose prose-slate max-w-none">
                    {!! $faq->answer !!}
                </div>

                <div class="flex flex-wrap justify-between items-center gap-3 border-t border-slate-100 pt-3.5 text-xs sm:text-sm">
                    <a href="{{ route('faq.show', $faq->slug) }}" class="text-emerald-700 font-bold hover:underline no-underline">
                        Halaman Detail Pertanyaan -&gt;
                    </a>
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera, saya ingin menanyakan hal ini: ' . $faq->question) }}" target="_blank" rel="noopener noreferrer" class="text-slate-700 hover:text-emerald-700 font-bold no-underline">
                        Tanya CS via WhatsApp
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-slate-500 text-sm bg-slate-50 rounded-xl border border-slate-200">
                Belum ada pertanyaan pada kategori ini.
            </div>
        @endforelse
    </div>
</section>

<!-- Related Categories Navigation Grid -->
@if(isset($allCategories) && $allCategories->isNotEmpty())
<section class="py-12 px-4 sm:px-6 bg-slate-50 border-t border-slate-200">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-slate-900 text-xl sm:text-2xl font-extrabold mb-6 text-center font-['Plus_Jakarta_Sans',sans-serif]">Kategori FAQ Lainnya</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($allCategories as $catItem)
                @if($catItem->id !== $category->id)
                    <a href="{{ route('faq.category', $catItem->slug) }}" class="bg-white border border-slate-200 hover:border-emerald-600 rounded-xl p-4 text-slate-900 no-underline flex items-center justify-between gap-3 transition-colors">
                        <div>
                            <div class="font-bold text-sm text-slate-900">{{ $catItem->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $catItem->faqs_count }} Pertanyaan</div>
                        </div>
                        <span class="text-emerald-700 font-bold text-sm" aria-hidden="true">-&gt;</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
