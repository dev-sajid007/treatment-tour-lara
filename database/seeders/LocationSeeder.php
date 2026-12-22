<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->upsertFromJson('countries');
        $this->upsertFromJson('states');
    }
}
