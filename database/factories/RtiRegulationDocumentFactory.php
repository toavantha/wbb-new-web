<?php

namespace Database\Factories;

use App\Models\RtiRegulationDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RtiRegulationDocument>
 */
class RtiRegulationDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'locale' => 'en',
            'title' => 'RTI Regulations',
            'file_path' => 'rti-documents/regulations.pdf',
            'sort_order' => 1,
        ];
    }
}
