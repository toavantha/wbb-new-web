<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('event_date');
            $table->string('name');
            $table->string('name_si');
            $table->string('name_ta');
            $table->string('venue');
            $table->string('venue_si');
            $table->string('venue_ta');
            $table->text('description');
            $table->text('description_si');
            $table->text('description_ta');
            $table->string('image_path');
            $table->string('image_path_si')->nullable();
            $table->string('image_path_ta')->nullable();
            $table->timestamps();

            $table->index('event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
