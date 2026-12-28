<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;

use App\Http\Controllers\{
    AdminDashboardController,
    AdminUploadHandlerController,
    ScouterProController,
    PagesController,
    Auth\LoginController,
    AuthorDataController,
    BlogController,
    BlogFaqController,
    FaqController,
    EbayCalculatorController,
    PageBackupController,
    ShopifyDetectorController,
    ThemeController,
    LandingPageController,
    SellersDictionaryController,
    SellersDictionaryCategoryController,
    SellersDictionaryHomeController,
    SiteMapController,
    TitleBuilderController,
    toolsController,
    PageRedirController,
    ContactsController
};

// Authentication Routes For Admin
Route::middleware('guest')->group(function () {
    Route::get('admin', [LoginController::class, 'showLoginForm']);
    Route::get('admin/site/login', [LoginController::class, 'showLoginForm'])->name('Adminlogin');
    Route::post('admin/site/login', [LoginController::class, 'login']);
});


Route::prefix('admin')->name('admin.')->middleware([AdminMiddleware::class])->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('blog-faqs/{blog_id}', [BlogFaqController::class, 'index'])->name('blog-faqs.index');
    Route::post('blog-faqs/{blog_id}/store', [BlogFaqController::class, 'store'])->name('blog-faqs.store');
    Route::put('blog-faqs/{blog_id}/update', [BlogFaqController::class, 'update'])->name('blog-faqs.update');

    Route::get('author-data', [AuthorDataController::class, 'edit'])->name('author-data.edit');
    Route::post('author-data', [AuthorDataController::class, 'update'])->name('author-data.update');

    Route::get('sellers-dictionary-home', [SellersDictionaryHomeController::class, 'edit'])->name('sellers-dictionary.web.edit');
    Route::post('sellers-dictionary-home', [SellersDictionaryHomeController::class, 'update'])->name('sellers-dictionary.web.update');
    Route::resource('sellers-dictionary', SellersDictionaryController::class)->except(['show']);
    Route::resource('sellers-dictionary-categories', SellersDictionaryCategoryController::class)->except(['show']);
    Route::get('edit-html/{id}', [PagesController::class, 'editHtml'])->name('pages.edit-html');
    Route::post('edit-html/{id}', [PagesController::class, 'storeHtml'])->name('pages.store-html');
    Route::resource('pages', PagesController::class);
    Route::get('pages-backup/{view_name}', [PageBackupController::class,'index'])->name('pages.backup.index');
    Route::get('pages-backup/{view_name}/preview/{id}/{base}', [PageBackupController::class,'preview'])->name('pages.backup.preview')->whereIn('base',['from','to','side-by-side']);
    Route::post('pages-backup/{view_name}/restore/{id}/{base}', [PageBackupController::class,'restore'])->name('pages.backup.restore')->whereIn('base',['from','to']);
    Route::post('pages/update-sitemap', [PagesController::class, 'updateSitemap'])->name('pages.update-sitemap');


    Route::get('blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::get('blogs/{blog_type?}', [BlogController::class, 'index'])->name('blogs.index')->whereIn('blog_type', ['blog', 'tutorial','podcast']);
    Route::post('blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit'); // Edit route for authenticated users (checks admin inside method)
    Route::put('blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::post('upload-handler', [AdminUploadHandlerController::class, 'handleUpload'])->name('upload-handler');
    Route::get('/get-images', [AdminUploadHandlerController::class, 'getUploadedImages'])->name('get-images');
    Route::get('/get-images-list', [AdminUploadHandlerController::class, 'getUploadedImages']);




    Route::prefix('faqs')->name('faqs.')->group(function () {
        Route::get('index', [FaqController::class, 'adminIndex'])->name('index');
        Route::get('create', [FaqController::class, 'create'])->name('create');
        Route::post('', [FaqController::class, 'store'])->name('store');
        Route::get('{faq}/edit', [FaqController::class, 'edit'])->name('edit');
        Route::put('{faq}', [FaqController::class, 'update'])->name('update');
        Route::delete('{faq}', [FaqController::class, 'destroy'])->name('destroy');
    });



    Route::prefix('themes')->name('themes.')->group(function () {
        Route::get('/', [ThemeController::class, 'index'])->name('index');
        Route::get('{file}/edit', [ThemeController::class, 'edit'])->name('edit');
        Route::post('{file}/store', [ThemeController::class, 'store'])->name('store');
        Route::get('{file}/history', [ThemeController::class, 'history'])->name('history');
        Route::get('{file}/show', [ThemeController::class, 'show'])->name('show');
        Route::post('{file}/restore/{id}', [ThemeController::class, 'restore'])->name('restore');

        Route::get('header/history', [ThemeController::class, 'history'])->name('header.history');
        Route::get('header/edit', [ThemeController::class, 'editHeader'])->name('header.edit');
        Route::get('footer/history', [ThemeController::class, 'history'])->name('footer.history');
        Route::get('footer/edit', [ThemeController::class, 'editFooter'])->name('footer.edit');
    });


    Route::resource('page-redir', PageRedirController::class);




});



#home page route
Route::get("/", function(){
    $home_page= new PagesController;
    return $home_page->show('index');
});

Route::get('/index', function () {
    return redirect('/');
});

Route::redirect('sellers-dictionary/sellers-dictionary', '/sellers-dictionary', 301);

Route::get('sellers-dictionary/', [SellersDictionaryController::class, 'webIndexHome'])->name('sellers-dictionary.web.home');
Route::get('sellers-dictionary/{category}', [SellersDictionaryController::class, 'webIndex'])->name('sellers-dictionary.web.index');
Route::get('sellers-dictionary/{category}/{slug}', [SellersDictionaryController::class, 'webIndex'])->name('sellers-dictionary.web.show');
Route::get('author/{slug}', [AuthorDataController::class, 'show'])->name('author.show');






