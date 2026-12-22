<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class TreatmentPackageSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        // The package images are already in public/treatment_packages.
        $this->upsertFromJson('treatment_categories');
        $this->upsertFromJson('treatment_packages');
    }
}
