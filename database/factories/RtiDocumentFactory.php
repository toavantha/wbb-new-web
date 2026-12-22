<?php

namespace Database\Factories;

use App\Models\RtiDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RtiDocument>
 */
class RtiDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'section' => 'act',
            'file_path' => 'rti-documents/act.pdf',
            'file_path_si' => null,
            'file_path_ta' => null,
        ];
    }
}
