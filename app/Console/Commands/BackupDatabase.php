<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Create a backup of the database and storage';

    public function handle(BackupService $backupService): int
    {
        $this->info('Starting backup...');

        try {
            $backup = $backupService->createBackup('scheduled');

            $this->info("Backup created successfully: {$backup->filename}");
            $this->info("Size: " . number_format($backup->size / 1024 / 1024, 2) . " MB");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Backup failed: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
