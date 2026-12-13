<?php

namespace Modules\Setting\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/**
 * Database backups written by PHP itself: no mysqldump binary needed, so it works on Windows,
 * Laragon and shared hosting alike. Each backup is one gzip-compressed .sql file that restores
 * with any MySQL client (mysql < file.sql, phpMyAdmin, HeidiSQL ...).
 *
 * Files live in storage/app/backups/database, outside the web root; they are only reachable
 * through the Settings -> Database Backup page.
 */
class DatabaseBackup
{
    /** Rows per INSERT statement, and the most bytes one statement may grow to */
    private const ROWS_PER_INSERT = 200;
    private const BYTES_PER_INSERT = 1_000_000;

    /** Column types written as 0x... so binary data survives the round trip */
    private const BINARY_TYPES = ['binary', 'varbinary', 'tinyblob', 'blob', 'mediumblob', 'longblob', 'bit', 'geometry', 'point', 'linestring', 'polygon', 'multipoint', 'multilinestring', 'multipolygon', 'geometrycollection'];

    public function directory(): string
    {
        return storage_path('app/backups/database');
    }

    /**
     * Writes a new backup and returns its details.
     *
     * @return array{name:string, size:int, tables:int, rows:int, seconds:float}
     */
    public function create(?string $createdBy = null): array
    {
        $started = microtime(true);
        @set_time_limit(0);

        if (!is_dir($this->directory()) && !mkdir($this->directory(), 0775, true) && !is_dir($this->directory())) {
            throw new RuntimeException('The backup folder could not be created: ' . $this->directory());
        }

        $name = Str::slug(config('app.name', 'app')) . '-db-' . now()->format('Y-m-d_His') . '.sql.gz';
        $final = $this->directory() . DIRECTORY_SEPARATOR . $name;
        $partial = $final . '.part';

        $gz = gzopen($partial, 'wb6');
        if (!$gz) {
            throw new RuntimeException('The backup file could not be written: ' . $partial);
        }

        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $database = $connection->getDatabaseName();
        $oldZone = $pdo->query('SELECT @@session.time_zone')->fetchColumn();
        $tables = 0;
        $rows = 0;

        try {
            // TIMESTAMP columns are read and written back in UTC, as mysqldump does
            $pdo->exec("SET time_zone = '+00:00'");

            $this->write($gz, $this->header($database, $createdBy, $pdo));

            $objects = $pdo->query('SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME')
                ->fetchAll(PDO::FETCH_NUM);

            foreach ($objects as [$table, $type]) {
                if ($type === 'BASE TABLE') {
                    $rows += $this->dumpTable($gz, $pdo, $table);
                    $tables++;
                }
            }

            // Views last: they may read any table
            foreach ($objects as [$view, $type]) {
                if ($type === 'VIEW') {
                    $this->dumpView($gz, $pdo, $view);
                }
            }

            $this->write($gz, "\nSET FOREIGN_KEY_CHECKS = 1;\nSET UNIQUE_CHECKS = 1;\n\n-- Backup complete\n");
        } catch (\Throwable $e) {
            gzclose($gz);
            @unlink($partial);
            throw $e;
        } finally {
            $pdo->exec('SET time_zone = ' . $pdo->quote((string) $oldZone));
        }

        gzclose($gz);
        // Only a finished file gets the real name, so the list never shows half a backup
        if (!rename($partial, $final)) {
            @unlink($partial);
            throw new RuntimeException('The backup file could not be saved.');
        }

        return [
            'name' => $name,
            'size' => filesize($final),
            'tables' => $tables,
            'rows' => $rows,
            'seconds' => round(microtime(true) - $started, 1),
        ];
    }

    /** Backups, newest first */
    public function all(): Collection
    {
        $files = glob($this->directory() . DIRECTORY_SEPARATOR . '*.sql.gz') ?: [];

        return collect($files)
            ->filter(fn ($path) => $this->isValidName(basename($path)))
            ->map(fn ($path) => [
                'name' => basename($path),
                'size' => filesize($path),
                'created_at' => Carbon::createFromTimestamp(filemtime($path)),
            ])
            ->sortByDesc(fn ($file) => $file['created_at']->getTimestamp())
            ->values();
    }

    /** Full path of a backup in the list, or null for anything else (no path tricks) */
    public function path(string $name): ?string
    {
        if (!$this->isValidName($name)) {
            return null;
        }

        $path = $this->directory() . DIRECTORY_SEPARATOR . $name;

        return is_file($path) ? $path : null;
    }

    public function delete(string $name): bool
    {
        $path = $this->path($name);

        return $path !== null && unlink($path);
    }

    /** Keeps the newest $keep backups and deletes the rest. Returns how many were deleted. */
    public function prune(int $keep): int
    {
        $deleted = 0;
        foreach ($this->all()->slice(max(1, $keep)) as $file) {
            $deleted += $this->delete($file['name']) ? 1 : 0;
        }

        return $deleted;
    }

