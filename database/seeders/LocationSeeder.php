<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

/** Countries. */
class LocationSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->seedJson('countries');
    }
}
