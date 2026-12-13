<?php

return [
    'name' => 'Setting',

    /*
    | Settings -> Database Backup. Automatic backups run from the scheduler, so the server's cron
    | must call `php artisan schedule:run` every minute.
    |   DB_BACKUP_SCHEDULE: off (default), daily or weekly   (at DB_BACKUP_TIME, server time)
    |   DB_BACKUP_KEEP:     how many backups to keep; older ones are deleted after each automatic run
    */
    'db_backup' => [
        'schedule' => in_array(env('DB_BACKUP_SCHEDULE', 'off'), ['daily', 'weekly'], true) ? env('DB_BACKUP_SCHEDULE') : 'off',
        'time' => env('DB_BACKUP_TIME', '02:00'),
        'keep' => max(1, (int) env('DB_BACKUP_KEEP', 14)),
    ],
];
