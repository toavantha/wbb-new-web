<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('motion');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $timestamp = now();
        $slides = [
            ['images/hero-bg.jpg', 'zoom-in'],
            ['images/hero/sliderimgone.jpg', 'pan-right'],
            ['images/hero/sliderimgtwo.jpg', 'zoom-out'],
            ['images/hero/sliderimgthree.jpg', 'pan-up'],
            ['images/hero/sliderimgfour.jpg', 'zoom-in'],
            ['images/hero/sliderimgfive.jpg', 'pan-right'],
            ['images/hero/sliderimgsix.jpg', 'zoom-out'],
            ['images/hero/sliderimgseven.jpg', 'pan-up'],
        ];

        DB::table('hero_slides')->insert(array_map(
            fn (array $slide, int $index): array => [
                'image_path' => $slide[0],
                'motion' => $slide[1],
                'sort_order' => $index + 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            $slides,
            array_keys($slides),
        ));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
