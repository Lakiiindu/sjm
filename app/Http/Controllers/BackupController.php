<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    protected BackupService $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    public function index()
    {
        $latestBackup = $this->backupService->getLatestBackup();
        $backups = Backup::latest()->take(10)->get();

        return view('admin.backup.index', compact('latestBackup', 'backups'));
    }

    public function create(Request $request)
    {
        try {
            $backup = $this->backupService->createBackup('manual', auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Backup created successfully',
                'backup' => $backup,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Backup failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_id' => 'required|exists:backups,id',
        ]);

        try {
            $backup = Backup::findOrFail($request->backup_id);
            $this->backupService->restoreBackup($backup->filepath, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'System restored successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function download($id)
    {
        $backup = Backup::findOrFail($id);

        if (!file_exists($backup->filepath)) {
            abort(404, 'Backup file not found');
        }

        return response()->download($backup->filepath);
    }
}
