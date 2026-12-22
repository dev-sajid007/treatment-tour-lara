<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * The data the site needs to work, collected from the live site: settings, home
 * page content, locations, categories, specialities, hospitals, treatment
 * packages, the main menu, blogs, FAQs, podcasts, careers and pages.
 *
 * Safe to run again: rows are matched by id and updated.
 *
 *     php artisan db:seed --class=InitialDataSeeder
 */
class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(fn () => $this->call([
            SettingSeeder::class,
            LocationSeeder::class,
            CategorySeeder::class,
            SpecialitySeeder::class,
            HospitalSeeder::class,
            TreatmentPackageSeeder::class,
            MenuSeeder::class,
            ContentSeeder::class,
        ]));
    }
}
