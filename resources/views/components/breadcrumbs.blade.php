{{-- Reusable Accessible HTML5 Breadcrumb Component --}}
@props(['items' => []])

@if(!empty($items) && is_array($items))
<nav class="breadcrumb-nav w-full py-2 mb-4 text-xs sm:text-sm" aria-label="Breadcrumb">
    <ol class="flex items-center flex-wrap gap-1.5 list-none m-0 p-0">
        @foreach($items as $index => $item)
            <li class="flex items-center gap-1.5">
                @if($index > 0)
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                @endif

                @if(!$loop->last && !empty($item['url']))
                    <a href="{{ $item['url'] }}" class="text-slate-600 hover:text-slate-900 font-medium hover:underline underline-offset-4 transition-colors">
                        {{ $item['name'] }}
                    </a>
                @else
                    <span class="text-slate-900 font-semibold" aria-current="page">
                        {{ $item['name'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
