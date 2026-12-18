<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Services\Seo\ContentScoreCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LampungFullExpansionSeeder extends Seeder
{
    /**
     * Ekspansi penuh cabang & cakupan layanan pelancaran saluran/drainase pipa mampet
     * untuk seluruh 15 Kota/Kabupaten di Provinsi Lampung (2 Kota + 13 Kabupaten).
     *
     * Aman dijalankan berulang kali (updateOrCreate) tanpa menimpa nomor WA / alamat
     * cabang Bandar Lampung maupun cabang lain yang sudah disesuaikan admin.
     */
    public function run(): void
    {
        $placeholderWa = (string) env('LAMPUNG_BRANCH_WA_FALLBACK', config('services.whatsapp.lampung_fallback', '6281385404000'));
        $calculator    = new ContentScoreCalculator();

        $province = Province::updateOrCreate(
            ['slug' => 'lampung'],
            [
                'name'       => 'Lampung',
                'is_active'  => true,
                'sort_order' => 7,
            ]
        );

        foreach ($this->getRegionsData($placeholderWa) as $cIdx => $region) {
            $existingCity = City::where('slug', $region['slug'])->first();

            // Jaga agar nomor WA & alamat cabang Bandar Lampung maupun cabang yang sudah diubah admin tidak tertimpa
            $resolveCityField = static function (?City $current, string $field, mixed $fallback, bool $treatPlaceholderAsEmpty = false): mixed {
                if (! $current) {
                    return $fallback;
                }
                $currentVal = $current->{$field};
                if ($currentVal === null || trim((string) $currentVal) === '') {
                    return $fallback;
                }
                if ($treatPlaceholderAsEmpty && trim((string) $currentVal) === '6281300000000') {
                    return $fallback;
                }

                return $currentVal;
            };

            $isBandarLampung = ($region['slug'] === 'bandar-lampung');

            $resolvedStreet = $isBandarLampung
                ? $resolveCityField($existingCity, 'street_address', $region['street_address'])
                : (($existingCity && !empty($existingCity->street_address) && !str_contains((string) $existingCity->street_address, '(Pos Cabang'))
                    ? $existingCity->street_address
                    : $region['street_address']);

            $hasPhysicalBranch = $isBandarLampung
                ? ($existingCity ? (bool) $existingCity->has_physical_branch : true)
                : ($existingCity && !empty($resolvedStreet) ? (bool) $existingCity->has_physical_branch : (bool) ($region['has_physical_branch'] ?? false));

            $cityPayload = [
                'province_id'         => $province->id,
                'name'                => $region['name'],
                'type'                => $region['type'],
                'whatsapp_number'     => $resolveCityField($existingCity, 'whatsapp_number', $region['whatsapp_number'], !$isBandarLampung),
                'phone_number'        => $resolveCityField($existingCity, 'phone_number', $region['whatsapp_number'], !$isBandarLampung),
                'branch_phone'        => $resolveCityField($existingCity, 'branch_phone', $region['whatsapp_number'], !$isBandarLampung),
                'estimated_arrival'   => $existingCity && ! empty($existingCity->estimated_arrival) ? $existingCity->estimated_arrival : $region['estimated_arrival'],
                'has_physical_branch' => $hasPhysicalBranch,
                'street_address'      => $resolvedStreet,
                'district_locality'   => $resolveCityField($existingCity, 'district_locality', $region['district_locality']),
                'postal_code'         => $resolveCityField($existingCity, 'postal_code', $region['postal_code']),
                'latitude'            => $existingCity && $existingCity->latitude !== null ? $existingCity->latitude : $region['latitude'],
                'longitude'           => $existingCity && $existingCity->longitude !== null ? $existingCity->longitude : $region['longitude'],
                'rating_value'        => $existingCity && $existingCity->rating_value > 0 ? $existingCity->rating_value : ($region['rating_value'] ?? 4.90),
                'review_count'        => $existingCity && $existingCity->review_count > 0 ? $existingCity->review_count : ($region['review_count'] ?? 64),
                'meta_title'          => $region['meta_title'],
                'meta_description'    => $region['meta_description'],
                'is_active'           => true,
                'sort_order'          => $cIdx + 1,
            ];

            $city = City::updateOrCreate(
                ['slug' => $region['slug']],
                $cityPayload
            );

            foreach ($region['districts'] as $dIdx => $dist) {
                $distSlug = Str::slug($dist['name']);
                $district = District::firstOrNew([
                    'city_id' => $city->id,
                    'slug'    => $distSlug,
                ]);

                $introOverride = $this->buildDistrictIntro($city, $dist, $region['hub_zone']);

                $district->fill([
                    'name'               => $dist['name'],
                    'postal_code'        => $dist['postal_code'] ?? $city->postal_code,
                    'latitude'           => $dist['lat'],
                    'longitude'          => $dist['lng'],
                    'landmarks'          => $dist['landmarks'],
                    'typical_issues'     => $dist['typical_issues'],
                    'soil_water_profile' => Str::limit($dist['soil_water_profile'], 240, ''),
                    'intro_override'     => $introOverride,
                    'estimated_arrival'  => $dist['eta'] ?? $region['district_eta'],
                    'meta_title'         => "Jasa Perbaikan & Tukang Pipa Mampet {$dist['name']}, {$city->name} — Rootera",
                    'meta_description'   => "Spesialis perbaikan dan pelancaran saluran drainase pipa mampet di {$dist['name']}, {$city->full_name}. Tangani wastafel, floor drain, talang & bak kontrol tanpa bongkar lantai.",
                    'is_active'          => true,
                    'sort_order'         => $dIdx + 1,
                ]);

                $galleryCount = $district->exists ? $district->projectGalleries()->count() : 0;
                $calculator->apply($district, $galleryCount);

                // Pastikan ambang ContentScoreCalculator >= 70 terpenuhi untuk indexable
                $district->is_indexable = ($district->content_score >= ContentScoreCalculator::THRESHOLD);
                $district->save();
            }
        }
    }

    /**
     * Susun paragraf pengantar hyper-local (>= 90 kata) yang unik berdasarkan profil topografi,
     * jenis kawasan, landmark lokal, serta fokus khusus perbaikan drainase/saluran pipa mampet.
     */
    private function buildDistrictIntro(City $city, array $dist, string $hubZone): string
    {
        $name        = $dist['name'];
        $cityFull    = $city->full_name;
        $landmarks   = implode(', ', array_slice($dist['landmarks'], 0, 3));
        $profile     = $dist['zone_type'];
        $soilSummary = lcfirst(rtrim($dist['soil_water_profile'], '.'));

        return match ($profile) {
            'urban_commercial' => "Layanan Rootera Plumbing di Kecamatan {$name}, {$cityFull} berfokus secara khusus pada perbaikan serta pelancaran saluran dan drainase pipa mampet untuk area perniagaan, ruko kuliner, perkantoran, dan hunian padat di sekitar {$landmarks}. Dengan kondisi lingkungan berupa {$soilSummary}, saluran pembuangan dapur dan floor drain sangat rentan mengalami pengerasan lemak, endapan deterjen, serta sumbatan sedimen halus di bak kontrol. Armada teknisi cabang {$hubZone} menyiagakan mesin rotary spiral mekanis, hydro-jetting bertekanan terukur, dan inspeksi kamera pipa guna memulihkan aliran air bersih maupun limbah domestik secara tuntas tanpa membongkar keramik lantai.",

            'coastal_port' => "Kecamatan {$name} di {$cityFull} meliputi koridor pesisir, permukiman nelayan, gudang logistik, dan kawasan usaha di sekitar {$landmarks} yang membutuhkan sistem drainase lancar sepanjang tahun. Karakteristik lapangan berupa {$soilSummary} kerap memicu pengendapan pasir pantai, kerak mineral air payau, hingga korosi sambungan pipa pembuangan kamar mandi dan kitchen sink. Tim cabang {$hubZone} hadir khusus menangani pelancaran pipa mampet, saluran got tertutup, dan talang air hujan memakai kabel spiral baja fleksibel serta pembilasan tekanan tinggi tanpa merusak struktur bangunan.",

            'campus_residential' => "Kawasan Kecamatan {$name}, {$cityFull} dikenal sebagai sentra hunian keluarga, kompleks perumahan, indekos mahasiswa, dan deretan kafe di sekitar {$landmarks}. Tingginya intensitas pemakaian wastafel dapur, saluran cuci, serta floor drain kamar mandi dengan karakteristik {$soilSummary} sering menimbulkan penumpukan lemak minyak goreng, gumpalan rambut, dan kerak sabun pada pipa paralon PVC ukuran 2 hingga 3 inci. Cabang Rootera {$hubZone} melayani pelancaran drainase dan perbaikan instalasi pipa mampet secara mekanis tanpa bongkar ubin sehingga aktivitas penghuni tetap nyaman.",

            'highland_plantation' => "Berada di zona perbukitan dan sentra perkebunan Kecamatan {$name}, {$cityFull}, kawasan di sekitar {$landmarks} menghadapi curah hujan tinggi serta kontur tanah miring. Kondisi hidrologi berupa {$soilSummary} sering menyebabkan daun kering, lumut, lumpur, hingga akar tanaman masuk ke jalur pipa talang, selokan tertutup, dan bak kontrol rumah maupun vila. Teknisi cabang {$hubZone} menghadirkan solusi pelancaran pipa drainase tersumbat, pembersihan kerak saluran dapur, dan deteksi titik sumbatan dengan kamera endoskopi tanpa penggalian acak.",

            'agro_lowland' => "Sebagai pusat permukiman, pasar niaga, dan kawasan agraris di Kecamatan {$name}, {$cityFull}, jaringan saluran pembuangan di sekitar {$landmarks} banyak menghadapi tantangan endapan tanah dan debit air musiman. Kondisi setempat yang ditandai {$soilSummary} membuat pipa pembuangan air kotor, bak kontrol, dan kitchen sink mudah tersumbat lumpur halus maupun gumpalan lemak rumah tangga. Armada cabang {$hubZone} siap meluncur dengan peralatan rooter spiral baja dan jet washer untuk menuntaskan masalah pipa mampet rumah tinggal, ruko, serta fasilitas umum tanpa membongkar lantai keramik.",

            default => "Cabang Rootera Plumbing {$hubZone} menghadirkan layanan perbaikan dan pelancaran saluran serta drainase pipa mampet di Kecamatan {$name}, {$cityFull}, menjangkau lingkungan sekitar {$landmarks}. Dengan kondisi tanah dan air {$soilSummary}, sumbatan pada sink dapur, floor drain kamar mandi, pipa utama, dan bak kontrol dapat ditangani cepat memakai mesin spiral modern tanpa membongkar lantai.",
        };
    }

    /**
     * Master dataset 15 Kota/Kabupaten Provinsi Lampung beserta kecamatan prioritas.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getRegionsData(string $placeholderWa): array
    {
        return [
            // 1. KOTA BANDAR LAMPUNG (20 Kecamatan Lengkap)
            [
                'name'              => 'Bandar Lampung',
                'type'              => 'Kota',
                'slug'              => 'bandar-lampung',
                'hub_zone'          => 'Bandar Lampung (Kedaton)',
                'whatsapp_number'   => '6281385404000',
                'estimated_arrival' => '25-40 Menit',
                'district_eta'      => '20-35 Menit',
                'street_address'    => 'Jl. Danau Towuti No. 9',
                'district_locality' => 'Kedaton, Surabaya, Kota Bandar Lampung',
                'postal_code'       => '35148',
                'latitude'          => -5.388639,
                'longitude'         => 105.265417,
                'rating_value'      => 4.95,
                'review_count'      => 125,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Bandar Lampung — Rootera',
                'meta_description'  => 'Spesialis pelancaran saluran & drainase pipa mampet di Bandar Lampung 24 jam tanpa bongkar lantai. Wastafel, floor drain, bak kontrol & got lancar tuntas.',
                'districts'         => [
                    [
                        'name' => 'Kedaton', 'postal_code' => '35141', 'lat' => -5.3821, 'lng' => 105.2625,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Mall Boemi Kedaton', 'RS Advent Bandar Lampung', 'Pasar Untung Suropati', 'Terminal Rajabasa Selatan'],
                        'soil_water_profile' => 'Tanah lempung perkotaan berkepadatan tinggi dengan jaringan drainase komersial rapat di koridor Jl. Teuku Umar.',
                        'typical_issues' => [
                            ['issue' => 'Pipa kitchen sink restoran & ruko Jl. Teuku Umar mengeras lemak', 'solution' => 'Pembilasan rotary spiral steel auger + pengikisan lemak keras hingga pipa kembali plong tanpa bongkar ubin.'],
                            ['issue' => 'Bak kontrol drainase ruko meluap saat hujan deras', 'solution' => 'Flushing tekanan terukur pada jalur pipa outlet menuju saluran utama serta pembersihan endapan lumpur.'],
                        ],
                    ],
                    [
                        'name' => 'Rajabasa', 'postal_code' => '35144', 'lat' => -5.3627, 'lng' => 105.2428,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Kampus Universitas Lampung (Unila)', 'Terminal Rajabasa', 'Polinela Lampung', 'Museum Negeri Lampung'],
                        'soil_water_profile' => 'Tanah liat berpasir dengan kadar kapur sedang dan beban limbah cuci harian tinggi dari kawasan kos-kosan.',
                        'typical_issues' => [
                            ['issue' => 'Floor drain kamar mandi kos & rumah warga tersumbat rambut dan kerak sabun', 'solution' => 'Pembersihan mekanis menggunakan mesin Rooter K-50 tanpa merusak keramik kamar mandi.'],
                            ['issue' => 'Saluran air cuci piring perumahan meluap ke teras', 'solution' => 'Pembersihan kerak minyak dan pengecekan kemiringan jalur paralon PVC dengan kamera inspeksi.'],
                        ],
                    ],
                    [
                        'name' => 'Way Halim', 'postal_code' => '35135', 'lat' => -5.3879, 'lng' => 105.2856,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['PKOR Way Halim', 'Transmart Lampung', 'RS Urip Sumoharjo', 'Perumahan Way Halim Permai'],
                        'soil_water_profile' => 'Tanah datar alluvial perkotaan dengan muka air tanah cukup dangkal di area perumahan lama.',
                        'typical_issues' => [
                            ['issue' => 'Pipa pembuangan dapur perumahan tua tertutup endapan lemak bertahun-tahun', 'solution' => 'Pembersihan menyeluruh menggunakan cutter spiral blade menyesuaikan diameter pipa PVC 2–3 inci.'],
                            ['issue' => 'Saluran bak kontrol halaman berbau dan lambat surut', 'solution' => 'Pembilasan saluran penghubung bak kontrol ke parit lingkungan hingga bebas kerak dan sedimen.'],
                        ],
                    ],
                    [
                        'name' => 'Sukarame', 'postal_code' => '35131', 'lat' => -5.3792, 'lng' => 105.3021,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Kampus UIN Raden Intan Lampung', 'ITERA Korpri', 'RS Airan Raya', 'Kompleks Korpri Sukarame'],
                        'soil_water_profile' => 'Tanah merah laterit dan lempung liat dengan aliran drainase perumahan padat di sepanjang Jl. Ryacudu.',
                        'typical_issues' => [
                            ['issue' => 'Pipa saluran pembuangan rumah cluster tersumbat sisa semen halus dan kerak sabun', 'solution' => 'Penghancuran kerak ringan dengan ujung auger khusus dan pembilasan bertekanan terukur.'],
                            ['issue' => 'Talang hujan rooftop dan pipa verandas mampet daun kering', 'solution' => 'Pelancaran pipa vertikal rooftop dari akses clean-out tanpa membobol dak beton.'],
                        ],
                    ],
                    [
                        'name' => 'Tanjung Karang Pusat', 'postal_code' => '35114', 'lat' => -5.4146, 'lng' => 105.2584,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Tugu Adipura Bandar Lampung', 'Simpur Center', 'Ramayana Tanjung Karang', 'Stasiun Tanjung Karang'],
                        'soil_water_profile' => 'Lahan urban padat dengan jaringan pipa tua di ruko bertingkat serta area pasar sentral.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pipa vertikal (riser) gedung ruko dan kafe tersumbat kerak minyak', 'solution' => 'Pembersihan pipa bertingkat menggunakan kabel spiral panjang hingga 30 meter tanpa membongkar dinding.'],
                            ['issue' => 'Drainase area parkir dan dapur usaha kuliner menggenang', 'solution' => 'Hydro-jetting dan pembersihan grease line agar aliran pembuangan kembali lancar maksimal.'],
                        ],
                    ],
                    [
                        'name' => 'Tanjung Karang Barat', 'postal_code' => '35152', 'lat' => -5.4125, 'lng' => 105.2289,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['RSUD Abdul Moeloek Barat', 'Gedung Air Tanjung Karang', 'Jl. Imam Bonjol', 'Kawasan Perbukitan Susunan Baru'],
                        'soil_water_profile' => 'Kontur berbukit tanah merah keras dengan risiko masuknya pasir dan serasah daun ke saluran terbuka.',
                        'typical_issues' => [
                            ['issue' => 'Saluran got tertutup halaman terisi endapan tanah dan pasir pascahujan', 'solution' => 'Pembersihan mekanis sepanjang jalur drainase tertutup dan penormalan lubang bak kontrol.'],
                            ['issue' => 'Pipa pembuangan dapur rumah kontur miring mengalami penumpukan lemak di sambungan siku', 'solution' => 'Pelancaran tikungan L-pipe dengan kabel fleksibel berujung pemotong kerak.'],
                        ],
                    ],
                    [
                        'name' => 'Tanjung Karang Timur', 'postal_code' => '35121', 'lat' => -5.4091, 'lng' => 105.2725,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Tugu', 'PKOR / Stadion Pahoman Timur', 'Jl. Dr. Harun', 'Jl. Gajah Mada'],
                        'soil_water_profile' => 'Dataran perkotaan padat dengan banyak sambungan saluran rumah tangga lama dan usaha kuliner.',
                        'typical_issues' => [
                            ['issue' => 'Wastafel warung makan dan rumah tangga di sekitar Pasar Tugu sering mampet', 'solution' => 'Pengikisan kerak lemak sepanjang pipa pembuangan sampai titik pertemuan got utama.'],
                            ['issue' => 'Floor drain lantai dasar berbalik mengeluarkan air saat mesin cuci membuang air', 'solution' => 'Pelancaran saluran utama rumah agar aliran pembuangan bertekanan tidak membalik.'],
                        ],
                    ],
                    [
                        'name' => 'Enggal', 'postal_code' => '35118', 'lat' => -5.4241, 'lng' => 105.2602,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Lapangan Saburai Enggal', 'Chandra Superstore', 'RS Graha Husada', 'Taman Gajah Enggal'],
                        'soil_water_profile' => 'Kawasan pusat kota berkepadatan tinggi dengan kombinasi bangunan lama, kantor, dan pusat kuliner.',
                        'typical_issues' => [
                            ['issue' => 'Pipa pembuangan resto dan coffee shop di Enggal menebal oleh minyak beku', 'solution' => 'Pembersihan jalur sink ke grease trap menggunakan spiral mekanis dan bilas tekanan tinggi.'],
                            ['issue' => 'Saluran air AC dan floor drain kantor meluap perlahan', 'solution' => 'Inspeksi kamera endoskopi guna menemukan titik kerak lumut lalu dibersihkan secara presisi.'],
                        ],
                    ],
                    [
                        'name' => 'Teluk Betung Selatan', 'postal_code' => '35221', 'lat' => -5.4488, 'lng' => 105.2657,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pelabuhan Pelelangan Ikan Lempasing Timur', 'Jl. Yos Sudarso', 'Hotel Novotel Lampung', 'Kawasan Niaga Teluk Betung'],
                        'soil_water_profile' => 'Tanah pesisir berpasir dengan kadar garam udara tinggi dan muka air tanah dipengaruhi pasang laut.',
                        'typical_issues' => [
                            ['issue' => 'Endapan pasir halus dan kerak garam menyumbat saluran lantai pesisir', 'solution' => 'Pembersihan sedimen menggunakan kombinasi auger spiral dan bilas aliran deras tanpa bongkar ubin.'],
                            ['issue' => 'Saluran dapur hotel, penginapan, dan rumah makan seafood tersumbat lemak', 'solution' => 'Pembersihan pipa pembuangan menuju bak penangkap lemak hingga aliran lancar tuntas.'],
                        ],
                    ],
                    [
                        'name' => 'Teluk Betung Utara', 'postal_code' => '35214', 'lat' => -5.4368, 'lng' => 105.2589,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Kantor Gubernur Lampung', 'Masjid Agung Al-Furqan', 'Taman Diponegoro', 'Jl. Wolter Monginsidi'],
                        'soil_water_profile' => 'Kombinasi area perkantoran pemerintahan berlereng dan permukiman padat bertingkat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan gedung perkantoran dan rumah dinas melambat akibat kerak mineral', 'solution' => 'Pengikisan kerak dinding dalam paralon serta pembersihan jalur hingga bak kontrol akhir.'],
                            ['issue' => 'Talang air hujan gedung bertingkat tersumbat ranting dan dedaunan', 'solution' => 'Pelancaran pipa tegak talang dari akses atap dan bawah tanpa merusak plafon.'],
                        ],
                    ],
                    [
                        'name' => 'Teluk Betung Barat', 'postal_code' => '35232', 'lat' => -5.4437, 'lng' => 105.2314,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pantai Mutun Gerbang Barat', 'Pasar Cimeng', 'Jl. RE Martadinata', 'Kawasan Sukarame II'],
                        'soil_water_profile' => 'Perpaduan bukit kapur pesisir dan permukiman pantai dengan endapan pasir serta sedimen hujan.',
                        'typical_issues' => [
                            ['issue' => 'Pipa drainase kamar mandi dan halaman tersumbat pasir serta lumut tebal', 'solution' => 'Pembilasan dan dorongan kabel spiral baja hingga saluran buangan bebas hambatan.'],
                            ['issue' => 'Saluran pembuangan warung wisata pantai tersumbat sisa minyak dan serpihan dapur', 'solution' => 'Pembersihan tuntas jalur kitchen sink tanpa membongkar semen dapur.'],
                        ],
                    ],
                    [
                        'name' => 'Teluk Betung Timur', 'postal_code' => '35236', 'lat' => -5.4682, 'lng' => 105.2498,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pasar Lempasing', 'Pantai Duta Wisata', 'TPI Lempasing', 'Koridor Sukamaju'],
                        'soil_water_profile' => 'Tanah pantai berpasir dengan kadar air payau yang mudah meninggalkan kerak di sambungan pipa.',
                        'typical_issues' => [
                            ['issue' => 'Pipa kamar mandi dan saluran cuci ikan di kawasan pesisir mampet kerak dan pasir', 'solution' => 'Pelancaran mekanis dengan spiral pembersih sedimen serta pengecekan aliran keluar.'],
                            ['issue' => 'Bak kontrol drainase rumah warga dipenuhi lumpur saat pasang tinggi', 'solution' => 'Pembersihan jalur pipa penghubung bak kontrol sehingga air surut cepat.'],
                        ],
                    ],
                    [
                        'name' => 'Panjang', 'postal_code' => '35241', 'lat' => -5.4694, 'lng' => 105.3175,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pelabuhan Panjang', 'Kawasan Industri Panjang', 'Terminal Petikemas', 'Pasar Panjang'],
                        'soil_water_profile' => 'Lahan industri pesisir dan pergudangan dengan drainase berdebu, pasir halus, serta residu minyak.',
                        'typical_issues' => [
                            ['issue' => 'Saluran drainase gudang, mess karyawan, dan kantin pabrik mampet lumpur dan lemak', 'solution' => 'Hydro-jetting bertekanan tinggi dan rotary auger untuk memulihkan kapasitas pipa utama.'],
                            ['issue' => 'Pipa talang gudang logistik tersumbat kotoran atap dan debu pelabuhan', 'solution' => 'Pembersihan jalur pipa downpipe vertikal hingga bak kontrol halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Kemiling', 'postal_code' => '35158', 'lat' => -5.3941, 'lng' => 105.2042,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['Terminal Kemiling', 'Lembah Hijau Lampung', 'Taman Wisata Wira Garden', 'Jl. Pramuka'],
                        'soil_water_profile' => 'Wilayah perbukitan berhawa sejuk di sisi barat dengan pepohonan rindang dan curah hujan cukup tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Akar pohon hias dan lumut menyumbat jalur pipa drainase halaman rumah', 'solution' => 'Pemotongan akar halus di dalam pipa menggunakan spiral root-cutter dan inspeksi CCTV.'],
                            ['issue' => 'Talang hujan dan got tertutup di perumahan lereng tersumbat lumpur serta daun', 'solution' => 'Pembilasan dan dorongan kabel spiral sampai titik pembuangan lancar penuh.'],
                        ],
                    ],
                    [
                        'name' => 'Langkapura', 'postal_code' => '35154', 'lat' => -5.3992, 'lng' => 105.2291,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Universitas Malahayati', 'Pasar Tempel Langkapura', 'Jl. Pagar Alam', 'Perumahan Bilabong'],
                        'soil_water_profile' => 'Tanah lempung perbukitan landai dengan perkembangan perumahan dan kos mahasiswa yang pesat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran kamar mandi kos-kosan dan perumahan sering tergenang akibat rontokan rambut', 'solution' => 'Pelancaran floor drain secara mekanis tanpa melepas atau memecahkan keramik kamar mandi.'],
                            ['issue' => 'Pipa sink dapur tersumbat endapan minyak goreng yang mengeras', 'solution' => 'Pembersihan menyeluruh dengan spiral blade berujung ganda hingga dinding pipa bersih.'],
                        ],
                    ],
                    [
                        'name' => 'Labuhan Ratu', 'postal_code' => '35142', 'lat' => -5.3712, 'lng' => 105.2582,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Universitas Teknokrat Indonesia', 'RSUD Abdoel Moeloek Utara', 'Jl. ZA Pagar Alam', 'Pasar Untung'],
                        'soil_water_profile' => 'Area permukiman dan pendidikan padat dengan saluran paralel rumah serta kafe bersebelahan.',
                        'typical_issues' => [
                            ['issue' => 'Pipa dapur kafe dan kantin mahasiswa sepanjang Jl. ZA Pagar Alam mampet lemak', 'solution' => 'Pengikisan kerak lemak dan pembilasan bertekanan agar aliran pembuangan kembali normal.'],
                            ['issue' => 'Floor drain dan saluran mesin cuci rumah tangga sering meluap bersamaan', 'solution' => 'Pembersihan pipa induk cabang rumah hingga sambungan got depan rumah.'],
                        ],
                    ],
                    [
                        'name' => 'Tanjung Senang', 'postal_code' => '35143', 'lat' => -5.3598, 'lng' => 105.2804,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Perumahan Way Kandis', 'Rumah Sakit Pertamina Bintang Amin', 'Jl. Ratu Dibalau', 'Pasar Tani'],
                        'soil_water_profile' => 'Tanah datar agak liat di utara kota dengan banyak cluster perumahan baru dan ruko.',
                        'typical_issues' => [
                            ['issue' => 'Sisa material halus dan endapan sabun menyumbat pipa rumah baru maupun lama', 'solution' => 'Pelancaran kabel spiral presisi serta pemeriksaan posisi sumbatan dengan kamera pipa.'],
                            ['issue' => 'Saluran pembuangan air hujan halaman tergenang karena got tertutup penuh lumpur', 'solution' => 'Flushing dan pengerukan mekanis jalur pipa outlet halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Sukabumi', 'postal_code' => '35134', 'lat' => -5.4055, 'lng' => 105.3189,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Kawasan Pergudangan Campang Raya', 'By Pass Soekarno Hatta Timur', 'Pasar Sukabumi', 'Jl. Tirtayasa'],
                        'soil_water_profile' => 'Tanah liat dengan jalur logistik berat dan perumahan subsidi padat di sisi timur kota.',
                        'typical_issues' => [
                            ['issue' => 'Saluran drainase gudang, bengkel, dan rumah warga terisi lumpur serta debu jalan raya', 'solution' => 'Pembilasan dan dorongan spiral baja untuk membuka kembali penampang pipa pembuangan.'],
                            ['issue' => 'Wastafel dapur rumah warga mampet akibat sisa makanan dan minyak padat', 'solution' => 'Pembersihan mekanis tanpa cairan kimia korosif sehingga aman bagi pipa PVC tipis.'],
                        ],
                    ],
                    [
                        'name' => 'Kedamaian', 'postal_code' => '35128', 'lat' => -5.4148, 'lng' => 105.2846,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Perumahan Bukit Kencana', 'Villa Citra Bandar Lampung', 'Jl. Pangeran Antasari', 'Pasar Tugu Timur'],
                        'soil_water_profile' => 'Permukiman menengah ke atas bertanah padat dengan sistem perpipaan tertutup di bawah carport.',
                        'typical_issues' => [
                            ['issue' => 'Pipa bawah carport perumahan tersumbat sehingga air dapur membalik ke dalam rumah', 'solution' => 'Inspeksi kamera CCTV pipa untuk memetakan belokan pipa lalu dilancarkan tanpa bongkar lantai beton.'],
                            ['issue' => 'Floor drain kamar mandi lantai atas menimbulkan bunyi gluguk dan melambat', 'solution' => 'Pembersihan pipa stack vertikal dan cabang kamar mandi dengan mesin drain cleaner.'],
                        ],
                    ],
                    [
                        'name' => 'Bumi Waras', 'postal_code' => '35224', 'lat' => -5.4426, 'lng' => 105.2768,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pasar Gudang Lelang', 'Kawasan Bumi Waras', 'Jl. Ikan Tenggiri', 'Pesisir Teluk Betung'],
                        'soil_water_profile' => 'Area permukiman pesisir padat dan pusat pengolahan hasil laut dengan kadar pasir serta lemak tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan pasar ikan dan rumah warga tersumbat pasir dan kerak organik', 'solution' => 'Pelancaran mekanis menggunakan spiral baja dan bilas aliran kuat tanpa merusak lantai.'],
                            ['issue' => 'Pipa sink dapur mengalami penyempitan lubang akibat kerak minyak berulang', 'solution' => 'Pengikisan kerak di dinding dalam pipa hingga kembali terbuka penuh.'],
                        ],
                    ],
                ],
            ],

            // 2. KOTA METRO
            [
                'name'              => 'Metro',
                'type'              => 'Kota',
                'slug'              => 'metro',
                'hub_zone'          => 'Cabang Kota Metro',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-40 Menit',
                'district_eta'      => '20-35 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Metro Pusat, Kota Metro',
                'postal_code'       => '34111',
                'latitude'          => -5.1136,
                'longitude'         => 105.3069,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Kota Metro — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Kota Metro melayani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Metro Pusat, Timur, Barat, Utara & Selatan.',
                'districts'         => [
                    [
                        'name' => 'Metro Pusat', 'postal_code' => '34111', 'lat' => -5.1136, 'lng' => 105.3069,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Taman Merdeka Kota Metro', 'RSUD Jenderal Ahmad Yani', 'Masjid Taqwa Kota Metro', 'Pasar Kopindo'],
                        'soil_water_profile' => 'Dataran kota beririgasi baik dengan jaringan drainase pertokoan, klinik, dan kuliner padat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran wastafel kafe, klinik, dan rumah makan di pusat kota mampet lemak beku', 'solution' => 'Pelancaran kabel spiral rotary dan pengikisan lemak hingga saluran buang kembali lancar.'],
                            ['issue' => 'Floor drain ruko bertingkat lambat surut saat pemakaian air serentak', 'solution' => 'Pembersihan jalur pipa cabang dan induk ruko tanpa membongkar ubin.'],
                        ],
                    ],
                    [
                        'name' => 'Metro Timur', 'postal_code' => '34124', 'lat' => -5.1112, 'lng' => 105.3315,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Kampus Universitas Muhammadiyah Metro', 'IAIN Metro Kampus I', 'Terminal Mulyojati', 'RS Mardi Waluyo'],
                        'soil_water_profile' => 'Kawasan pendidikan dan perumahan bertanah lempung subur dengan kepadatan rumah kos tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Floor drain kamar mandi indekos mahasiswa sering tersumbat gumpalan rambut dan sabun', 'solution' => 'Pembersihan mekanis menggunakan auger spiral pengait sehingga saluran plong tanpa bongkar keramik.'],
                            ['issue' => 'Saluran pembuangan mesin cuci dan dapur rumah warga membalik lewat bak kontrol', 'solution' => 'Pembersihan pipa keluar bak kontrol sampai ke selokan lingkungan.'],
                        ],
                    ],
                    [
                        'name' => 'Metro Barat', 'postal_code' => '34114', 'lat' => -5.1258, 'lng' => 105.2862,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Terminal 16C Mulyojati', 'Pasar Ganjar Agung', 'RS Islam Metro', 'Jl. Soekarno-Hatta Metro Barat'],
                        'soil_water_profile' => 'Tanah lempung dataran rendah yang berbatasan dengan jalur irigasi teknis dan perumahan warga.',
                        'typical_issues' => [
                            ['issue' => 'Endapan lumpur halus irigasi dan pasir masuk ke pipa pembuangan halaman', 'solution' => 'Pembilasan dan dorongan mesin drain cleaner untuk mengangkat endapan di dasar pipa.'],
                            ['issue' => 'Kitchen sink rumah tangga tersumbat kerak minyak dan sisa beras/sayur', 'solution' => 'Pelancaran pipa dapur secara mekanis tanpa memakai soda api yang merusak sambungan lem PVC.'],
                        ],
                    ],
                    [
                        'name' => 'Metro Utara', 'postal_code' => '34117', 'lat' => -5.0847, 'lng' => 105.3081,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Karangrejo', 'Stadion Tejosari', 'RS Permata Hati Metro', 'Koridor Banjarsari'],
                        'soil_water_profile' => 'Tanah dataran liat pertanian yang berkembang menjadi kawasan permukiman dan perumahan baru.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan rumah baru melambat akibat sisa adukan semen halus atau pasir', 'solution' => 'Pengecekan titik sumbatan menggunakan kamera pipa dan pembersihan mekanis presisi.'],
                            ['issue' => 'Got tertutup di halaman rumah meluap saat hujan deras', 'solution' => 'Pembersihan daun kering dan sedimen tanah sepanjang jalur drainase halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Metro Selatan', 'postal_code' => '34121', 'lat' => -5.1469, 'lng' => 105.3054,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Margodadi', 'Kawasan Rejomulyo', 'Bendungan Irigasi Metro Selatan', 'Koridor Sumbersari Bantul'],
                        'soil_water_profile' => 'Dataran sawah beririgasi dengan muka air tanah relatif tinggi pada musim penghujan.',
                        'typical_issues' => [
                            ['issue' => 'Aliran drainase rumah tangga tertahan lumpur dan kerak sabun di sambungan pipa L', 'solution' => 'Pelancaran dengan kabel spiral fleksibel hingga menembus belokan pipa secara aman.'],
                            ['issue' => 'Talang hujan dan pipa teras tersumbat lumut akibat kelembapan tinggi', 'solution' => 'Pembersihan jalur pipa talang dari atas hingga bak kontrol bawah.'],
                        ],
                    ],
                ],
            ],

            // 3. KABUPATEN LAMPUNG SELATAN
            [
                'name'              => 'Lampung Selatan',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-lampung-selatan',
                'hub_zone'          => 'Cabang Lampung Selatan',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-45 Menit',
                'district_eta'      => '25-40 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Kalianda & Natar, Lampung Selatan',
                'postal_code'       => '35511',
                'latitude'          => -5.7122,
                'longitude'         => 105.5878,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Lampung Selatan — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Lampung Selatan melayani pelancaran saluran & drainase pipa mampet di Natar, Jati Agung, Tanjung Bintang, Kalianda, Sidomulyo & Bakauheni.',
                'districts'         => [
                    [
                        'name' => 'Natar', 'postal_code' => '35362', 'lat' => -5.3114, 'lng' => 105.1892,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Bandara Radin Inten II', 'Pasar Natar', 'RS Medika Insani Natar', 'Perumahan Hajimena'],
                        'soil_water_profile' => 'Tanah liat merah perkotaan dan koridor perumahan padat di sepanjang jalur lintas Sumatera.',
                        'typical_issues' => [
                            ['issue' => 'Pipa dapur perumahan Hajimena dan rumah makan jalur lintas mampet lemak', 'solution' => 'Pengikisan lemak padat sepanjang pipa kitchen sink menggunakan mesin spiral rotary tanpa bongkar lantai.'],
                            ['issue' => 'Floor drain dan saluran cuci meluap saat pemakaian air bersamaan', 'solution' => 'Pelancaran pipa drainase induk rumah hingga ke bak kontrol halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Jati Agung', 'postal_code' => '35365', 'lat' => -5.3442, 'lng' => 105.3358,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Kawasan ITERA Gerbang Timur', 'Kota Baru Lampung', 'Pasar Karang Anyar', 'RS Airan Jati Agung'],
                        'soil_water_profile' => 'Tanah lempung perbukitan rendah dengan pertumbuhan cluster hunian dan area komersial sangat cepat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran kamar mandi dan dapur perumahan baru tersumbat endapan sabun serta pasir', 'solution' => 'Pembersihan mekanis memakai kabel spiral baja agar pipa PVC tipis tetap utuh.'],
                            ['issue' => 'Talang air dan pipa pembuangan halaman terhambat akar rumput atau lumpur', 'solution' => 'Pelancaran drainase halaman dengan root-cutter spiral dan bilas aliran deras.'],
                        ],
                    ],
                    [
                        'name' => 'Tanjung Bintang', 'postal_code' => '35361', 'lat' => -5.3982, 'lng' => 105.4117,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Kawasan Industri Sutami Timur', 'Pasar Tanjung Bintang', 'Gerbang Tol Lematang', 'Sentra Pergudangan Jatibaru'],
                        'soil_water_profile' => 'Tanah liat dan laterit berbatu di kawasan pergudangan, pabrik, serta permukiman karyawan.',
                        'typical_issues' => [
                            ['issue' => 'Drainase kantin pabrik, gudang, dan ruko tersumbat debu industri serta lemak', 'solution' => 'Pembersihan jalur pipa drainase memakai mesin spiral heavy-duty atau hydro-jetting terukur.'],
                            ['issue' => 'Saluran air kamar mandi rumah warga lambat surut akibat kerak kapur air sumur', 'solution' => 'Pembersihan kerak mineral dinding pipa agar diameter aliran kembali normal.'],
                        ],
                    ],
                    [
                        'name' => 'Kalianda', 'postal_code' => '35511', 'lat' => -5.7369, 'lng' => 105.5955,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Menara Siger Kalianda Utara', 'RSUD Bob Bazar Kalianda', 'Masjid Agung Kalianda', 'Pantai Way Urang'],
                        'soil_water_profile' => 'Perpaduan pesisir Teluk Lampung berpasir dan lereng kaki Gunung Rajabasa.',
                        'typical_issues' => [
                            ['issue' => 'Saluran kamar mandi penginapan pantai dan rumah warga dipenuhi pasir halus', 'solution' => 'Pelancaran floor drain serta pipa pembuangan pesisir memakai kabel spiral dan bilas tekanan air.'],
                            ['issue' => 'Pipa dapur restoran pesisir mampet minyak goreng dan kerak garam', 'solution' => 'Pengikisan kerak lemak sepanjang jalur kitchen sink hingga bak kontrol akhir.'],
                        ],
                    ],
                    [
                        'name' => 'Sidomulyo', 'postal_code' => '35353', 'lat' => -5.6114, 'lng' => 105.4972,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Sidomulyo', 'Gerbang Tol Sidomulyo', 'Stasiun / Koridor Jalinsum Sidomulyo', 'Puskesmas Sidomulyo'],
                        'soil_water_profile' => 'Tanah aluvial dataran pertanian dengan tingkat kelembapan tinggi saat musim hujan.',
                        'typical_issues' => [
                            ['issue' => 'Bak kontrol halaman dan got tertutup rumah warga terisi endapan lumpur sawah', 'solution' => 'Pembersihan sedimen lumpur pada jalur pipa penghubung bak kontrol secara tuntas.'],
                            ['issue' => 'Wastafel dapur rumah tangga dan warung lintas Sumatera tersumbat lemak', 'solution' => 'Pelancaran saluran sink tanpa membongkar meja dapur keramik.'],
                        ],
                    ],
                    [
                        'name' => 'Bakauheni', 'postal_code' => '35592', 'lat' => -5.8691, 'lng' => 105.7524,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pelabuhan Penyeberangan Bakauheni', 'Menara Siger Lampung', 'Terminal Eksekutif Sosoro', 'Pusat Kuliner Bakauheni'],
                        'soil_water_profile' => 'Kawasan pelabuhan berbatu karang dan pasir pantai dengan aktivitas kuliner serta penginapan 24 jam.',
                        'typical_issues' => [
                            ['issue' => 'Saluran kitchen sink rumah makan pelabuhan dan terminal cepat tersumbat lemak padat', 'solution' => 'Pembilasan dan pengikisan kerak minyak menggunakan spiral drain cleaner tanpa menutup operasional toko.'],
                            ['issue' => 'Drainase lantai penginapan dan ruko pelabuhan tersumbat pasir dan sedimen garam', 'solution' => 'Pembersihan mekanis jalur pipa pembuangan sampai muara saluran air terdekat.'],
                        ],
                    ],
                ],
            ],

            // 4. KABUPATEN PESAWARAN
            [
                'name'              => 'Pesawaran',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-pesawaran',
                'hub_zone'          => 'Cabang Pesawaran (Gedong Tataan)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-45 Menit',
                'district_eta'      => '25-40 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Gedong Tataan, Kabupaten Pesawaran',
                'postal_code'       => '35371',
                'latitude'          => -5.3679,
                'longitude'         => 105.1095,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Pesawaran — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Pesawaran tangani pipa & drainase mampet tanpa bongkar lantai di Gedong Tataan, Tegineneng, Padang Cermin & Way Lima.',
                'districts'         => [
                    [
                        'name' => 'Gedong Tataan', 'postal_code' => '35371', 'lat' => -5.3679, 'lng' => 105.1095,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Kompleks Pemkab Pesawaran', 'RSUD Pesawaran', 'Pasar Gedong Tataan', 'Taman Tugu Pengantin'],
                        'soil_water_profile' => 'Tanah liat subur berbatasan kawasan perkantoran, pasar induk, dan perumahan padat.',
                        'typical_issues' => [
                            ['issue' => 'Pipa pembuangan dapur ruko, kantor pemerintahan, dan rumah warga tersumbat lemak', 'solution' => 'Pelancaran kabel spiral mekanis hingga titik bak kontrol tanpa pembongkaran lantai.'],
                            ['issue' => 'Floor drain kamar mandi meluap perlahan akibat kerak sabun dan rambut', 'solution' => 'Pembersihan lubang drainase kamar mandi dengan spiral berujung pengait.'],
                        ],
                    ],
                    [
                        'name' => 'Tegineneng', 'postal_code' => '35363', 'lat' => -5.1821, 'lng' => 105.1743,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Gerbang Tol Tegineneng Timur', 'Pasar Trimulyo', 'Jembatan Way Sekampung Tegineneng', 'Kawasan Agroindustri'],
                        'soil_water_profile' => 'Tanah aluvial lembah sungai Way Sekampung dengan air tanah kaya mineral besi/kapur.',
                        'typical_issues' => [
                            ['issue' => 'Kerak mineral air sumur menempel di dinding pipa paralon kamar mandi hingga menyempit', 'solution' => 'Pengikisan kerak mineral di dalam pipa menggunakan cutter spiral khusus PVC.'],
                            ['issue' => 'Saluran pembuangan halaman rumah kemasukan endapan lumpur saat air sungai tinggi', 'solution' => 'Pembilasan saluran outlet dan pembersihan sedimen pada bak kontrol rumah.'],
                        ],
                    ],
                    [
                        'name' => 'Padang Cermin', 'postal_code' => '35451', 'lat' => -5.5681, 'lng' => 105.1462,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Dermaga Ketapang (Akses Pahawang)', 'Pantai Klara & Sari Ringgung Selatan', 'Pasar Padang Cermin', 'Puskesmas Padang Cermin'],
                        'soil_water_profile' => 'Wilayah pesisir teluk berpasir putih dengan banyak penginapan wisata bahari dan restoran laut.',
                        'typical_issues' => [
                            ['issue' => 'Pipa floor drain villa, homestay, dan kamar bilas pantai mampet pasir halus', 'solution' => 'Pembersihan endapan pasir dengan rotasi spiral baja serta bilas tekanan tinggi tanpa merusak keramik.'],
                            ['issue' => 'Saluran kitchen sink restoran wisata tersumbat minyak goreng dan sisa pengolahan ikan', 'solution' => 'Pelancaran pipa dapur menuju bak penangkap lemak secara higienis dan tuntas.'],
                        ],
                    ],
                    [
                        'name' => 'Way Lima', 'postal_code' => '35372', 'lat' => -5.4352, 'lng' => 105.0518,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['Pasar Way Lima', 'Agrowisata Perkebunan Cokelat', 'Kantor Kecamatan Way Lima', 'Jembatan Way Lima'],
                        'soil_water_profile' => 'Tanah berbukit landai kawasan perkebunan kakao dengan curah hujan dan vegetasi lebat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran talang hujan dan pipa teras rumah sering tersumbat dedaunan serta lumut', 'solution' => 'Pembersihan jalur pipa pembuangan air hujan hingga saluran utama tanpa membongkar tembok.'],
                            ['issue' => 'Akar halus tanaman pekarangan masuk melalui sambungan pipa halaman yang retak', 'solution' => 'Pemotongan akar dalam pipa dengan spiral root-cutter dan pelacakan titik sambungan via kamera.'],
                        ],
                    ],
                ],
            ],

            // 5. KABUPATEN PRINGSEWU
            [
                'name'              => 'Pringsewu',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-pringsewu',
                'hub_zone'          => 'Cabang Pringsewu',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-45 Menit',
                'district_eta'      => '20-35 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Pringsewu, Kabupaten Pringsewu',
                'postal_code'       => '35373',
                'latitude'          => -5.3587,
                'longitude'         => 104.9744,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Pringsewu — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Pringsewu melayani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Pringsewu, Gading Rejo, Sukoharjo & Pagelaran.',
                'districts'         => [
                    [
                        'name' => 'Pringsewu', 'postal_code' => '35373', 'lat' => -5.3587, 'lng' => 104.9744,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pendopo Kabupaten Pringsewu', 'RSUD Pringsewu', 'Pasar Induk Pringsewu', 'Tugu Bambu Pringsewu'],
                        'soil_water_profile' => 'Tanah lempung perkotaan padat dengan pusat kuliner, ruko niaga, dan sekolah.',
                        'typical_issues' => [
                            ['issue' => 'Wastafel dapur rumah makan dan ruko Jl. Sudirman mampet gumpalan minyak beku', 'solution' => 'Pengikisan kerak lemak dengan mesin spiral rotary hingga saluran lancar tanpa bongkar lantai.'],
                            ['issue' => 'Saluran air kamar mandi dan bak cuci ruko meluap saat jam operasional ramai', 'solution' => 'Pembersihan jalur cabang hingga pipa induk menuju got kota.'],
                        ],
                    ],
                    [
                        'name' => 'Gading Rejo', 'postal_code' => '35372', 'lat' => -5.3674, 'lng' => 105.0391,
                        'zone_type' => 'campus_residential',
                        'landmarks' => ['Gerbang Tugu Selamat Datang Pringsewu', 'Pasar Gading Rejo', 'Kampus Universitas Aisyah Pringsewu', 'Rest Area Jalinsum'],
                        'soil_water_profile' => 'Tanah merah subur di koridor utama penghubung Bandar Lampung–Pringsewu dengan banyak perumahan.',
                        'typical_issues' => [
                            ['issue' => 'Floor drain rumah kos dan perumahan tersumbat rambut serta endapan sabun', 'solution' => 'Pelancaran mekanis tanpa bahan kimia keras yang berisiko melengkungkan pipa paralon.'],
                            ['issue' => 'Pipa dapur usaha kuliner sepanjang Jalinsum tersumbat lemak dan sisa makanan', 'solution' => 'Pembilasan dan dorongan kabel spiral sampai bak kontrol terluar.'],
                        ],
                    ],
                    [
                        'name' => 'Sukoharjo', 'postal_code' => '35674', 'lat' => -5.2918, 'lng' => 104.9625,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Sukoharjo III', 'Sentra Ikan Air Tawar Sukoharjo', 'Puskesmas Sukoharjo', 'Kantor Kecamatan Sukoharjo'],
                        'soil_water_profile' => 'Lahan pertanian datar dan kolam budidaya air tawar dengan kelembapan tanah tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan halaman dan kolam terhambat lumut hijau serta sedimen lumpur', 'solution' => 'Flushing aliran dan pelancaran pipa outlet memakai mesin spiral anti-korosi.'],
                            ['issue' => 'Kitchen sink rumah tangga tersumbat sisa minyak dan ampas dapur', 'solution' => 'Pembersihan pipa PVC bawah sink hingga saluran pembuangan luar.'],
                        ],
                    ],
                    [
                        'name' => 'Pagelaran', 'postal_code' => '35376', 'lat' => -5.3596, 'lng' => 104.8891,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Pagelaran', 'Bendungan Way Sekampung / Pamir', 'RS Mitra Husada Barat', 'Kantor Kecamatan Pagelaran'],
                        'soil_water_profile' => 'Dataran irigasi subur dengan jaringan saluran rumah tangga yang bertemu drainase permukiman.',
                        'typical_issues' => [
                            ['issue' => 'Bak kontrol dan pipa got tertutup terisi pasir halus serta endapan tanah', 'solution' => 'Pembersihan mekanis sepanjang pipa pembuangan sampai kembali mengalir deras.'],
                            ['issue' => 'Floor drain kamar mandi terhambat kerak kapur air sumur dan sabun', 'solution' => 'Pengikisan kerak di dalam paralon tanpa membongkar keramik lantai.'],
                        ],
                    ],
                ],
            ],

            // 6. KABUPATEN LAMPUNG TENGAH
            [
                'name'              => 'Lampung Tengah',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-lampung-tengah',
                'hub_zone'          => 'Cabang Lampung Tengah (Gunung Sugih–Bandar Jaya)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-45 Menit',
                'district_eta'      => '25-40 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Terbanggi Besar & Gunung Sugih, Lampung Tengah',
                'postal_code'       => '34161',
                'latitude'          => -4.9540,
                'longitude'         => 105.2285,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Lampung Tengah — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Lampung Tengah atasi pipa & drainase mampet tanpa bongkar di Gunung Sugih, Terbanggi Besar, Kalirejo, Seputih Agung, Trimurjo & Punggur.',
                'districts'         => [
                    [
                        'name' => 'Gunung Sugih', 'postal_code' => '34161', 'lat' => -4.9721, 'lng' => 105.2116,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Kompleks Pemda Lampung Tengah', 'RSUD Demang Sepulau Raya', 'Tugu Kopiah Emas', 'Pasar Gunung Sugih'],
                        'soil_water_profile' => 'Tanah lempung merah dataran tengah di pusat pemerintahan serta kompleks perumahan dinas.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan perkantoran, kantin, dan rumah warga tersumbat kerak lemak', 'solution' => 'Pelancaran pipa drainase dengan mesin rotary spiral tanpa pembongkaran bangunan.'],
                            ['issue' => 'Pipa talang dan bak kontrol halaman meluap akibat daun serta sedimen tanah merah', 'solution' => 'Pembersihan jalur bak kontrol hingga saluran kota lancar kembali.'],
                        ],
                    ],
                    [
                        'name' => 'Terbanggi Besar', 'postal_code' => '34163', 'lat' => -4.9348, 'lng' => 105.2139,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Bandar Jaya Plaza', 'RS Islam Asy-Syifa Bandar Jaya', 'Gerbang Tol Terbanggi Besar', 'Pasar Bandar Jaya'],
                        'soil_water_profile' => 'Pusat niaga tersibuk Lampung Tengah dengan deretan ruko kuliner, hotel transit, dan perumahan padat.',
                        'typical_issues' => [
                            ['issue' => 'Pipa dapur hotel, restoran, dan toko kuliner Bandar Jaya tersumbat lemak padat', 'solution' => 'Pembersihan intensif jalur grease line dan sink memakai spiral auger + bilas tekanan tinggi.'],
                            ['issue' => 'Saluran lantai ruko bertingkat mampet kerak sabun dan kotoran halus', 'solution' => 'Pelancaran jalur pipa vertikal hingga bak kontrol bawah tanpa membongkar dinding.'],
                        ],
                    ],
                    [
                        'name' => 'Kalirejo', 'postal_code' => '34174', 'lat' => -5.2179, 'lng' => 104.9628,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Kalirejo', 'RS Kartini Kalirejo', 'Lapangan Kalirejo', 'Koridor Sendang Baru'],
                        'soil_water_profile' => 'Tanah lempung berpasir kawasan perdagangan agraris dan permukiman padat di barat daya Lamteng.',
                        'typical_issues' => [
                            ['issue' => 'Pipa pembuangan dapur dan kamar mandi ruko pasar mampet sisa makanan serta pasir', 'solution' => 'Pelancaran mekanis menyeluruh menggunakan kabel spiral fleksibel tanpa bongkar ubin.'],
                            ['issue' => 'Saluran bak kontrol halaman sering tergenang saat musim hujan', 'solution' => 'Pembersihan endapan tanah dan pelancaran pipa pembuangan akhir.'],
                        ],
                    ],
                    [
                        'name' => 'Seputih Agung', 'postal_code' => '34166', 'lat' => -4.9489, 'lng' => 105.1342,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Dono Arum', 'Puskesmas Seputih Agung', 'Kantor Kecamatan Seputih Agung', 'Koridor Simpang Agung'],
                        'soil_water_profile' => 'Tanah merah perkebunan tebu dan singkong dengan air sumur bor berkadar mineral sedang.',
                        'typical_issues' => [
                            ['issue' => 'Pipa air kotor kamar mandi menyempit akibat kerak kapur air sumur dan sisa sabun', 'solution' => 'Pengikisan kerak di dinding dalam pipa PVC hingga penampang kembali bersih.'],
                            ['issue' => 'Saluran wastafel dapur tersumbat minyak dan ampas cucian', 'solution' => 'Pembersihan mekanis hingga titik temu got halaman rumah.'],
                        ],
                    ],
                    [
                        'name' => 'Trimurjo', 'postal_code' => '34172', 'lat' => -5.1184, 'lng' => 105.2496,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Simbarwaringin', 'Irigasi Way Sekampung Trimurjo', 'Lapangan Adipuro', 'Koridor Notoharjo'],
                        'soil_water_profile' => 'Dataran sawah irigasi berbatasan langsung dengan Kota Metro dengan muka air tanah cukup tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Saluran drainase halaman dan pembuangan mesin cuci tertahan lumpur halus', 'solution' => 'Pembilasan dan dorongan mesin drain cleaner untuk mengangkat endapan lumpur.'],
                            ['issue' => 'Pipa sink dapur tersumbat gumpalan minyak goreng beku', 'solution' => 'Pelancaran kabel spiral presisi tanpa membongkar meja dapur.'],
                        ],
                    ],
                    [
                        'name' => 'Punggur', 'postal_code' => '34152', 'lat' => -5.0604, 'lng' => 105.2917,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Tanggul Angin Punggur', 'Simpang Punggur', 'Puskesmas Punggur', 'Saluran Induk Irigasi Punggur'],
                        'soil_water_profile' => 'Tanah aluvial dataran pertanian beririgasi dengan pertumbuhan rumah tinggal dan ruko jalan lintas.',
                        'typical_issues' => [
                            ['issue' => 'Pipa pembuangan rumah dan warung pasar tersumbat sisa bahan makanan serta lemak', 'solution' => 'Pelancaran mekanis dengan rotary blade tanpa bahan kimia korosif.'],
                            ['issue' => 'Floor drain kamar mandi meluap perlahan karena lumut dan rambut', 'solution' => 'Pembersihan lubang drainase kamar mandi hingga lancar dalam satu kunjungan.'],
                        ],
                    ],
                ],
            ],

            // 7. KABUPATEN LAMPUNG TIMUR
            [
                'name'              => 'Lampung Timur',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-lampung-timur',
                'hub_zone'          => 'Cabang Lampung Timur (Sukadana)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Sukadana, Kabupaten Lampung Timur',
                'postal_code'       => '34194',
                'latitude'          => -5.0725,
                'longitude'         => 105.5458,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Lampung Timur — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Lampung Timur atasi saluran & drainase pipa mampet tanpa bongkar di Sukadana, Metro Kibang, Pekalongan, Sekampung, Way Jepara & Labuhan Maringgai.',
                'districts'         => [
                    [
                        'name' => 'Sukadana', 'postal_code' => '34194', 'lat' => -5.0725, 'lng' => 105.5458,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Kompleks Pemda Lampung Timur', 'RSUD Sukadana', 'Pasar Sukadana', 'Islamic Center Sukadana'],
                        'soil_water_profile' => 'Tanah merah perbukitan landai pusat pemerintahan dan area permukiman sekitar jalan lintas.',
                        'typical_issues' => [
                            ['issue' => 'Saluran dapur dan kamar mandi gedung perkantoran serta rumah warga tersumbat kerak', 'solution' => 'Pelancaran pipa drainase memakai mesin spiral mekanis tanpa pembongkaran lantai.'],
                            ['issue' => 'Pipa talang dan got halaman tertimbun tanah merah serta dedaunan', 'solution' => 'Pembersihan jalur drainase tertutup dari bak kontrol hingga titik buang akhir.'],
                        ],
                    ],
                    [
                        'name' => 'Metro Kibang', 'postal_code' => '34337', 'lat' => -5.1618, 'lng' => 105.3372,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Metro Kibang', 'Simpang Kibang', 'Puskesmas Kibang', 'Perbatasan Metro–Lamtim'],
                        'soil_water_profile' => 'Tanah dataran subur dengan kawasan perumahan penyangga Kota Metro dan ruko jalur provinsi.',
                        'typical_issues' => [
                            ['issue' => 'Pipa kitchen sink dan saluran cuci rumah warga mampet endapan lemak serta sabun', 'solution' => 'Pengikisan kerak lemak sepanjang pipa menggunakan kabel spiral fleksibel.'],
                            ['issue' => 'Saluran air halaman meluap ke carport ketika hujan lebat', 'solution' => 'Pembilasan jalur pipa pembuangan air hujan agar bebas sumbatan pasir.'],
                        ],
                    ],
                    [
                        'name' => 'Pekalongan', 'postal_code' => '34391', 'lat' => -5.0914, 'lng' => 105.3748,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Pekalongan Lamtim', 'RS Aka Medika Sribhawono Utara', 'Lapangan Pekalongan', 'Koridor Gondangrejo'],
                        'soil_water_profile' => 'Dataran irigasi pertanian bersebelahan dengan jalur Metro–Sukadana.',
                        'typical_issues' => [
                            ['issue' => 'Floor drain kamar mandi tersumbat rambut, lumut, dan kerak mineral air sumur', 'solution' => 'Pelancaran saluran lantai secara mekanis tanpa merusak nat keramik.'],
                            ['issue' => 'Pipa pembuangan dapur warung makan tersumbat lemak beku di belokan L', 'solution' => 'Pembersihan dengan spiral cutter hingga aliran buangan lancar tuntas.'],
                        ],
                    ],
                    [
                        'name' => 'Sekampung', 'postal_code' => '34382', 'lat' => -5.1585, 'lng' => 105.4146,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Sumbergede Sekampung', 'Tugu Sekampung', 'Puskesmas Sekampung', 'Bendung Argoguruh Timur'],
                        'soil_water_profile' => 'Tanah liat pertanian beririgasi teknis dengan endapan sedimen halus pada saluran lingkungan.',
                        'typical_issues' => [
                            ['issue' => 'Bak kontrol halaman dan pipa penghubung ke got terisi sedimen lumpur halus', 'solution' => 'Pembersihan jalur drainase secara menyeluruh dengan spiral baja dan bilas aliran kuat.'],
                            ['issue' => 'Saluran bak cuci piring rumah warga melambat dan menimbulkan bau apek', 'solution' => 'Pengikisan kerak minyak sepanjang pipa sink sampai bersih tuntas.'],
                        ],
                    ],
                    [
                        'name' => 'Way Jepara', 'postal_code' => '34396', 'lat' => -5.1972, 'lng' => 105.6915,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Way Jepara', 'Danau Way Jepara', 'RSUD Permata Hati Way Jepara', 'Gerbang Taman Nasional Way Kambas Selatan'],
                        'soil_water_profile' => 'Kawasan niaga timur dengan tanah liat berpasir serta banyak pertokoan dan kuliner.',
                        'typical_issues' => [
                            ['issue' => 'Saluran dapur rumah makan dan toko sekitar Pasar Way Jepara tersumbat lemak', 'solution' => 'Pelancaran kabel spiral mekanis tanpa pembongkaran semen atau keramik dapur.'],
                            ['issue' => 'Pipa talang dan floor drain ruko meluap saat hujan deras', 'solution' => 'Pembersihan daun, lumut, dan sedimen di seluruh jalur drainase bangunan.'],
                        ],
                    ],
                    [
                        'name' => 'Labuhan Maringgai', 'postal_code' => '34198', 'lat' => -5.3679, 'lng' => 105.7885,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pelabuhan Perikanan Muara Gading Mas', 'Pantai Kerang Mas', 'Pasar Labuhan Maringgai', 'Puskesmas Labuhan Maringgai'],
                        'soil_water_profile' => 'Kawasan pesisir laut timur berpasir halus dengan air payau serta pusat pengolahan ikan.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan tempat cuci ikan dan kamar mandi dipenuhi pasir pantai serta sisik', 'solution' => 'Pelancaran pipa pesisir memakai mesin spiral pengangkat sedimen dan pembilasan bertekanan.'],
                            ['issue' => 'Kerak garam dan minyak menyumbat jalur pipa dapur rumah maupun warung', 'solution' => 'Pembersihan dinding dalam pipa secara mekanis tanpa merusak instalasi paralon.'],
                        ],
                    ],
                ],
            ],

            // 8. KABUPATEN TANGGAMUS
            [
                'name'              => 'Tanggamus',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-tanggamus',
                'hub_zone'          => 'Cabang Tanggamus (Kota Agung)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Kota Agung, Kabupaten Tanggamus',
                'postal_code'       => '35384',
                'latitude'          => -5.4855,
                'longitude'         => 104.6223,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Tanggamus — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Tanggamus tangani saluran & drainase pipa mampet tanpa bongkar lantai di Kota Agung, Gisting, Talang Padang & Pugung.',
                'districts'         => [
                    [
                        'name' => 'Kota Agung', 'postal_code' => '35384', 'lat' => -5.4855, 'lng' => 104.6223,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pelabuhan Kota Agung', 'RSUD Batin Mangunang', 'Taman Kota Agung', 'Pasar Kota Agung'],
                        'soil_water_profile' => 'Kota teluk pesisir selatan berbatasan kaki Gunung Tanggamus dengan kombinasi pasir dan aluvial.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan rumah pesisir, ruko pasar, dan penginapan tersumbat pasir dan lemak', 'solution' => 'Pelancaran pipa drainase memakai kabel spiral fleksibel serta bilas tekanan air tanpa bongkar ubin.'],
                            ['issue' => 'Talang air hujan dan bak kontrol halaman meluap saat hujan deras gunung-laut', 'solution' => 'Pembersihan jalur drainase hingga saluran pembuangan luar kembali lancar.'],
                        ],
                    ],
                    [
                        'name' => 'Gisting', 'postal_code' => '35378', 'lat' => -5.4241, 'lng' => 104.7336,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['Rest Area Gisting', 'Pasar Gisting', 'Air Terjun Lembah Pelangi', 'Kawasan Vila Lereng Tanggamus'],
                        'soil_water_profile' => 'Dataran tinggi berhawa dingin lereng Gunung Tanggamus dengan vegetasi lebat dan lumut tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Lemak dapur membeku sangat cepat di suhu dingin sehingga menyumbat pipa vila dan kafe', 'solution' => 'Pengikisan kerak lemak padat dengan spiral blade serta pembilasan tuntas.'],
                            ['issue' => 'Lumut dan akar halus tanaman pegunungan masuk ke saluran talang maupun drainase halaman', 'solution' => 'Pemotongan akar halus dengan root-cutter spiral dan pembersihan lumut sepanjang pipa.'],
                        ],
                    ],
                    [
                        'name' => 'Talang Padang', 'postal_code' => '35377', 'lat' => -5.4018, 'lng' => 104.8034,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Talang Padang', 'RS Panti Secanti', 'Terminal Talang Padang', 'Koridor Sinar Banten'],
                        'soil_water_profile' => 'Koridor perdagangan utama jalan lintas barat bertanah liat subur dengan pertokoan padat.',
                        'typical_issues' => [
                            ['issue' => 'Saluran wastafel toko kuliner dan rumah sakit sekitar pasar mampet sisa lemak', 'solution' => 'Pelancaran mekanis tanpa menutup aktivitas usaha dan tanpa membongkar keramik.'],
                            ['issue' => 'Floor drain kamar mandi ruko lambat mengalir karena rambut dan endapan sabun', 'solution' => 'Pembersihan saluran lantai hingga sambungan pipa induk ruko.'],
                        ],
                    ],
                    [
                        'name' => 'Pugung', 'postal_code' => '35375', 'lat' => -5.3679, 'lng' => 104.8511,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Rantau Tijang Pugung', 'Jembatan Way Sekampung Barat', 'Puskesmas Pugung', 'Bukit Idaman Pugung'],
                        'soil_water_profile' => 'Lembah pertanian berbukit dengan saluran air rumah tangga terhubung ke drainase perbukitan.',
                        'typical_issues' => [
                            ['issue' => 'Pipa drainase halaman kemasukan tanah dan kerikil halus terbawa aliran hujan', 'solution' => 'Dorongan kabel spiral baja dan pembilasan bertekanan agar endapan keluar sempurna.'],
                            ['issue' => 'Pipa bak cuci piring mampet akibat endapan minyak dan ampas dapur', 'solution' => 'Pembersihan kerak pipa dapur secara aman tanpa soda api.'],
                        ],
                    ],
                ],
            ],

            // 9. KABUPATEN LAMPUNG UTARA
            [
                'name'              => 'Lampung Utara',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-lampung-utara',
                'hub_zone'          => 'Cabang Lampung Utara (Kotabumi)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '25-45 Menit',
                'district_eta'      => '25-40 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Kotabumi, Kabupaten Lampung Utara',
                'postal_code'       => '34511',
                'latitude'          => -4.8266,
                'longitude'         => 104.8819,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Lampung Utara — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Lampung Utara melayani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Kotabumi, Abung Selatan & Sungkai Utara.',
                'districts'         => [
                    [
                        'name' => 'Kotabumi', 'postal_code' => '34511', 'lat' => -4.8266, 'lng' => 104.8819,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['RSUD Mayjen HM Ryacudu', 'Pasar Pagi & Pasar Dekon Kotabumi', 'Tugu Payan Mas', 'Stasiun Kotabumi'],
                        'soil_water_profile' => 'Tanah merah dataran tengah perkotaan dengan pertokoan padat dan perumahan dinas.',
                        'typical_issues' => [
                            ['issue' => 'Saluran wastafel toko kuliner dan perumahan Kotabumi mampet minyak beku serta lemak', 'solution' => 'Pengikisan kerak lemak menggunakan spiral drain cleaner tanpa membongkar meja dapur.'],
                            ['issue' => 'Floor drain kamar mandi dan saluran pembuangan lantai dasar membalik', 'solution' => 'Pelancaran pipa induk hingga bak kontrol utama memakai mesin Rooter bertenaga.'],
                        ],
                    ],
                    [
                        'name' => 'Abung Selatan', 'postal_code' => '34581', 'lat' => -4.8923, 'lng' => 104.9504,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Kalibalangan', 'Terminal Kalibalangan', 'Jembatan Way Rarem', 'Koridor Jalinsum Abung Selatan'],
                        'soil_water_profile' => 'Tanah lempung subur jalur lintas tengah dengan kawasan permukiman dan usaha tepi jalan.',
                        'typical_issues' => [
                            ['issue' => 'Pipa drainase rumah warga kemasukan pasir serta tanah merah saat musim penghujan', 'solution' => 'Pembilasan dan pembersihan mekanis di sepanjang saluran keluar menuju got.'],
                            ['issue' => 'Saluran air kamar mandi tersumbat rambut dan kerak mineral air sumur', 'solution' => 'Pembersihan kerak dinding paralon menggunakan cutter spiral yang aman bagi pipa.'],
                        ],
                    ],
                    [
                        'name' => 'Sungkai Utara', 'postal_code' => '34555', 'lat' => -4.6478, 'lng' => 104.8312,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Negara Ratu', 'Stasiun Negara Ratu', 'Puskesmas Sungkai Utara', 'Koridor Perkebunan Negara Ratu'],
                        'soil_water_profile' => 'Lahan perkebunan dan permukiman pedesaan bertanah liat merah dengan kadar besi air sumur cukup tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Endapan kerak besi dan kapur menyumbat saluran pembuangan kamar mandi secara bertahap', 'solution' => 'Pengikisan kerak mineral menggunakan kabel spiral tanpa perlu mengganti pipa tanam.'],
                            ['issue' => 'Pipa dapur dan bak kontrol halaman meluap karena lemak serta sisa cucian', 'solution' => 'Pelancaran tuntas jalur dapur sampai bak kontrol belakang rumah.'],
                        ],
                    ],
                ],
            ],

            // 10. KABUPATEN TULANG BAWANG
            [
                'name'              => 'Tulang Bawang',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-tulang-bawang',
                'hub_zone'          => 'Cabang Tulang Bawang (Menggala–Banjar Agung)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Menggala & Banjar Agung, Tulang Bawang',
                'postal_code'       => '34596',
                'latitude'          => -4.5422,
                'longitude'         => 105.2443,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Tulang Bawang — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Tulang Bawang atasi saluran & drainase pipa mampet tanpa bongkar lantai di Menggala dan Banjar Agung (Unit 2).',
                'districts'         => [
                    [
                        'name' => 'Menggala', 'postal_code' => '34596', 'lat' => -4.4829, 'lng' => 105.2496,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['RSUD Menggala', 'Kompleks Pemda Tulang Bawang', 'Jembatan Way Tulang Bawang', 'Pasar Menggala'],
                        'soil_water_profile' => 'Dataran tepian sungai besar dan rawa aluvial dengan muka air tanah tinggi saat pasang sungai.',
                        'typical_issues' => [
                            ['issue' => 'Saluran bak kontrol halaman melambat karena endapan lumpur sungai dan kerak sabun', 'solution' => 'Pembersihan jalur drainase secara mekanis dan pembilasan tekanan air terukur tanpa bongkar semen.'],
                            ['issue' => 'Pipa dapur kantor serta rumah tangga mampet lemak goreng yang mengendap di belokan', 'solution' => 'Pelancaran pipa sink memakai spiral baja hingga aliran keluar kembali lancar.'],
                        ],
                    ],
                    [
                        'name' => 'Banjar Agung', 'postal_code' => '34682', 'lat' => -4.3492, 'lng' => 105.2215,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Unit 2 Banjar Agung', 'Terminal Menggala / Unit 2', 'RS Mutiara Bunda Unit 2', 'Pusat Niaga Jl. Lintas Timur'],
                        'soil_water_profile' => 'Pusat perdagangan terpadat di Tulang Bawang (Unit 2) dengan deretan ruko kuliner dan klinik.',
                        'typical_issues' => [
                            ['issue' => 'Wastafel restoran, toko makanan, dan ruko Pasar Unit 2 mampet kerak minyak', 'solution' => 'Pengikisan lemak padat sepanjang pipa kitchen sink tanpa mengganggu jam buka toko.'],
                            ['issue' => 'Floor drain ruko bertingkat dan klinik tersumbat sedimen halus serta rambut', 'solution' => 'Pelancaran jalur pipa kamar mandi dan saluran induk ruko secara tuntas.'],
                        ],
                    ],
                ],
            ],

            // 11. KABUPATEN TULANG BAWANG BARAT
            [
                'name'              => 'Tulang Bawang Barat',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-tulang-bawang-barat',
                'hub_zone'          => 'Cabang Tulang Bawang Barat (Tubaba)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Tulang Bawang Tengah & Tumijajar, Tubaba',
                'postal_code'       => '34593',
                'latitude'          => -4.4628,
                'longitude'         => 105.0598,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Tulang Bawang Barat — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Tubaba melayani pelancaran saluran & drainase pipa mampet tanpa bongkar di Tulang Bawang Tengah dan Tumijajar.',
                'districts'         => [
                    [
                        'name' => 'Tulang Bawang Tengah', 'postal_code' => '34593', 'lat' => -4.4628, 'lng' => 105.0598,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Islamic Center Tubaba (Baitul Sobur)', 'RSUD Tulang Bawang Barat', 'Kompleks Pemkab Panaragan Jaya', 'Pasar Pulung Kencana'],
                        'soil_water_profile' => 'Tanah merah datar kawasan pusat pemerintahan dan destinasi budaya dengan kompleks perkantoran modern.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan pantry perkantoran, guest house, dan rumah warga tersumbat lemak', 'solution' => 'Pelancaran pipa drainase memakai mesin rotary spiral modern tanpa membongkar keramik.'],
                            ['issue' => 'Pipa talang air hujan dan bak kontrol halaman mampet daun kering serta lumpur merah', 'solution' => 'Pembersihan menyeluruh dari bak kontrol sampai muara saluran air halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Tumijajar', 'postal_code' => '34592', 'lat' => -4.5396, 'lng' => 105.0642,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Pasar Daya Murni Tumijajar', 'RS Asy-Syifa Medika Tubaba', 'Gerbang Tol Way Kenanga / Daya Murni', 'Taman Kota Daya Murni'],
                        'soil_water_profile' => 'Sentra perdagangan Daya Murni bertanah liat berpasir dengan permukiman padat dan pasar rakyat.',
                        'typical_issues' => [
                            ['issue' => 'Pipa dapur warung makan dan ruko Pasar Daya Murni tersumbat lemak beku', 'solution' => 'Pengikisan kerak minyak menggunakan spiral blade tanpa cairan kimia korosif.'],
                            ['issue' => 'Floor drain kamar mandi rumah tinggal melambat karena endapan sabun dan rambut', 'solution' => 'Pembersihan lubang drainase kamar mandi hingga aliran buangan lancar penuh.'],
                        ],
                    ],
                ],
            ],

            // 12. KABUPATEN MESUJI
            [
                'name'              => 'Mesuji',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-mesuji',
                'hub_zone'          => 'Cabang Mesuji (Simpang Pematang)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Simpang Pematang, Kabupaten Mesuji',
                'postal_code'       => '34698',
                'latitude'          => -4.0416,
                'longitude'         => 105.4116,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Mesuji — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Mesuji atasi saluran & drainase pipa mampet tanpa bongkar lantai di Simpang Pematang dan Kecamatan Mesuji.',
                'districts'         => [
                    [
                        'name' => 'Mesuji', 'postal_code' => '34699', 'lat' => -3.9912, 'lng' => 105.5124,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Kompleks Pemda Mesuji (Wiralaga)', 'Dermaga Sungai Mesuji Wiralaga', 'Pasar Wiralaga', 'Taman Keanekaragaman Hayati'],
                        'soil_water_profile' => 'Lahan aluvial rawa pasang-surut berbatasan sungai dengan tanah gambut dangkal dan air tanah tinggi.',
                        'typical_issues' => [
                            ['issue' => 'Endapan gambut halus, lumpur, dan lumut menyumbat jalur pipa outlet menuju parit', 'solution' => 'Pembilasan dan dorongan mesin drain cleaner tanpa membongkar pondasi maupun ubin rumah.'],
                            ['issue' => 'Saluran sink dapur rumah dinas dan warga mampet kerak minyak goreng', 'solution' => 'Pembersihan kerak lemak secara mekanis hingga pipa bersih menyeluruh.'],
                        ],
                    ],
                    [
                        'name' => 'Simpang Pematang', 'postal_code' => '34698', 'lat' => -4.0468, 'lng' => 105.3352,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Simpang Pematang', 'RSUD Ragab Begawe Caram', 'Gerbang Tol Simpang Pematang', 'Terminal Simpang Pematang'],
                        'soil_water_profile' => 'Pusat niaga gerbang utara Provinsi Lampung dengan ruko, rumah makan lintas, serta penginapan.',
                        'typical_issues' => [
                            ['issue' => 'Wastafel rumah makan Jalintim dan penginapan tersumbat lemak makanan yang mengeras', 'solution' => 'Pengikisan kerak lemak dengan rotary spiral sehingga pipa kembali mengalir lancar.'],
                            ['issue' => 'Floor drain kamar mandi ruko dan klinik mengalami aliran lambat serta bau', 'solution' => 'Pembersihan jalur drainase kamar mandi hingga bak kontrol luar secara tuntas.'],
                        ],
                    ],
                ],
            ],

            // 13. KABUPATEN WAY KANAN
            [
                'name'              => 'Way Kanan',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-way-kanan',
                'hub_zone'          => 'Cabang Way Kanan (Blambangan Umpu–Baradatu)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Blambangan Umpu & Baradatu, Way Kanan',
                'postal_code'       => '34764',
                'latitude'          => -4.5126,
                'longitude'         => 104.5298,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Way Kanan — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Way Kanan melayani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Blambangan Umpu, Baradatu & Way Tuba.',
                'districts'         => [
                    [
                        'name' => 'Blambangan Umpu', 'postal_code' => '34764', 'lat' => -4.5236, 'lng' => 104.5338,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Kompleks Pemkab Way Kanan (Km 2)', 'RSUD Zainal Abidin Pagar Alam', 'Islamic Center Way Kanan', 'Stasiun Blambangan Umpu'],
                        'soil_water_profile' => 'Tanah merah perbukitan landai pusat pemerintahan dengan kompleks dinas dan perumahan.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan kantor dinas, mess, dan dapur rumah warga mampet kerak lemak', 'solution' => 'Pelancaran pipa drainase memakai mesin spiral baja fleksibel tanpa membongkar lantai keramik.'],
                            ['issue' => 'Got halaman tertutup dan pipa talang tersumbat tanah merah saat hujan deras', 'solution' => 'Pembersihan endapan tanah dan daun kering sepanjang pipa buang halaman.'],
                        ],
                    ],
                    [
                        'name' => 'Baradatu', 'postal_code' => '34761', 'lat' => -4.6481, 'lng' => 104.5224,
                        'zone_type' => 'urban_commercial',
                        'landmarks' => ['Pasar Baradatu', 'RS Haji Kamino Baradatu', 'Simpang Baradatu (Tiuh Balak)', 'Terminal Baradatu'],
                        'soil_water_profile' => 'Sentra niaga dan perdagangan Way Kanan di Jalinsum Tengah dengan ruko kuliner dan klinik.',
                        'typical_issues' => [
                            ['issue' => 'Pipa wastafel rumah makan dan toko sekitar Pasar Baradatu tersumbat lemak padat', 'solution' => 'Pengikisan kerak minyak sepanjang jalur kitchen sink hingga bak kontrol belakang.'],
                            ['issue' => 'Floor drain kamar mandi ruko lambat mengalir akibat rontokan rambut serta endapan sabun', 'solution' => 'Pembersihan mekanis lubang drainase tanpa bahan kimia berbahaya.'],
                        ],
                    ],
                    [
                        'name' => 'Way Tuba', 'postal_code' => '34769', 'lat' => -4.4054, 'lng' => 104.3421,
                        'zone_type' => 'agro_lowland',
                        'landmarks' => ['Bandara Gatot Subroto Way Tuba', 'Pasar Way Tuba', 'Stasiun Way Tuba', 'Perbatasan Lampung–OKU Timur'],
                        'soil_water_profile' => 'Dataran perkebunan dan simpul transportasi udara-rel bertanah lempung berpasir.',
                        'typical_issues' => [
                            ['issue' => 'Saluran pembuangan mess, ruko, dan rumah warga terisi pasir halus serta endapan kerak', 'solution' => 'Pembilasan dan dorongan mesin drain cleaner hingga aliran kembali lancar penuh.'],
                            ['issue' => 'Akar halus tanaman pekarangan menyusup ke sambungan pipa halaman', 'solution' => 'Pemotongan akar dalam pipa dengan root-cutter spiral dan inspeksi kamera pipa.'],
                        ],
                    ],
                ],
            ],

            // 14. KABUPATEN LAMPUNG BARAT
            [
                'name'              => 'Lampung Barat',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-lampung-barat',
                'hub_zone'          => 'Cabang Lampung Barat (Liwa–Sumber Jaya)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Balik Bukit (Liwa), Kabupaten Lampung Barat',
                'postal_code'       => '34811',
                'latitude'          => -5.0258,
                'longitude'         => 104.0692,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Lampung Barat — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Lampung Barat melayani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Balik Bukit (Liwa) dan Sumber Jaya.',
                'districts'         => [
                    [
                        'name' => 'Balik Bukit', 'postal_code' => '34811', 'lat' => -5.0258, 'lng' => 104.0692,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['Pasar Liwa', 'RSUD Alimuddin Umar Liwa', 'Kebun Raya Liwa', 'Kompleks Pemda Lampung Barat'],
                        'soil_water_profile' => 'Dataran tinggi pegunungan Bukit Barisan bersuhu sejuk dengan curah hujan tinggi sepanjang tahun.',
                        'typical_issues' => [
                            ['issue' => 'Minyak dan lemak dapur cepat membeku keras di dalam pipa akibat suhu udara dingin Liwa', 'solution' => 'Pengikisan gumpalan lemak padat dengan rotary cutter spiral serta bilas aliran kuat tanpa bongkar ubin.'],
                            ['issue' => 'Lumut tebal, daun kering, dan tanah vulkanik menyumbat pipa talang maupun bak kontrol', 'solution' => 'Pembersihan jalur pipa pembuangan hujan dan drainase halaman hingga lancar penuh.'],
                        ],
                    ],
                    [
                        'name' => 'Sumber Jaya', 'postal_code' => '34871', 'lat' => -5.0085, 'lng' => 104.4167,
                        'zone_type' => 'highland_plantation',
                        'landmarks' => ['Tugu Soekarno Sumber Jaya', 'Pasar Tugusari Sumber Jaya', 'Puskesmas Sumber Jaya', 'Kawasan Kopi Robusta Sumber Jaya'],
                        'soil_water_profile' => 'Sentra kopi pegunungan berlembah dengan tanah vulkanik subur dan banyak rumah panggung/teras miring.',
                        'typical_issues' => [
                            ['issue' => 'Pipa drainase kamar mandi dan tempat cuci rumah tersumbat lumut, ampas, serta pasir halus', 'solution' => 'Pelancaran kabel spiral mekanis yang menjangkau lekukan pipa miring di kontur berbukit.'],
                            ['issue' => 'Saluran wastafel warung kopi dan dapur rumah tangga membeku oleh lemak', 'solution' => 'Pembersihan dinding dalam pipa sink hingga kembali mengalir tanpa pembongkaran semen.'],
                        ],
                    ],
                ],
            ],

            // 15. KABUPATEN PESISIR BARAT
            [
                'name'              => 'Pesisir Barat',
                'type'              => 'Kabupaten',
                'slug'              => 'kabupaten-pesisir-barat',
                'hub_zone'          => 'Cabang Pesisir Barat (Krui)',
                'whatsapp_number'   => $placeholderWa,
                'estimated_arrival' => '30-50 Menit',
                'district_eta'      => '25-45 Menit',
                'has_physical_branch' => false,
                'street_address'    => null,
                'district_locality' => 'Pesisir Tengah (Krui), Kabupaten Pesisir Barat',
                'postal_code'       => '34874',
                'latitude'          => -5.1931,
                'longitude'         => 103.9388,
                'meta_title'        => 'Jasa Perbaikan & Pelancaran Pipa Mampet Pesisir Barat — Rootera',
                'meta_description'  => 'Cabang lokal Rootera Pesisir Barat tangani pelancaran saluran & drainase pipa mampet tanpa bongkar lantai di Pesisir Tengah (Krui) dan Pesisir Selatan.',
                'districts'         => [
                    [
                        'name' => 'Pesisir Tengah', 'postal_code' => '34874', 'lat' => -5.1931, 'lng' => 103.9388,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pantai Labuhan Jukung Krui', 'RSUD KH Muhammad Thohir', 'Pasar Krui', 'Kompleks Pemda Pesisir Barat'],
                        'soil_water_profile' => 'Kawasan pantai Samudra Hindia berpasir laut dengan banyak homestay selancar, kafe, dan pasar kota.',
                        'typical_issues' => [
                            ['issue' => 'Floor drain kamar bilas resor, homestay, dan rumah warga Krui mampet pasir pantai', 'solution' => 'Pelancaran pipa drainase memakai spiral baja pengangkat pasir serta pembilasan tanpa membongkar keramik.'],
                            ['issue' => 'Saluran dapur kafe wisata dan restoran seafood tersumbat lemak padat', 'solution' => 'Pengikisan kerak lemak hingga titik bak kontrol akhir secara higienis.'],
                        ],
                    ],
                    [
                        'name' => 'Pesisir Selatan', 'postal_code' => '34875', 'lat' => -5.4519, 'lng' => 104.1422,
                        'zone_type' => 'coastal_port',
                        'landmarks' => ['Pasar Biha Pesisir Selatan', 'Pantai Tanjung Setia (Lintas Barat)', 'Puskesmas Biha', 'Jembatan Way Bambang'],
                        'soil_water_profile' => 'Garis pantai panjang dengan perpaduan pasir laut, air payau, dan permukiman tepi jalan lintas barat.',
                        'typical_issues' => [
                            ['issue' => 'Endapan pasir laut, kerak garam, dan lumut menghambat saluran pembuangan kamar mandi', 'solution' => 'Pembersihan mekanis jalur pipa dari dalam ruangan hingga saluran pembuangan halaman.'],
                            ['issue' => 'Wastafel dapur penginapan dan rumah tangga meluap karena penumpukan minyak', 'solution' => 'Pelancaran pipa sink tanpa memakai cairan kimia korosif pada sambungan paralon.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
