<?php

namespace App\Http\Controllers;

use App\Models\ServiceSector;
use App\Models\City;
use App\Models\ServiceCategory;
use App\Models\ProjectGallery;
use App\Models\Gallery;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CommercialSectorController extends Controller
{
    /**
     * Master Hub B2B Commercial Sectors (/layanan-b2b-komersial)
     */
    public function index()
    {
        $html = Cache::remember('b2b_sectors_index_v4', 86400, function () {
            $sectors = ServiceSector::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $allCategories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

            $showcases = ProjectGallery::where('is_active', true)
                ->where('client_type', 'Komersial B2B')
                ->orWhereNull('client_type')
                ->take(6)
                ->get();

            $seo = [
                'title'       => 'Layanan B2B & Kontrak Maintenance Pipa Komersial - Rootera (J&J Group)',
                'description' => 'Spesialis pemeliharaan pipa komersial, grease trap restoran, riser apartemen, limbah industri pabrik, & instansi bergaransi resmi PT/CV J&J Group dengan SLA 24 jam.',
                'canonical'   => url('/layanan-b2b-komersial'),
                'og_image'    => asset('images/JnJ.webp'),
            ];

            return view('pages.b2b.index', compact('sectors', 'allCategories', 'showcases', 'seo'))->render();
        });

        return response($html);
    }

    /**
     * Specific B2B Sector Landing Page (/sektor-plumbing/{sectorSlug})
     */
    public function showSector(string $sectorSlug)
    {
        $html = Cache::remember("b2b_sector_v5_{$sectorSlug}", 86400, function () use ($sectorSlug) {
            $sector = ServiceSector::where('slug', $sectorSlug)
                ->where('is_active', true)
                ->firstOrFail();

            $allSectors = ServiceSector::where('is_active', true)
                ->where('id', '!=', $sector->id)
                ->orderBy('sort_order')
                ->get();

            $allCities = City::where('is_active', true)
                ->with('province')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->take(35)
                ->get();

            $allCategories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

            $showcases = ProjectGallery::where('is_active', true)
                ->take(6)
                ->get();

            $galleries = Gallery::where('is_active', true)->latest('created_at')->take(8)->get();

            $relatedArticles = Article::published()
                ->latest('published_at')
                ->take(3)
                ->get();

            $faqs = Faq::where('is_active', true)->take(4)->get();

            $seo = [
                'title'       => "Jasa Plumbing {$sector->sector_name} - Kontrak B2B & Hydro-Jetting | Rootera",
                'description' => "Solusi profesional perbaikan & maintenance pipa {$sector->sector_name}. SLA respon cepat, hydro-jetting high pressure, tanpa bongkar & bergaransi resmi J&J Group.",
                'canonical'   => url("/sektor-plumbing/{$sector->slug}"),
                'og_image'    => $sector->image_url,
            ];

            return view('pages.b2b.sector-detail', compact(
                'sector',
                'allSectors',
                'allCities',
                'allCategories',
                'showcases',
                'galleries',
                'relatedArticles',
                'faqs',
                'seo'
            ))->render();
        });

        return response($html);
    }

    /**
     * Programmatic B2B Sector x City Landing Page (/sektor-plumbing/{sectorSlug}/{citySlug})
     */
    public function showSectorCity(string $sectorSlug, string $citySlug)
    {
        $cacheKey = "sector_city_v6_{$sectorSlug}_{$citySlug}";

        $html = Cache::remember($cacheKey, 86400, function () use ($sectorSlug, $citySlug) {
            $sector = ServiceSector::where('slug', $sectorSlug)
                ->where('is_active', true)
                ->firstOrFail();

            $city = City::where('slug', $citySlug)
                ->where('is_active', true)
                ->with(['province', 'districts'])
                ->firstOrFail();

            $siblingCities = City::where('province_id', $city->province_id)
                ->where('id', '!=', $city->id)
                ->where('is_active', true)
                ->take(8)
                ->get();

            $allCategories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

            $showcases = ProjectGallery::where('is_active', true)
                ->where(function ($q) use ($city) {
                    $q->where('city_id', $city->id)->orWhereNull('city_id');
                })
                ->take(6)
                ->get();

            $galleries = Gallery::where('is_active', true)->latest('created_at')->take(8)->get();

            $relatedArticles = Article::published()
                ->latest('published_at')
                ->take(3)
                ->get();

            $faqs = Faq::where('is_active', true)->take(4)->get();

            $tier1Slugs = config('seo.tier1_city_slugs', []);
            $isIndexable = in_array($city->slug, $tier1Slugs, true);

            $seo = [
                'title'        => $this->buildSectorCityTitle($sector->sector_name, $city->full_name),
                'description'  => $this->buildSectorCityDescription($sector->sector_name, $city->full_name),
                'canonical'    => url("/sektor-plumbing/{$sector->slug}/{$city->slug}"),
                'og_image'     => $sector->image_url,
                'is_indexable' => $isIndexable,
            ];

            return view('pages.b2b.sector-detail', compact(
                'sector',
                'city',
                'siblingCities',
                'allCategories',
                'showcases',
                'galleries',
                'relatedArticles',
                'faqs',
                'seo'
            ))->render();
        });

        return response($html);
    }

    protected function buildSectorCityTitle(string $sectorName, string $cityFullName): string
    {
        $shortSector = trim((string) preg_split('/[,&]/', $sectorName)[0]);
        $candidates = [
            "Plumbing B2B {$sectorName} {$cityFullName} | Rootera",
            "Plumbing B2B {$shortSector} {$cityFullName} | Rootera",
            "Plumbing {$shortSector} {$cityFullName} | Rootera",
            "Plumbing {$shortSector} | Rootera",
        ];

        foreach ($candidates as $candidate) {
            if (mb_strlen($candidate) <= 60) {
                return $candidate;
            }
        }

        return mb_strimwidth("Plumbing {$shortSector} {$cityFullName} | Rootera", 0, 60, '');
    }

    protected function buildSectorCityDescription(string $sectorName, string $cityFullName): string
    {
        $candidates = [
            "Jasa pelancaran saluran & maintenance B2B {$sectorName} di {$cityFullName} 24 jam. Hydro-jetting, tanpa bongkar & e-Faktur PPN. Hubungi kami!",
            "Plumbing & maintenance saluran {$sectorName} di {$cityFullName} 24 jam. Hydro-jetting tanpa bongkar, respon cepat & Faktur Pajak PPN.",
            "Layanan saluran mampet B2B {$sectorName} di {$cityFullName}. Hydro-jetting & mesin spiral tanpa bongkar, siap kontrak & Faktur Pajak.",
        ];

        foreach ($candidates as $candidate) {
            $len = mb_strlen($candidate);
            if ($len >= 130 && $len <= 158) {
                return $candidate;
            }
        }

        $base = $candidates[0];
        return mb_strlen($base) > 158 ? mb_strimwidth($base, 0, 155, '...') : $base;
    }

    /**
     * B2B Maintenance Contract & SLA Request Form (/kontrak-maintenance-saluran/{sectorSlug})
     */
    public function maintenanceContract(string $sectorSlug)
    {
        $html = Cache::remember("b2b_contract_v3_{$sectorSlug}", 86400, function () use ($sectorSlug) {
            $sector = ServiceSector::where('slug', $sectorSlug)
                ->where('is_active', true)
                ->firstOrFail();

            $allSectors = ServiceSector::where('is_active', true)->orderBy('sort_order')->get();

            $seo = [
                'title'       => "Kontrak Preventive Maintenance Plumbing {$sector->sector_name} - Rootera",
                'description' => "Penawaran kontrak maintenance berkala (bulanan/tahunan) sistem pipa & drainase {$sector->sector_name}. Diskon paket B2B corporate & jaminan SLA 24 Jam.",
                'canonical'   => url("/kontrak-maintenance-saluran/{$sector->slug}"),
                'og_image'    => $sector->image_url,
            ];

            return view('pages.b2b.contract', compact('sector', 'allSectors', 'seo'))->render();
        });

        return response($html);
    }

    /**
     * B2B Tax Invoice Request (/layanan-b2b/faktur-pajak)
     */
    public function fakturPajak()
    {
        $seo = [
            'title'       => 'Layanan Pipa Mampet dengan Faktur Pajak PPN 11% | Rootera B2B',
            'description' => 'Jasa pelancaran pipa mampet berbadan hukum resmi dengan e-Faktur Pajak PPN 11%. Khusus kebutuhan korporat, resto, hotel, dan pengelola properti.',
            'keywords'    => 'jasa pipa mampet faktur pajak, plumbing berbadan hukum, invoice pipa b2b, sertifikat faktur ppn sanitasi',
            'canonical'   => url('/layanan-b2b/faktur-pajak'),
            'og_image'    => asset('images/JnJ.webp'),
        ];

        return view('pages.b2b.faktur-pajak', compact('seo'));
    }

    /**
     * Handle B2B Tax Invoice Request Submission
     */
    public function submitFakturPajak(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'npwp_number'  => 'required|string|max:50',
            'tax_address'  => 'required|string',
            'finance_email'=> 'required|email|max:255',
            'phone'        => 'required|string|max:30',
            'invoice_no'   => 'nullable|string|max:100',
        ]);

        try {
            $messageBody = sprintf(
                "[PERMINTAAN FAKTUR PAJAK B2B]\nPerusahaan: %s\nNPWP: %s\nAlamat Pajak: %s\nEmail Finance: %s\nKontak PIC: %s\nNo. Invoice/Order: %s",
                $validated['company_name'],
                $validated['npwp_number'],
                $validated['tax_address'],
                $validated['finance_email'],
                $validated['phone'],
                $validated['invoice_no'] ?? '-'
            );

            Contact::create([
                'name'         => '[B2B Faktur Pajak] ' . $validated['company_name'],
                'email'        => $validated['finance_email'],
                'phone'        => $validated['phone'],
                'area'         => Str::limit($validated['tax_address'], 100),
                'service_type' => 'Faktur Pajak B2B / Komersial',
                'message'      => $messageBody,
                'status'       => 'new',
                'source'       => 'b2b_faktur_pajak',
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Gagal menyimpan B2B Faktur Pajak Lead: ' . $e->getMessage());
        }

        return back()->with('success', 'Permintaan Faktur Pajak berhasil dikirim. Tim finance kami akan memproses e-Faktur ke email finance Anda dalam 1x24 jam kerja.');
    }

    /**
     * B2B Licensing & Preventive Maintenance Contract Hub (/layanan-b2b/licensing)
     */
    public function licensing()
    {
        $sectors = ServiceSector::where('is_active', true)->orderBy('sort_order')->get();

        $seo = [
            'title'       => 'Kontrak Perawatan Saluran Pipa Restoran & Gedung | Rootera B2B',
            'description' => 'Program preventive maintenance plumbing berkala untuk restoran, mall, hotel, dan kawasan industri di Jabodetabek & sekitarnya. Bebas mampet darurat.',
            'keywords'    => 'kontrak perawatan plumbing, preventive maintenance grease trap, jasa saluran mampet restoran b2b, pembersihan pipa gedung bertingkat',
            'canonical'   => url('/layanan-b2b/licensing'),
            'og_image'    => asset('images/JnJ.webp'),
        ];

        return view('pages.b2b.licensing', compact('sectors', 'seo'));
    }
}
