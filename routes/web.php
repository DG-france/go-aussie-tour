<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/travel-styles', [\App\Http\Controllers\TravelStyleController::class, 'index'])->name('travel-styles.index');
Route::get('/travel-styles/{slug}', [\App\Http\Controllers\TravelStyleController::class, 'show'])->name('travel-styles.show');
// the three tour types keep the source's addresses
Route::get('/{type}', [TourTypeController::class, 'show'])->where('type', 'self-drive|chauffeur-driven|coach-tours')->name('tours.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/meet-our-team', [PageController::class, 'team'])->name('team');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/photo-credits', [PageController::class, 'credits'])->name('credits');

Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blogs/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Every enquiry form posts here.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thankYou'])->name('thank-you');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';

// goaussietours.com URLs -> the same content here (301), so links, bookmarks and old ads keep working
foreach (['about-us' => 'about', 'contact-us' => 'contact', 'frequently-asked-questions' => 'faqs', 'faq' => 'faqs',
    'privacy-policies' => 'privacy', 'blog' => 'blog.index', 'home' => 'home', 'package' => 'packages.index',
    'the-solo-travelers-guide-to-exploring-australias-coastlines-on-a-guided-coach-tour' => null,
    'why-hiring-a-private-driver-is-the-ultimate-way-to-experience-australia-stress-free' => null,
    'the-ultimate-australian-road-trip-checklist-how-to-plan-your-first-self-drive-adventure' => null,
    'shiela-lo' => 'team'] as $from => $to) {
    Route::get("/$from", fn () => $to ? redirect()->route($to, status: 301) : redirect()->route('blog.show', $from, 301));
}
Route::get('/tours/{slug}', fn (string $slug) => redirect()->route('tours.show', $slug, 301))->where('slug', 'self-drive|chauffeur-driven|coach-tours');
Route::get('/team/{slug}', fn () => redirect()->route('team', status: 301));
Route::get('/package/{slug}', fn (string $slug) => redirect()->route('packages.show', $slug, 301))->where('slug', '[A-Za-z0-9-]+');
Route::get('/category/{slug}', fn () => redirect()->route('blog.index', status: 301));
Route::get('/{taxonomy}/{slug}', fn () => redirect()->route('packages.index', status: 301))
    ->where(['taxonomy' => 'interests|traveler_types|traveler_age_groups|activity_level|accomodation_type', 'slug' => '[A-Za-z0-9-]+']);

// Landing and content pages copied from goaussietours.com: /{slug} (pages.slug; Admin > Pages). Keep last.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9][a-z0-9-]*')->name('pages.show');

// Unknown URLs run through the web middleware (session, CSRF) so the custom 404 page can show the enquiry modal.
Route::fallback(fn () => abort(404));
