<?php

namespace Database\Factories;

use App\Models\Newsletter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Newsletter>
 */
class NewsletterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'published_date' => fake()->date(),
            'title' => fake()->sentence(4),
            'title_si' => 'පුවත් පත්‍රිකාව',
            'title_ta' => 'செய்திமடல்',
            'description' => fake()->paragraph(),
            'description_si' => 'සිංහල විස්තරය',
            'description_ta' => 'தமிழ் விளக்கம்',
            'file_path' => 'newsletters/example.pdf',
        ];
    }
}
