<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        // The blog and home page images are already in public/uploads.
        foreach (['blogs', 'faqs', 'podcasts', 'careers', 'page_generations'] as $table) {
            $this->upsertFromJson($table);
        }
    }
}
