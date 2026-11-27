<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Charge les données de démonstration. */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            SpeakerSeeder::class,
            TicketTypeSeeder::class,
            EventSeeder::class,
            PostSeeder::class,
            RegistrationSeeder::class,
            ContactSeeder::class,
            SalleSeeder::class,
            UmlDataSeeder::class,
        ]);
    }
}
