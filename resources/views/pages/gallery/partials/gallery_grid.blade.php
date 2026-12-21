@if($galleries->isEmpty())
<div class="col-span-full text-center py-14 px-6 bg-slate-50 rounded-2xl border border-slate-200 max-w-lg mx-auto my-8">
    <div class="w-12 h-12 bg-white text-emerald-700 rounded-xl flex items-center justify-center mx-auto mb-4 border border-slate-200">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    </div>
    <h2 class="text-lg font-extrabold text-slate-900 mb-2">Tidak Ada Dokumentasi Ditemukan</h2>
    <p class="text-xs sm:text-sm text-slate-600 mb-6 leading-relaxed">
        Belum ada laporan studi kasus untuk kategori ini. Silakan pilih kategori filter lain di atas untuk melihat dokumentasi pengerjaan riil.
    </p>
    <button type="button" onclick="resetGalleryFilter()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-lg transition-colors">
        Tampilkan Semua Studi Kasus
    </button>
</div>
@else
@foreach($galleries as $item)
@php
    $realLocation = !empty($item->location_tag) ? $item->location_tag : (!empty($item->related_area_name) ? $item->related_area_name : 'Jabodetabek');
    $displayThumb = $item->display_thumbnail;
    $itemIsCctv = ($item->category === 'cctv_inspection')
        || str_contains(strtolower(($item->title ?? '') . ' ' . ($item->category_label ?? '')), 'cctv')
        || str_contains(strtolower($item->title ?? ''), 'kamera');
@endphp
<div class="gallery-card group bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col h-full">

    {{-- MEDIA THUMBNAIL CONTAINER --}}
    <div class="media-container relative aspect-[16/10] bg-slate-900 border-b border-slate-200 overflow-hidden cursor-pointer"
         onclick="openMediaModal('{{ $item->media_type }}', '{{ $item->display_media }}', '{{ addslashes($item->title) }}', '{{ $item->display_before_image }}', '{{ urlencode($item->title) }}')">

        <img src="{{ $displayThumb }}"
             alt="Dokumentasi Pekerjaan - {{ $item->title }}"
             title="{{ $item->title }} - Rootera Plumbing"
             width="480"
             height="300"
             class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
             loading="lazy"
             decoding="async"
             onerror="this.onerror=null;this.src='{{ asset('images/JnJ.webp') }}';">

        {{-- BADGES TOP LEFT --}}
        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5 z-10 pointer-events-none">
            <span class="bg-slate-900 text-emerald-300 border border-slate-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                {{ $item->category_label }}
            </span>
            @if($item->media_type === 'video')
                <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                    Video Reel
                </span>
            @elseif($item->display_before_image)
                <span class="bg-slate-800 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                    Before-After
                </span>
            @endif
        </div>

        {{-- LOCATION TAG TOP RIGHT --}}
        <div class="absolute top-2.5 right-2.5 bg-emerald-700 text-white text-[10px] font-bold px-2 py-0.5 rounded z-10 pointer-events-none">
            {{ $realLocation }}
        </div>

        {{-- HOVER OVERLAY & INTERACTION ICON --}}
        @if($item->media_type === 'video')
        <div class="absolute inset-0 bg-slate-900/35 group-hover:bg-slate-900/20 transition-colors flex items-center justify-center z-10">
            <div class="w-11 h-11 rounded-full bg-rose-600 text-white flex items-center justify-center group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5 ml-0.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
        </div>
        @else
        <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center z-10">
            <span class="bg-emerald-600 text-white text-xs font-bold px-3.5 py-1.5 rounded-lg flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                <span>Pratinjau Foto</span>
            </span>
        </div>
        @endif
    </div>

    {{-- CARD BODY CONTENT --}}
    <div class="p-4 flex flex-col flex-grow justify-between bg-white">
        <div>
            <h2 class="text-sm font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition-colors mb-2 line-clamp-2">
                <a href="{{ route('galeri.show', $item->slug) }}" class="text-inherit no-underline">
                    {{ $item->title }}
                </a>
            </h2>

            @if($item->description)
            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-3">
                {{ $item->description }}
            </p>
            @endif

            {{-- TECHNICAL PARAMETER BADGES --}}
            <div class="flex flex-wrap gap-1.5 mb-3">
                @if($item->tool_used)
                    <span class="bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-semibold px-2 py-0.5 rounded flex items-center gap-1" title="Peralatan Utama">
                        <span class="truncate max-w-[130px]">{{ $item->tool_used }}</span>
                    </span>
                @endif
                @if($item->pipe_specs)
                    <span class="bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-semibold px-2 py-0.5 rounded" title="Dimensi Pipa">
                        {{ $item->pipe_specs }} @if($item->pipe_length)({{ $item->pipe_length }})@endif
                    </span>
                @endif
                @if($item->completion_time)
                    <span class="bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-semibold px-2 py-0.5 rounded" title="Durasi Pengerjaan">
                        {{ $item->completion_time }}
                    </span>
                @endif
                @if($itemIsCctv)
                <span class="bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                    Diagnostik HD
                </span>
                @else
                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded">
                    Garansi {{ $item->warranty_days ?? 30 }} Hari
                </span>
                @endif
            </div>

            @if($item->technical_diagnosis)
                <div class="text-[11px] text-slate-700 bg-amber-50 border border-amber-200 p-2 rounded-lg mb-3 line-clamp-2 leading-relaxed">
                    <span class="font-bold text-amber-900">Diagnosa Lapangan:</span> {{ $item->technical_diagnosis }}
                </div>
            @endif
        </div>

        {{-- CARD FOOTER ACTIONS --}}
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs font-bold mt-auto">
            <a href="{{ route('galeri.show', $item->slug) }}" class="text-slate-800 hover:text-emerald-700 transition-colors flex items-center gap-1 no-underline">
                <span>Laporan Teknis</span>
                <span aria-hidden="true">-&gt;</span>
            </a>

            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya membaca laporan studi kasus [' . $item->title . ']. Saya memiliki kendala pipa serupa dan ingin konsultasi/panggil teknisi.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg transition-colors no-underline shrink-0">
                Konsultasi
            </a>
        </div>
    </div>

</div>
@endforeach
@endif
