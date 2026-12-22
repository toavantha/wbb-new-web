<?php

namespace Database\Factories;

use App\Models\InformationOfficer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InformationOfficer>
 */
class InformationOfficerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'name_si' => 'තොරතුරු නිලධාරී',
            'name_ta' => 'தகவல் அலுவலர்',
            'telephone' => '0112672252',
            'mobile' => '0770000000',
            'email' => fake()->unique()->safeEmail(),
            'photo_path' => 'information-officers/officer.jpg',
        ];
    }
}
