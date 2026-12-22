<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        $this->upsertFromJson('hospitals');

        foreach ($this->data('hospitals') as $hospital) {
            $this->publishImage($hospital['image'] ? 'images/hospitals/'.$hospital['image'] : null);
        }
    }
}
