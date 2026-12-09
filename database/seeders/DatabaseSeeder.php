<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Every seeder is idempotent.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            FormationSeeder::class,
            SiteContentSeeder::class,
            StudySeeder::class,
            SchoolSeeder::class,
            WebContentSeeder::class,
        ]);
    }
}
