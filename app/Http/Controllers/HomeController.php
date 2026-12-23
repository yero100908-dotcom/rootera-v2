<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ServiceArea;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Technology;
use App\Models\ServiceSector;
use App\Models\Partner;
use App\Models\GalleryPhoto;
use App\Models\Gallery;
use App\Models\City;
use App\Models\Province;

use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $html = Cache::remember('home_page_html_v7', 86400, function () {
            $serviceCategories = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $serviceAreas = ServiceArea::where('is_active', true)
                ->orderBy('sort_order')
                ->take(6)
                ->get();

            $cities = City::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $areaProvinces = Province::where('is_active', true)
                ->withCount(['cities' => function ($q) {
                    $q->where('is_active', true);
                }])
                ->with(['cities' => function ($q) {
                    $q->where('is_active', true)
                        ->select('id', 'province_id', 'name', 'type', 'slug')
                        ->orderBy('sort_order')
                        ->orderBy('name');
                }])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $latestArticles = Article::published()
                ->where(function($q) {
                    $q->where('post_type', 'video_guide')
                      ->orWhereNotNull('youtube_video_id');
                })
                ->orderBy('published_at', 'desc')
                ->take(4)
                ->get();

            if ($latestArticles->count() < 4) {
                $existingIds = $latestArticles->pluck('id')->toArray();
                $needed = 4 - $latestArticles->count();
                $additionalArticles = Article::published()
                    ->whereNotIn('id', $existingIds)
                    ->orderBy('published_at', 'desc')
                    ->take($needed)
                    ->get();
                $latestArticles = $latestArticles->concat($additionalArticles);
            }

            $faqs = Faq::where('is_active', true)
                ->where('is_featured_home', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get();

            if ($faqs->isEmpty()) {
                $faqs = Faq::where('is_active', true)->orderBy('sort_order')->take(4)->get();
            }

            $technologies = Technology::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $serviceSectors = ServiceSector::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $partners = Partner::all();

            $hybridGalleries = Gallery::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->take(6)
                ->get();

            $galleryPhotos = GalleryPhoto::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('created_at', 'desc')
                ->take(8)
                ->get();

            $seo = [
                'title'       => 'Rootera Plumbing — Jasa Saluran Pipa Mampet Pulau Jawa, Lampung & Palembang 24 Jam',
                'description' => 'Spesialis jasa saluran pipa mampet & tukang perbaikan drainase tersumbat tanpa bongkar di seluruh Pulau Jawa (Jabodetabek, Jabar, Jateng, DIY, Jatim), Lampung, & Palembang (Sumsel). Hubungi WA 24 jam!',
                'canonical'   => url('/'),
                'og_image'    => secure_url('images/og/rootera-default.jpg'),
            ];

            return view('pages.home', compact(
                'serviceCategories',
                'serviceAreas',
                'cities',
                'areaProvinces',
                'latestArticles',
                'faqs',
                'technologies',
                'serviceSectors',
                'partners',
                'hybridGalleries',
                'galleryPhotos',
                'seo'
            ))->render();
        });

        return response($html);
    }

    public function termsOfService()
    {
        $seo = [
            'title'       => 'Terms of Service & Ketentuan Layanan — Rootera Plumbing',
            'description' => 'Ketentuan operasional, booking, penetapan harga, garansi, & regulasi pembatalan order jasa pelancaran pipa mampet Rootera Plumbing (J&J Group).',
            'canonical'   => url('/terms-of-service'),
            'og_image'    => secure_url('images/og/rootera-default.jpg'),
        ];

        return view('pages.terms-of-service', compact('seo'));
    }

    public function privacyPolicy()
    {
        $seo = [
            'title'       => 'Privacy Policy & Kebijakan Privasi Data — Rootera Plumbing',
            'description' => 'Kebijakan perlindungan data pribadi & privasi pelanggan Rootera Plumbing sesuai UU PDP Indonesia (UU No. 27/2022) & standar kerahasiaan data.',
            'canonical'   => url('/privacy-policy'),
            'og_image'    => secure_url('images/og/rootera-default.jpg'),
        ];

        return view('pages.privacy-policy', compact('seo'));
    }
}