    /** 1536 -> "1.5 KB" */
    public static function humanSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $size = (float) $bytes;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return ($i === 0 ? (int) $size : round($size, 1)) . ' ' . $units[$i];
    }

    public function isValidName(string $name): bool
    {
        return (bool) preg_match('/^[a-z0-9-]+-db-\d{4}-\d{2}-\d{2}_\d{6}\.sql\.gz$/', $name);
    }

    // ------------------------------------------------------------------ writing

    private function header(string $database, ?string $createdBy, PDO $pdo): string
    {
        $lines = [
            '-- ' . config('app.name') . ' database backup',
            '-- Database:   ' . $database,
            '-- Created:    ' . now()->format('Y-m-d H:i:s T'),
            '-- Created by: ' . ($createdBy ?: 'system'),
            '-- Server:     MySQL ' . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . ', PHP ' . PHP_VERSION,
            '--',
            '-- Restore into an empty database, e.g.:  gunzip < this-file.sql.gz | mysql -u USER -p DATABASE',
            '',
            "SET NAMES utf8mb4;",
            "SET time_zone = '+00:00';",
            "SET FOREIGN_KEY_CHECKS = 0;",
            "SET UNIQUE_CHECKS = 0;",
            "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';",
            '',
        ];

        return implode("\n", $lines) . "\n";
    }

    private function dumpTable($gz, PDO $pdo, string $table): int
    {
        $quoted = $this->ident($table);
        $create = $pdo->query('SHOW CREATE TABLE ' . $quoted)->fetch(PDO::FETCH_NUM)[1];
        $this->write($gz, "\n-- Table {$table}\nDROP TABLE IF EXISTS {$quoted};\n{$create};\n");

        // Generated columns are computed by MySQL and cannot be inserted
        $columns = [];
        $statement = $pdo->prepare('SELECT COLUMN_NAME, DATA_TYPE, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION');
        $statement->execute([$table]);
        foreach ($statement->fetchAll(PDO::FETCH_NUM) as [$column, $dataType, $extra]) {
            if (!str_contains(strtoupper((string) $extra), 'GENERATED')) {
                $columns[$column] = in_array(strtolower($dataType), self::BINARY_TYPES, true);
            }
        }
        if (!$columns) {
            return 0;
        }

        $select = implode(', ', array_map(fn ($c) => $this->ident($c), array_keys($columns)));
        $prefix = "INSERT INTO {$quoted} ({$select}) VALUES\n";

        // Rows are streamed, not loaded into memory all at once
        $buffered = PHP_VERSION_ID >= 80500 ? \Pdo\Mysql::ATTR_USE_BUFFERED_QUERY : PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
        $pdo->setAttribute($buffered, false);

        $count = 0;
        try {
            $result = $pdo->query("SELECT {$select} FROM {$quoted}", PDO::FETCH_NUM);
            $values = [];
            $bytes = 0;

            foreach ($result as $row) {
                $i = 0;
                $fields = [];
                foreach ($columns as $isBinary) {
                    $value = $row[$i++];
                    $fields[] = match (true) {
                        $value === null => 'NULL',
                        $isBinary => $value === '' ? "''" : '0x' . bin2hex($value),
                        default => $pdo->quote((string) $value),
                    };
                }
                $line = '(' . implode(',', $fields) . ')';
                $values[] = $line;
                $bytes += strlen($line);
                $count++;

                if (count($values) >= self::ROWS_PER_INSERT || $bytes >= self::BYTES_PER_INSERT) {
                    $this->write($gz, $prefix . implode(",\n", $values) . ";\n");
                    $values = [];
                    $bytes = 0;
                }
            }

            if ($values) {
                $this->write($gz, $prefix . implode(",\n", $values) . ";\n");
            }
            $result->closeCursor();
        } finally {
            $pdo->setAttribute($buffered, true);
        }

        return $count;
    }

    private function dumpView($gz, PDO $pdo, string $view): void
    {
        $create = $pdo->query('SHOW CREATE VIEW ' . $this->ident($view))->fetch(PDO::FETCH_NUM)[1];
        // The definer is a user of this server; leave it out so the view restores anywhere
        $create = preg_replace('/\sDEFINER=`[^`]*`@`[^`]*`/', '', $create);
        $this->write($gz, "\n-- View {$view}\nDROP VIEW IF EXISTS " . $this->ident($view) . ";\n{$create};\n");
    }

    private function ident(string $name): string
    {
        return '`' . str_replace('`', '``', $name) . '`';
    }

    private function write($gz, string $text): void
    {
        if (gzwrite($gz, $text) === false) {
            throw new RuntimeException('Writing the backup failed (is the disk full?).');
        }
    }
}
