<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\City;
use App\Models\Province;
use App\Models\ServiceCategory;
use App\Models\ResidentialCluster;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgrammaticSeoController;
use App\Http\Controllers\AreaServiceController;
use App\Http\Controllers\ClusterSeoController;
use Exception;

class WarmupCacheCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seo:warmup-cache {--limit=600 : Maximum number of URLs to warmup in one run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Pre-render and cache programmatic landing pages prioritized by business region (Homepage/Hub -> DKI Jakarta -> Bodetabek -> Java -> Rest)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $limit = max(1, (int) $this->option('limit'));
        $this->info("🔥 Memulai Cache Warmup Prioritas (Limit: {$limit})...");

        $aliasSlugs = [
            'tangerang-kota', 'kab-tangerang', 'cikarang', 'karawang',
            'sleman', 'sidoarjo', 'gresik', 'solo',
        ];

        $pipeServices = [
            'pipa-mampet', 'saluran-mampet', 'jasa-pipa-mampet', 'pelancar-pipa', 'jasa-saluran-mampet',
            'wastafel-mampet', 'kamar-mandi-mampet', 'wc-toilet-mampet', 'got-saluran-pembuangan',
            'inspeksi-pipa-kamera', 'pipa-industri-pabrik',
        ];

        $bodetabekSlugs = [
            'bogor', 'kabupaten-bogor', 'depok', 'tangerang', 'tangerang-selatan',
            'kabupaten-tangerang', 'bekasi', 'kabupaten-bekasi',
        ];

        $majorJavaSlugs = [
            'bandung', 'semarang', 'yogyakarta', 'surabaya', 'surakarta',
            'malang', 'cirebon', 'sidoarjo', 'kabupaten-sidoarjo', 'kabupaten-sleman',
        ];

        $javaProvinces = ['dki-jakarta', 'banten', 'jawa-barat', 'jawa-tengah', 'di-yogyakarta', 'jawa-timur'];

        $categories = ServiceCategory::where('is_active', true)
            ->whereNotIn('slug', $pipeServices)
            ->orderBy('sort_order')
            ->get();

        $provinces = Province::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'slug']);

        $allCities = City::where('is_active', true)
            ->whereNotIn('slug', $aliasSlugs)
            ->with([
                'province:id,slug',
                'districts' => fn ($q) => $q->where('is_active', true)->where('is_indexable', true)->orderBy('sort_order')->orderBy('name'),
            ])
            ->get();

        // Partition cities by strategic battle priority
        $dkiCities = $allCities->filter(fn ($c) => ($c->province?->slug === 'dki-jakarta') || str_starts_with($c->slug, 'jakarta-'))->values();
        $bodetabekCities = $allCities->filter(fn ($c) => !$dkiCities->contains('id', $c->id) && in_array($c->slug, $bodetabekSlugs, true))->values();
        $majorJavaCities = $allCities->filter(fn ($c) => !$dkiCities->contains('id', $c->id) && !$bodetabekCities->contains('id', $c->id) && in_array($c->slug, $majorJavaSlugs, true))->values();
        $otherJavaCities = $allCities->filter(fn ($c) => !$dkiCities->contains('id', $c->id) && !$bodetabekCities->contains('id', $c->id) && !$majorJavaCities->contains('id', $c->id) && in_array($c->province?->slug, $javaProvinces, true))->values();
        $nonJavaCities = $allCities->filter(fn ($c) => !in_array($c->province?->slug, $javaProvinces, true))->values();

        $orderedCities = $dkiCities
            ->concat($bodetabekCities)
            ->concat($majorJavaCities)
            ->concat($otherJavaCities)
            ->concat($nonJavaCities);

        $clusters = class_exists(ResidentialCluster::class)
            ? ResidentialCluster::indexable()->take(100)->get()
            : collect();

        $homeController    = app(HomeController::class);
        $areaController    = app(AreaServiceController::class);
        $progController    = app(ProgrammaticSeoController::class);
        $clusterController = app(ClusterSeoController::class);

        $totalProcessed = 0;
        $successCount   = 0;
        $failCount      = 0;

        $bar = $this->output->createProgressBar($limit);
        $bar->start();

        $run = function (callable $fn) use (&$totalProcessed, &$successCount, &$failCount, $limit, $bar): bool {
            if ($totalProcessed >= $limit) {
                return false;
            }
            $totalProcessed++;
            try {
                $fn();
                $successCount++;
            } catch (Exception $e) {
                $failCount++;
            }
            $bar->advance();
            return true;
        };

        // 1. Homepage, Master Directory, & Province Hubs
        $run(fn () => $homeController->index());
        $run(fn () => $areaController->indexDirectory());
        foreach ($provinces as $province) {
            if (!$run(fn () => $areaController->showRegion($province->slug))) {
                break;
            }
        }

        // 2. DKI Jakarta (Cities + All Indexable Districts)
        foreach ($dkiCities as $city) {
            if (!$run(fn () => $areaController->showCity($city->slug))) {
                break;
            }
            foreach ($city->districts as $district) {
                if (!$run(fn () => $areaController->showDistrict($city->slug, $district->slug))) {
                    break 2;
                }
            }
        }

        // 3. Bodetabek (Cities + All Indexable Districts)
        foreach ($bodetabekCities as $city) {
            if (!$run(fn () => $areaController->showCity($city->slug))) {
                break;
            }
            foreach ($city->districts as $district) {
                if (!$run(fn () => $areaController->showDistrict($city->slug, $district->slug))) {
                    break 2;
                }
            }
        }

        // 4. Major Java Cities (City Hubs + Districts)
        foreach ($majorJavaCities as $city) {
            if (!$run(fn () => $areaController->showCity($city->slug))) {
                break;
            }
            foreach ($city->districts as $district) {
                if (!$run(fn () => $areaController->showDistrict($city->slug, $district->slug))) {
                    break 2;
                }
            }
        }

        // 5. Remaining City Hubs (Java then outside Java)
        foreach ($otherJavaCities->concat($nonJavaCities) as $city) {
            if (!$run(fn () => $areaController->showCity($city->slug))) {
                break;
            }
        }

        // 6. Residential Clusters (Jabodetabek pilot)
        foreach ($clusters as $cluster) {
            if (!$run(fn () => $clusterController->show($cluster->slug))) {
                break;
            }
            foreach ($categories->take(2) as $category) {
                if (!$run(fn () => $clusterController->service($cluster->slug, $category->slug))) {
                    break 2;
                }
            }
        }

        // 7. Remaining Districts & Non-Pipe Service × City
        foreach ($otherJavaCities->concat($nonJavaCities) as $city) {
            foreach ($city->districts as $district) {
                if (!$run(fn () => $areaController->showDistrict($city->slug, $district->slug))) {
                    break 2;
                }
            }
        }

        foreach ($categories as $category) {
            foreach ($orderedCities as $city) {
                if (!$run(fn () => $progController->showService($category->slug, $city->slug))) {
                    break 2;
                }
            }
        }

        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ Cache Warmup Prioritas Selesai!");
        $this->info("📊 Berhasil Dipanaskan: {$successCount}/{$totalProcessed} Halaman (Gagal: {$failCount})");

        return Command::SUCCESS;
    }
}
