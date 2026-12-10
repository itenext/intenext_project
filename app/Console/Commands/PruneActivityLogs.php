<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneActivityLogs extends Command
{
    protected $signature = 'logs:prune {--days=365 : Delete entries older than this many days (minimum 30)}';

    protected $description = 'Delete old activity log entries so the table does not grow forever.';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        if ($days < 30) {
            $this->error('The number of days must be at least 30. Nothing was deleted.');

            return self::FAILURE;
        }

        $deleted = ActivityLog::where('created_at', '<', now()->subDays($days))->delete();

        $this->info("Deleted {$deleted} log entries older than {$days} days.");

        return self::SUCCESS;
    }
}
