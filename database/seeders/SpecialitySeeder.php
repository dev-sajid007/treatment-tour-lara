<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class SpecialitySeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        // The logos are already in public/images/specialities.
        $this->upsertFromJson('specialities');
    }
}
