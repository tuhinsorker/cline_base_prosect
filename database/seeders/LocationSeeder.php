<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

/** Countries, and Bangladesh's divisions, districts and thanas (upazilas). */
class LocationSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->seedJson('countries');
        $this->seedJson('divisions');
        $this->seedJson('districts');
        $this->seedJson('thanas');
    }
}
