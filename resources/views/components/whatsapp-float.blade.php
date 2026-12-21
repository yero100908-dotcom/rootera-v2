{{-- Floating WhatsApp Button - Dynamic Page Context Aware --}}
<?php
$targetCity = $city ?? (isset($cluster) && is_object($cluster) ? ($cluster->city ?? null) : null);
$rawWaPhone = ($targetCity && !empty($targetCity->whatsapp_number))
    ? preg_replace('/[^0-9]/', '', (string) $targetCity->whatsapp_number)
    : '';
$waPhone = ($rawWaPhone !== '' && $rawWaPhone !== '6281300000000') ? $rawWaPhone : "6281385404000";

$serviceLabel = (isset($alias) && is_object($alias) && !empty($alias->keyword))
    ? ucwords($alias->keyword)
    : (isset($category) && is_object($category) ? $category->name : null);

if (isset($cluster) && is_object($cluster) && $serviceLabel) {
    $waText = "Halo Rootera Plumbing, saya di kawasan {$cluster->name} butuh layanan {$serviceLabel}. Mohon info ketersediaan teknisi.";
} elseif (isset($cluster) && is_object($cluster)) {
    $clusterCity = isset($cluster->city) && is_object($cluster->city) ? " ({$cluster->city->name})" : "";
    $waText = "Halo Rootera Plumbing, saya di kawasan {$cluster->name}{$clusterCity} butuh jasa pelancar pipa mampet. Mohon info jadwal teknisi.";
} elseif (isset($district) && $serviceLabel) {
    $waText = "Halo Rootera Plumbing, saya butuh order jasa {$serviceLabel} di area Kecamatan {$district->name}, {$city->name}. Mohon info ketersediaan teknisi.";
} elseif ($serviceLabel && isset($city)) {
    $cityName = $city->full_name ?? $city->name;
    $waText = "Halo Rootera Plumbing, saya butuh order jasa {$serviceLabel} di area {$cityName}. Mohon info ketersediaan teknisi.";
} elseif ($serviceLabel) {
    $waText = "Halo Rootera Plumbing, saya butuh info & konsultasi gratis jasa {$serviceLabel}. Mohon info ketersediaan teknisi.";
} elseif (isset($property) && is_object($property)) {
    $propCityName = isset($city) && is_object($city) ? " di " . ($city->full_name ?? $city->name) : "";
    $waText = "Halo Rootera Plumbing, saya butuh layanan pipa mampet untuk properti {$property->name}{$propCityName}. Mohon info jadwal teknisi.";
} elseif (isset($sector)) {
    $sectorCityName = isset($city) ? " di " . ($city->full_name ?? $city->name) : "";
    $waText = "Halo Rootera B2B Sales, kami ingin konsultasi kontrak maintenance plumbing sektor {$sector->sector_name}{$sectorCityName}. Mohon info penawaran.";
} elseif (isset($city)) {
    $cityName = $city->full_name ?? $city->name;
    $waText = "Halo Rootera Plumbing, saya ingin order pelancar pipa mampet untuk area {$cityName}. Mohon info jadwal teknisi.";
} else {
    $waText = "Halo Rootera Plumbing, saya ingin konsultasi tentang layanan pipa mampet 24 Jam.";
}

$waLink = "https://wa.me/{$waPhone}?text=" . urlencode($waText);
?>
<a
    href="{{ $waLink }}"
    class="hidden md:inline-flex fixed bottom-6 right-6 z-[9990] items-center gap-2.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm pl-4 pr-5 py-3 rounded-xl shadow-lg border border-emerald-400/20 transition-colors"
    id="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat via WhatsApp dengan Rootera"
    title="Hubungi Rootera via WhatsApp"
>
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="shrink-0">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
    </svg>
    <span>Chat WhatsApp</span>
</a>
