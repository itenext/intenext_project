<?php

use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\Student\AuthController;
use App\Http\Controllers\Student\CheckoutController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\LearnController;
use App\Http\Controllers\Student\PasswordController;
use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\VerificationController;
use App\Http\Middleware\EnsureStudent;
use Illuminate\Support\Facades\Route;

// Razorpay calls this from its own servers, so there is no CSRF token. The signature is checked instead.
// The CSRF middleware has a different class name in different Laravel versions,
// so every name that exists in this project is switched off for this one address.
$csrfMiddleware = array_values(array_filter([
    'Illuminate\Foundation\Http\Middleware\PreventRequestForgery',
    'Illuminate\Foundation\Http\Middleware\ValidateCsrfToken',
    'Illuminate\Foundation\Http\Middleware\VerifyCsrfToken',
    'App\Http\Middleware\VerifyCsrfToken',
], 'class_exists'));

Route::post('webhooks/razorpay', RazorpayWebhookController::class)
    ->withoutMiddleware($csrfMiddleware)
    ->middleware('throttle:120,1')
    ->name('webhooks.razorpay');

// Buy Now. The student must be signed in; after login they come straight back here.
Route::middleware(EnsureStudent::class)->group(function () {
    Route::get('courses/certification/{slug}/buy', [CheckoutController::class, 'show'])->name('courses.certification.buy');
    Route::post('courses/certification/{slug}/buy', [CheckoutController::class, 'order'])
        ->middleware('throttle:10,10')->name('courses.certification.order');
});

Route::prefix('student')->name('student.')->group(function () {
    Route::redirect('/', '/student/dashboard');

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,10')->name('register.submit');
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.submit');

    Route::get('forgot-password', [PasswordController::class, 'showForgot'])->name('password.request');
    Route::post('forgot-password', [PasswordController::class, 'sendLink'])->middleware('throttle:5,10')->name('password.email');
    Route::get('reset-password/{token}', [PasswordController::class, 'showReset'])->name('password.reset');
    Route::post('reset-password', [PasswordController::class, 'reset'])->middleware('throttle:10,10')->name('password.update');

    // The link in the verification email (a signed address that expires).
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->whereNumber('id')->middleware(['signed', 'throttle:10,1'])->name('verification.verify');

    Route::middleware(EnsureStudent::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::get('email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
        Route::post('email/verification-notification', [VerificationController::class, 'send'])
            ->middleware('throttle:3,10')->name('verification.send');

        Route::get('payments', [PaymentController::class, 'index'])->name('payments');
        Route::get('payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payment.pay');
        Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])
            ->middleware('throttle:20,10')->name('payment.verify');
        Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payment.receipt');
        Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');

        Route::get('learn/{enrollment}', [LearnController::class, 'show'])->name('learn');
        Route::get('learn/{enrollment}/materials/{material}', [LearnController::class, 'show'])->name('learn.material');
        Route::get('learn/{enrollment}/materials/{material}/download', [LearnController::class, 'download'])->name('learn.download');

        Route::get('learn/{enrollment}/quiz', [QuizController::class, 'intro'])->name('quiz');
        Route::post('learn/{enrollment}/quiz/start', [QuizController::class, 'start'])->middleware('throttle:20,10')->name('quiz.start');
        Route::get('learn/{enrollment}/quiz/{attempt}', [QuizController::class, 'attempt'])->name('quiz.attempt');
        Route::post('learn/{enrollment}/quiz/{attempt}', [QuizController::class, 'submit'])->middleware('throttle:30,10')->name('quiz.submit');
        Route::get('learn/{enrollment}/quiz/{attempt}/result', [QuizController::class, 'result'])->name('quiz.result');
    });
});
