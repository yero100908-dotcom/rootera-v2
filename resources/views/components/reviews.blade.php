<section class="py-14 sm:py-16 px-4 sm:px-6 bg-white border-t border-slate-200" aria-labelledby="reviews-heading">
    <div class="max-w-6xl mx-auto">

        <div class="bg-slate-900 rounded-xl p-6 sm:p-10 border border-slate-800">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

                <!-- Left: Official Google Maps Embed Facade -->
                <div class="lg:col-span-5 min-h-[360px] bg-slate-800 border border-slate-700 rounded-xl overflow-hidden flex items-center justify-center"
                     id="reviews-gmap-facade"
                     data-map-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5128341974773!2d106.8627791!3d-6.3275261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed006e00b8b5%3A0xde36fb02cfc2b7a5!2sRootera%20Plumbing%20-%20Jasa%20Saluran%20Pipa%20Mampet!5e0!3m2!1sid!2sid!4v1787587462755!5m2!1sid!2sid"
                     data-map-title="Lokasi Google Maps Rootera Plumbing">

                    <div class="text-center p-6 text-white flex flex-col items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-emerald-600/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-lg text-white mb-1 font-['Plus_Jakarta_Sans',sans-serif]">Rootera Plumbing Official</div>
                            <p class="text-xs text-slate-300">Gg. Mawar No.6B.1, Cijantung, Jakarta Timur</p>
                        </div>
                        <button onclick="loadGoogleMapFacade('reviews-gmap-facade')"
                                type="button"
                                class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition-colors cursor-pointer">
                            Buka Peta Interaktif
                        </button>
                    </div>
                </div>

                <!-- Right: Content & Reviews -->
                <div class="lg:col-span-7 flex flex-col min-w-0">

                    <div class="mb-5">
                        <span class="inline-block bg-slate-800 border border-slate-700 text-emerald-400 px-3.5 py-1 rounded-full font-bold text-xs tracking-wider uppercase mb-3">
                            Ulasan Pelanggan Terverifikasi Google Maps
                        </span>
                        <h2 id="reviews-heading" class="text-2xl sm:text-3xl font-extrabold text-white leading-tight font-['Plus_Jakarta_Sans',sans-serif]">
                            Ulasan Asli Google Maps Pelanggan
                        </h2>
                    </div>

                    <!-- Rating Summary Box -->
                    <div class="bg-white rounded-xl p-5 sm:p-6 flex items-center justify-between gap-6 max-w-md mb-6 border border-slate-200">
                        <div class="flex-1">
                            @php
                            $bars = [
                                5 => 100,
                                4 => 0,
                                3 => 0,
                                2 => 0,
                                1 => 0
                            ];
                            @endphp
                            @foreach($bars as $star => $width)
                            <div class="flex items-center gap-2 mb-1 last:mb-0">
                                <span class="text-xs text-slate-500 min-w-[10px]">{{ $star }}</span>
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-400 rounded-full" style="width: {{ $width }}%;"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="text-center shrink-0">
                            <div class="text-4xl font-extrabold text-slate-900 leading-none">5,0</div>
                            <div class="flex justify-center gap-0.5 my-1.5">
                                @for($i=0; $i<5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#fbbc04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                @endfor
                            </div>
                            <div class="text-[11px] text-slate-500 font-medium">120+ ulasan terverifikasi</div>
                        </div>
                    </div>

                    <!-- Horizontal Scrollable Review Cards -->
                    <div class="flex gap-4 overflow-x-auto pb-3 snap-x snap-mandatory">

                            @php
                            $reviews = [
                                [
                                    'name' => 'Nawri Ibrahim Argiffari',
                                    'initial' => 'N',
                                    'avatarInitial' => 'N',
                                    'rating' => 5,
                                    'color' => '#00796B',
                                    'time' => '2 hari lalu',
                                    'timeAgo' => '2 hari lalu',
                                    'isNew' => true,
                                    'text' => 'Mantap bener pelayanan dari Rootera Plumbing. Wastafel dapur gw semalem mampet total, pagi dihubungi siang lgsg dateng. Gak pake ribet bongkar-bongkar, taunya lgsg plong lagi. Istri di rumah seneng gak ngomel mulu hahaha. Recommended lah pokoknya!',
                                    'review' => 'Mantap bener pelayanan dari Rootera Plumbing. Wastafel dapur gw semalem mampet total, pagi dihubungi siang lgsg dateng. Gak pake ribet bongkar-bongkar, taunya lgsg plong lagi. Istri di rumah seneng gak ngomel mulu hahaha. Recommended lah pokoknya!',
                                    'priceRating' => 'Harga bagus (Rp 200–400 rb)',
                                    'service' => 'Pelancaran Saluran Wastafel Dapur',
                                    'tags' => [
                                        'Harga bagus (Rp 200–400 rb)',
                                        'Pelancaran Saluran Wastafel Dapur'
                                    ]
                                ],
                                [
                                    'name' => 'Mina lope',
                                    'initial' => 'M',
                                    'avatarInitial' => 'M',
                                    'rating' => 5,
                                    'color' => '#D81B60',
                                    'time' => '2 hari lalu',
                                    'timeAgo' => '2 hari lalu',
                                    'isNew' => true,
                                    'text' => 'Sangat membantu di saat darurat. Saluran air mampet langsung beres hari itu juga. Hasil kerja mantap dan bergaransi.',
                                    'review' => 'Sangat membantu di saat darurat. Saluran air mampet langsung beres hari itu juga. Hasil kerja mantap dan bergaransi.',
                                    'priceRating' => null,
                                    'service' => 'Pelancaran Saluran Air',
                                    'tags' => [
                                        'Pelancaran Saluran Air'
                                    ]
                                ],
                                [
                                    'name' => 'marlia kelana',
                                    'initial' => 'M',
                                    'avatarInitial' => 'M',
                                    'rating' => 5,
                                    'color' => '#558B2F',
                                    'time' => '2 hari lalu',
                                    'timeAgo' => '2 hari lalu',
                                    'isNew' => true,
                                    'text' => 'Saluran wastafel resto mampet dan air mulai menggenang. Saya coba hubungi Rootera, responsnya cukup cepat. Teknisi datang bawa peralatan dan langsung dikerjakan. Tidak perlu bongkar besar-besaran, setelah selesai salurannya sudah normal lagi.',
                                    'review' => 'Saluran wastafel resto mampet dan air mulai menggenang. Saya coba hubungi Rootera, responsnya cukup cepat. Teknisi datang bawa peralatan dan langsung dikerjakan. Tidak perlu bongkar besar-besaran, setelah selesai salurannya sudah normal lagi.',
                                    'priceRating' => null,
                                    'service' => 'Pelancaran Saluran Wastafel Resto',
                                    'tags' => [
                                        'Pelancaran Saluran Wastafel Resto'
                                    ]
                                ],
                                [
                                    'name' => 'RAZQHA FAHZRY',
                                    'initial' => 'R',
                                    'avatarInitial' => 'R',
                                    'rating' => 5,
                                    'color' => '#C0392B',
                                    'time' => '3 hari lalu',
                                    'timeAgo' => '3 hari lalu',
                                    'isNew' => true,
                                    'text' => 'rootera plumbing membuat saluran di resto kembali lancar, pengerjaan cepat dan rapih . teknisi ramah atas nama mas abi dan mas galih',
                                    'review' => 'rootera plumbing membuat saluran di resto kembali lancar, pengerjaan cepat dan rapih . teknisi ramah atas nama mas abi dan mas galih',
                                    'priceRating' => 'Harga: Rp 800 rb – Rp 1 jt',
                                    'service' => 'Pelancaran Saluran Air Resto',
                                    'tags' => [
                                        'Harga: Rp 800 rb – Rp 1 jt',
                                        'Pelancaran Saluran Air Resto'
                                    ]
                                ],
                                [
                                    'name' => 'Yero Virdhan Akifan',
                                    'initial' => 'Y',
                                    'avatarInitial' => 'Y',
                                    'rating' => 5,
                                    'color' => '#4267B2',
                                    'time' => '1 bulan lalu',
                                    'timeAgo' => '1 bulan lalu',
                                    'isNew' => false,
                                    'text' => 'Sempat panik! Saluran dapur restoran kami mampet parah🤯. Mulai dari sink cuci piring, gutter, sampai saluran utama bikin air meluap dan dapur hampir banjir, apalagi pas restoran lagi ramai. 😵💦 Untung tim Rootera Plumbing💙💚 gercep datang dan langsung menangani masalahnya. Setelah dibersihkan, saluran kembali lancar dan operasional dapur normal lagi. 🙌 Secara keseluruhan puas dengan pelayanannya. Terima kasih Rootera Plumbing, sukses selalu! 👍👍',
                                    'review' => 'Sempat panik! Saluran dapur restoran kami mampet parah🤯. Mulai dari sink cuci piring, gutter, sampai saluran utama bikin air meluap dan dapur hampir banjir, apalagi pas restoran lagi ramai. 😵💦 Untung tim Rootera Plumbing💙💚 gercep datang dan langsung menangani masalahnya. Setelah dibersihkan, saluran kembali lancar dan operasional dapur normal lagi. 🙌 Secara keseluruhan puas dengan pelayanannya. Terima kasih Rootera Plumbing, sukses selalu! 👍👍',
                                    'priceRating' => null,
                                    'service' => 'Pelancaran Saluran Dapur Restoran (Sink & Gutter)',
                                    'tags' => [
                                        'Pelancaran Saluran Dapur Restoran (Sink & Gutter)'
                                    ]
                                ],
                                [
                                    'name' => 'Agoy Satya',
                                    'initial' => 'A',
                                    'avatarInitial' => 'A',
                                    'rating' => 5,
                                    'color' => '#5c3826',
                                    'time' => '2 minggu lalu',
                                    'timeAgo' => '2 minggu lalu',
                                    'isNew' => false,
                                    'text' => 'Luar biasa, mantap betul pelayanannya. Penanganan saluran pembuangan dan talang di Haka Dimsum Blok M sangat profesional. Mas-mas teknisinya ramah, komunikatif, dan alat yang dipakai lengkap banget. Dapur dan area sekitar langsung bersih lancar kembali. Terima kasih banyak, sukses terus buat usahanya! 👍🏼',
                                    'review' => 'Luar biasa, mantap betul pelayanannya. Penanganan saluran pembuangan dan talang di Haka Dimsum Blok M sangat profesional. Mas-mas teknisinya ramah, komunikatif, dan alat yang dipakai lengkap banget. Dapur dan area sekitar langsung bersih lancar kembali. Terima kasih banyak, sukses terus buat usahanya! 👍🏼',
                                    'priceRating' => 'Harga terjangkau',
                                    'service' => 'Pelancaran Saluran Pembuangan & Talang',
                                    'tags' => [
                                        'Harga terjangkau',
                                        'Pelancaran Saluran Pembuangan & Talang'
                                    ]
                                ]
                            ];
                            @endphp

                        @foreach($reviews as $review)
                        <div class="shrink-0 w-[280px] sm:w-[290px] bg-white rounded-xl p-5 snap-start border border-slate-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2.5 mb-3">
                                    <div class="w-9 h-9 rounded-full text-white flex items-center justify-center font-bold text-sm shrink-0" style="background-color: {{ $review['color'] }};">
                                        {{ $review['initial'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h3 class="text-sm font-bold text-slate-900 truncate">{{ $review['name'] }}</h3>
                                            @if(!empty($review['isNew']))
                                            <span class="bg-red-500 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded uppercase shrink-0">BARU</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1 mt-0.5">
                                            <div class="flex gap-0.5">
                                                @for($i=0; $i<5; $i++)
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="#fbbc04" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                                @endfor
                                            </div>
                                            <span class="text-[11px] text-slate-500">&bull; {{ $review['timeAgo'] }}</span>
                                        </div>
                                    </div>
                                    <img src="{{ asset('images/brand/google-g-logo.svg') }}" alt="Google" class="w-[18px] h-[18px] ml-auto shrink-0" width="18" height="18" loading="lazy" decoding="async">
                                </div>
                                <p class="text-slate-700 text-xs sm:text-sm leading-relaxed line-clamp-4 mb-2">
                                    "{{ $review['review'] }}"
                                </p>
                            </div>

                            @if(!empty($review['tags']))
                            <div class="mt-2 pt-2.5 border-t border-slate-100 flex flex-wrap gap-1.5">
                                @foreach($review['tags'] as $tag)
                                @if(str_contains(strtolower($tag), 'harga'))
                                <span class="bg-emerald-50 text-emerald-700 text-[11px] font-bold px-2 py-0.5 rounded">
                                    {{ $tag }}
                                </span>
                                @else
                                <span class="bg-slate-100 text-slate-700 text-[11px] font-bold px-2 py-0.5 rounded">
                                    {{ $tag }}
                                </span>
                                @endif
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <!-- Action Button -->
                    <div class="text-right mt-4">
                        <a href="https://maps.app.goo.gl/gDmjvDa9RYJ66MvR8" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-bold text-sm transition-colors">
                            Lihat Lebih Banyak di Google Maps &rarr;
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- JSON-LD Schema Markup for LocalBusiness / AggregateRating & Reviews -->
@php
$schemaReviews = [];
foreach($reviews as $index => $review) {
    $schemaReviews[] = [
        "@type" => "Review",
        "author" => [
            "@type" => "Person",
            "name" => $review['name']
        ],
        "datePublished" => \Carbon\Carbon::now()->subDays(($index+1)*3)->format('Y-m-d'),
        "reviewBody" => $review['review'],
        "reviewRating" => [
            "@type" => "Rating",
            "ratingValue" => "5",
            "bestRating" => "5",
            "worstRating" => "1"
        ]
    ];
}

$reviewSchema = [
    "@context" => "https://schema.org",
    "@type" => "LocalBusiness",
    "name" => "Rootera Plumbing - Jasa Saluran Pipa Mampet",
    "image" => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
    "@id" => url('/'),
    "url" => url('/'),
    "telephone" => "+6281385404000",
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "5.0",
        "reviewCount" => "120",
        "bestRating" => "5",
        "worstRating" => "1"
    ],
    "review" => $schemaReviews
];
@endphp
<script type="application/ld+json">
{!! json_encode($reviewSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

