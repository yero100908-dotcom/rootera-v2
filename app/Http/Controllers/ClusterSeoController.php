<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ResidentialCluster;
use App\Models\ServiceCategory;
use App\Models\Faq;
use App\Models\ProjectGallery;
use App\Services\Seo\SchemaGeneratorService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * ClusterSeoController
 *
 * Handles public-facing hyper-local pSEO pages for elite residential clusters.
 *
 * Routes:
 *   GET /area-perumahan/{clusterSlug}                 → show()
 *   GET /area-perumahan/{clusterSlug}/{categorySlug}  → service()
 */
class ClusterSeoController extends Controller
{
    public function __construct(
        private readonly SchemaGeneratorService $schemaGenerator,
        private readonly \App\Services\SpintaxService $spintaxService
    ) {}

    /* ─────────────────────────────────────────────────────────────────
     | CLUSTER LANDING — /area-perumahan/{clusterSlug}
     | ─────────────────────────────────────────────────────────────── */

    public function show(string $clusterSlug): Response
    {
        $cacheKey = "cluster_show_v3_{$clusterSlug}";

        $html = Cache::remember($cacheKey, 3600, function () use ($clusterSlug): string {
            /** @var ResidentialCluster $cluster */
            $cluster = ResidentialCluster::with([
                'city.province',
                'district',
                'districts',
                'projectGalleries' => fn ($q) => $q->where('is_active', true)->latest()->take(6),
            ])
                ->where('slug', $clusterSlug)
                ->where('is_active', true)
                ->firstOrFail();

            // Enforce noindex gate — 404 so Googlebot never caches thin stubs
            if (! $cluster->is_indexable) {
                abort(404);
            }

            $canonicalUrl = url("/area-perumahan/{$clusterSlug}");

            // ── Service categories for cross-sell grid ───────────────
            $isSumselCluster = $cluster->city && (
                in_array($cluster->city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
                || ($cluster->city->province && str_contains(strtolower($cluster->city->province->slug ?? ''), 'sumatera-selatan'))
            );

            $categories = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug', 'icon', 'description']);

            if ($isSumselCluster) {
                $categories = $categories->reject(function ($cat) {
                    $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
                    return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
                })->values();
            }

            // ── Localised FAQs: cluster-specific + generic fallback ──
            $faqs = Faq::where('is_active', true)
                ->where(function ($q) use ($cluster) {
                    $q->whereRaw("LOWER(question) LIKE ?", ['%' . strtolower($cluster->short_name ?? $cluster->name) . '%'])
                      ->orWhere('faq_category_id', null);
                })
                ->orderByDesc('is_featured_home')
                ->take(6)
                ->get(['question', 'answer']);

            // Ensure we always have at least 3 FAQs
            if ($faqs->count() < 3) {
                $extra = Faq::where('is_active', true)
                    ->whereNotIn('id', $faqs->pluck('id'))
                    ->take(3 - $faqs->count())
                    ->get(['question', 'answer']);
                $faqs = $faqs->merge($extra);
            }

            // ── JSON-LD schemas ───────────────────────────────────────
            $faqArr = $faqs->map(fn ($f) => [
                'question' => $f->question,
                'answer'   => strip_tags($f->answer),
            ])->toArray();

            $schemas = [
                $this->schemaGenerator->getLocalBusinessSchema($cluster->city),
                $this->schemaGenerator->getFaqSchema($faqArr),
            ];

            $metaTitle = $this->resolveClusterMetaTitle($cluster);
            $metaDescription = $cluster->meta_description
                ?? "Jasa saluran & pipa mampet khusus perumahan {$cluster->name} tanpa bongkar keramik. Teknisi siaga 24 jam, metode mesin spiral & hydro-jetting.";

            $seo = [
                'title'        => $metaTitle,
                'description'  => $metaDescription,
                'canonical'    => $canonicalUrl,
                'is_indexable' => true,
            ];

            return view('pages.cluster-landing', compact(
                'cluster',
                'categories',
                'faqs',
                'schemas',
                'canonicalUrl',
                'metaTitle',
                'metaDescription',
                'seo',
            ))->render();
        });

        return response($html);
    }

    /* ─────────────────────────────────────────────────────────────────
     | CLUSTER × SERVICE — /area-perumahan/{clusterSlug}/{categorySlug}
     | ─────────────────────────────────────────────────────────────── */

    public function service(string $clusterSlug, string $categorySlug): Response
    {
        $cacheKey = "cluster_service_v4_{$clusterSlug}_{$categorySlug}";

        $html = Cache::remember($cacheKey, 3600, function () use ($clusterSlug, $categorySlug): string {
            $cluster = ResidentialCluster::with(['city.province', 'district'])
                ->where('slug', $clusterSlug)
                ->where('is_active', true)
                ->firstOrFail();

            if (! $cluster->is_indexable) {
                abort(404);
            }

            $category = ServiceCategory::where('slug', $categorySlug)
                ->where('is_active', true)
                ->firstOrFail();

            $catHaystack     = strtolower(($category->slug ?? '') . ' ' . ($category->name ?? ''));
            $isCctv          = str_contains($catHaystack, 'cctv') || str_contains($catHaystack, 'kamera') || str_contains($catHaystack, 'inspeksi');
            $isSumselCluster = $cluster->city && (
                in_array($cluster->city->slug ?? '', ['palembang', 'banyuasin', 'ogan-ilir'], true)
                || ($cluster->city->province && str_contains(strtolower($cluster->city->province->slug ?? ''), 'sumatera-selatan'))
            );

            if ($isSumselCluster && $isCctv) {
                abort(404);
            }

            $canonicalUrl = url("/area-perumahan/{$clusterSlug}/{$categorySlug}");

            // ── Project galleries for this category+city combo ────────
            $projectShowcases = ProjectGallery::with(['city', 'district', 'serviceCategory'])
                ->where('is_active', true)
                ->where(function ($q) use ($cluster, $category) {
                    $q->where('residential_cluster_id', $cluster->id)
                      ->orWhere(function ($q2) use ($cluster, $category) {
                          $q2->where('city_id', $cluster->city_id)
                             ->where('service_category_id', $category->id);
                      });
                })
                ->latest()
                ->take(4)
                ->get();

            // ── All categories for sidebar nav ────────────────────────
            $allCategories = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug', 'icon']);

            if ($isSumselCluster) {
                $allCategories = $allCategories->reject(function ($cat) {
                    $h = strtolower(($cat->slug ?? '') . ' ' . ($cat->name ?? ''));
                    return str_contains($h, 'cctv') || str_contains($h, 'kamera') || str_contains($h, 'inspeksi');
                })->values();
            }

            // ── FAQs (with fallback if LIKE yields < 3 results) ───────
            $faqs = Faq::where('is_active', true)
                ->where(function ($q) use ($cluster, $category) {
                    $q->whereRaw("LOWER(question) LIKE ?", ['%' . strtolower($category->name) . '%'])
                      ->orWhereRaw("LOWER(question) LIKE ?", ['%' . strtolower($cluster->short_name ?? $cluster->name) . '%']);
                })
                ->when($isCctv, fn ($q) => $q->whereRaw('LOWER(question) NOT LIKE ?', ['%garansi%'])->whereRaw('LOWER(answer) NOT LIKE ?', ['%garansi%']))
                ->orderByDesc('is_featured_home')
                ->take(5)
                ->get(['id', 'question', 'answer']);

            if ($faqs->count() < 3) {
                $extra = Faq::where('is_active', true)
                    ->whereNotIn('id', $faqs->pluck('id'))
                    ->when($isCctv, fn ($q) => $q->whereRaw('LOWER(question) NOT LIKE ?', ['%garansi%'])->whereRaw('LOWER(answer) NOT LIKE ?', ['%garansi%']))
                    ->orderByDesc('is_featured_home')
                    ->take(3 - $faqs->count())
                    ->get(['id', 'question', 'answer']);
                $faqs = $faqs->merge($extra);
            }

            // ── JSON-LD schemas ───────────────────────────────────────
            $faqArr = $faqs->map(fn ($f) => [
                'question' => $f->question,
                'answer'   => strip_tags($f->answer),
            ])->toArray();

            $localBusinessSchema = $this->schemaGenerator->getLocalBusinessSchema($cluster->city);
            if ($isCctv && isset($localBusinessSchema['description'])) {
                $localBusinessSchema['description'] = 'Layanan inspeksi kamera CCTV pipa dan diagnostik saluran tanpa bongkar di ' . ($cluster->city->name ?? 'Indonesia') . ' dan sekitarnya.';
            }

            $schemas = [
                $localBusinessSchema,
                $this->schemaGenerator->getServiceSchema($category, $cluster->city),
                $this->schemaGenerator->getFaqSchema($faqArr),
            ];

            $copyAliases = Cache::remember("cat_copy_alias_list_{$category->id}", 3600, function () use ($category) {
                return \App\Models\ServiceAlias::active()
                    ->copyOnly()
                    ->where('service_category_id', $category->id)
                    ->pluck('keyword')
                    ->take(6)
                    ->all();
            });

            $seedKey = "cluster_svc_{$cluster->id}_{$category->id}";
            $heroHeadline = $this->spintaxService->generateHeroHeadline($category->name, $cluster->name, $seedKey, $category->id);
            $heroSubtitle = $this->spintaxService->generateHeroSubtitle($category->name, $cluster->name, $cluster->estimated_arrival ?? '20–40 menit', $seedKey, $category->id);

            $metaTitle       = "{$category->name} Perumahan {$cluster->name} | Rootera";
            if (mb_strlen($metaTitle) > 60) {
                $shortCluster = $cluster->short_name ?: $cluster->name;
                $metaTitle = "{$category->name} {$shortCluster} | Rootera";
            }
            if (mb_strlen($metaTitle) > 60) {
                $metaTitle = mb_strimwidth($metaTitle, 0, 60, '');
            }
            $waDisplay = config('rootera.telephone', '+6281385404000');
            $metaDescription = $isCctv
                ? "Layanan {$category->name} di perumahan {$cluster->name}. Pemeriksaan visual pipa kamera HD tanpa bongkar, estimasi terbuka. {$waDisplay}."
                : "Jasa {$category->name} profesional di perumahan {$cluster->name}. Teknisi berpengalaman, estimasi jelas di awal, garansi pekerjaan. {$waDisplay}.";

            // Thin cluster × service intersections are kept 200 OK for UX but set noindex, follow
            // so link equity consolidates on the parent cluster & district pages.
            $seo = [
                'title'        => $metaTitle,
                'description'  => $metaDescription,
                'canonical'    => $canonicalUrl,
                'is_indexable' => false,
            ];

            return view('pages.cluster-service', compact(
                'cluster',
                'category',
                'projectShowcases',
                'allCategories',
                'faqs',
                'schemas',
                'canonicalUrl',
                'metaTitle',
                'metaDescription',
                'copyAliases',
                'heroHeadline',
                'heroSubtitle',
                'seo',
            ))->render();
        });

        return response($html);
    }

    /**
     * Resolve housing-complex-specific Meta Title (<= 60 characters)
     * to differentiate cluster intent from general district pages.
     */
    protected function resolveClusterMetaTitle(ResidentialCluster $cluster): string
    {
        $custom = trim(strip_tags((string) ($cluster->meta_title ?? '')));
        if ($custom !== '' && mb_strlen($custom) >= 20 && mb_strlen($custom) <= 60 && stripos($custom, 'perumahan') !== false) {
            return $custom;
        }

        $short = trim((string) ($cluster->short_name ?: $cluster->name));
        $candidates = [
            "Jasa Saluran Mampet Perumahan {$cluster->name} | Rootera",
            "Jasa Saluran Mampet Perumahan {$short} | Rootera",
            "Saluran Mampet Perumahan {$short} | Rootera",
            "Saluran Mampet {$short} | Rootera",
        ];

        foreach ($candidates as $candidate) {
            if (mb_strlen($candidate) <= 60) {
                return $candidate;
            }
        }

        return mb_strimwidth("Saluran Mampet {$short} | Rootera", 0, 60, '');
    }
}
