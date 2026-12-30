<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveRegionAndService
{
    public const CITY_CACHE_PREFIX = 'middleware_city_active_';
    public const PROVINCE_CACHE_PREFIX = 'middleware_province_active_';

    /**
     * Invalidate cached active status for a city slug.
     */
    public static function forgetCity(string $slug): void
    {
        Cache::forget(self::CITY_CACHE_PREFIX . $slug);
    }

    /**
     * Invalidate cached active status for a province slug.
     */
    public static function forgetProvince(string $slug): void
    {
        Cache::forget(self::PROVINCE_CACHE_PREFIX . $slug);
    }

    /**
     * Intercept incoming requests to enforce HTTP 410 Gone for:
     * 1. Permanently disabled "Cuci Toren" / "Kuras Toren" services.
     * 2. Non-target / inactive city & province location pages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uri = strtolower($request->getRequestUri());

        // 1. Check for Cuci/Kuras Toren Service URLs -> HTTP 410 Gone
        if (
            str_contains($uri, 'cuci-toren')
            || str_contains($uri, 'cuci_toren')
            || str_contains($uri, 'kuras-toren')
            || str_contains($uri, 'kuras_toren')
        ) {
            return response()->view('errors.410', [
                'title'   => 'Layanan Cuci / Kuras Toren Telah Dinonaktifkan Permanen',
                'message' => 'Layanan Cuci & Kuras Toren Air telah dihentikan secara permanen dari operasional Rootera Plumbing. Silakan manfaatkan layanan utama pelancaran saluran pipa mampet & drainase tanpa bongkar kami.',
            ], 410);
        }

        // 2. Check City Slug parameter if present in route (cached 6 hours)
        $citySlug = $request->route('citySlug') ?? $request->route('city');
        if (is_string($citySlug) && $citySlug !== '') {
            $cityStatus = Cache::remember(self::CITY_CACHE_PREFIX . $citySlug, 21600, function () use ($citySlug) {
                $city = City::where('slug', $citySlug)->first(['id', 'name', 'type', 'is_active']);
                if (! $city) {
                    return ['exists' => false, 'is_active' => true, 'full_name' => ''];
                }
                return [
                    'exists'    => true,
                    'is_active' => (bool) $city->is_active,
                    'full_name' => $city->full_name,
                ];
            });

            if ($cityStatus['exists'] && ! $cityStatus['is_active']) {
                return response()->view('errors.410', [
                    'title'   => 'Wilayah Operasional Tidak Aktif',
                    'message' => "Halaman wilayah {$cityStatus['full_name']} telah dinonaktifkan secara permanen. Operasional aktif Rootera Plumbing berfokus di 6 provinsi Pulau Jawa (Jabodetabek, Jawa Barat, Jawa Tengah, D.I. Yogyakarta, Jawa Timur, Banten), Lampung, dan Palembang Raya.",
                ], 410);
            }
        }

        // 3. Check Region / Province Slug parameter if present in route (cached 6 hours)
        $regionSlug = $request->route('regionSlug') ?? $request->route('region');
        if (is_string($regionSlug) && $regionSlug !== '') {
            $provStatus = Cache::remember(self::PROVINCE_CACHE_PREFIX . $regionSlug, 21600, function () use ($regionSlug) {
                $province = Province::where('slug', $regionSlug)->first(['id', 'name', 'is_active']);
                if (! $province) {
                    return ['exists' => false, 'is_active' => true, 'name' => ''];
                }
                return [
                    'exists'    => true,
                    'is_active' => (bool) $province->is_active,
                    'name'      => $province->name,
                ];
            });

            if ($provStatus['exists'] && ! $provStatus['is_active']) {
                return response()->view('errors.410', [
                    'title'   => 'Wilayah Provinsi Tidak Aktif',
                    'message' => "Halaman wilayah Provinsi {$provStatus['name']} telah dinonaktifkan secara permanen dari operasional Rootera Plumbing.",
                ], 410);
            }
        }

        return $next($request);
    }
}
