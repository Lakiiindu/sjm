<?php

namespace App\Services;

use App\Models\Backup;
use App\Models\Notification;
use App\Models\SystemLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;

class BackupService
{
    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');

        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    public function createBackup(string $type = 'manual', ?int $userId = null): Backup
    {
        $backup = Backup::create([
            'filename' => $this->generateFilename(),
            'filepath' => '',
            'status' => 'pending',
            'type' => $type,
            'created_by' => $userId ?? auth()->id(),
        ]);

        try {
            $filepath = $this->performBackup($backup->filename);
            $size = File::size($filepath);

            $backup->update([
                'filepath' => $filepath,
                'size' => $size,
                'status' => 'success',
            ]);

            SystemLog::log(
                'info',
                'backup',
                'backup_created',
                "Backup created successfully: {$backup->filename}",
                ['backup_id' => $backup->id, 'size' => $size],
                $userId
            );

            if ($userId) {
                Notification::notify(
                    $userId,
                    'Backup Completed',
                    "Backup {$backup->filename} has been created successfully.",
                    'info'
                );
            }

        } catch (\Exception $e) {
            $backup->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            SystemLog::log(
                'error',
                'backup',
                'backup_failed',
                "Backup failed: {$e->getMessage()}",
                ['backup_id' => $backup->id],
                $userId
            );

            if ($userId) {
                Notification::notify(
                    $userId,
                    'Backup Failed',
                    "Backup creation failed: {$e->getMessage()}",
                    'critical'
                );
            }

            throw $e;
        }

        return $backup->fresh();
    }

    protected function performBackup(string $filename): string
    {
        $filepath = $this->backupPath . '/' . $filename;
        $zip = new ZipArchive();

        if ($zip->open($filepath, ZipArchive::CREATE) !== true) {
            throw new \Exception('Could not create backup archive');
        }

        $databasePath = database_path('database.sqlite');
        if (file_exists($databasePath)) {
            $zip->addFile($databasePath, 'database.sqlite');
        }

        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $zip->addFile($envPath, '.env');
        }

        $storagePath = storage_path('app/private');
        if (is_dir($storagePath)) {
            $this->addDirectoryToZip($zip, $storagePath, 'storage');
        }

        $zip->close();

        return $filepath;
    }

    protected function addDirectoryToZip(ZipArchive $zip, string $directory, string $localPath): void
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $localPath . '/' . substr($filePath, strlen($directory) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    public function restoreBackup(string $filepath, int $userId): void
    {
        if (!file_exists($filepath)) {
            throw new \Exception('Backup file not found');
        }

        $zip = new ZipArchive();
        if ($zip->open($filepath) !== true) {
            throw new \Exception('Could not open backup archive');
        }

        try {
            $tempDir = storage_path('app/temp_restore');
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            $zip->extractTo($tempDir);
            $zip->close();

            if (file_exists($tempDir . '/database.sqlite')) {
                File::copy($tempDir . '/database.sqlite', database_path('database.sqlite'));
            }

            File::deleteDirectory($tempDir);

            SystemLog::log(
                'info',
                'backup',
                'restore_completed',
                "Backup restored successfully from: {$filepath}",
                ['filepath' => $filepath],
                $userId
            );

            Notification::notify(
                $userId,
                'Restore Completed',
                'System has been restored successfully from backup.',
                'info'
            );

        } catch (\Exception $e) {
            SystemLog::log(
                'error',
                'backup',
                'restore_failed',
                "Restore failed: {$e->getMessage()}",
                ['filepath' => $filepath],
                $userId
            );

            Notification::notify(
                $userId,
                'Restore Failed',
                "Restore operation failed: {$e->getMessage()}",
                'critical'
            );

            throw $e;
        }
    }

    public function getLatestBackup(): ?Backup
    {
        return Backup::where('status', 'success')
            ->latest()
            ->first();
    }

    protected function generateFilename(): string
    {
        return 'backup_' . date('Y-m-d_His') . '.zip';
    }

    public function cleanOldBackups(int $daysToKeep = 30): void
    {
        $threshold = now()->subDays($daysToKeep);

        $oldBackups = Backup::where('created_at', '<', $threshold)->get();

        foreach ($oldBackups as $backup) {
            if (file_exists($backup->filepath)) {
                File::delete($backup->filepath);
            }
            $backup->delete();
        }

        SystemLog::log(
            'info',
            'backup',
            'cleanup_completed',
            "Cleaned up {$oldBackups->count()} old backups"
        );
    }
}
