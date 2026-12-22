<?php

namespace Database\Factories;

use App\Models\ContractAward;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContractAward>
 */
class ContractAwardFactory extends Factory
{
    protected $model = ContractAward::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'title_si' => null,
            'title_ta' => null,
            'published_date' => Carbon::today()->subDays(fake()->numberBetween(1, 30)),
            'file_path' => 'contract-awards/sample.pdf',
            'file_size' => '180 KB',
            'is_active' => true,
        ];
    }
}
