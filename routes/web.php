<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CertificateVerifyController;
use App\Http\Controllers\TrainingApplyController;
use App\Http\Controllers\WorkshopEnquiryController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', AboutController::class)->name('about');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{categorySlug}', [ServiceController::class, 'category'])->name('services.category');
Route::get('/services/{categorySlug}/{serviceSlug}', [ServiceController::class, 'show'])->name('services.show');

// Courses & Programs
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/certification', [CourseController::class, 'certificationIndex'])->name('courses.certification.index');
Route::get('/courses/certification/{slug}', [CourseController::class, 'certificationShow'])->name('courses.certification.show');
Route::get('/courses/training', [CourseController::class, 'trainingIndex'])->name('courses.training.index');
Route::get('/courses/training/{slug}/apply', [TrainingApplyController::class, 'show'])->name('courses.training.apply');
Route::post('/courses/training/{slug}/apply', [TrainingApplyController::class, 'store'])
    ->middleware('throttle:6,10')->name('courses.training.apply.submit');
Route::get('/courses/training/{slug}', [CourseController::class, 'trainingShow'])->name('courses.training.show');
Route::get('/courses/workshops', [CourseController::class, 'workshops'])->name('courses.workshops');
Route::get('/courses/workshops/enquiry', [WorkshopEnquiryController::class, 'show'])->name('courses.workshops.enquiry');
Route::post('/courses/workshops/enquiry', [WorkshopEnquiryController::class, 'store'])
    ->middleware('throttle:6,10')->name('courses.workshops.enquiry.submit');

Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name('industries.show');

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{slug}', [BrandController::class, 'show'])->name('brands.show');

Route::get('/clients', ClientController::class)->name('clients');
Route::get('/testimonials', TestimonialController::class)->name('testimonials');
Route::get('/team', TeamController::class)->name('team');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{slug}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{slug}/apply', [CareerController::class, 'apply'])
    ->middleware('throttle:3,10')->name('careers.apply');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
Route::get('/locations/{slug}', [LocationController::class, 'show'])->name('locations.show');

Route::get('/contact', [EnquiryController::class, 'contact'])->name('contact');
Route::post('/contact', [EnquiryController::class, 'store'])
    ->defaults('source', 'contact')->middleware('throttle:5,10')->name('contact.store');

Route::get('/get-a-quote', [EnquiryController::class, 'quote'])->name('quote');
Route::post('/get-a-quote', [EnquiryController::class, 'store'])
    ->defaults('source', 'quote')->middleware('throttle:5,10')->name('quote.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,10')->name('newsletter.store');

// Chatbot: answers from the admin-managed FAQs, plus "call me back" leads.
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])
    ->middleware('throttle:40,1')->name('chatbot.ask');
Route::post('/chatbot/lead', [ChatbotController::class, 'lead'])
    ->middleware('throttle:5,10')->name('chatbot.lead');

Route::get('/privacy-policy', [PageController::class, 'show'])
    ->defaults('slug', 'privacy-policy')->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'show'])
    ->defaults('slug', 'terms-and-conditions')->name('terms');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

// Admin panel (login, dashboard and all management modules).
require __DIR__ . '/admin.php';

// Student accounts, learning and assessments.
require __DIR__ . '/student.php';

// Design system preview: local development only.
if (app()->environment('local')) {
    Route::view('/design-system', 'design-system')->name('design-system');
}
Route::get('/verify', [CertificateVerifyController::class, 'index'])->name('certificates.verify.form');
Route::post('/verify', [CertificateVerifyController::class, 'lookup'])->middleware('throttle:20,1')->name('certificates.verify.lookup');
Route::get('/verify/{number}', [CertificateVerifyController::class, 'show'])->middleware('throttle:60,1')->name('certificates.verify');

Route::view('/employee/login', 'employee.coming-soon')->name('employee.login');

// Cyber security awareness page (alag static page).
Route::view('/cyber-security-awareness', 'cyber-awareness')->name('cyber.awareness');
Route::view('/women-cyber-safety-campaign', 'women-campaign')->name('women-campaign');

Route::view('/documentaries', 'documentaries')->name('documentaries');

// SEO landing pages such as /software-company-in-patna. MUST stay last:
// it matches any single-segment URL, and unknown ones end in a normal 404.
Route::get('/{slug}', LandingPageController::class)
    ->where('slug', '[a-z0-9-]+')
    ->name('landing.show');

// Unknown multi-segment URLs: run through the web middleware so the 404 page has sessions and CSRF.
Route::fallback(fn() => abort(404));
