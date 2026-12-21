{{-- Interactive Media Documentation Showcase (Before-After Photos & Video Reels) --}}
@php
    $isSumselMedia = isset($city) && is_object($city) && (
        in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
        || ($city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'))
    );
@endphp
<div class="bg-slate-100 py-16 border-y border-slate-200">
@include('components.media-documentation', [
    'projectShowcases' => $projectShowcases ?? null,
    'relatedArticles'  => $relatedArticles ?? collect(),
    'locationName'     => $locationName,
    'locationShort'    => $locationShort,
    'excludeCctv'      => $isSumselMedia
])
</div>