// sitemap
Route::get('sitemap.xml', [SiteMapController::class, 'generate'])->name('sitemap.root');
Route::group(['prefix' => 'sitemap'], function () {
    Route::get("pages.xml", [SiteMapController::class, 'pages'])->name('sitemap.pages');
    Route::get("tools.xml", [SiteMapController::class, 'tools'])->name('sitemap.tools');
    Route::get("{slug}.xml", [SiteMapController::class, 'blog'])->name('sitemap.blog')->whereIn('slug',['blog','tutorial','podcast']);
});



Route::get('/login', function () {
    return redirect('https://app.tsscout.com/login');
});
Route::get('/register', function () {
    return redirect('https://app.tsscout.com/register');
});

Route::get('/pricing', function () {
    return redirect('https://app.tsscout.com/pricing');
});




// User routes
Route::get('/blogs', [BlogController::class, 'userIndex'])->name('blogs.userIndex'); // Show all blogs
Route::get('/tutorial', [BlogController::class, 'userTutorial'])->name('blogs.userTutorial'); // Show all blogs
Route::get('/podcast', [BlogController::class, 'userPodcast'])->name('blogs.userPodcast'); // Show all blogs
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/tutorial/{slug}', [BlogController::class, 'show'])->name('tutorial.show');
Route::get('/podcast/{slug}', [BlogController::class, 'show'])->name('podcast.show');
Route::post('/blogs/{id}/like', [BlogController::class, 'like'])->name('blogs.like');

// Edit route for unpublished blogs - accessible only to admins who view blog details
// Note: This uses /admin/blogs prefix which differs from the admin-grouped route at line 65
Route::get('/public/blogs/{blog}/edit', [BlogController::class, 'redirectFromPublicEdit'])
    ->name('admin.blogs.public.edit') // Public-accessible edit redirect
    ->where('blog','.*');

// FAQ Routes
Route::get('faqs', [FaqController::class, 'userIndex'])->name('faqs');

// tools pages
Route::get('/Suppliers-Scouting/{slug}', [toolsController::class, 'show'])->name('tools-supplier.show');
Route::get('/competitor-monitoring/{slug}', [toolsController::class, 'show'])->name('tools-competitor.show');
Route::get('/product-scouting/{slug}', [toolsController::class, 'show'])->name('tools-product.show');

// Route for index page to list all tools
Route::get('/admin/tools', [toolsController::class, 'index'])->name('tools.index');
Route::get('/admin/tools/create', [toolsController::class, 'create'])->name('tools.create');
Route::post('/admin/tools', [toolsController::class, 'store'])->name('tools.store');
Route::get('/admin/tools/{tool}/edit', [toolsController::class, 'edit'])->name('tools.edit');
Route::put('/admin/tools/{tool}', [toolsController::class, 'update'])->name('tools.update');
Route::delete('/admin/tools/{tool}', [toolsController::class, 'destroy'])->name('tools.destroy');

// ebay calculator
Route::post('/calculate-fees', [EbayCalculatorController::class, 'calculate']);
// SmartTitles
Route::post('/search-title', [TitleBuilderController::class, 'searchTitle'])->name('search-title');
Route::get('/shopify-detector', [ShopifyDetectorController::class, 'index'])->name('shopify.detector.index');
Route::post('/shopify-detector', [ShopifyDetectorController::class, 'detect'])->name('tools.shopify-detector.detect');
Route::post('/shopify-detector/download', [ShopifyDetectorController::class, 'download'])->name('tools.shopify-detector.download');


// Ebay calculator
Route::get('ebay-calculator', [EbayCalculatorController::class, 'index'])->name('ebay-calculator');
Route::group(['prefix'=>'calculator'], function() {
    Route::get('/' , [EbayCalculatorController::class, 'index'])->name('calculator');
    Route::get('usa',[EbayCalculatorController::class, 'index'])->name('calculator.index');
    Route::get('uk', [EbayCalculatorController::class, 'uk'])->name('calculator.uk');
    Route::get('au', [EbayCalculatorController::class, 'au'])->name('calculator.au');
    Route::get('ca', [EbayCalculatorController::class, 'ca'])->name('calculator.ca');
    Route::get('de', [EbayCalculatorController::class, 'de'])->name('calculator.de');
    Route::get('fr', [EbayCalculatorController::class, 'fr'])->name('calculator.fr');
    Route::get('it', [EbayCalculatorController::class, 'it'])->name('calculator.it');
});


// Scouter Pro AI Tool
Route::get('/ai-tool', [ScouterProController::class, 'index'])->name('scouter-pro.index');
Route::post('/api/scouter-pro/search', [ScouterProController::class, 'search'])->name('scouter-pro.search');
Route::get('/api/scouter-pro/health', [ScouterProController::class, 'health'])->name('scouter-pro.health');

Route::fallback(function () {
    // Render custom 404 view
    return response()->view('404', [], 404);
});

Route::prefix('landing-pages')->group(function () {
    Route::get(
        '/{slug?}',
        [LandingPageController::class, 'showLandingPage']
        )->name('landing-page.show');
});

// Affiliate / Referral Program
Route::get('/affiliate-program', function () {
    return view('affiliate-dashboard');
})->name('affiliate-program');


Route::view('tsscout-reengage2', 'tsscout-reengage2-v2');

// contact-us submit
Route::post('contact-us', [ContactsController::class, 'store'])
    ->middleware('throttle:contact-us')
    ->name("contact-us.store");

// Dynamic Page Route
Route::get('/{slug}', [PagesController::class, 'show'])->name('pages.show');

