<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Support\CertificateIssuer;
use Illuminate\Console\Command;

class CertificatesBackfill extends Command
{
    protected $signature = 'certificates:backfill';
    protected $description = 'Create certificates for already-passed quiz attempts and enrollments';

    public function handle(): int
    {
        QuizAttempt::where('passed', true)->orderBy('id')->each(function ($a) {
            CertificateIssuer::issueFor($a);
        });

        Enrollment::whereNotNull('passed_at')->orderBy('id')->each(function ($e) {
            CertificateIssuer::issueForEnrollment($e);
        });

        $this->info('Done. ' . Certificate::count() . ' certificate(s) in the database.');
        return self::SUCCESS;
    }
}
