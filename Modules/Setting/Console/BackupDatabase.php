<?php

namespace Modules\Setting\Console;

use Illuminate\Console\Command;
use Modules\Setting\Services\DatabaseBackup;

/** The same backup as Settings -> Database Backup, from the command line or the scheduler. */
class BackupDatabase extends Command
{
    protected $signature = 'db:backup {--keep= : Keep only this many newest backups afterwards}';

    protected $description = 'Back up the database to storage/app/backups/database (no mysqldump needed)';

    public function handle(DatabaseBackup $backups): int
    {
        try {
            $backup = $backups->create('scheduler');
        } catch (\Throwable $e) {
            report($e);
            $this->error('Backup failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf('Backup %s: %s, %d tables, %d rows, %.1fs', $backup['name'], DatabaseBackup::humanSize($backup['size']), $backup['tables'], $backup['rows'], $backup['seconds']));
        rescue(fn () => activity('Database Backup')->log('Database backup created: ' . $backup['name'] . ' (automatic)'), report: false);

        if ($this->option('keep') !== null) {
            $deleted = $backups->prune((int) $this->option('keep'));
            if ($deleted) {
                $this->info("Deleted {$deleted} old backup(s).");
            }
        }

        return self::SUCCESS;
    }
}
