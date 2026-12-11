<?php

namespace App\Providers;

use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Support\CertificateIssuer;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_contains(request()->getHost(), 'trycloudflare.com')) {
            URL::forceScheme('https');
        }

        // Quiz pass hote hi certificate banao.
        QuizAttempt::saved(function (QuizAttempt $attempt) {
            if ($attempt->passed) {
                try {
                    CertificateIssuer::issueFor($attempt);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });

        // Enrollment par passed_at set ho tab bhi certificate banao.
        Enrollment::saved(function (Enrollment $enrollment) {
            if ($enrollment->passed_at) {
                try {
                    CertificateIssuer::issueForEnrollment($enrollment);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });
    }
}
