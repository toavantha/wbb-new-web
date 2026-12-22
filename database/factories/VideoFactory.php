<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Board video',
            'title_si' => 'සිංහල වීඩියෝව',
            'title_ta' => 'தமிழ் காணொளி',
            'description' => 'A short description of the video.',
            'description_si' => 'සිංහල කෙටි විස්තරය',
            'description_ta' => 'தமிழ் சுருக்க விவரம்',
            'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            'uploaded_at' => '2026-11-01',
            'is_active' => true,
        ];
    }
}
