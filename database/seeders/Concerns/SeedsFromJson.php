<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Loads rows from database/seeders/data/{file}.json into a table.
 * Rows whose key already exists are left alone, so seeding again never
 * overwrites what an admin has changed since install.
 */
trait SeedsFromJson
{
    protected function seedJson(string $table, ?string $file = null, ?callable $map = null): int
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/' . ($file ?? $table) . '.json')), true);

        $now = now();
        $stamps = Schema::hasColumn($table, 'created_at');

        $rows = array_map(function (array $row) use ($map, $now, $stamps) {
            if ($map) {
                $row = $map($row);
            }
            if ($stamps) {
                $row += ['created_at' => $now, 'updated_at' => $now];
            }

            return $row;
        }, $rows);

        $added = 0;
        foreach (array_chunk($rows, 500) as $chunk) {
            $added += DB::table($table)->insertOrIgnore($chunk);
        }

        $this->command?->line(sprintf('  %-22s %5d added, %5d already there', $table, $added, count($rows) - $added));

        return $added;
    }
}
