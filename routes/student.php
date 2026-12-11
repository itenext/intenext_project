<?php

use App\Http\Controllers\Student\AuthController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\LearnController;
use App\Http\Controllers\Student\PasswordController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Middleware\EnsureStudent;
use Illuminate\Support\Facades\Route;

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

    Route::middleware(EnsureStudent::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');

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
