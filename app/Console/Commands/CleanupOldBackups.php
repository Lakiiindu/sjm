<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class CleanupOldBackups extends Command
{
    protected $signature = 'backup:cleanup {--days=30 : Number of days to keep backups}';
    protected $description = 'Clean up old backup files';

    public function handle(BackupService $backupService): int
    {
        $days = (int) $this->option('days');

        $this->info("Cleaning up backups older than {$days} days...");

        try {
            $backupService->cleanOldBackups($days);

            $this->info('Cleanup completed successfully');

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Cleanup failed: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
