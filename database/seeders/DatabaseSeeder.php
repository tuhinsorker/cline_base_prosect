<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Everything a new installation needs:  php artisan migrate --seed
 *
 * Safe to run again: rows that already exist are left as they are, and an
 * account whose email exists is skipped. See AdminUserSeeder for the
 * .env settings of the first Super Admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            AccessControlSeeder::class,
            TranslationSeeder::class,
            SettingsSeeder::class,
            AdminUserSeeder::class,
        ]);

        // app_setting() caches the settings row forever
        Cache::forget('appSetting');
        Cache::forget('currency');
    }
}
