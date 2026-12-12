<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\IndustryController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\LeadPipelineController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\AdminModule;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\WorkshopController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\TrainingApplicationController;
use App\Http\Controllers\Admin\TrainingAttendanceController;
use App\Http\Controllers\Admin\TrainingBatchController;
use App\Http\Controllers\Admin\WorkshopEnquiryController;
use App\Http\Controllers\Admin\WorkshopQuotationController;
use App\Http\Controllers\Admin\ChatbotFaqController;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        // My account: every signed-in admin may change their own name, phone and password.
        Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [AccountController::class, 'update'])->middleware('throttle:10,5')->name('account.update');

        // Enquiries (the export route must come before the {enquiry} routes).
        Route::middleware(AdminModule::class . ':enquiries')->group(function () {
            Route::get('enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');
            Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
            Route::put('enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
            Route::post('enquiries/{enquiry}/notes', [EnquiryController::class, 'addNote'])->name('enquiries.notes.store');
            Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');
        });

        Route::get('leads', LeadPipelineController::class)
            ->middleware(AdminModule::class . ':leads')->name('leads.index');

        // Media library
        Route::middleware(AdminModule::class . ':media')->group(function () {
            Route::get('media', [MediaController::class, 'index'])->name('media.index');
            Route::post('media', [MediaController::class, 'store'])->name('media.store');
            Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');
            Route::post('media/{media}/replace', [MediaController::class, 'replace'])->name('media.replace');
            Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
        });

        // Trusted brands
        Route::middleware(AdminModule::class . ':brands')->group(function () {
            Route::resource('brands', BrandController::class)->except('show');
            Route::post('brands/{brand}/gallery', [BrandController::class, 'galleryStore'])->name('brands.gallery.store');
            Route::delete('brands/{brand}/gallery/{media}', [BrandController::class, 'galleryDestroy'])->name('brands.gallery.destroy');
        });

        // Services and their categories (categories must be registered first).
        Route::middleware(AdminModule::class . ':services')->group(function () {
            Route::resource('services/categories', ServiceCategoryController::class)
                ->parameters(['categories' => 'category'])
                ->except('show')
                ->names('services.categories');
            Route::resource('services', ServiceController::class)->except('show');
        });

        // Industries
        Route::middleware(AdminModule::class . ':industries')->group(function () {
            Route::resource('industries', IndustryController::class)->except('show');
        });

        // Homepage content and statistics
        Route::middleware(AdminModule::class . ':homepage')->group(function () {
            Route::get('homepage', [HomepageController::class, 'index'])->name('homepage.index');
            Route::put('homepage', [HomepageController::class, 'update'])->name('homepage.update');
        });

        // About page content
        Route::middleware(AdminModule::class . ':about')->group(function () {
            Route::get('about', [AboutController::class, 'index'])->name('about.index');
            Route::put('about', [AboutController::class, 'update'])->name('about.update');
        });

        // Pages: legal pages and SEO landing pages
        Route::middleware(AdminModule::class . ':pages')->group(function () {
            Route::resource('pages', PageController::class)->except('show');
        });

        // Locations (district pages)
        Route::middleware(AdminModule::class . ':locations')->group(function () {
            Route::resource('locations', LocationController::class)->except('show');
        });

        // SEO for the fixed pages (Super Admin and Admin, see AdminAccess)
        Route::middleware(AdminModule::class . ':seo')->group(function () {
            Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
            Route::put('seo/{pageKey}', [SeoController::class, 'update'])->name('seo.update');
            Route::delete('seo/{pageKey}', [SeoController::class, 'destroy'])->name('seo.destroy');
        });

        // Website settings (Super Admin only, see AdminAccess)
        Route::middleware(AdminModule::class . ':settings')->group(function () {
            Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        });

        // Clients
        Route::middleware(AdminModule::class . ':clients')->group(function () {
            Route::resource('clients', ClientController::class)->except('show');
        });

        // Testimonials (approve / reject / pending)
        Route::middleware(AdminModule::class . ':testimonials')->group(function () {
            Route::patch('testimonials/{testimonial}/status', [TestimonialController::class, 'status'])->name('testimonials.status');
            Route::resource('testimonials', TestimonialController::class)->except('show');
        });

        // Team
        Route::middleware(AdminModule::class . ':team')->group(function () {
            Route::resource('team', TeamController::class)->parameters(['team' => 'member'])->except('show');
        });

        // Portfolio: categories first, then the projects themselves.
        Route::middleware(AdminModule::class . ':portfolio')->group(function () {
            Route::get('portfolio/categories', [ProjectCategoryController::class, 'index'])->name('portfolio.categories.index');
            Route::post('portfolio/categories', [ProjectCategoryController::class, 'store'])->name('portfolio.categories.store');
            Route::put('portfolio/categories/{category}', [ProjectCategoryController::class, 'update'])->name('portfolio.categories.update');
            Route::delete('portfolio/categories/{category}', [ProjectCategoryController::class, 'destroy'])->name('portfolio.categories.destroy');

            Route::resource('portfolio', ProjectController::class)->parameters(['portfolio' => 'project'])->except('show');
            Route::post('portfolio/{project}/gallery', [ProjectController::class, 'galleryStore'])->name('portfolio.gallery.store');
            Route::delete('portfolio/{project}/gallery/{media}', [ProjectController::class, 'galleryDestroy'])->name('portfolio.gallery.destroy');
        });

        // Blog posts
        Route::middleware(AdminModule::class . ':blogs')->group(function () {
            Route::get('blogs/{blog}/preview', [BlogController::class, 'preview'])->name('blogs.preview');
            Route::resource('blogs', BlogController::class)->except('show');
        });

        // Blog categories (the route names must be "blog_categories.*" so the sidebar finds them).
        Route::middleware(AdminModule::class . ':blog_categories')->group(function () {
            Route::get('blog-categories', [BlogCategoryController::class, 'index'])->name('blog_categories.index');
            Route::post('blog-categories', [BlogCategoryController::class, 'store'])->name('blog_categories.store');
            Route::put('blog-categories/{category}', [BlogCategoryController::class, 'update'])->name('blog_categories.update');
            Route::delete('blog-categories/{category}', [BlogCategoryController::class, 'destroy'])->name('blog_categories.destroy');
        });

        // Careers (Super Admin and Admin only, see AdminAccess)
        Route::middleware(AdminModule::class . ':careers')->group(function () {
            Route::resource('careers', CareerController::class)->except('show');
        });

        // Job applications: personal data, so Super Admin and Admin only.
        Route::middleware(AdminModule::class . ':applications')->group(function () {
            Route::get('applications', [JobApplicationController::class, 'index'])->name('applications.index');
            Route::get('applications/{application}', [JobApplicationController::class, 'show'])->name('applications.show');
            Route::put('applications/{application}', [JobApplicationController::class, 'update'])->name('applications.update');
            Route::get('applications/{application}/resume', [JobApplicationController::class, 'resume'])->name('applications.resume');
            Route::delete('applications/{application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');
        });

        // Events
        Route::middleware(AdminModule::class . ':events')->group(function () {
            Route::resource('events', EventController::class)->except('show');
        });
        // Courses & Programs: courses (certification and training), pricing and college workshops.
        Route::middleware(AdminModule::class . ':courses')->group(function () {
            Route::patch('courses/{course}/toggle', [CourseController::class, 'toggle'])->name('courses.toggle');
            Route::resource('courses', CourseController::class)->except('show');
        });

        // Pricing: Super Admin and Admin only (see AdminAccess).
        Route::middleware(AdminModule::class . ':pricing')->group(function () {
            Route::get('pricing', [PricingController::class, 'index'])->name('pricing.index');
            Route::put('pricing', [PricingController::class, 'update'])->name('pricing.update');
        });

        // College workshop topics and packages.
        Route::middleware(AdminModule::class . ':workshops')->group(function () {
            Route::get('workshops', [WorkshopController::class, 'index'])->name('workshops.index');

            Route::post('workshops/topics', [WorkshopController::class, 'storeTopic'])->name('workshops.topics.store');
            Route::put('workshops/topics/{topic}', [WorkshopController::class, 'updateTopic'])->name('workshops.topics.update');
            Route::delete('workshops/topics/{topic}', [WorkshopController::class, 'destroyTopic'])->name('workshops.topics.destroy');

            Route::post('workshops/packages', [WorkshopController::class, 'storePackage'])->name('workshops.packages.store');
            Route::put('workshops/packages/{package}', [WorkshopController::class, 'updatePackage'])->name('workshops.packages.update');
            Route::delete('workshops/packages/{package}', [WorkshopController::class, 'destroyPackage'])->name('workshops.packages.destroy');
        });

        // Learning materials of the certification programs.
        Route::middleware(AdminModule::class . ':materials')->group(function () {
            Route::get('materials', [MaterialController::class, 'index'])->name('materials.index');
            Route::get('materials/{course}', [MaterialController::class, 'show'])->name('materials.show');
            Route::post('materials/{course}', [MaterialController::class, 'store'])->name('materials.store');
            Route::put('materials/{course}/{material}', [MaterialController::class, 'update'])->name('materials.update');
            Route::delete('materials/{course}/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
        });

        // Quiz settings and questions.
        Route::middleware(AdminModule::class . ':quiz')->group(function () {
            Route::get('quiz', [QuizController::class, 'index'])->name('quiz.index');
            Route::get('quiz/{course}', [QuizController::class, 'show'])->name('quiz.show');
            Route::put('quiz/{course}/settings', [QuizController::class, 'settings'])->name('quiz.settings');
            Route::post('quiz/{course}/questions', [QuizController::class, 'storeQuestion'])->name('quiz.questions.store');
            Route::put('quiz/{course}/questions/{question}', [QuizController::class, 'updateQuestion'])->name('quiz.questions.update');
            Route::delete('quiz/{course}/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quiz.questions.destroy');
        });

        // Student enrolments (Super Admin and Admin only).
        Route::middleware(AdminModule::class . ':enrollments')->group(function () {
            Route::get('enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
            Route::post('enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
            Route::put('enrollments/{enrollment}', [EnrollmentController::class, 'update'])->name('enrollments.update');
        });
        // Online payments (Super Admin and Admin only). Read-only: refunds are done in the Razorpay dashboard.
        Route::middleware(AdminModule::class . ':payments')->group(function () {
            Route::get('payments/export', [PaymentController::class, 'export'])->name('payments.export');
            Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        });
        Route::middleware(AdminModule::class . ':certificates')->group(function () {
            Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
            Route::get('certificates/{certificate}/pdf', [CertificateController::class, 'download'])->name('certificates.download');
            Route::put('certificates/{certificate}/revoke', [CertificateController::class, 'revoke'])->name('certificates.revoke');
            Route::put('certificates/{certificate}/restore', [CertificateController::class, 'restore'])->name('certificates.restore');
            Route::put('certificates/{certificate}/refresh', [CertificateController::class, 'refreshName'])->name('certificates.refresh');
        });

        Route::middleware(AdminModule::class . ':batches')->group(function () {
            Route::resource('batches', TrainingBatchController::class)->except('show');
        });

        // The export route must come before the {application} routes.
        Route::middleware(AdminModule::class . ':training_enquiries')->group(function () {
            Route::get('training-enquiries/export', [TrainingApplicationController::class, 'export'])->name('training_enquiries.export');
            Route::get('training-enquiries', [TrainingApplicationController::class, 'index'])->name('training_enquiries.index');
            Route::get('training-enquiries/{application}', [TrainingApplicationController::class, 'show'])->name('training_enquiries.show');
            Route::put('training-enquiries/{application}', [TrainingApplicationController::class, 'update'])->name('training_enquiries.update');
            Route::delete('training-enquiries/{application}', [TrainingApplicationController::class, 'destroy'])->name('training_enquiries.destroy');
        });

        Route::middleware(AdminModule::class . ':attendance')->group(function () {
            Route::get('attendance', [TrainingAttendanceController::class, 'index'])->name('attendance.index');
            Route::post('attendance', [TrainingAttendanceController::class, 'store'])->name('attendance.store');
        });

        Route::middleware(AdminModule::class . ':workshop_enquiries')->group(function () {
            Route::get('workshop-enquiries/export', [WorkshopEnquiryController::class, 'export'])->name('workshop_enquiries.export');
            Route::get('workshop-enquiries', [WorkshopEnquiryController::class, 'index'])->name('workshop_enquiries.index');
            Route::get('workshop-enquiries/{enquiry}', [WorkshopEnquiryController::class, 'show'])->name('workshop_enquiries.show');
            Route::put('workshop-enquiries/{enquiry}', [WorkshopEnquiryController::class, 'update'])->name('workshop_enquiries.update');
            Route::delete('workshop-enquiries/{enquiry}', [WorkshopEnquiryController::class, 'destroy'])->name('workshop_enquiries.destroy');
        });

        Route::middleware(AdminModule::class . ':quotations')->group(function () {
            Route::get('quotations', [WorkshopQuotationController::class, 'index'])->name('quotations.index');
            Route::get('workshop-enquiries/{enquiry}/quotations/create', [WorkshopQuotationController::class, 'create'])->name('quotations.create');
            Route::post('workshop-enquiries/{enquiry}/quotations', [WorkshopQuotationController::class, 'store'])->name('quotations.store');
            Route::get('quotations/{quotation}/edit', [WorkshopQuotationController::class, 'edit'])->name('quotations.edit');
            Route::put('quotations/{quotation}', [WorkshopQuotationController::class, 'update'])->name('quotations.update');
            Route::delete('quotations/{quotation}', [WorkshopQuotationController::class, 'destroy'])->name('quotations.destroy');
            Route::get('quotations/{quotation}/pdf', [WorkshopQuotationController::class, 'pdf'])->name('quotations.pdf');
        });

        // Chatbot FAQs and the questions the bot could not answer.
        Route::middleware(AdminModule::class . ':chatbot_faqs')->group(function () {
            Route::delete('chatbot-faqs/unanswered/{item}', [ChatbotFaqController::class, 'dismissUnanswered'])
                ->name('chatbot_faqs.unanswered.destroy');
            Route::resource('chatbot-faqs', ChatbotFaqController::class)
                ->parameters(['chatbot-faqs' => 'faq'])
                ->except('show')
                ->names('chatbot_faqs');
        });

        // Student accounts (Super Admin and Admin only).
        Route::middleware(AdminModule::class . ':students')->group(function () {
            Route::get('students', [StudentController::class, 'index'])->name('students.index');
            Route::patch('students/{student}/toggle', [StudentController::class, 'toggle'])->name('students.toggle');
        });

        // Admin users (Super Admin only). Users are never deleted, only deactivated.
        Route::middleware(AdminModule::class . ':users')->group(function () {
            Route::resource('users', UserController::class)->except(['show', 'destroy']);
        });

        // Activity logs (Super Admin only, read-only)
        Route::middleware(AdminModule::class . ':logs')->group(function () {
            Route::get('logs', [ActivityLogController::class, 'index'])->name('logs.index');
        });
    });
});
