<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Services\Seo\ContentScoreCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PalembangExpansionSeeder extends Seeder
{
    /**
     * Pembukaan wilayah operasional Palembang Raya (Provinsi Sumatera Selatan):
     * - Kota Palembang (18 Kecamatan resmi)
     * - Kabupaten Banyuasin (3 Kecamatan penyangga: Talang Kelapa, Banyuasin I, Rambutan)
     * - Kabupaten Ogan Ilir (3 Kecamatan penyangga: Indralaya, Indralaya Utara, Pemulutan)
     *
     * Aturan bisnis wajib:
     * - Service Area Hub (has_physical_branch = false, street_address = null)
     * - HANYA melayani pelancaran & perbaikan saluran/drainase pipa mampet (BUKAN Sedot WC)
     * - BELUM ADA layanan inspeksi kamera CCTV pipa di wilayah Sumatera Selatan
     * - Idempotent: aman dijalankan berulang kali tanpa menimpa cabang lain atau editan manual admin
     */
    public function run(): void
    {
        $activeWa   = (string) env('PALEMBANG_BRANCH_WA_FALLBACK', config('services.whatsapp.palembang_fallback', '6281385404000'));
        $calculator = new ContentScoreCalculator();

        $province = Province::updateOrCreate(
            ['slug' => 'sumatera-selatan'],
            [
                'name'       => 'Sumatera Selatan',
                'is_active'  => true,
                'sort_order' => 8,
            ]
        );

        foreach ($this->getRegionsData($activeWa) as $cIdx => $region) {
            $existingCity = City::where('slug', $region['slug'])->first();

            $resolveCityField = static function (?City $current, string $field, mixed $fallback): mixed {
                if (! $current) {
                    return $fallback;
                }
                $currentVal = $current->{$field};
                if ($currentVal === null || trim((string) $currentVal) === '') {
                    return $fallback;
                }
                if (trim((string) $currentVal) === '6281300000000') {
                    return $fallback;
                }

                return $currentVal;
            };

            $hasPhysicalBranch = $existingCity ? (bool) $existingCity->has_physical_branch : false;
            $streetAddress     = ($existingCity && $hasPhysicalBranch && ! empty($existingCity->street_address))
                ? $existingCity->street_address
                : null;
            $districtLocality  = ($existingCity && $hasPhysicalBranch && ! empty($existingCity->district_locality))
                ? $existingCity->district_locality
                : null;
            $postalCode        = ($existingCity && $hasPhysicalBranch && ! empty($existingCity->postal_code))
                ? $existingCity->postal_code
                : null;

            $cityPayload = [
                'province_id'         => $province->id,
                'name'                => $region['name'],
                'type'                => $region['type'],
                'whatsapp_number'     => $resolveCityField($existingCity, 'whatsapp_number', $region['whatsapp_number']),
                'phone_number'        => $resolveCityField($existingCity, 'phone_number', $region['whatsapp_number']),
                'branch_phone'        => $resolveCityField($existingCity, 'branch_phone', $region['whatsapp_number']),
                'estimated_arrival'   => $resolveCityField($existingCity, 'estimated_arrival', $region['estimated_arrival']),
                'has_physical_branch' => $hasPhysicalBranch,
                'street_address'      => $streetAddress,
                'district_locality'   => $districtLocality,
                'postal_code'         => $postalCode,
                'latitude'            => ($existingCity && $existingCity->latitude !== null) ? $existingCity->latitude : $region['latitude'],
                'longitude'           => ($existingCity && $existingCity->longitude !== null) ? $existingCity->longitude : $region['longitude'],
                'rating_value'        => ($existingCity && $existingCity->rating_value > 0) ? $existingCity->rating_value : $region['rating_value'],
                'review_count'        => ($existingCity && $existingCity->review_count > 0) ? $existingCity->review_count : $region['review_count'],
                'meta_title'          => $resolveCityField($existingCity, 'meta_title', $region['meta_title']),
                'meta_description'    => $resolveCityField($existingCity, 'meta_description', $region['meta_description']),
                'is_active'           => true,
                'sort_order'          => $cIdx + 1,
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

                $defaultIntro = $this->buildDistrictIntro($city, $dist);
                $defaultTitle = "Jasa Perbaikan & Tukang Pipa Mampet {$dist['name']}, {$city->name} — Rootera";
                $defaultDesc  = "Spesialis perbaikan dan pelancaran saluran drainase pipa mampet di {$dist['name']}, {$city->full_name}. Tangani wastafel, floor drain, talang & bak kontrol tanpa bongkar.";

                $district->name               = $dist['name'];
                $district->postal_code        = $district->exists && ! empty($district->postal_code) ? $district->postal_code : ($dist['postal_code'] ?? null);
                $district->latitude           = ($district->exists && $district->latitude !== null) ? $district->latitude : $dist['lat'];
                $district->longitude          = ($district->exists && $district->longitude !== null) ? $district->longitude : $dist['lng'];
                $district->landmarks          = ($district->exists && ! empty($district->landmarks)) ? $district->landmarks : $dist['landmarks'];
                $district->typical_issues     = ($district->exists && ! empty($district->typical_issues)) ? $district->typical_issues : $dist['typical_issues'];
                $district->soil_water_profile = ($district->exists && ! empty($district->soil_water_profile)) ? $district->soil_water_profile : Str::limit($dist['soil_water_profile'], 240, '');
                $district->intro_override     = ($district->exists && ! empty($district->intro_override)) ? $district->intro_override : $defaultIntro;
                $district->estimated_arrival  = ($district->exists && ! empty($district->estimated_arrival)) ? $district->estimated_arrival : ($dist['eta'] ?? $region['district_eta']);
                $district->meta_title         = ($district->exists && ! empty($district->meta_title)) ? $district->meta_title : $defaultTitle;
                $district->meta_description   = ($district->exists && ! empty($district->meta_description)) ? $district->meta_description : $defaultDesc;
                $district->is_active          = true;
                $district->sort_order         = $dIdx + 1;

                $galleryCount = $district->exists ? $district->projectGalleries()->count() : 0;
                $calculator->apply($district, $galleryCount);

                // Pastikan ambang ContentScoreCalculator >= 70 terpenuhi untuk indexable
                $district->is_indexable = ($district->content_score >= ContentScoreCalculator::THRESHOLD);
                $district->save();
            }
        }
    }

    /**
     * Susun paragraf pengantar hyper-local (>= 90 kata) khusus pelancaran saluran & drainase pipa mampet
     * tanpa Sedot WC dan tanpa penawaran layanan CCTV di wilayah Sumatera Selatan.
     */
    private function buildDistrictIntro(City $city, array $dist): string
    {
        $name        = $dist['name'];
        $cityFull    = $city->full_name;
        $landmarks   = implode(', ', array_slice($dist['landmarks'], 0, 3));
        $profile     = $dist['zone_type'];
        $soilSummary = lcfirst(rtrim($dist['soil_water_profile'], '.'));

        return match ($profile) {
            'urban_commercial' => "Layanan Rootera Plumbing di Kecamatan {$name}, {$cityFull} hadir khusus menangani perbaikan serta pelancaran saluran dan drainase pipa mampet untuk kawasan komersial, ruko kuliner pempek, perkantoran, dan hunian padat di sekitar {$landmarks}. Karakteristik lingkungan berupa {$soilSummary} kerap memicu pengerasan lemak minyak dapur, endapan busa sabun, serta penumpukan sedimen lumpur pada bak kontrol dan leher angsa pipa. Tim teknisi siaga Service Area Hub Palembang Raya menyiagakan mesin rotary spiral kabel baja dan unit hydro-jetting bertekanan terukur untuk memulihkan aliran pembuangan wastafel, floor drain, kloset, hingga got tertutup secara tuntas tanpa membongkar keramik lantai.",

            'river_tidal' => "Kecamatan {$name} di {$cityFull} mencakup permukiman tepi Sungai Musi, koridor niaga, pergudangan, dan rumah warga di sekitar {$landmarks} yang membutuhkan jalur drainase lancar saat curah hujan maupun pasang air sungai naik. Kondisi hidrologi berupa {$soilSummary} sering menyebabkan backflow air permukaan, pengendapan lumpur halus, serta kerak mineral pada sambungan pipa kamar mandi dan kitchen sink. Teknisi Rootera melayani pelancaran saluran air mampet, pembersihan bak kontrol tersumbat, dan talang hujan memakai kabel spiral fleksibel serta pembilasan tekanan tinggi tanpa merusak struktur lantai maupun pondasi rumah panggung maupun beton.",

            'suburban_highland' => "Kawasan Kecamatan {$name}, {$cityFull} berkembang pesat sebagai zona perumahan baru, cluster keluarga, area pergudangan, dan koridor komersial di sekitar {$landmarks}. Kontur wilayah berupa {$soilSummary} berpotensi menimbulkan pengendapan pasir bangunan, rontokan rambut di saringan floor drain, serta lemak masakan membeku di pipa PVC ukuran 2 hingga 4 inci. Layanan Service Area Hub Rootera Palembang Raya siap meluncur dalam estimasi 45-60 menit untuk melancarkan wastafel, saluran mandi, kloset tersumbat benda asing, dan got halaman secara mekanis tanpa pembongkaran ubin keramik serta bebas bahan kimia korosif.",

            'campus_corridor' => "Sebagai zona hunian pelajar, mahasiswa, perumahan keluarga, dan ruko kuliner di Kecamatan {$name}, {$cityFull} (sekitar {$landmarks}), aktivitas pemakaian air bersih dan saluran pembuangan harian berlangsung sangat tinggi. Kondisi tanah berupa {$soilSummary} membuat aliran pipa pembuangan dapur, mesin cuci, dan floor drain kamar mandi mudah melambat akibat tumpukan lemak jenuh, kerak deterjen, dan kotoran organik. Tim Rootera melayani panggilan darurat 24 jam khusus pelancaran pipa mampet dan perawatan drainase rumah maupun indekos dengan teknik rotary mekanis dan hydro-jetting tanpa merusak keramik bangunan.",

            default => "Layanan Rootera Plumbing di Kecamatan {$name}, {$cityFull} berfokus secara khusus pada pelancaran dan perbaikan saluran serta drainase pipa mampet di sekitar {$landmarks}. Karakteristik lapangan berupa {$soilSummary} sering memicu penumpukan lemak dapur, gumpalan rambut, endapan lumpur, dan sumbatan bak kontrol pada rumah tinggal maupun tempat usaha. Teknisi siaga Service Area Hub Palembang Raya mengandalkan mesin spiral rotary fleksibel dan pembilasan tekanan tinggi agar saluran kembali plong tanpa membongkar lantai keramik.",
        };
    }

    /**
     * Data wilayah operasional Palembang Raya (Kota Palembang + Kab. Banyuasin + Kab. Ogan Ilir).
     *
     * @return array<int, array<string, mixed>>
     */
    private function getRegionsData(string $activeWa): array
    {
        return [
            [
                'name'              => 'Palembang',
                'type'              => 'Kota',
                'slug'              => 'palembang',
                'whatsapp_number'   => $activeWa,
                'estimated_arrival' => '45-60 Menit',
                'district_eta'      => '45-60 Menit',
                'latitude'          => -2.9760740,
                'longitude'         => 104.7754310,
                'rating_value'      => 4.90,
                'review_count'      => 94,
                'meta_title'        => 'Jasa Perbaikan & Tukang Pipa Mampet Palembang 24 Jam — Rootera',
                'meta_description'  => 'Jasa perbaikan saluran pipa mampet di Kota Palembang 24 jam (18 Kecamatan). Panggil tukang pipa mampet tanpa bongkar untuk wastafel, kloset, floor drain & got. Respon 45-60 menit!',
                'districts'         => [
                    [
                        'name'               => 'Alang-Alang Lebar',
                        'slug'               => 'alang-alang-lebar',
                        'postal_code'        => '30154',
                        'lat'                => -2.9189000,
                        'lng'                => 104.6967000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['CitraGrand City Palembang', 'Kawasan Soekarno Hatta', 'Terminal Alang-Alang Lebar', 'Asrama Haji Sumsel'],
                        'soil_water_profile' => 'Dataran tinggi berlempung merah dengan kompleks perumahan cluster baru dan intensitas pemakaian drainase rumah tangga tinggi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran dapur cluster perumahan tersumbat lemak minyak goreng beku',
                                'cause'    => 'Sisa minyak goreng dan kuah santan mengeras pada belokan pipa PVC 2 inci di bawah meja dapur.',
                                'solution' => 'Pelancaran dengan kabel spiral baja rotary fleksibel guna mengikis kerak lemak tanpa membongkar meja granit atau keramik.',
                            ],
                            [
                                'issue'    => 'Bak kontrol dan got halaman meluap saat hujan deras',
                                'cause'    => 'Endapan pasir renovasi dan daun kering menyumbat saluran keluar menuju parit lingkungan.',
                                'solution' => 'Pembilasan saluran utama memakai hydro-jetting terukur agar sedimen terdorong tuntas tanpa penggalian.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Bukit Kecil',
                        'slug'               => 'bukit-kecil',
                        'postal_code'        => '30135',
                        'lat'                => -2.9875000,
                        'lng'                => 104.7491000,
                        'zone_type'          => 'urban_commercial',
                        'landmarks'          => ['Taman Kambang Iwak Besak', 'Benteng Kuto Besak', 'Palembang Indah Mall', 'Kantor Walikota Palembang'],
                        'soil_water_profile' => 'Kawasan pusat kota tua dan niaga dekat bantaran Sungai Musi dengan jaringan pipa lama di ruko serta bangunan heritage',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Kitchen sink resto & kafe sekitar Kambang Iwak berbau serta lambat surut',
                                'cause'    => 'Akumulasi lemak masakan kental yang menempel bertahun-tahun pada pipa besi/PVC bangunan lama.',
                                'solution' => 'Pembersihan mekanis spiral cutter head dan flushing air bertekanan untuk mengembalikan diameter penuh saluran.',
                            ],
                            [
                                'issue'    => 'Floor drain kamar mandi ruko sering menggenang',
                                'cause'    => 'Campuran rambut, residu sabun, dan kerak kapur menyumbat perangkap bau floor drain.',
                                'solution' => 'Penarikan sumbatan melalui lubang drain tanpa merusak lantai ubin teraso atau keramik.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Gandus',
                        'slug'               => 'gandus',
                        'postal_code'        => '30149',
                        'lat'                => -3.0086000,
                        'lng'                => 104.6924000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Koridor Jalan Lettu Karim Kadir', 'Area Jembatan Musi II', 'Permukiman Pulo Kerto', 'Pulau Kemaro Barat / Gandus'],
                        'soil_water_profile' => 'Zona dataran rendah rawa pasang-surut tepi Sungai Musi dengan tanah aluvial lembut dan elevasi pembuangan landai',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Air got dan pembuangan belakang rumah berbalik arah saat pasang Musi',
                                'cause'    => 'Kemiringan pipa yang landai membuat lumpur halus mengendap di dasar pipa paralon utama.',
                                'solution' => 'Flushing pipa induk bertekanan tinggi untuk menguras lumpur aluvial agar aliran kembali lancar saat surut.',
                            ],
                            [
                                'issue'    => 'Saluran cuci baju dan kamar mandi mampet endapan pasir',
                                'cause'    => 'Pasir halus dan serabut deterjen mengendap di sambungan elbow pipa kamar mandi.',
                                'solution' => 'Pengerukan mekanis menggunakan kabel spiral tanpa membongkar cor lantai.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Ilir Barat I',
                        'slug'               => 'ilir-barat-i',
                        'postal_code'        => '30137',
                        'lat'                => -2.9896000,
                        'lng'                => 104.7259000,
                        'zone_type'          => 'urban_commercial',
                        'landmarks'          => ['Palembang Square Mall', 'RSUP Dr. Mohammad Hoesin / Bukit Lama', 'Kawasan Kampus Unsri Bukit Besar', 'Jalan Demang Lebar Daun'],
                        'soil_water_profile' => 'Koridor komersial, perkantoran, serta permukiman Bukit Lama dengan perpaduan tanah bukit dan daerah resapan anak sungai',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa pembuangan ruko kuliner dan klinik di Demang Lebar Daun mampet total',
                                'cause'    => 'Penumpukan kerak lemak, sisa tisu, dan endapan sabun pada jalur pipa cabang yang panjang.',
                                'solution' => 'Pelancaran cepat dengan mesin rooter rotary bertenaga tinggi yang menembus hingga 30 meter jalur pipa.',
                            ],
                            [
                                'issue'    => 'Kloset toilet meluap akibat benda asing atau tisu menumpuk',
                                'cause'    => 'Benda non-organik tersangkut di leher angsa kloset sehingga air tidak turun.',
                                'solution' => 'Evakuasi sumbatan langsung melalui lubang kloset secara mekanis tanpa membongkar dudukan toilet dan tanpa sedot tinja.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Ilir Barat II',
                        'slug'               => 'ilir-barat-ii',
                        'postal_code'        => '30143',
                        'lat'                => -2.9998000,
                        'lng'                => 104.7429000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Masjid Ki Merogan / 35 Ilir', 'Kawasan Tangga Buntung', 'Taman Purbakala Kerajaan Sriwijaya', 'Pasar 26 Ilir'],
                        'soil_water_profile' => 'Permukiman padat historis tepi Sungai Musi dan anak sungai Lambidaro dengan akses jalan sempit serta saluran air terhubung parit pasang-surut',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran pembuangan rumah padat dan dapur usaha pempek tersumbat tepung serta lemak',
                                'cause'    => 'Sisa adonan tepung sagu dan minyak goreng mengeras di dinding pipa PVC rumah tangga.',
                                'solution' => 'Pengikisan kerak tepung & lemak menggunakan mata pisau spiral khusus tanpa membongkar lantai dapur.',
                            ],
                            [
                                'issue'    => 'Got tertutup di depan rumah meluap dan menimbulkan bau menyengat',
                                'cause'    => 'Plastik, lumut, dan sedimen lumpur sungai menumpuk di bawah penutup beton got.',
                                'solution' => 'Pembilasan hydro-jetting dan penarikan kotoran padat secara bersih tanpa merusak trotoar.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Ilir Timur I',
                        'slug'               => 'ilir-timur-i',
                        'postal_code'        => '30126',
                        'lat'                => -2.9804000,
                        'lng'                => 104.7568000,
                        'zone_type'          => 'urban_commercial',
                        'landmarks'          => ['Jembatan Ampera Sisi Ilir', 'Pasar 16 Ilir', 'Jalan Jenderal Sudirman', 'RS Charitas Palembang'],
                        'soil_water_profile' => 'Jantung niaga Kota Palembang dengan kepadatan ruko, hotel, restoran, serta drainase perkotaan berlapis cor beton',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Grease trap dan pipa dapur restoran di koridor Sudirman tersumbat lemak berat',
                                'cause'    => 'Tingginya volume limbah minyak dapur komersial yang tidak terurai oleh aliran air dingin.',
                                'solution' => 'Hydro-jetting tekanan tinggi 300 bar untuk merontokkan kerak lemak sepanjang pipa horizontal hingga bak kontrol.',
                            ],
                            [
                                'issue'    => 'Floor drain lantai atas ruko menetes atau meluap ke lantai',
                                'cause'    => 'Sumbatan pada riser vertikal pipa pembuangan gedung bertingkat.',
                                'solution' => 'Pelancaran riser vertikal dengan kabel spiral panjang yang fleksibel melewati belokan pipa tanpa getaran berisik.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Ilir Timur II',
                        'slug'               => 'ilir-timur-ii',
                        'postal_code'        => '30114',
                        'lat'                => -2.9678000,
                        'lng'                => 104.7775000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Pelabuhan Boom Baru', 'Kawasan 3 Ilir & 5 Ilir', 'Jalan RE Martadinata', 'Pasar Lemabang'],
                        'soil_water_profile' => 'Zona pergudangan pelabuhan, permukiman padat, dan daerah aliran anak sungai dengan pengaruh pasang-surut Sungai Musi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran pembuangan ruko dan gudang area Boom Baru tersumbat lumpur dan sampah',
                                'cause'    => 'Pasang air sungai membawa endapan lumpur serta serasah masuk ke jalur drainase terbuka maupun tertutup.',
                                'solution' => 'Pembersihan jalur pipa utama dan bak kontrol memakai kombinasi rotary spiral dan semprotan jet air.',
                            ],
                            [
                                'issue'    => 'Wastafel dapur rumah warga melambat dan keluar bunyi gelembung udara',
                                'cause'    => 'Penyempitan lumen pipa akibat tumpukan lemak sablon/dapur di jalur elbow.',
                                'solution' => 'Pengikisan kerak dinding dalam pipa hingga aliran air kembali lancar normal.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Ilir Timur III',
                        'slug'               => 'ilir-timur-iii',
                        'postal_code'        => '30111',
                        'lat'                => -2.9632000,
                        'lng'                => 104.7642000,
                        'zone_type'          => 'urban_commercial',
                        'landmarks'          => ['PTC Mall Palembang', 'Jalan R. Sukamto', 'Kawasan 8 Ilir & Kenten Selatan', 'RS Hermina Palembang'],
                        'soil_water_profile' => 'Koridor bisnis modern dan hunian menengah atas dengan kontur relatif datar serta jaringan pipa perumahan rapat',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran wastafel dan mesin cuci di rumah area 8 Ilir sering meluap bersamaan',
                                'cause'    => 'Jalur pembuangan dapur dan laundry bertemu di satu pipa cabang yang menyempit oleh kerak deterjen dan lemak.',
                                'solution' => 'Pelancaran menyeluruh dari titik bak cuci hingga bak kontrol luar tanpa merusak keramik dinding.',
                            ],
                            [
                                'issue'    => 'Kloset duduk tersumbat tisu atau benda plastik kecil',
                                'cause'    => 'Tekanan flush melemah karena sumbatan tertahan di trap internal kloset.',
                                'solution' => 'Penanganan mekanis aman keramik tanpa pembongkaran dan tanpa bahan kimia soda api.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Jakabaring',
                        'slug'               => 'jakabaring',
                        'postal_code'        => '30257',
                        'lat'                => -3.0211000,
                        'lng'                => 104.7885000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Jakabaring Sport City', 'OPI Mall Jakabaring', 'Stasiun LRT DJKA / Jakabaring', 'Perumahan OPI & Silaberanti'],
                        'soil_water_profile' => 'Kawasan reklamasi rawa dan dataran rendah Seberang Ulu dengan muka air tanah dangkal serta sistem drainase kanal kompleks',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran bak kontrol perumahan di area OPI Jakabaring penuh endapan dan berbau',
                                'cause'    => 'Tanah rawa yang bergeser membuat sambungan pipa sedikit melandai sehingga sedimen mudah mengendap.',
                                'solution' => 'Pembilasan dan pembersihan bak kontrol dengan hydro-jetting sehingga sedimen serta lemak terbuang bersih.',
                            ],
                            [
                                'issue'    => 'Wastafel dan floor drain rumah makan atau ruko meluap saat jam ramai',
                                'cause'    => 'Bekuan lemak masakan dan rontokan sisa makanan menyumbat leher angsa pembuangan.',
                                'solution' => 'Pengerjaan kilat tanpa bongkar keramik menggunakan mesin rooter portable dalam 1–2 jam.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Kalidoni',
                        'slug'               => 'kalidoni',
                        'postal_code'        => '30118',
                        'lat'                => -2.9522000,
                        'lng'                => 104.8124000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Kawasan Pusri Palembang', 'Jalan Mayor Zen', 'Bukit Sangkal & Sungai Selayur', 'Jembatan Musi IV / Sungai Lais'],
                        'soil_water_profile' => 'Wilayah permukiman pekerja industri, perumahan besar, dan tepian Sungai Musi timur dengan tanah aluvial rawa lembap',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa pembuangan halaman dan talang air rumah tersumbat akar tanaman dan lumut',
                                'cause'    => 'Akar pohon pelindung halaman menembus sambungan pipa drainase di tanah lembap.',
                                'solution' => 'Pemotongan akar dalam pipa dengan mata pisau root cutter spiral tanpa menggali halaman.',
                            ],
                            [
                                'issue'    => 'Floor drain kamar mandi tergenang dan memicu bau got masuk ke rumah',
                                'cause'    => 'Kerak sabun dan rambut menumpuk di saringan dan belokan pipa lantai.',
                                'solution' => 'Pembersihan tuntas hingga aliran kembali deras dan bebas bau.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Kemuning',
                        'slug'               => 'kemuning',
                        'postal_code'        => '30128',
                        'lat'                => -2.9587000,
                        'lng'                => 104.7453000,
                        'zone_type'          => 'campus_corridor',
                        'landmarks'          => ['Koridor KM 5 Jalan Jenderal Sudirman', 'RSUP Dr. Mohammad Hoesin (Sekip)', 'Sekip Jaya & Pahlawan', 'Polda Sumsel / Basuki Rahmat'],
                        'soil_water_profile' => 'Pusat permukiman padat tengah kota, rumah sakit, indekos, dan deretan kuliner KM 5 dengan jaringan pipa domestik intensitas tinggi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran dapur kos-kosan dan ruko kuliner KM 5 tersumbat lemak serta nasi',
                                'cause'    => 'Pembuangan limbah dapur intensitas tinggi tanpa penyaring lemak yang memadai.',
                                'solution' => 'Pelancaran pipa memakai spiral rotary baja dan pembilasan bertekanan tinggi tanpa bongkar meja dapur.',
                            ],
                            [
                                'issue'    => 'Kloset dan saluran kamar mandi di bangunan bertingkat mampet serentak',
                                'cause'    => 'Sumbatan tisu, pembalut, atau kotoran padat pada pipa saluran utama lantai dasar.',
                                'solution' => 'Pembersihan jalur pipa utama secara mekanis agar aliran seluruh lantai kembali normal tanpa sedot tinja.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Kertapati',
                        'slug'               => 'kertapati',
                        'postal_code'        => '30258',
                        'lat'                => -3.0258000,
                        'lng'                => 104.7418000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Stasiun Kereta Api Kertapati', 'Terminal Karya Jaya', 'Kawasan Jalan Ki Marogan', 'Sungai Ogan / Kemas Rindo'],
                        'soil_water_profile' => 'Persimpangan Sungai Musi dan Sungai Ogan dengan dataran rawa pasang-surut, kawasan logistik stasiun, dan permukiman padat',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran got dan pipa pembuangan depan rumah warga penuh lumpur sungai',
                                'cause'    => 'Pasang air Sungai Ogan membawa sedimen lumpur yang mengering di saluran pipa tertutup.',
                                'solution' => 'Semprotan hydro-jetting untuk menghancurkan endapan lumpur keras dan mendorongnya keluar.',
                            ],
                            [
                                'issue'    => 'Wastafel dan kamar mandi rumah mampet setelah pemakaian soda api gagal',
                                'cause'    => 'Soda api justru membuat lemak dan sabun mengkristal sekeras batu di dalam elbow PVC.',
                                'solution' => 'Penghancuran kristal sumbatan secara mekanis memakai mata bor spiral tanpa merusak pipa.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Plaju',
                        'slug'               => 'plaju',
                        'postal_code'        => '30265',
                        'lat'                => -3.0056000,
                        'lng'                => 104.8195000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Komplek Pertamina Plaju', 'Universitas Muhammadiyah Palembang', 'Universitas Bina Darma Plaju', 'Jalan DI Panjaitan'],
                        'soil_water_profile' => 'Zona industri kilang, kampus, dan komplek perumahan tua dengan jaringan pipa besi/paralon lama di tepi anak Sungai Musi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa kamar mandi dan wastafel perumahan komplek lama tersumbat kerak mineral',
                                'cause'    => 'Endapan kerak kapur, karat pipa lama, serta sabun bertahun-tahun mempersempit aliran air.',
                                'solution' => 'Pengikisan kerak dinding pipa dengan rotary cable fleksibel tanpa membongkar keramik antik maupun dinding.',
                            ],
                            [
                                'issue'    => 'Saluran kantin dan indekos mahasiswa sekitar DI Panjaitan sering meluap',
                                'cause'    => 'Lemak masakan dan rambut menumpuk di bak kontrol penghubung saluran.',
                                'solution' => 'Pembersihan jalur bak kontrol hingga saluran pembuangan akhir dalam satu kunjungan.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Sako',
                        'slug'               => 'sako',
                        'postal_code'        => '30163',
                        'lat'                => -2.9296000,
                        'lng'                => 104.7931000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['Perumnas Sako Kenten', 'Jalan MP Mangkunegara', 'Pasar Sako', 'Terminal Sako'],
                        'soil_water_profile' => 'Kawasan perumahan padat penduduk dengan tanah liat dataran agak tinggi dan sistem saluran pembuangan komplek yang saling terhubung',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran dapur rumah Perumnas Sako tersumbat minyak goreng dan sisa makanan',
                                'cause'    => 'Pipa pembuangan ukuran 2 inci berkelok-kelok membuat lemak cepat membeku sebelum mencapai selokan.',
                                'solution' => 'Pelancaran dengan kabel spiral lentur yang mengikuti sudut P-trap dan elbow tanpa bongkar lantai.',
                            ],
                            [
                                'issue'    => 'Saluran pembuangan halaman belakang tergenang saat hujan',
                                'cause'    => 'Rontokan daun, pasir, dan lumut menutupi saringan pipa talang dan got tertutup.',
                                'solution' => 'Flushing dan pembersihan jalur got halaman agar limpasan air hujan cepat surut.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Seberang Ulu I',
                        'slug'               => 'seberang-ulu-i',
                        'postal_code'        => '30252',
                        'lat'                => -3.0041000,
                        'lng'                => 104.7634000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Pasar Induk Jakabaring / 7 Ulu', 'Jembatan Ampera Sisi Ulu', 'Stasiun LRT Ampera / Polrestabes', 'Jalan KH Azhari'],
                        'soil_water_profile' => 'Kawasan niaga Seberang Ulu, pasar tradisional, dan permukiman tepian sungai dengan kondisi drainase padat serta pasang-surut air Musi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa saluran kios pasar dan ruko 7 Ulu tersumbat endapan organik dan plastik',
                                'cause'    => 'Limbah cucian dagangan dan sampah kecil lolos melewati saringan drainase yang rusak.',
                                'solution' => 'Evakuasi sumbatan padat memakai spiral pengait dan pembilasan tekanan tinggi tanpa membongkar lapak.',
                            ],
                            [
                                'issue'    => 'Kloset dan pembuangan kamar mandi rumah panggung/beton mampet total',
                                'cause'    => 'Benda asing tersangkut di tikungan pipa pembuangan menuju saluran utama.',
                                'solution' => 'Pelancaran mekanis presisi tanpa merusak konstruksi kamar mandi.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Seberang Ulu II',
                        'slug'               => 'seberang-ulu-ii',
                        'postal_code'        => '30264',
                        'lat'                => -3.0014000,
                        'lng'                => 104.7872000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Kawasan 13 Ulu & 14 Ulu', 'Jalan Ahmad Yani Seberang Ulu', 'Pasar 10 Ulu', 'Taman Nusa Indah / Tangga Takat'],
                        'soil_water_profile' => 'Permukiman padat di sepanjang Jalan Ahmad Yani dan bantaran Sungai Musi dengan karakter tanah aluvial basah',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Floor drain dan pipa cucian rumah tangga tersumbat kerak sabun dan lumpur',
                                'cause'    => 'Aliran air pembuangan melambat akibat kemiringan saluran kecil bertemu endapan pasir.',
                                'solution' => 'Pembersihan mekanis spiral dan pembilasan agar aliran pembuangan kembali lancar.',
                            ],
                            [
                                'issue'    => 'Bak kontrol ruko dan kantor sepanjang Ahmad Yani berbau menyengat',
                                'cause'    => 'Lemak masakan dan kotoran organik terperangkap di bak kontrol yang lama tidak dibersihkan.',
                                'solution' => 'Pengurasan kerak lemak pada pipa masuk-keluar bak kontrol dengan hydro-jetting.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Sematang Borang',
                        'slug'               => 'sematang-borang',
                        'postal_code'        => '30164',
                        'lat'                => -2.9369000,
                        'lng'                => 104.8286000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['Perumahan Griya Asri Borang', 'Kawasan Lebong Gajah', 'Jalan Sematang Borang', 'Pasar Borang'],
                        'soil_water_profile' => 'Area pengembangan perumahan subsidi dan komersial di timur Palembang dengan tanah liat rawa timbunan',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran kamar mandi dan dapur rumah baru tersumbat sisa semen serta pasir',
                                'cause'    => 'Sisa adukan semen dan cat renovasi rumah terbuang ke floor drain dan mengeras di dasar pipa.',
                                'solution' => 'Pengerukan endapan pasir/kerak ringan dengan kepala spiral baja sebelum membuntu total.',
                            ],
                            [
                                'issue'    => 'Wastafel dapur mampet akibat lemak dan sisa sayur',
                                'cause'    => 'Saringan bak cuci lepas sehingga kotoran masuk ke pipa fleksibel pembuangan.',
                                'solution' => 'Pelancaran cepat tanpa bongkar sink dapur atau keramik lantai.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Sukarami',
                        'slug'               => 'sukarami',
                        'postal_code'        => '30152',
                        'lat'                => -2.9125000,
                        'lng'                => 104.7239000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['Bandara Internasional Sultan Mahmud Badaruddin II', 'Kawasan Talang Jambe & Kebun Bunga', 'Jalan Kol. H. Burlian (KM 7-10)', 'Gramedia World / Sukabangun'],
                        'soil_water_profile' => 'Dataran tinggi utara Palembang sekitar bandara dengan kompleks perumahan luas, hotel transit, dan koridor komersial Kol. H. Burlian',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran hotel, restoran, dan rumah di koridor KM 7–10 mampet akibat lemak jenuh',
                                'cause'    => 'Akumulasi lemak dapur dalam pipa pembuangan panjang menuju saluran drainase utama.',
                                'solution' => 'Hydro-jetting dan rotasi spiral mekanis agar kerak lemak terlepas bersih tanpa bongkar lantai.',
                            ],
                            [
                                'issue'    => 'Talang hujan atap dan saluran air halaman perumahan Sukabangun meluap',
                                'cause'    => 'Guguran daun dan lumut menutup elbow pipa talang hujan.',
                                'solution' => 'Pembersihan jalur talang dan got tertutup hingga debit air hujan mengalir normal.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name'              => 'Banyuasin',
                'type'              => 'Kabupaten',
                'slug'              => 'banyuasin',
                'whatsapp_number'   => $activeWa,
                'estimated_arrival' => '45-60 Menit',
                'district_eta'      => '45-60 Menit',
                'latitude'          => -2.8833000,
                'longitude'         => 104.6667000,
                'rating_value'      => 4.88,
                'review_count'      => 47,
                'meta_title'        => 'Jasa Perbaikan & Tukang Pipa Mampet Banyuasin 24 Jam — Rootera',
                'meta_description'  => 'Jasa perbaikan dan pelancaran saluran pipa mampet di Kabupaten Banyuasin (Talang Kelapa, Banyuasin I, Rambutan). Tanpa bongkar lantai, respon 45-60 menit!',
                'districts'         => [
                    [
                        'name'               => 'Talang Kelapa',
                        'slug'               => 'talang-kelapa',
                        'postal_code'        => '30961',
                        'lat'                => -2.8878000,
                        'lng'                => 104.6512000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['Sukajadi KM 14–16', 'Kenten Laut & Tanah Mas', 'Kompleks Perumahan Azhar / Taman Kenten', 'Koridor Jalan Palembang–Betung'],
                        'soil_water_profile' => 'Kawasan penyangga terpadat di utara Palembang dengan ratusan cluster perumahan, ruko jalan lintas, dan tanah liat agak bergelombang',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran dapur dan kamar mandi perumahan Tanah Mas & Sukajadi sering mampet',
                                'cause'    => 'Endapan lemak dapur, sabun mandi, serta pasir air tanah menumpuk di pipa PVC ukuran standar developer.',
                                'solution' => 'Pelancaran mekanis kabel spiral fleksibel tanpa merusak lantai keramik maupun dinding kamar mandi.',
                            ],
                            [
                                'issue'    => 'Got depan rumah dan bak kontrol tersumbat akar serta sedimen tanah',
                                'cause'    => 'Aliran parit lingkungan membawa lumpur dan daun ke pipa pembuangan rumah.',
                                'solution' => 'Pembilasan saluran memakai hydro-jetting sehingga lumpur dan sumbatan terdorong keluar tuntas.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Banyuasin I',
                        'slug'               => 'banyuasin-i',
                        'postal_code'        => '30962',
                        'lat'                => -2.9903000,
                        'lng'                => 104.8647000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Kawasan Mariana & Mariana Ilir', 'Koridor Sungai Gerong (Plaju Timur)', 'Pelabuhan & Pergudangan Mariana', 'Jalan Sabar Jaya'],
                        'soil_water_profile' => 'Zona pesisir sungai dan rawa pasang-surut Sungai Musi bagian hilir (Mariana) dengan elevasi drainase rendah dan kelembapan tinggi',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa pembuangan rumah dan warung makan di Mariana tersumbat lumpur pasang serta lemak',
                                'cause'    => 'Air pasang sungai memperlambat pembuangan sehingga lemak dan lumpur mengendap di dasar paralon.',
                                'solution' => 'Flushing tekanan tinggi dan pengikisan kerak dinding pipa dengan rotary spiral tanpa bongkar bangunan.',
                            ],
                            [
                                'issue'    => 'Kamar mandi dan toilet rumah sering meluap akibat sumbatan saluran buang',
                                'cause'    => 'Benda asing, tisu, atau kerak sabun menutup jalur elbow pipa menuju saluran luar.',
                                'solution' => 'Penanganan mekanis tuntas melalui lubang saluran tanpa sedot tinja dan tanpa kimia keras.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Rambutan',
                        'slug'               => 'rambutan',
                        'postal_code'        => '30967',
                        'lat'                => -3.0589000,
                        'lng'                => 104.8533000,
                        'zone_type'          => 'suburban_highland',
                        'landmarks'          => ['Koridor Tegal Binangun', 'Perumahan Sasana Patra & Sungai Pinang', 'Jalan Lintas Timur Rambutan', 'Kawasan OPI Timur'],
                        'soil_water_profile' => 'Area perumahan ekspansi di tenggara Jakabaring dengan lahan timbunan rawa dan saluran pembuangan panjang menuju kanal timur',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran wastafel dapur dan laundry perumahan Tegal Binangun tersumbat kerak',
                                'cause'    => 'Endapan deterjen dan minyak dapur mengeras akibat jalur pipa pembuangan relatif panjang dan datar.',
                                'solution' => 'Pelancaran kabel rotary spiral hingga bak kontrol utama tanpa membongkar keramik teras.',
                            ],
                            [
                                'issue'    => 'Floor drain meluap saat mesin cuci membuang air berkapasitas besar',
                                'cause'    => 'Penyempitan pipa cabang akibat rambut dan lumpur endapan.',
                                'solution' => 'Pembersihan menyeluruh jalur drainase kamar mandi agar debit buang kembali lancar.',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name'              => 'Ogan Ilir',
                'type'              => 'Kabupaten',
                'slug'              => 'ogan-ilir',
                'whatsapp_number'   => $activeWa,
                'estimated_arrival' => '45-60 Menit',
                'district_eta'      => '45-60 Menit',
                'latitude'          => -3.2353000,
                'longitude'         => 104.6586000,
                'rating_value'      => 4.89,
                'review_count'      => 52,
                'meta_title'        => 'Jasa Perbaikan & Tukang Pipa Mampet Ogan Ilir 24 Jam — Rootera',
                'meta_description'  => 'Jasa perbaikan dan pelancaran saluran pipa mampet di Kabupaten Ogan Ilir (Indralaya, Indralaya Utara, Pemulutan). Tanpa bongkar lantai, respon 45-60 menit!',
                'districts'         => [
                    [
                        'name'               => 'Indralaya',
                        'slug'               => 'indralaya',
                        'postal_code'        => '30862',
                        'lat'                => -3.2321000,
                        'lng'                => 104.6562000,
                        'zone_type'          => 'campus_corridor',
                        'landmarks'          => ['Kampus Universitas Sriwijaya (Unsri) Indralaya', 'Pasar Indralaya', 'Kompleks Perkantoran Pemkab Ogan Ilir', 'Jalan Lintas Timur Sumatera Indralaya'],
                        'soil_water_profile' => 'Kota pendidikan dan pusat pemerintahan dengan ribuan indekos mahasiswa, warung makan, dan tanah rawa timbunan lempung',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran dapur warung makan dan indekos sekitar Unsri mampet lemak jenuh',
                                'cause'    => 'Sisa minyak goreng, nasi, dan bumbu kuah terbuang ke wastafel tanpa grease trap.',
                                'solution' => 'Pengikisan kerak lemak dengan mesin spiral rotary dan hydro-jetting tanpa membongkar meja dapur.',
                            ],
                            [
                                'issue'    => 'Toilet dan floor drain kamar mandi kos tersumbat rambut serta tisu',
                                'cause'    => 'Penggunaan bersama berkapasitas tinggi memicu penumpukan kotoran di perangkap air.',
                                'solution' => 'Evakuasi sumbatan secara mekanis yang cepat dan higienis tanpa bongkar kloset maupun sedot tinja.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Indralaya Utara',
                        'slug'               => 'indralaya-utara',
                        'postal_code'        => '30862',
                        'lat'                => -3.1864000,
                        'lng'                => 104.6481000,
                        'zone_type'          => 'campus_corridor',
                        'landmarks'          => ['Timbangan KM 32 Indralaya Utara', 'Kawasan Gerbang Tol Palembang–Indralaya (Palindra)', 'Tanjung Pering & Permata Baru', 'Koridor Kampus & Perumahan Timbangan'],
                        'soil_water_profile' => 'Koridor akses tol Palindra dan permukiman mahasiswa Timbangan KM 32 dengan dataran gambut-lempung serta intensitas hunian kos padat',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Pipa pembuangan kosan KM 32 dan ruko kuliner tersumbat kerak sabun serta lemak',
                                'cause'    => 'Diameter pipa 2 inci penuh endapan sabun cuci dan minyak goreng yang mengeras.',
                                'solution' => 'Pelancaran mekanis kabel baja lentur untuk membersihkan dinding dalam pipa tanpa merusak keramik.',
                            ],
                            [
                                'issue'    => 'Bak kontrol dan pipa got halaman tergenang air kotor',
                                'cause'    => 'Sedimen pasir dan daun kering menumpuk di pipa penghubung menuju parit utama.',
                                'solution' => 'Pembilasan bertekanan tinggi agar endapan terdorong keluar seluruhnya.',
                            ],
                        ],
                    ],
                    [
                        'name'               => 'Pemulutan',
                        'slug'               => 'pemulutan',
                        'postal_code'        => '30663',
                        'lat'                => -3.1065000,
                        'lng'                => 104.7378000,
                        'zone_type'          => 'river_tidal',
                        'landmarks'          => ['Kawasan Keramasan – Pemulutan (Jalan Palembang–Indralaya)', 'Gerbang Tol Pemulutan', 'Sungai Ogan / Pasar Pemulutan', 'Kawasan Gudang & Industri Pemulutan'],
                        'soil_water_profile' => 'Dataran rendah rawa lebak dan bantaran Sungai Ogan yang berbatasan langsung dengan Kertapati–Jakabaring Palembang',
                        'typical_issues'     => [
                            [
                                'issue'    => 'Saluran pembuangan gudang, rumah makan, dan hunian tersumbat lumpur serta sampah',
                                'cause'    => 'Air rawa pasang membawa endapan lumpur halus yang mengendap di saluran drainase tertutup.',
                                'solution' => 'Pembersihan jalur drainase dengan hydro-jetting dan spiral mekanis tanpa penggalian tanah.',
                            ],
                            [
                                'issue'    => 'Wastafel dan floor drain kamar mandi lambat surut serta mengeluarkan bau tak sedap',
                                'cause'    => 'Sisa minyak dan rontokan rambut menyumbat leher angsa pipa PVC.',
                                'solution' => 'Pelancaran tuntas tanpa membongkar keramik dan aman untuk seluruh jenis pipa PVC.',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
