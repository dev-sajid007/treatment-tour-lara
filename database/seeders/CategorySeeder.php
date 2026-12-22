<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->upsertFromJson('categories');
        $this->upsertFromJson('sub_categories');

        foreach ($this->data('categories') as $category) {
            $this->publishImage($category['image'] ? 'img/'.$category['image'] : null);
        }
    }
}
