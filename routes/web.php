<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AreaServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceAreaController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactManageController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\TechnologyController;
use App\Http\Controllers\Admin\ServiceSectorController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SeoManageController;
use App\Http\Controllers\Admin\ProjectGalleryController;
use App\Http\Controllers\Admin\CityManageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ProgrammaticSeoController;
use App\Http\Controllers\DiagnosticController;

/*
|--------------------------------------------------------------------------
| Public Front-End Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cek-kondisi-pipa', [DiagnosticController::class, 'index'])->name('diagnostic.index');
Route::get('/cek-kondisi-pipa/kecamatan/{city:slug}', [DiagnosticController::class, 'districts'])->middleware('throttle:60,1')->name('diagnostic.districts');
Route::post('/diagnosa-pipa/capture-lead', [DiagnosticController::class, 'captureLead'])->middleware('throttle:10,1')->name('diagnostic.capture-lead');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::redirect('/sitemap-index.xml', '/sitemap.xml', 301)->name('sitemap.index');
Route::get('/sitemap.xsl', [SitemapController::class, 'xsl'])->name('sitemap.xsl');
Route::redirect('/sitemap-main.xml', '/sitemap-pages.xml', 301);
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::redirect('/sitemap-sectors.xml', '/sitemap-services.xml', 301);
Route::get('/sitemap-cities.xml', [SitemapController::class, 'cities'])->name('sitemap.cities');
Route::get('/sitemap-districts.xml', [SitemapController::class, 'districts'])->name('sitemap.districts');
Route::get('/sitemap-services.xml', [SitemapController::class, 'services'])->name('sitemap.services');
Route::get('/sitemap-blog.xml', [BlogController::class, 'sitemap'])->name('sitemap.blog');
Route::get('/sitemap-gallery.xml', [SitemapController::class, 'gallery'])->name('sitemap.gallery');
Route::get('/sitemap-videos.xml', [SitemapController::class, 'videos'])->name('sitemap.videos');
Route::get('/sitemap-clusters.xml', [SitemapController::class, 'clusters'])->name('sitemap.clusters');
Route::redirect('/sitemap-static.xml', '/sitemap.xml', 301);
Route::redirect('/sitemap-pseo.xml', '/sitemap.xml', 301);
Route::redirect('/sitemap-articles.xml', '/sitemap-blog.xml', 301);
Route::redirect('/sitemap-cuci-toren-cities.xml', '/sitemap.xml', 301);
Route::redirect('/sitemap-cuci-toren-districts.xml', '/sitemap.xml', 301);

Route::get('/layanan', [ServiceController::class, 'index'])->name('layanan');
Route::get('/jasa-cuci-toren-air', [ServiceController::class, 'cuciToren'])->name('services.cuci-toren');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('layanan.show');

// =========================================================================
// RUTE UTAMA KANONIKAL WILAYAH (Single Source of Truth untuk Local SEO)
// =========================================================================
Route::get('/jasa-saluran-mampet', [AreaServiceController::class, 'indexDirectory'])->name('area-layanan');
Route::get('/jasa-saluran-mampet/{citySlug}', [AreaServiceController::class, 'showCity'])->name('area.city');
Route::get('/jasa-saluran-mampet/{citySlug}/{districtSlug}', [AreaServiceController::class, 'showDistrict'])->name('area.district');
Route::get('/area-jasa-pipa-mampet/{regionSlug}', [AreaServiceController::class, 'showRegion'])->name('area.region');

// Layanan Cuci Toren Terpadu
Route::get('/jasa-cuci-toren/{citySlug}', [ProgrammaticSeoController::class, 'cuciTorenCity'])->name('pseo.cuci-toren.city');
Route::get('/layanan-cuci-toren/{citySlug}/{districtSlug}', [ProgrammaticSeoController::class, 'cuciTorenDistrict'])->name('pseo.cuci-toren.district');
Route::get('/solusi/{problemSlug}/{citySlug?}', [App\Http\Controllers\ProblemHubController::class, 'show'])->name('solusi.problem');

// Master B2B Commercial & Sector Programmatic Routes
Route::get('/layanan-b2b-komersial', [App\Http\Controllers\CommercialSectorController::class, 'index'])->name('b2b.index');
Route::get('/sektor-plumbing/{sectorSlug}', [App\Http\Controllers\CommercialSectorController::class, 'showSector'])->name('b2b.sector');
Route::get('/sektor-plumbing/{sectorSlug}/{citySlug}', [App\Http\Controllers\CommercialSectorController::class, 'showSectorCity'])->name('b2b.sector.city');
Route::get('/kontrak-maintenance-saluran/{sectorSlug}', [App\Http\Controllers\CommercialSectorController::class, 'maintenanceContract'])->name('b2b.contract');
Route::get('/layanan-b2b/faktur-pajak', [App\Http\Controllers\CommercialSectorController::class, 'fakturPajak'])->name('b2b.faktur-pajak');
Route::post('/layanan-b2b/faktur-pajak', [App\Http\Controllers\CommercialSectorController::class, 'submitFakturPajak'])->middleware('throttle:5,1')->name('b2b.faktur-pajak.submit');
Route::get('/layanan-b2b/licensing', [App\Http\Controllers\CommercialSectorController::class, 'licensing'])->name('b2b.licensing');

// Public Property Category Direct-to-Consumer Routes
Route::get('/kategori-properti', [App\Http\Controllers\PropertyTypeController::class, 'index'])->name('property.index');
Route::get('/solusi-properti/{propertyTypeSlug}', [App\Http\Controllers\PropertyTypeController::class, 'show'])->name('property.show');
Route::get('/solusi-properti/{propertyTypeSlug}/{citySlug}', [App\Http\Controllers\PropertyTypeController::class, 'showCity'])->name('property.city');

// Hyper-local residential cluster pSEO
Route::get('/area-perumahan/{clusterSlug}', [App\Http\Controllers\ClusterSeoController::class, 'show'])
    ->where('clusterSlug', '[a-z0-9-]+')->name('cluster.show');
Route::get('/area-perumahan/{clusterSlug}/{categorySlug}', [App\Http\Controllers\ClusterSeoController::class, 'service'])
    ->where(['clusterSlug' => '[a-z0-9-]+', 'categorySlug' => '[a-z0-9-]+'])->name('cluster.service');

// Programmatic category x city routes (with 301 redirection for pipe unclogging services to prevent cannibalization)
Route::get('/layanan/{serviceSlug}/{citySlug}', function ($serviceSlug, $citySlug) {
    $pipeServices = [
        'pipa-mampet', 'saluran-mampet', 'jasa-pipa-mampet', 'pelancar-pipa', 'jasa-saluran-mampet',
        'wastafel-mampet', 'kamar-mandi-mampet', 'wc-toilet-mampet', 'got-saluran-pembuangan',
        'inspeksi-pipa-kamera', 'pipa-industri-pabrik'
    ];
    if (in_array($serviceSlug, $pipeServices)) {
        return redirect("/jasa-saluran-mampet/{$citySlug}", 301);
    }
    return app(ProgrammaticSeoController::class)->showService($serviceSlug, $citySlug);
})->name('pseo.service.city');

// =========================================================================
// 301 PERMANENT REDIRECTS (Pembersihan Duplikasi & Pengalihan Link Equity)
// =========================================================================
Route::redirect('/area-layanan', '/jasa-saluran-mampet', 301)->name('area.legacy.index');
Route::redirect('/area-layanan/{citySlug}', '/jasa-saluran-mampet/{citySlug}', 301)->name('area.legacy.city');
Route::get('/area-layanan/{citySlug}/{districtSlug}', function ($citySlug, $districtSlug) {
    return redirect("/jasa-saluran-mampet/{$citySlug}/{$districtSlug}", 301);
});

// Redirect seluruh variasi /layanan-pipa-mampet/... ke rute kanonikal resmi
Route::get('/layanan-pipa-mampet/{categorySlug}/{citySlug}/{districtSlug}', function ($categorySlug, $citySlug, $districtSlug) {
    return redirect("/jasa-saluran-mampet/{$citySlug}/{$districtSlug}", 301);
});
Route::get('/layanan-pipa-mampet/{categorySlug}/{citySlug}', function ($categorySlug, $citySlug) {
    return redirect("/jasa-saluran-mampet/{$citySlug}", 301);
});

// Redirect alias kota legacy
Route::redirect('/jasa-saluran-mampet/solo', '/jasa-saluran-mampet/surakarta', 301);

Route::get('/tentang-kami', [AboutController::class, 'index'])->name('tentang-kami');
Route::get('/tentang-kami/holding-jj-group', [AboutController::class, 'holdingJnjGroup'])->name('tentang-kami.holding-jj-group');
Route::get('/tentang-kami/sop-sanitasi-k3', [AboutController::class, 'sopSanitasiK3'])->name('tentang-kami.sop-sanitasi-k3');
Route::get('/tentang-kami/tim/{slug}', [AboutController::class, 'showTeamMember'])->name('tentang-kami.team-member');
Route::get('/profil', [AboutController::class, 'profil'])->name('tentang-kami.profil');
Route::redirect('/tentang-kami/profil', '/profil', 301);
Route::get('/tentang-kami/peralatan-teknologi', [AboutController::class, 'peralatanTeknologi'])->name('tentang-kami.peralatan-teknologi');
Route::get('/peralatan-teknologi/{slug}', [AboutController::class, 'showEquipment'])->name('technologies.show');
Route::get('/tentang-kami/peralatan-teknologi/{slug}', [AboutController::class, 'showEquipment']);
Route::get('/tentang-kami/portofolio-klien', [AboutController::class, 'portofolioKlien'])->name('tentang-kami.portofolio-klien');
Route::get('/tentang-kami/kemitraan', [AboutController::class, 'portofolioKlien'])->name('tentang-kami.kemitraan');
Route::get('/tentang-kami/garansi-layanan', [AboutController::class, 'garansiLayanan'])->name('tentang-kami.garansi-layanan');
Route::get('/garansi', [AboutController::class, 'garansiLayanan'])->name('garansi');

Route::redirect('/tentang-kami/faq', '/faq', 301)->name('tentang-kami.faq');
Route::get('/faq', [App\Http\Controllers\FaqController::class, 'index'])->name('faq.index');
Route::get('/pusat-bantuan', [App\Http\Controllers\FaqController::class, 'index'])->name('pusat-bantuan');
Route::get('/faq/kategori/{categorySlug}', [App\Http\Controllers\FaqController::class, 'category'])->name('faq.category');
Route::get('/faq/{faqSlug}', [App\Http\Controllers\FaqController::class, 'show'])->name('faq.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/galeri-dokumentasi', [App\Http\Controllers\GalleryController::class, 'index'])->name('galeri');
Route::get('/galeri-dokumentasi/{slug}', [App\Http\Controllers\GalleryController::class, 'show'])->name('galeri.show');
Route::redirect('/galeri', '/galeri-dokumentasi', 301);
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('kontak.store');

// Legal & Terms Routes
Route::get('/terms-of-service', [HomeController::class, 'termsOfService'])->name('terms-of-service');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy-policy');

/*
|--------------------------------------------------------------------------
| Auth Routes (Manual Login — NOT as root URL)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    });
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Redirect /admin directly to dashboard
    Route::redirect('/', '/admin/dashboard');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Articles CRUD
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // Service Categories CRUD
    Route::get('/service-categories', [ServiceCategoryController::class, 'index'])->name('service-categories.index');
    Route::post('/service-categories', [ServiceCategoryController::class, 'store'])->name('service-categories.store');
    Route::put('/service-categories/{serviceCategory}', [ServiceCategoryController::class, 'update'])->name('service-categories.update');
    Route::delete('/service-categories/{serviceCategory}', [ServiceCategoryController::class, 'destroy'])->name('service-categories.destroy');

    // Service Areas CRUD
    Route::get('/service-areas', [ServiceAreaController::class, 'index'])->name('service-areas.index');
    Route::get('/service-areas/create', [ServiceAreaController::class, 'create'])->name('service-areas.create');
    Route::post('/service-areas', [ServiceAreaController::class, 'store'])->name('service-areas.store');
    Route::get('/service-areas/{serviceArea}/edit', [ServiceAreaController::class, 'edit'])->name('service-areas.edit');
    Route::put('/service-areas/{serviceArea}', [ServiceAreaController::class, 'update'])->name('service-areas.update');
    Route::delete('/service-areas/{serviceArea}', [ServiceAreaController::class, 'destroy'])->name('service-areas.destroy');

    // Hyper-local pSEO: Residential Clusters
    Route::get('/clusters', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'index'])->name('clusters.index');
    Route::get('/clusters/create', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'create'])->name('clusters.create');
    Route::post('/clusters', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'store'])->name('clusters.store');
    Route::get('/clusters/{cluster}/edit', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'edit'])->name('clusters.edit');
    Route::put('/clusters/{cluster}', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'update'])->name('clusters.update');
    Route::delete('/clusters/{cluster}', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'destroy'])->name('clusters.destroy');
    Route::patch('/clusters/{cluster}/indexable', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'toggleIndexable'])->name('clusters.indexable');
    Route::get('/clusters/{cluster}/preview', [App\Http\Controllers\Admin\ResidentialClusterController::class, 'preview'])->name('clusters.preview');

    // Hyper-local pSEO: Districts (Kecamatan)
    Route::get('/districts', [App\Http\Controllers\Admin\DistrictController::class, 'index'])->name('districts.index');
    Route::get('/districts/create', [App\Http\Controllers\Admin\DistrictController::class, 'create'])->name('districts.create');
    Route::post('/districts', [App\Http\Controllers\Admin\DistrictController::class, 'store'])->name('districts.store');
    Route::get('/districts/by-city/{city}', [App\Http\Controllers\Admin\DistrictController::class, 'byCity'])->name('districts.by-city');
    Route::get('/districts/{district}/edit', [App\Http\Controllers\Admin\DistrictController::class, 'edit'])->name('districts.edit');
    Route::put('/districts/{district}', [App\Http\Controllers\Admin\DistrictController::class, 'update'])->name('districts.update');
    Route::delete('/districts/{district}', [App\Http\Controllers\Admin\DistrictController::class, 'destroy'])->name('districts.destroy');
    Route::patch('/districts/{district}/indexable', [App\Http\Controllers\Admin\DistrictController::class, 'toggleIndexable'])->name('districts.indexable');

    // Service Aliases / Keyword Synonyms
    Route::get('/service-aliases', [App\Http\Controllers\Admin\ServiceAliasController::class, 'index'])->name('service-aliases.index');
    Route::get('/service-aliases/create', [App\Http\Controllers\Admin\ServiceAliasController::class, 'create'])->name('service-aliases.create');
    Route::post('/service-aliases', [App\Http\Controllers\Admin\ServiceAliasController::class, 'store'])->name('service-aliases.store');
    Route::get('/service-aliases/{serviceAlias}/edit', [App\Http\Controllers\Admin\ServiceAliasController::class, 'edit'])->name('service-aliases.edit');
    Route::put('/service-aliases/{serviceAlias}', [App\Http\Controllers\Admin\ServiceAliasController::class, 'update'])->name('service-aliases.update');
    Route::delete('/service-aliases/{serviceAlias}', [App\Http\Controllers\Admin\ServiceAliasController::class, 'destroy'])->name('service-aliases.destroy');

    // Gallery CRUD
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::patch('/gallery/{gallery}/toggle', [GalleryController::class, 'toggleActive'])->name('gallery.toggle');
    Route::patch('/gallery/{gallery}/featured', [GalleryController::class, 'toggleFeatured'])->name('gallery.featured');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // Contacts / Orders
    Route::get('/contacts', [ContactManageController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactManageController::class, 'show'])->name('contacts.show');
    Route::put('/contacts/{contact}', [ContactManageController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{contact}', [ContactManageController::class, 'destroy'])->name('contacts.destroy');

    // =====================================================
    // FAQ CRUD
    // =====================================================
    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::patch('/faqs/{faq}/toggle', [FaqController::class, 'toggleActive'])->name('faqs.toggle');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    // =====================================================
    // Technologies CRUD
    // =====================================================
    Route::get('/technologies', [TechnologyController::class, 'index'])->name('technologies.index');
    Route::get('/technologies/create', [TechnologyController::class, 'create'])->name('technologies.create');
    Route::post('/technologies', [TechnologyController::class, 'store'])->name('technologies.store');
    Route::get('/technologies/{technology}/edit', [TechnologyController::class, 'edit'])->name('technologies.edit');
    Route::put('/technologies/{technology}', [TechnologyController::class, 'update'])->name('technologies.update');
    Route::patch('/technologies/{technology}/toggle', [TechnologyController::class, 'toggleActive'])->name('technologies.toggle');
    Route::delete('/technologies/{technology}', [TechnologyController::class, 'destroy'])->name('technologies.destroy');

    // =====================================================
    // Service Sectors CRUD
    // =====================================================
    Route::get('/service-sectors', [ServiceSectorController::class, 'index'])->name('service-sectors.index');
    Route::post('/service-sectors', [ServiceSectorController::class, 'store'])->name('service-sectors.store');
    Route::put('/service-sectors/{serviceSector}', [ServiceSectorController::class, 'update'])->name('service-sectors.update');
    Route::patch('/service-sectors/{serviceSector}/toggle', [ServiceSectorController::class, 'toggleActive'])->name('service-sectors.toggle');
    Route::delete('/service-sectors/{serviceSector}', [ServiceSectorController::class, 'destroy'])->name('service-sectors.destroy');

    // =====================================================
    // Partners (Mitra) CRUD
    // =====================================================
    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

    // =====================================================
    // SEO Pages Metadata CRUD
    // =====================================================
    Route::get('/seo', [SeoManageController::class, 'index'])->name('seo.index');
    Route::put('/seo/{id}', [SeoManageController::class, 'update'])->name('seo.update');
    // =====================================================
    // Settings CRUD
    // =====================================================
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // =====================================================
    // Project Galleries (Portofolio Proyek) CRUD
    // =====================================================
    Route::get('/project-galleries', [ProjectGalleryController::class, 'index'])->name('project-galleries.index');
    Route::post('/project-galleries', [ProjectGalleryController::class, 'store'])->name('project-galleries.store');
    Route::put('/project-galleries/{projectGallery}', [ProjectGalleryController::class, 'update'])->name('project-galleries.update');
    Route::patch('/project-galleries/{projectGallery}/toggle', [ProjectGalleryController::class, 'toggleActive'])->name('project-galleries.toggle');
    Route::delete('/project-galleries/{projectGallery}', [ProjectGalleryController::class, 'destroy'])->name('project-galleries.destroy');

    // =====================================================
    // Cities & Districts Management CRUD
    // =====================================================
    Route::get('/cities', [CityManageController::class, 'index'])->name('cities.index');
    Route::post('/cities', [CityManageController::class, 'store'])->name('cities.store');
    Route::put('/cities/{city}', [CityManageController::class, 'update'])->name('cities.update');
    Route::delete('/cities/{city}', [CityManageController::class, 'destroy'])->name('cities.destroy');
    Route::post('/cities/{city}/districts', [CityManageController::class, 'storeDistrict'])->name('cities.districts.store');
    Route::delete('/districts/{district}', [CityManageController::class, 'destroyDistrict'])->name('districts.destroy');

    // WYSIWYG Rich Text Editor Upload Endpoint
    Route::post('/upload-image', [\App\Http\Controllers\Admin\EditorUploadController::class, 'uploadImage'])->name('upload.image');

});
