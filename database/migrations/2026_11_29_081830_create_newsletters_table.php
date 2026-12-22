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
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->date('published_date');
            $table->string('title');
            $table->string('title_si');
            $table->string('title_ta');
            $table->text('description');
            $table->text('description_si');
            $table->text('description_ta');
            $table->string('file_path');
            $table->string('file_path_si')->nullable();
            $table->string('file_path_ta')->nullable();
            $table->timestamps();

            $table->index('published_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletters');
    }
};
