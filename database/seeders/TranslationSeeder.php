<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

/**
 * Languages and their phrases for the Localize screen. Saving a language there
 * rewrites lang/{code}/language.php from these rows, so they must be present.
 */
class TranslationSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->seedJson('lang');
        $this->seedJson('languages');
        $this->seedJson('langstrings');
        $this->seedJson('langstrvals');
    }
}
