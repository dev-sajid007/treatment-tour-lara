<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->fillSingleRow('settings');
        $this->fillSingleRow('home_settings');

        $this->publishImage('img/'.$this->data('settings')['logo']);
    }
}
