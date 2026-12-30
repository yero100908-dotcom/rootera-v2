<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\District;
use App\Models\Gallery;
use App\Models\ServiceCategory;
use App\Models\Article;
use App\Services\MediaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProblemHubController extends Controller
{
    public function show(string $problemSlug, ?string $citySlug = null)
    {
        if ($citySlug !== null && trim($citySlug) !== '') {
            $aliasMap = [
                'tangerang-kota' => 'tangerang',
                'kab-tangerang'  => 'kabupaten-tangerang',
                'cikarang'       => 'kabupaten-bekasi',
                'karawang'       => 'kabupaten-karawang',
                'sleman'         => 'kabupaten-sleman',
                'sidoarjo'       => 'kabupaten-sidoarjo',
                'gresik'         => 'surabaya',
                'solo'           => 'surakarta',
            ];
            $normalizedCitySlug = $aliasMap[strtolower(trim($citySlug))] ?? strtolower(trim($citySlug));

            return redirect(url('/jasa-saluran-mampet/' . $normalizedCitySlug), 301);
        }

        $cacheKey = "problem_hub_v5_{$problemSlug}_all";

        $html = Cache::remember($cacheKey, 86400, function () use ($problemSlug, $citySlug) {
            $problems = [
                'wastafel-mampet-berlemak' => [
                    'name' => 'Wastafel & Sink Dapur Mampet Berlemak',
                    'category_slug' => 'wastafel-mampet',
                    'description' => 'Solusi cepat pelancaran leher angsa wastafel dapur & bak cuci piring berlemak membeku tanpa bongkar.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
                'floor-drain-kamar-mandi-menggenang' => [
                    'name' => 'Floor Drain Kamar Mandi Menggenang',
                    'category_slug' => 'kamar-mandi-mampet',
                    'description' => 'Pembersihan rontokan rambut, kerak sabun, dan kapur pada saringan floor drain kamar mandi.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
                'kloset-wc-meluap' => [
                    'name' => 'Kloset & WC Toilet Mampet Meluap',
                    'category_slug' => 'wc-toilet-mampet',
                    'description' => 'Pelancaran leher angsa WC meluap & evakuasi benda asing dari kloset duduk/jongkok secara higienis.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
                'got-saluran-pembuangan-tersumbat' => [
                    'name' => 'Got & Saluran Pembuangan Utama Tersumbat',
                    'category_slug' => 'got-saluran-pembuangan',
                    'description' => 'Pembersihan talang air hujan, got perumahan, dan pengurasan sedimen lumpur bak kontrol.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
                'inspeksi-pipa-kamera-cctv' => [
                    'name' => 'Inspeksi Kamera CCTV & Deteksi Pipa Pecah',
                    'category_slug' => 'inspeksi-pipa-kamera',
                    'description' => 'Deteksi visual lokasi titik pipa pecah/bocor tersembunyi di dalam lantai atau dinding beton.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
                'pipa-industri-pabrik-tersumbat' => [
                    'name' => 'Pipa Komersial Pabrik, Restoran & Gedung',
                    'category_slug' => 'pipa-industri-pabrik',
                    'description' => 'Hydro-jetting tekanan tinggi & kontrak preventive maintenance pipa berkala untuk B2B.',
                    'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                    'price_corporate' => 'Konsultasi via WhatsApp',
                ],
            ];

            $isPredefinedProblem = isset($problems[$problemSlug]);

            $city = null;
            if ($citySlug) {
                $city = City::where('slug', $citySlug)
                    ->where('is_active', true)
                    ->with(['province', 'districts'])
                    ->first();
            }

            // Detect if $problemSlug contains a district name
            $matchedDistrict = null;
            $rawProblemTitle = Str::title(str_replace('-', ' ', $problemSlug));

            if ($city && $city->districts) {
                foreach ($city->districts as $d) {
                    $dSlug = Str::slug($d->name);
                    if (Str::endsWith(strtolower($problemSlug), '-' . $dSlug) || strtolower($problemSlug) === $dSlug) {
                        $matchedDistrict = $d;
                        break;
                    }
                }
            }

            if (!$matchedDistrict) {
                $districts = District::all();
                foreach ($districts as $d) {
                    $dSlug = Str::slug($d->name);
                    if (Str::endsWith(strtolower($problemSlug), '-' . $dSlug)) {
                        $matchedDistrict = $d;
                        if (!$city && $d->city_id) {
                            $city = City::where('id', $d->city_id)->with(['province', 'districts'])->first();
                        }
                        break;
                    }
                }
            }

            // Sanitize title & location extraction
            $cleanName = $isPredefinedProblem ? $problems[$problemSlug]['name'] : $rawProblemTitle;
            $districtName = $matchedDistrict ? $matchedDistrict->name : null;

            if ($matchedDistrict) {
                $cleanName = preg_replace('/\b' . preg_quote($matchedDistrict->name, '/') . '\b/i', '', $cleanName);
            }
            if ($city) {
                $cleanName = preg_replace('/\b' . preg_quote($city->name, '/') . '\b/i', '', $cleanName);
                $cleanName = preg_replace('/\b' . preg_quote($city->type, '/') . '\b/i', '', $cleanName);
            }

            $cleanName = preg_replace('/^(solusi|jasa|pelancar|tukang|service)\s+/i', '', trim($cleanName));
            $cleanName = trim(preg_replace('/\s+/', ' ', $cleanName));

            if (empty($cleanName)) {
                $sanitizedTitle = 'Jasa Pipa Mampet';
            } else {
                $sanitizedTitle = 'Jasa ' . Str::title($cleanName);
            }

            $problemInfo = $isPredefinedProblem ? $problems[$problemSlug] : [
                'name' => $sanitizedTitle,
                'category_slug' => 'pipa-mampet',
                'description' => 'Solusi pelancaran pipa mampet profesional 24 jam tanpa merusak struktur bangunan.',
                'price_home' => 'Konsultasi & Estimasi via WhatsApp',
                'price_corporate' => 'Konsultasi via WhatsApp',
            ];

            $problemInfo['name'] = $sanitizedTitle;

            $category = ServiceCategory::where('slug', $problemInfo['category_slug'])
                ->with(['services' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                }])
                ->first();

            // Neighbor / Sibling Districts
            $neighborDistricts = collect();
            if ($city && $city->districts) {
                if ($matchedDistrict) {
                    $neighborDistricts = $city->districts->where('id', '!=', $matchedDistrict->id)->take(12);
                } else {
                    $neighborDistricts = $city->districts->take(12);
                }
            }

            $isSumselArea = $city && (
                in_array($city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
                || ($city->province && str_contains(strtolower($city->province->slug ?? ''), 'sumatera-selatan'))
            );
            $problemHaystack = strtolower($problemSlug . ' ' . $sanitizedTitle . ' ' . ($problemInfo['category_slug'] ?? ''));
            $isCctvProblem  = str_contains($problemHaystack, 'cctv') || str_contains($problemHaystack, 'kamera') || str_contains($problemHaystack, 'inspeksi');

            if ($isSumselArea && $isCctvProblem) {
                abort(404);
            }

            // Data Enrichment: 8 Gallery Items, 3 Articles, Toolkit Images
            $galleries = Gallery::where('is_active', true)->latest()->take(12)->get();
            if ($isSumselArea) {
                $galleries = $galleries->reject(function ($g) {
                    $h = strtolower(($g->title ?? '') . ' ' . ($g->category_label ?? '') . ' ' . ($g->slug ?? ''));
                    return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
                });
            }
            $galleries = $galleries->take(8)->values();

            $relatedArticles = Article::published()->latest('published_at')->take(3)->get();
            
            $mediaService = app(MediaService::class);
            $toolkitImages = $mediaService->getToolkitImages();

            $allCities = City::where('is_active', true)
                ->with('province')
                ->orderBy('sort_order')
                ->get();

            $allCategories = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($isSumselArea) {
                $allCategories = $allCategories->reject(function ($cat) {
                    $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
                    return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
                })->values();
            }

            $locationLabel = $matchedDistrict 
                ? "{$matchedDistrict->name}, {$city->full_name}" 
                : ($city ? $city->full_name : 'Jabodetabek & Indonesia');

            $title = "Solusi {$sanitizedTitle} Terdekat di {$locationLabel} - Rootera";
            $metaDescription = $isCctvProblem
                ? "Solusi {$sanitizedTitle} di {$locationLabel}. Pemeriksaan visual lorong pipa HD tanpa bongkar ubin oleh teknisi bersertifikat Rootera (PT Jawa Jaya Group). Hubungi 24 Jam!"
                : "Solusi {$sanitizedTitle} di {$locationLabel}. Penanganan tuntas tanpa bongkar ubin dengan garansi pelancaran oleh teknisi Rootera (PT Jawa Jaya Group). Hubungi 24 Jam!";
            $canonical = $city 
                ? url('/jasa-saluran-mampet/' . $city->slug)
                : url('/solusi/' . $problemSlug);

            $seo = [
                'title'        => $title,
                'description'  => $metaDescription,
                'canonical'    => $canonical,
                'og_image'     => asset('images/JnJ.webp'),
                'is_indexable' => $isPredefinedProblem,
            ];

            return view('pages.problem-hub', compact(
                'problemSlug',
                'problemInfo',
                'sanitizedTitle',
                'districtName',
                'category',
                'city',
                'matchedDistrict',
                'neighborDistricts',
                'allCities',
                'allCategories',
                'galleries',
                'relatedArticles',
                'toolkitImages',
                'locationLabel',
                'title',
                'metaDescription',
                'canonical',
                'seo'
            ))->render();
        });

        return response($html);
    }
}
