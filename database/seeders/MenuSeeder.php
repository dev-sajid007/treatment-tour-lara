<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->upsertFromJson('menus');
        $this->upsertFromJson('menu_items');
    }
}
