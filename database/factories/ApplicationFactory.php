<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * DEV ONLY – generates fake contest applications for testing.
 * Safe to delete together with DummyApplicationSeeder.
 *
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    public function definition(): array
    {
        $first = ['Rahul', 'Priya', 'Amit', 'Sunita', 'Vikram', 'Neha', 'Rajesh', 'Kavita', 'Sandeep', 'Pooja',
                  'Manoj', 'Anita', 'Deepak', 'Rekha', 'Suresh', 'Meena', 'Arjun', 'Sapna', 'Ravi', 'Geeta',
                  'राहुल', 'प्रिया', 'अमित', 'सुनीता', 'विक्रम', 'कविता', 'राजेश', 'मीना'];
        $last = ['Singh', 'Sharma', 'Patel', 'Verma', 'Damor', 'Bhuria', 'Muniya', 'Solanki', 'Chouhan', 'Mandloi',
                 'Rathore', 'Kharte', 'Ninama', 'Jamre', 'Gupta', 'सिंह', 'डामोर', 'भूरिया', 'मुनिया', 'सोलंकी'];
        $places = ['Gandhwani', 'Dhar', 'Kukshi', 'Badnawar', 'Manawar', 'Sardarpur', 'Nalchha', 'Tanda',
                   'Bagh', 'Dahi', 'Dharampuri', 'Rajgarh', 'Amjhera', 'Umarban', 'Kotda'];

        $isFirstName = fake()->randomElement($first);
        $name = $isFirstName . ' ' . fake()->randomElement($last);
        $place = fake()->randomElement($places);

        $created = fake()->dateTimeBetween('-14 days', 'now');

        return [
            'name'       => $name,
            'mobile'     => fake()->randomElement([6, 7, 8, 9]) . fake()->numerify('#########'),
            'address'    => 'Ward ' . fake()->numberBetween(1, 15) . ', ' . $place . ', District Dhar, Madhya Pradesh',
            'email'      => fake()->boolean(60) ? fake()->unique()->safeEmail() : null,
            'urls'       => $this->links(),
            'ip_address' => 'seeded',               // marker so dummy rows are easy to remove
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }

    /** 1–3 fake public video links on Instagram / Facebook / X. */
    private function links(): array
    {
        $makers = [
            fn () => 'https://www.instagram.com/reel/' . Str::random(11) . '/',
            fn () => 'https://www.facebook.com/' . fake()->userName() . '/videos/' . fake()->numerify('###############'),
            fn () => 'https://x.com/' . fake()->userName() . '/status/' . fake()->numerify('###################'),
        ];

        return collect(range(1, fake()->numberBetween(1, 3)))
            ->map(fn () => fake()->randomElement($makers)())
            ->all();
    }
}
