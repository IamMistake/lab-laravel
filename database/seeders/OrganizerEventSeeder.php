<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organizer;
use App\Models\Event;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class OrganizerEventSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $organizers = [];
        for ($i = 0; $i < 10; $i++) {
            $organizers[] = Organizer::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->phoneNumber,
            ]);
        }

        for ($i = 0; $i < 20; $i++) {
            Event::create([
                'name' => $faker->sentence(3),
                'description' => $faker->paragraph(2),
                'type' => $faker->randomElement(['seminar', 'workshop', 'lecture']),
                'date' => $faker->dateTimeBetween('now', '+1 year'),
                'organizer_id' => $faker->randomElement($organizers)->id,
            ]);
        }
    }
}
