<?php

namespace Modules\Setting\Http\Controllers;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Modules\Setting\Services\DatabaseBackup;

/**
 * Settings -> Database Backup: create a backup with one click, download it, delete old ones.
 * Each action is written to the activity log, so it is clear who took which backup.
 *
 * (The ERP leftovers that lived here are gone: "factory reset" emptied tables this app does not
 * have, and "import" dropped every table without a second chance. Restore is done with a MySQL
 * client; the page explains how.)
 */
class BackupController extends Controller
{
    public function __construct(private DatabaseBackup $backups)
    {
        $this->middleware('permission:read_database_backup')->only(['index', 'download']);
        $this->middleware('permission:create_database_backup')->only(['store']);
        $this->middleware('permission:delete_database_backup')->only(['destroy']);
    }

    public function index()
    {
        $files = $this->backups->all();

        return view('setting::backup.index', [
            'files' => $files,
            'latest' => $files->first(),
            'totalSize' => $files->sum('size'),
            'schedule' => config('setting.db_backup.schedule'),
            'keep' => (int) config('setting.db_backup.keep'),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $backup = $this->backups->create($request->user()->full_name ?: $request->user()->email);
        } catch (\Throwable $e) {
            report($e);
            Toastr::error(__('The backup could not be created: :reason', ['reason' => $e->getMessage()]), __('Database Backup'));

            return redirect()->route('backup.index');
        }

        $this->log('Database backup created: ' . $backup['name']);
        Toastr::success(__('Backup created: :size in :seconds s. Download it and keep a copy somewhere safe.', [
            'size' => DatabaseBackup::humanSize($backup['size']),
            'seconds' => $backup['seconds'],
        ]), __('Database Backup'));

        return redirect()->route('backup.index')->with('new_backup', $backup['name']);
    }

    public function download(string $name)
    {
        $path = $this->backups->path($name);
        abort_unless($path, 404);

        $this->log('Database backup downloaded: ' . $name);

        return response()->download($path, $name, ['Content-Type' => 'application/gzip']);
    }

    public function destroy(string $name)
    {
        abort_unless($this->backups->path($name), 404);

        $this->backups->delete($name);
        $this->log('Database backup deleted: ' . $name);
        Toastr::success(__('Backup deleted.'), __('Database Backup'));

        return redirect()->route('backup.index');
    }

    private function log(string $message): void
    {
        rescue(fn () => activity('Database Backup')->causedBy(auth()->user())->log($message), report: false);
    }
}
