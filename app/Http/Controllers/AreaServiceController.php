<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\ServiceCategory;
use App\Models\ProjectGallery;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Technology;
use App\Services\SpintaxService;
use App\Services\RegionalAssetResolver;
use App\Services\PhysicalHubResolver;
use App\Services\LocalSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AreaServiceController extends Controller
{
    protected SpintaxService $spintaxService;
    protected RegionalAssetResolver $assetResolver;

    public function __construct(SpintaxService $spintaxService, RegionalAssetResolver $assetResolver)
    {
        $this->spintaxService = $spintaxService;
        $this->assetResolver = $assetResolver;
    }

    /**
     * Master Index Directory Page (/jasa-saluran-mampet)
     */
    public function indexDirectory()
    {
        $html = Cache::remember('area_directory_index_v5', 86400, function () {
            $provinces = Province::where('is_active', true)
                ->with(['cities' => function ($q) {
                    $q->where('is_active', true)->with(['districts' => function ($dq) {
                        $dq->where('is_active', true)->orderBy('name');
                    }])->orderBy('sort_order')->orderBy('name');
                }])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $services = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $propertyTypes = class_exists('\App\Models\PropertyType')
                ? \App\Models\PropertyType::where('is_active', true)->orderBy('sort_order')->get()
                : collect();

            $seo = [
                'title'       => 'Jasa Saluran Pipa Mampet Se-Pulau Jawa, Lampung & Palembang 24 Jam | Rootera Plumbing',
                'description' => 'Direktori resmi wilayah operasional Rootera Plumbing (PT Jawa Jaya Group). Cabang aktif & teknisi standby 24 jam di 6 Provinsi Pulau Jawa (Ujung Kulon hingga Banyuwangi), Lampung, & Palembang.',
                'canonical'   => route('area-layanan'),
                'og_image'    => asset('images/JnJ.webp'),
            ];

            return view('pages.area.index-directory', compact('provinces', 'services', 'propertyTypes', 'seo'))->render();
        });

        return response($html);
    }

    /**
     * Display City Hub page (/jasa-saluran-mampet/{city:slug})
     */
    public function showCity(string $citySlug)
    {
        $aliasMap = [
            'tangerang-kota'   => 'tangerang',
            'kab-tangerang'    => 'kabupaten-tangerang',
            'cikarang'         => 'kabupaten-bekasi',
            'karawang'         => 'kabupaten-karawang',
            'sleman'           => 'kabupaten-sleman',
            'sidoarjo'         => 'kabupaten-sidoarjo',
            'gresik'           => 'surabaya',
        ];

        if ($citySlug === 'lampung') {
            return redirect(route('area.region', 'lampung'), 301);
        }

        if ($citySlug === 'sumatera-selatan' || $citySlug === 'sumsel') {
            return redirect(route('area.region', 'sumatera-selatan'), 301);
        }

        if (isset($aliasMap[$citySlug])) {
            return redirect(url("/jasa-saluran-mampet/{$aliasMap[$citySlug]}"), 301);
        }

        $html = Cache::remember("pseo_city_show_v13_{$citySlug}", 86400, function () use ($citySlug) {
            // Eager loading relasi City & Districts
            $city = City::where('slug', $citySlug)
                ->where('is_active', true)
                ->with([
                    'province:id,name,slug',
                    'districts' => function ($q) {
                        $q->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('name');
                    }
                ])
                ->firstOrFail();

            $heroImage = $this->assetResolver->resolveHeroImage($city);

            $siblingCities = City::where('province_id', $city->province_id)
                ->where('id', '!=', $city->id)
                ->where('is_active', true)
                ->select('id', 'province_id', 'name', 'slug')
                ->orderBy('name')
                ->take(8)
                ->get();

            $isSumselArea = $city->province && str_contains(strtolower((string) ($city->province->slug ?? '')), 'sumatera-selatan');

            $allCategories = ServiceCategory::where('is_active', true)
                ->when($isSumselArea, function ($q) {
                    $q->where('slug', 'not like', '%cctv%')
                      ->where('slug', 'not like', '%kamera%')
                      ->where('slug', 'not like', '%inspeksi%');
                })
                ->orderBy('sort_order')
                ->get();

            // TUGAS 1: Dynamic Proof Injection with Hierarchical Fallback (B-tree Indexed & Eager Loaded)
            $localProjects = ProjectGallery::getLocalShowcases($city->id, null, $isSumselArea ? 8 : 3);
            if ($isSumselArea) {
                $localProjects = $localProjects->reject(function ($item) {
                    $haystack = strtolower(($item->title ?? '') . ' ' . ($item->category ?? '') . ' ' . ($item->tool_used ?? '') . ' ' . ($item->description ?? ''));
                    return str_contains($haystack, 'cctv') || str_contains($haystack, 'kamera') || str_contains($haystack, 'endoskop');
                })->take(3)->values();
            }
            $projectShowcases = $localProjects;

            $relatedArticles = Article::published()
                ->select('id', 'title', 'slug', 'thumbnail', 'published_at', 'read_time', 'excerpt')
                ->when($isSumselArea, function ($q) {
                    $q->whereRaw("LOWER(title) NOT LIKE '%cctv%' AND LOWER(title) NOT LIKE '%kamera%' AND LOWER(COALESCE(excerpt, '')) NOT LIKE '%cctv%' AND LOWER(COALESCE(excerpt, '')) NOT LIKE '%kamera%'");
                })
                ->latest('published_at')
                ->take(3)
                ->get();

            $faqs = Faq::where('is_active', true)
                ->when($isSumselArea, function ($q) {
                    $q->whereRaw("LOWER(question) NOT LIKE '%cctv%' AND LOWER(question) NOT LIKE '%kamera%' AND LOWER(answer) NOT LIKE '%cctv%' AND LOWER(answer) NOT LIKE '%kamera%'");
                })
                ->orderBy('sort_order')
                ->take(4)
                ->get();

            // TUGAS 2: Dispatcher Physical Hub Resolver
            $physicalHub = PhysicalHubResolver::resolveHub($city);

            // Priority High-Intent Transactional SEO Meta Tags (City Hub)
            $title = $this->resolveCityMetaTitle($city);
            $description = $this->resolveCityMetaDescription($city);

            $canonical = url("/jasa-saluran-mampet/{$city->slug}");

            $seo = [
                'title'        => $title,
                'description'  => $description,
                'canonical'    => $canonical,
                'og_image'     => $heroImage,
                'is_indexable' => true,
            ];

            // TUGAS 3: Dynamic JSON-LD Schema (AEO/GEO Ready)
            $schemas = LocalSchemaService::buildSchemas($city, null, $physicalHub, null, $canonical, $faqs->toArray());

            // Natural, non-stuffed H1 & Dynamic Text Generation
            $seedKey = "city_hub_" . md5($canonical);
            $heroHeadline = "Jasa Saluran &amp; Pipa Mampet <span class='text-emerald-700'>" . e($city->name) . "</span> — Tanpa Bongkar";
            $heroSubtitle = $this->spintaxService->generateHeroSubtitle("Saluran Pipa Mampet", $city->full_name, $physicalHub['estimated_arrival'], $seedKey);
            $valueProps = $this->spintaxService->generateValueProps($city->name, $seedKey);
            $areaTechnicalIntro = $this->spintaxService->generateAreaTechnicalIntro("pipa mampet", $city->full_name, $seedKey, [], null, $isSumselArea);

            return view('pages.area-city', compact(
                'city',
                'siblingCities',
                'allCategories',
                'projectShowcases',
                'localProjects',
                'physicalHub',
                'schemas',
                'relatedArticles',
                'faqs',
                'seo',
                'heroHeadline',
                'heroSubtitle',
                'valueProps',
                'areaTechnicalIntro',
                'heroImage'
            ))->render();
        });

        return response($html);
    }

    /**
     * Display Province Region Hub page (/area-jasa-pipa-mampet/{region:slug})
     */
    public function showRegion(string $regionSlug)
    {
        $html = Cache::remember("area_region_v5_{$regionSlug}", 86400, function () use ($regionSlug) {
            $province = Province::where('slug', $regionSlug)
                ->where('is_active', true)
                ->with(['cities' => function ($q) {
                    $q->where('is_active', true)->with(['districts' => function ($dq) {
                        $dq->where('is_active', true)->where('is_indexable', true)->orderBy('sort_order')->orderBy('name');
                    }])->orderBy('sort_order')->orderBy('name');
                }])
                ->firstOrFail();

            $allCategories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

            $regionProfiles = [
                'dki-jakarta' => [
                    'badge' => 'Hub Pulau Jawa · Metropolitan Pusat',
                    'corridor' => '5 Kota Administrasi & Kepulauan Seribu',
                    'eta' => '20–40 Menit',
                    'summary' => 'Teknisi siaga 24 jam di seluruh DKI Jakarta termasuk kantor pusat operasional Cijantung (Jakarta Timur), kawasan bisnis Sudirman–SCBD, kompleks hunian, hingga layanan terjadwal Kepulauan Seribu.',
                ],
                'banten' => [
                    'badge' => 'Hub Pulau Jawa · Koridor Barat hingga Ujung Kulon',
                    'corridor' => 'Tangerang Raya, Serang–Cilegon hingga Pandeglang (Sumur / Ujung Kulon)',
                    'eta' => '25–60 Menit',
                    'summary' => 'Melayani seluruh 8 kota dan kabupaten di Provinsi Banten: mulai dari klaster Tangerang Selatan (BSD/Bintaro), industri Cilegon–Serang, hingga koridor pesisir barat Pandeglang dan kawasan Ujung Kulon.',
                ],
                'jawa-barat' => [
                    'badge' => 'Hub Pulau Jawa · 27 Kota & Kabupaten Lengkap',
                    'corridor' => 'Bodetabek, Bandung Raya, Pantura Cirebon hingga Priangan & Pangandaran',
                    'eta' => '25–60 Menit',
                    'summary' => 'Jaringan lengkap di seluruh 27 kota dan kabupaten Jawa Barat, mencakup hunian padat Bekasi–Depok–Bogor, cabang Bandung, koridor industri Karawang–Purwakarta, hingga Garut, Tasikmalaya, dan pesisir Pangandaran.',
                ],
                'jawa-tengah' => [
                    'badge' => 'Hub Pulau Jawa · 35 Kota & Kabupaten Lengkap',
                    'corridor' => 'Semarang–Demak, Solo Raya, Pantura Tegal–Pati hingga Banyumas–Cilacap',
                    'eta' => '25–60 Menit',
                    'summary' => 'Operasional penuh di seluruh 35 kota dan kabupaten Jawa Tengah dari cabang Semarang dan Tegal hingga Surakarta, Magelang, Kudus, Pekalongan, Purwokerto, dan pesisir selatan Kebumen–Cilacap.',
                ],
                'di-yogyakarta' => [
                    'badge' => 'Hub Pulau Jawa · Daerah Istimewa Yogyakarta',
                    'corridor' => 'Kota Yogyakarta, Sleman, Bantul, Kulon Progo (YIA) & Gunungkidul',
                    'eta' => '20–55 Menit',
                    'summary' => 'Cabang Yogyakarta dan teknisi siaga di seluruh 5 kota/kabupaten DIY: penanganan saluran kafe/hotel Malioboro, kos kampus Sleman, endapan pasir merapi Bantul, koridor Bandara YIA, hingga pipa berkerak kapur karst Gunungkidul.',
                ],
                'jawa-timur' => [
                    'badge' => 'Hub Pulau Jawa · Koridor Timur hingga Alas Purwo',
                    'corridor' => 'Gerbangkertosusila, Malang Raya, Madura hingga Banyuwangi (Alas Purwo)',
                    'eta' => '25–60 Menit',
                    'summary' => 'Jangkauan menyeluruh 38 kota dan kabupaten Jawa Timur: cabang Surabaya, Sidoarjo–Gresik, Malang Raya & Batu, kawasan industri Pasuruan–Mojokerto, 4 kabupaten Madura, hingga ujung timur Banyuwangi dan koridor Taman Nasional Alas Purwo.',
                ],
                'lampung' => [
                    'badge' => 'Hub Sumatera · 15 Kota & Kabupaten Lengkap',
                    'corridor' => 'Bandar Lampung, Metro hingga Lampung Barat & Pesisir Barat',
                    'eta' => '25–60 Menit',
                    'summary' => 'Cabang operasional di seluruh 2 kota dan 13 kabupaten Provinsi Lampung dengan penanganan mekanis saluran pipa, kitchen sink, floor drain, dan talang air tanpa membongkar keramik.',
                ],
                'sumatera-selatan' => [
                    'badge' => 'Hub Sumatera · Palembang Raya',
                    'corridor' => 'Kota Palembang (18 Kecamatan), Kab. Banyuasin & Kab. Ogan Ilir',
                    'eta' => '45–60 Menit',
                    'summary' => 'Service Area Hub 24 jam khusus pelancaran saluran pipa & drainase mampet tanpa bongkar untuk hunian, ruko, dan restoran di Palembang, Banyuasin, serta Ogan Ilir (non-sedot WC).',
                ],
            ];

            $regionProfile = $regionProfiles[$province->slug] ?? [
                'badge' => 'Regional Hub Resmi PT Jawa Jaya Group',
                'corridor' => $province->cities->count() . ' Kota & Kabupaten Aktif',
                'eta' => '25–60 Menit',
                'summary' => "Armada teknisi siap melayani seluruh {$province->cities->count()} kota dan kabupaten aktif di Provinsi {$province->name} tanpa membongkar lantai.",
            ];

            $canonical = url("/area-jasa-pipa-mampet/{$province->slug}");

            $seo = [
                'title'       => "Jasa Saluran Pipa Mampet {$province->name} 24 Jam Tanpa Bongkar | Rootera",
                'description' => "Layanan panggil teknisi saluran pipa mampet untuk seluruh {$province->cities->count()} kota & kabupaten di Provinsi {$province->name}. Pengerjaan mekanis tanpa bongkar lantai (bukan sedot WC). WA 24 Jam!",
                'canonical'   => $canonical,
                'og_image'    => asset('images/JnJ.webp'),
            ];

            $seedKey = "region_hub_" . md5($canonical);
            $heroHeadline = $this->spintaxService->generateHeroHeadline("Saluran Pipa Mampet", "Provinsi " . $province->name, $seedKey);
            $heroSubtitle = $this->spintaxService->generateHeroSubtitle("Saluran Pipa Mampet", "Provinsi " . $province->name, $regionProfile['eta'], $seedKey);

            return view('pages.area-region', compact('province', 'allCategories', 'regionProfile', 'seo', 'heroHeadline', 'heroSubtitle'))->render();
        });

        return response($html);
    }

    /**
     * Display District Hub All-in-One page (/jasa-saluran-mampet/{citySlug}/{districtSlug})
     */
    public function showDistrict(string $citySlug, string $districtSlug)
    {
        $aliasMap = [
            'tangerang-kota'   => 'tangerang',
            'kab-tangerang'    => 'kabupaten-tangerang',
            'cikarang'         => 'kabupaten-bekasi',
            'karawang'         => 'kabupaten-karawang',
            'sleman'           => 'kabupaten-sleman',
            'sidoarjo'         => 'kabupaten-sidoarjo',
            'gresik'           => 'surabaya',
        ];

        if (isset($aliasMap[$citySlug])) {
            return redirect(url("/jasa-saluran-mampet/{$aliasMap[$citySlug]}/{$districtSlug}"), 301);
        }

        $html = Cache::remember("pseo_district_show_v10_{$citySlug}_{$districtSlug}", 86400, function () use ($citySlug, $districtSlug) {
            // Eager loading relasi City & Districts
            $city = City::where('slug', $citySlug)
                ->where('is_active', true)
                ->with([
                    'province:id,name,slug',
                    'districts' => function ($q) {
                        $q->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('name');
                    }
                ])
                ->firstOrFail();

            $district = District::where('city_id', $city->id)
                ->where('slug', $districtSlug)
                ->where('is_active', true)
                ->firstOrFail();
            $district->setRelation('city', $city);

            $heroImage = $this->assetResolver->resolveHeroImage($city, $district);

            $siblingDistricts = $city->districts
                ->filter(fn ($d) => $d->id !== $district->id)
                ->sortByDesc(fn ($d) => (int) $d->is_indexable)
                ->take(6)
                ->values();

            $siblingCities = City::where('province_id', $city->province_id)
                ->where('id', '!=', $city->id)
                ->where('is_active', true)
                ->select('id', 'province_id', 'name', 'slug')
                ->orderBy('name')
                ->take(8)
                ->get();

            $isSumselArea = $city->province && str_contains(strtolower((string) ($city->province->slug ?? '')), 'sumatera-selatan');

            $allCategories = ServiceCategory::where('is_active', true)
                ->when($isSumselArea, function ($q) {
                    $q->where('slug', 'not like', '%cctv%')
                      ->where('slug', 'not like', '%kamera%')
                      ->where('slug', 'not like', '%inspeksi%');
                })
                ->orderBy('sort_order')
                ->get();

            $technologies = Technology::where('is_active', true)
                ->when($isSumselArea, function ($q) {
                    $q->where('slug', 'not like', '%cctv%')
                      ->where('slug', 'not like', '%kamera%');
                })
                ->orderBy('sort_order')
                ->get();

            // TUGAS 1: Dynamic Proof Injection with Hierarchical Fallback (B-tree Indexed & Eager Loaded)
            $localProjects = ProjectGallery::getLocalShowcases($city->id, $district->id, $isSumselArea ? 8 : 3);
            if ($isSumselArea) {
                $localProjects = $localProjects->reject(function ($item) {
                    $haystack = strtolower(($item->title ?? '') . ' ' . ($item->category ?? '') . ' ' . ($item->tool_used ?? '') . ' ' . ($item->description ?? ''));
                    return str_contains($haystack, 'cctv') || str_contains($haystack, 'kamera') || str_contains($haystack, 'endoskop');
                })->take(3)->values();
            }
            $projectShowcases = $localProjects;

            $relatedArticles = Article::published()
                ->select('id', 'title', 'slug', 'thumbnail', 'published_at', 'read_time', 'excerpt')
                ->when($isSumselArea, function ($q) {
                    $q->whereRaw("LOWER(title) NOT LIKE '%cctv%' AND LOWER(title) NOT LIKE '%kamera%' AND LOWER(COALESCE(excerpt, '')) NOT LIKE '%cctv%' AND LOWER(COALESCE(excerpt, '')) NOT LIKE '%kamera%'");
                })
                ->latest('published_at')
                ->take(3)
                ->get();

            $faqs = Faq::where('is_active', true)
                ->when($isSumselArea, function ($q) {
                    $q->whereRaw("LOWER(question) NOT LIKE '%cctv%' AND LOWER(question) NOT LIKE '%kamera%' AND LOWER(answer) NOT LIKE '%cctv%' AND LOWER(answer) NOT LIKE '%kamera%'");
                })
                ->orderByDesc('is_featured_home')
                ->orderBy('sort_order')
                ->take(5)
                ->get();

            // TUGAS 2: Dispatcher Physical Hub Resolver
            $physicalHub = PhysicalHubResolver::resolveHub($city, $district);

            $locationName = "{$district->name}, {$city->full_name}";
            $locationShort = $district->name;
            $estimatedArrival = $physicalHub['estimated_arrival'];
            $dispatchHub = $physicalHub['name'] . " (" . $physicalHub['locality'] . ")";

            // Priority High-Intent Transactional SEO Meta Tags (District Hub)
            $title = $this->resolveDistrictMetaTitle($district, $city);
            $description = $this->resolveDistrictMetaDescription($district, $city);

            $canonical = url("/jasa-saluran-mampet/{$city->slug}/{$district->slug}");

            $seo = [
                'title'        => $title,
                'description'  => $description,
                'canonical'    => $canonical,
                'og_image'     => $heroImage,
                'is_indexable' => (bool) $district->is_indexable,
            ];

            // TUGAS 3: Dynamic JSON-LD Schema (AEO/GEO Ready)
            $schemas = LocalSchemaService::buildSchemas($city, $district, $physicalHub, null, $canonical, $faqs->toArray());

            // Natural, non-stuffed H1 & Dynamic Text Generation
            $seedKey = "district_hub_" . md5($canonical);
            $heroHeadline = "Jasa Saluran &amp; Pipa Mampet <span class='text-emerald-700'>" . e($district->name) . "</span>, " . e($city->name) . " — Tanpa Bongkar";
            $heroSubtitle = $this->spintaxService->generateHeroSubtitle("Saluran Pipa Mampet", $district->name . ", " . $city->name, $estimatedArrival, $seedKey);
            $valueProps = $this->spintaxService->generateValueProps($district->name, $seedKey);
            $areaTechnicalIntro = $this->spintaxService->generateAreaTechnicalIntro("pipa mampet", $district->name, $seedKey, [], null, $isSumselArea);

            return view('pages.area-district', compact(
                'city',
                'district',
                'siblingDistricts',
                'siblingCities',
                'allCategories',
                'projectShowcases',
                'localProjects',
                'physicalHub',
                'schemas',
                'relatedArticles',
                'faqs',
                'technologies',
                'locationName',
                'locationShort',
                'estimatedArrival',
                'dispatchHub',
                'seo',
                'heroHeadline',
                'heroSubtitle',
                'valueProps',
                'areaTechnicalIntro',
                'heroImage'
            ))->render();
        });

        return response($html);
    }

    /**
     * Resolve Meta Title for City Hub (strictly <= 60 characters).
     * Prefers valid custom DB meta_title when within safe SERP length.
     */
    protected function resolveCityMetaTitle(City $city): string
    {
        $custom = trim(strip_tags((string) ($city->meta_title ?? '')));
        if ($custom !== '' && mb_strlen($custom) >= 20 && mb_strlen($custom) <= 60) {
            return $custom;
        }

        return $this->buildShortMetaTitle($city->name);
    }

    /**
     * Resolve Meta Title for District Hub (strictly <= 60 characters).
     * Prefers valid custom DB meta_title when within safe SERP length.
     */
    protected function resolveDistrictMetaTitle(District $district, City $city): string
    {
        $custom = trim(strip_tags((string) ($district->meta_title ?? '')));
        if ($custom !== '' && mb_strlen($custom) >= 20 && mb_strlen($custom) <= 60) {
            return $custom;
        }

        return $this->buildShortMetaTitle($district->name);
    }

    /**
     * Build CTR-optimized location Meta Title guaranteed <= 60 characters.
     */
    protected function buildShortMetaTitle(string $locationName): string
    {
        $locationName = trim($locationName);
        $candidates = [
            "Jasa Saluran Mampet {$locationName} Tanpa Bongkar | Rootera",
            "Saluran Mampet {$locationName} Tanpa Bongkar | Rootera",
            "Saluran Mampet {$locationName} 24 Jam | Rootera",
            "Saluran Mampet {$locationName} | Rootera",
        ];

        foreach ($candidates as $candidate) {
            if (mb_strlen($candidate) <= 60) {
                return $candidate;
            }
        }

        return mb_strimwidth("Saluran Mampet {$locationName} | Rootera", 0, 60, '');
    }

    /**
     * Resolve Meta Description for City Hub (strictly 130–158 characters).
     */
    protected function resolveCityMetaDescription(City $city): string
    {
        $custom = trim(strip_tags((string) ($city->meta_description ?? '')));
        if ($custom !== '' && mb_strlen($custom) >= 130 && mb_strlen($custom) <= 158) {
            return $custom;
        }

        return $this->buildMetaDescription($city->name, null);
    }

    /**
     * Resolve Meta Description for District Hub (strictly 130–158 characters).
     */
    protected function resolveDistrictMetaDescription(District $district, City $city): string
    {
        $custom = trim(strip_tags((string) ($district->meta_description ?? '')));
        if ($custom !== '' && mb_strlen($custom) >= 130 && mb_strlen($custom) <= 158) {
            return $custom;
        }

        return $this->buildMetaDescription($district->name, $city->name);
    }

    /**
     * Build CTR-strong, guardrail-compliant Meta Description guaranteed 130–158 characters.
     * Avoids sedot WC/septic claims, CCTV warranty claims, and nominal prices.
     */
    protected function buildMetaDescription(string $primaryLocation, ?string $parentCity = null): string
    {
        $loc = $parentCity ? "{$primaryLocation}, {$parentCity}" : $primaryLocation;

        $candidates = [
            "Jasa saluran & pipa mampet {$loc} tanpa bongkar keramik. Atasi wastafel, grease trap, WC & drainase pakai mesin spiral 24 jam. Hubungi kami!",
            "Saluran & pipa mampet {$loc} tanpa bongkar keramik. Atasi wastafel, grease trap & drainase dengan mesin spiral/hydro-jetting 24 jam. Chat WA!",
            "Saluran & pipa mampet di {$loc} tanpa bongkar lantai. Penanganan wastafel, grease trap & drainase mesin spiral 24 jam. Respon cepat!",
            "Jasa saluran mampet {$loc} tanpa bongkar lantai. Penanganan pipa, wastafel & grease trap mesin spiral/hydro-jetting 24 jam.",
            "Saluran mampet {$loc} tanpa bongkar. Pipa, wastafel & grease trap ditangani mesin spiral 24 jam. Respon cepat!",
        ];

        foreach ($candidates as $candidate) {
            $len = mb_strlen($candidate);
            if ($len >= 130 && $len <= 158) {
                return $candidate;
            }
        }

        // If the primary candidate is too short, append a natural CTA phrase.
        $base = "Jasa saluran & pipa mampet di {$loc} tanpa bongkar keramik. Atasi wastafel, grease trap, WC & drainase pakai mesin spiral & hydro-jetting 24 jam.";
        if (mb_strlen($base) < 130) {
            $base .= ' Hubungi tim Rootera sekarang!';
        }
        if (mb_strlen($base) > 158) {
            $base = mb_strimwidth($base, 0, 155, '...');
        }

        return $base;
    }
}

