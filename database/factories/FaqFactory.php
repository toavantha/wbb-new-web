<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => fake()->sentence(),
            'question_si' => 'සිංහල ප්‍රශ්නය',
            'question_ta' => 'தமிழ் கேள்வி',
            'answer' => fake()->paragraph(),
            'answer_si' => 'සිංහල පිළිතුර',
            'answer_ta' => 'தமிழ் பதில்',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
