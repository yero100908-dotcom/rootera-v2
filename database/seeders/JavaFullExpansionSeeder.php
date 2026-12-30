<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Services\Seo\ContentScoreCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JavaFullExpansionSeeder extends Seeder
{
    /**
     * Ekspansi modular cabang & cakupan layanan pelancaran saluran/drainase pipa mampet
     * seluruh Pulau Jawa (non-destruktif terhadap data eksisting).
     */
    public function run(): void
    {
        $centralWa = preg_replace('/[^0-9]/', '', (string) config('rootera.whatsapp_number', '6281385404000')) ?: '6281385404000';
        $calculator = new ContentScoreCalculator();

        $provinceSpecs = [
            'dki-jakarta'   => ['file' => 'dki_jakarta.php',   'name' => 'DKI Jakarta',     'sort' => 1],
            'banten'        => ['file' => 'banten.php',        'name' => 'Banten',          'sort' => 2],
            'jawa-barat'    => ['file' => 'jawa_barat.php',    'name' => 'Jawa Barat',      'sort' => 3],
            'jawa-tengah'   => ['file' => 'jawa_tengah.php',   'name' => 'Jawa Tengah',     'sort' => 4],
            'di-yogyakarta' => ['file' => 'di_yogyakarta.php', 'name' => 'D.I. Yogyakarta', 'sort' => 5],
            'jawa-timur'    => ['file' => 'jawa_timur.php',    'name' => 'Jawa Timur',      'sort' => 6],
        ];

        $dataDir = database_path('seeders/data/java');

        foreach ($provinceSpecs as $provSlug => $spec) {
            $filePath = $dataDir . DIRECTORY_SEPARATOR . $spec['file'];
            if (! is_file($filePath)) {
                continue;
            }

            /** @var array<int, array<string, mixed>> $regions */
            $regions = require $filePath;
            if (! is_array($regions) || empty($regions)) {
                continue;
            }

            $province = Province::updateOrCreate(
                ['slug' => $provSlug],
                [
                    'name'       => $spec['name'],
                    'is_active'  => true,
                    'sort_order' => $spec['sort'],
                ]
            );

            foreach ($regions as $cIdx => $region) {
                $existingCity = City::where('slug', $region['slug'])->first();

                $resolveCityField = static function (?City $current, string $field, mixed $fallback): mixed {
                    if (! $current) {
                        return $fallback;
                    }
                    $currentVal = $current->{$field};
                    if ($currentVal === null || trim((string) $currentVal) === '') {
                        return $fallback;
                    }
                    return $currentVal;
                };

                $hasExistingPhysical = $existingCity
                    && (bool) $existingCity->has_physical_branch
                    && ! empty($existingCity->street_address)
                    && ! str_contains((string) $existingCity->street_address, '(Pos Cabang');

                $resolvedStreet = $hasExistingPhysical
                    ? $existingCity->street_address
                    : ($region['street_address'] ?? null);

                $resolvedLocality = $existingCity && ! empty($existingCity->district_locality)
                    ? $existingCity->district_locality
                    : ($region['district_locality'] ?? $region['name']);

                $hasPhysicalBranch = $hasExistingPhysical
                    ? true
                    : (bool) ($region['has_physical_branch'] ?? false);

                $cleanRegionName = trim((string) preg_replace(
                    '/^' . preg_quote((string) $region['type'], '/') . '\s+/i',
                    '',
                    trim((string) $region['name'])
                ));
                $cityPayload = [
                    'province_id'         => $province->id,
                    'name'                => $existingCity
                        ? trim((string) preg_replace('/^' . preg_quote((string) $existingCity->type, '/') . '\s+/i', '', trim((string) $existingCity->name)))
                        : $cleanRegionName,
                    'type'                => $existingCity ? $existingCity->type : $region['type'],
                    'whatsapp_number'     => $centralWa,
                    'phone_number'        => $centralWa,
                    'branch_phone'        => $centralWa,
                    'estimated_arrival'   => $resolveCityField($existingCity, 'estimated_arrival', $region['estimated_arrival'] ?? '30-45 Menit'),
                    'has_physical_branch' => $hasPhysicalBranch,
                    'street_address'      => $resolvedStreet,
                    'district_locality'   => $resolvedLocality,
                    'postal_code'         => $resolveCityField($existingCity, 'postal_code', $region['postal_code'] ?? '10000'),
                    'latitude'            => $existingCity && $existingCity->latitude !== null ? $existingCity->latitude : $region['latitude'],
                    'longitude'           => $existingCity && $existingCity->longitude !== null ? $existingCity->longitude : $region['longitude'],
                    'rating_value'        => $existingCity && $existingCity->rating_value > 0 ? $existingCity->rating_value : ($region['rating_value'] ?? 4.90),
                    'review_count'        => $existingCity && $existingCity->review_count > 0 ? $existingCity->review_count : ($region['review_count'] ?? 48),
                    'meta_title'          => $resolveCityField($existingCity, 'meta_title', $region['meta_title']),
                    'meta_description'    => $resolveCityField($existingCity, 'meta_description', $region['meta_description']),
                    'is_active'           => true,
                    'sort_order'          => $existingCity && $existingCity->sort_order > 0 ? $existingCity->sort_order : ($cIdx + 1),
                ];

                $city = City::updateOrCreate(
                    ['slug' => $region['slug']],
                    $cityPayload
                );

                foreach ($region['districts'] as $dIdx => $dist) {
                    $distSlug = $dist['slug'] ?? Str::slug($dist['name']);
                    $district = District::firstOrNew([
                        'city_id' => $city->id,
                        'slug'    => $distSlug,
                    ]);

                    $introOverride = $this->buildDistrictIntro($city, $dist, (string) ($region['hub_zone'] ?? $city->name));
                    $soilProfile = Str::limit((string) $dist['soil_water_profile'], 240, '');
                    $metaTitle = "Jasa Perbaikan & Pelancaran Pipa Mampet {$dist['name']}, {$city->name} — Rootera";
                    $metaDesc = "Layanan pelancaran saluran pipa, wastafel, floor drain, dan talang mampet di {$dist['name']}, {$city->full_name} tanpa bongkar lantai (bukan sedot WC).";

                    if (! $district->exists) {
                        $district->fill([
                            'name'               => $dist['name'],
                            'postal_code'        => $dist['postal_code'] ?? $city->postal_code,
                            'latitude'           => $dist['lat'],
                            'longitude'          => $dist['lng'],
                            'landmarks'          => $dist['landmarks'],
                            'typical_issues'     => $dist['typical_issues'],
                            'soil_water_profile' => $soilProfile,
                            'intro_override'     => $introOverride,
                            'estimated_arrival'  => $dist['eta'] ?? ($region['district_eta'] ?? '30-45 Menit'),
                            'meta_title'         => $metaTitle,
                            'meta_description'   => $metaDesc,
                            'is_active'          => true,
                            'sort_order'         => $dIdx + 1,
                        ]);
                    } else {
                        // Proteksi non-destruktif: hanya lengkapi field yang masih kosong
                        if (empty($district->name)) {
                            $district->name = $dist['name'];
                        }
                        if (empty($district->postal_code)) {
                            $district->postal_code = $dist['postal_code'] ?? $city->postal_code;
                        }
                        if ($district->latitude === null) {
                            $district->latitude = $dist['lat'];
                        }
                        if ($district->longitude === null) {
                            $district->longitude = $dist['lng'];
                        }
                        if (empty($district->landmarks) || count((array) $district->landmarks) < ContentScoreCalculator::MIN_LANDMARKS) {
                            $district->landmarks = $dist['landmarks'];
                        }
                        if (empty($district->typical_issues) || count((array) $district->typical_issues) < ContentScoreCalculator::MIN_ISSUES) {
                            $district->typical_issues = $dist['typical_issues'];
                        }
                        if (empty($district->soil_water_profile)) {
                            $district->soil_water_profile = $soilProfile;
                        }
                        if (empty($district->intro_override) || $calculator->wordCount((string) $district->intro_override) < ContentScoreCalculator::MIN_INTRO_WORDS) {
                            $district->intro_override = $introOverride;
                        }
                        if (empty($district->estimated_arrival)) {
                            $district->estimated_arrival = $dist['eta'] ?? ($region['district_eta'] ?? '30-45 Menit');
                        }
                        if (empty($district->meta_title)) {
                            $district->meta_title = $metaTitle;
                        }
                        if (empty($district->meta_description)) {
                            $district->meta_description = $metaDesc;
                        }
                        $district->is_active = true;
                    }

                    $galleryCount = $district->exists ? $district->projectGalleries()->count() : 0;
                    $calculator->apply($district, $galleryCount);
                    $district->is_indexable = ($district->content_score >= ContentScoreCalculator::THRESHOLD);
                    $district->save();
                }
            }
        }
    }

    /**
     * Menyusun paragraf teknis lokal (>= 90 kata) bebas emoji, bebas harga,
     * dan patuh guardrail layanan Rootera Plumbing.
     */
    private function buildDistrictIntro(City $city, array $dist, string $hubZone): string
    {
        $name        = $dist['name'];
        $cityFull    = $city->full_name;
        $landmarks   = implode(', ', array_slice($dist['landmarks'], 0, 3));
        $zoneType    = $dist['zone_type'] ?? 'suburban_residential';
        $soilSummary = lcfirst(rtrim((string) $dist['soil_water_profile'], '.'));

        return match ($zoneType) {
            'urban_commercial' => "Layanan Rootera Plumbing di {$name}, {$cityFull} berfokus menangani perbaikan dan pelancaran saluran pipa, grease trap, serta drainase mampet untuk ruko kuliner, perkantoran, hotel, dan hunian di sekitar {$landmarks}. Karakteristik jaringan pipa komersial dan lingkungan {$soilSummary} membuat saluran sink dapur serta floor drain rentan tertutup pengerasan lemak jenuh, kerak deterjen, dan endapan kotoran halus di bak kontrol. Tim cabang {$hubZone} siaga 24 jam dengan mesin rotary spiral kabel baja RIDGID, unit hydro-jetting, serta kamera inspeksi pipa untuk memulihkan aliran pembuangan tanpa membongkar keramik lantai dan tanpa cairan soda api (bukan layanan sedot WC).",

            'industrial_logistics' => "Koridor {$name}, {$cityFull} mencakup area pabrik manufaktur, kawasan pergudangan, serta kompleks hunian pekerja di sekitar {$landmarks} yang membutuhkan kestabilan jaringan drainase sepanjang jam operasional. Kondisi lapangan berupa {$soilSummary} kerap memicu pengendapan lumpur, pasir bangunan, kerak kapur, dan minyak bengkel atau kantin di pipa pembuangan utama berdiameter besar. Armada Rootera cabang {$hubZone} menurunkan peralatan hydro-jetting bertekanan terukur, rotary cable heavy-duty, dan inspeksi kamera pipa guna membersihkan sumbatan saluran serta talang gutter industri tanpa pembongkaran beton dan tanpa bahan kimia korosif (khusus saluran pipa, bukan sedot WC).",

            'coastal_tourism' => "Wilayah {$name} di {$cityFull} meliputi kawasan pesisir, resor wisata, dermaga, dan permukiman sekitar {$landmarks} dengan kebutuhan sanitasi lancar sepanjang musim. Kondisi geografis berupa {$soilSummary} berisiko membawa partikel pasir halus, kerak mineral air payau, hingga daun gugur ke dalam floor drain, talang hujan, dan pipa outlet kamar mandi maupun dapur restoran pantai. Teknisi Rootera cabang {$hubZone} beroperasi 24 jam memakai kabel spiral fleksibel tanpa bongkar ubin serta dukungan kamera endoskopi pipa (diagnostik visual tanpa penggalian acak) guna menjaga kelancaran drainase properti tanpa memakai soda api dan bukan layanan sedot WC.",

            'highland_agri' => "Berada di koridor dataran tinggi dan agrowisata {$name}, {$cityFull}, bangunan vila, penginapan, pasar agro, dan rumah tinggal sekitar {$landmarks} menghadapi intensitas hujan tinggi serta kontur tanah bertingkat. Karakter hidrologi berupa {$soilSummary} sering mengakibatkan endapan tanah merah, lumut, daun kering, dan akar tanaman menyumbat jalur talang rooftop, selokan tertutup, serta pipa wastafel dapur. Tim Rootera cabang {$hubZone} siap 24 jam melancarkan sumbatan saluran dengan mesin spiral elektrik RIDGID, hydro-jetting, serta pemeriksaan kamera pipa non-destruktif tanpa merusak struktur keramik dan tanpa menggunakan zat asam korosif.",

            default => "Cakupan operasional Rootera Plumbing di {$name}, {$cityFull} melayani permukiman keluarga, klaster perumahan, ruko lingkungan, dan fasilitas publik sekitar {$landmarks} dengan kesiagaan teknisi 24 jam. Kondisi sanitasi lokal yang dipengaruhi {$soilSummary} umumnya memicu penumpukan lemak minyak dapur, rontokan rambut, gumpalan sabun, dan sedimen halus pada sambungan pipa paralon PVC. Cabang {$hubZone} menghadirkan pelancaran saluran pipa, wastafel, floor drain, kloset mampet, serta talang gutter secara mekanis tanpa membongkar keramik lantai dan bebas bahan kimia soda api (khusus pelancaran saluran, bukan layanan sedot WC).",
        };
    }
}
