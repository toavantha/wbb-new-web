<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_date' => fake()->date(),
            'name' => fake()->sentence(4),
            'name_si' => 'සිදුවීම',
            'name_ta' => 'நிகழ்வு',
            'venue' => fake()->city(),
            'venue_si' => 'කොළඹ',
            'venue_ta' => 'கொழும்பு',
            'description' => fake()->paragraph(),
            'description_si' => 'සිංහල විස්තරය',
            'description_ta' => 'தமிழ் விளக்கம்',
            'image_path' => 'events/example.jpg',
        ];
    }
}
